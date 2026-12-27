<?php

namespace App\Controllers;

use App\Models\PolizaModel;
use App\Services\SriFacturacionService;
use setasign\Fpdi\Fpdi;

class FacturacionController extends BaseController
{
    public function procesar($aplicacion)
    {
        $polizaModel = new PolizaModel();
        $poliza = $polizaModel->find($aplicacion);

        if (!$poliza) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Póliza no encontrada']);
        }

        if (empty($poliza['cliente_ruc']) || empty($poliza['cliente_email'])) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Falta el RUC o Email del cliente para facturar']);
        }

        try {
            $service = new SriFacturacionService();
            $readiness = $service->getReadinessReport();
            if (! ($readiness['ready'] ?? false)) {
                throw new \RuntimeException(
                    'La configuración SRI no está lista para firmar en real: ' . implode('; ', $readiness['missing'] ?? []) . '.'
                );
            }

            $result = $service->procesarConSri($poliza);
            $xmlFirmado = $result['xmlFirmado'];
            $claveAcceso = $result['claveAcceso'];
            $recepcion = $result['recepcion'];
            $autorizacion = $result['autorizacion'];

            $fileName = 'factura_firmada_' . $aplicacion . '.xml';
            $filePath = WRITEPATH . 'uploads/' . $fileName;
            file_put_contents($filePath, $xmlFirmado);

            $sriEstado = $autorizacion['estado'] ?? $recepcion['estado'] ?? 'GENERADA';
            $mensajes = $autorizacion['mensajes'] ?? $recepcion['mensajes'] ?? [];
            $numeroAutorizacion = $autorizacion['numeroAutorizacion'] ?? '';
            $fechaAutorizacion = $autorizacion['fechaAutorizacion'] ?? '';

            if ($sriEstado === 'AUTORIZADO' && ! empty($autorizacion['comprobante'])) {
                $authXml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
                    . '<autorizacion>'
                    . '<estado>AUTORIZADO</estado>'
                    . '<numeroAutorizacion>' . htmlspecialchars($numeroAutorizacion, ENT_XML1, 'UTF-8') . '</numeroAutorizacion>'
                    . '<fechaAutorizacion>' . htmlspecialchars($fechaAutorizacion, ENT_XML1, 'UTF-8') . '</fechaAutorizacion>'
                    . '<comprobante><![CDATA[' . $autorizacion['comprobante'] . ']]></comprobante>'
                    . '</autorizacion>';
                file_put_contents(WRITEPATH . 'uploads/factura_autorizada_' . $aplicacion . '.xml', $authXml);
                $polizaModel->update($aplicacion, ['estado' => 'AUTORIZADA']);
                $message = 'Factura AUTORIZADA por el SRI (' . $numeroAutorizacion . ').';
                $status = 'success';
            } elseif ($recepcion['estado'] === 'RECIBIDA') {
                $polizaModel->update($aplicacion, ['estado' => $sriEstado === 'NO AUTORIZADO' ? 'NO AUTORIZADA' : 'RECIBIDA']);
                $detail = ! empty($mensajes[0]['mensaje']) ? ' Detalle: ' . $mensajes[0]['mensaje'] : '';
                $message = 'Factura RECIBIDA por el SRI (estado autorización: ' . $sriEstado . ').' . $detail;
                $status = $sriEstado === 'NO AUTORIZADO' ? 'warning' : 'success';
            } else {
                $polizaModel->update($aplicacion, ['estado' => 'DEVUELTA']);
                $detail = ! empty($mensajes[0]['mensaje']) ? ' Detalle: ' . $mensajes[0]['mensaje'] : '';
                $message = 'Comprobante firmado pero ' . $recepcion['estado'] . ' por el SRI.' . $detail;
                $status = 'error';
            }

            return $this->response->setJSON([
                'status' => $status,
                'message' => $message,
                'sriEstado' => $sriEstado,
                'recepcionEstado' => $recepcion['estado'],
                'claveAcceso' => $claveAcceso,
                'numeroAutorizacion' => $numeroAutorizacion,
                'fechaAutorizacion' => $fechaAutorizacion,
                'mensajes' => $mensajes,
                'file' => $fileName,
            ]);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    public function descargar($aplicacion)
    {
        $fileName = 'factura_firmada_' . $aplicacion . '.xml';
        $filePath = WRITEPATH . 'uploads/' . $fileName;
        $poliza = (new PolizaModel())->find($aplicacion);
        
        if (!file_exists($filePath)) {
            return $this->response->setStatusCode(404, 'La factura XML no ha sido generada.');
        }

        // Si se pide explícitamente el XML crudo
        if ($this->request->getGet('xml') === '1') {
            return $this->response
                ->setHeader('Content-Type', 'text/xml; charset=utf-8')
                ->setHeader('Content-Disposition', 'attachment; filename="' . $fileName . '"')
                ->setBody(file_get_contents($filePath));
        }

        $xml = simplexml_load_file($filePath);
        $pdf = new Fpdi();
        $branding = branding_config();
        $logoPath = branding_public_path($branding['logoPath']);
        $qrFile = $this->createQrFile((string) $xml->infoTributaria->claveAcceso, 'factura_qr_');

        $pdf->AddPage('L', 'A4');
        $pdf->SetAutoPageBreak(false);
        $pdf->SetFillColor(255, 255, 255);
        $pdf->Rect(0, 0, 297, 210, 'F');

        $numeroFactura = (string) $xml->infoTributaria->estab . '-' . (string) $xml->infoTributaria->ptoEmi . '-' . (string) $xml->infoTributaria->secuencial;
        $ambiente = ((string) $xml->infoTributaria->ambiente === '1') ? 'PRUEBAS' : 'PRODUCCIÓN';
        $comprador = (string) $xml->infoFactura->razonSocialComprador;
        $identificacion = (string) $xml->infoFactura->identificacionComprador;
        $descripcion = isset($xml->detalles->detalle[0]->descripcion) ? (string) $xml->detalles->detalle[0]->descripcion : 'Póliza de Seguro de Transporte';
        $subtotal = number_format((float) $xml->infoFactura->totalSinImpuestos, 2);
        $total = number_format((float) $xml->infoFactura->importeTotal, 2);
        $cantidad = isset($xml->detalles->detalle[0]->cantidad) ? number_format((float) $xml->detalles->detalle[0]->cantidad, 2) : '1.00';
        $precioUnitario = isset($xml->detalles->detalle[0]->precioUnitario) ? number_format((float) $xml->detalles->detalle[0]->precioUnitario, 2) : $total;
        $mercaderia = (string) ($poliza['contenido'] ?? 'Cobertura de mercaderías en tránsito');
        $trayecto = trim((string) ($poliza['desde'] ?? '') . ' - ' . (string) ($poliza['hasta'] ?? ''));
        $lugarEmision = (string) ($poliza['lugar'] ?? '');
        $fechaEmision = (string) $xml->infoFactura->fechaEmision;
        $aplicacionSeguro = (string) ($poliza['sobre'] ?? 'Transporte');
        $valorAsegurado = number_format((float) ($poliza['asegurado'] ?? 0), 2);
        $observaciones = trim((string) ($poliza['observaciones'] ?? ''));
        $transportista = (string) ($poliza['embarcado_por'] ?? $branding['companyName']);

        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetDrawColor(210, 218, 230);
        $pdf->SetLineWidth(0.35);
        $pdf->Rect(10, 10, 277, 190);

        $pdf->SetFillColor(255, 255, 255);
        $pdf->Rect(10, 10, 277, 28, 'F');
        $pdf->SetDrawColor(225, 232, 240);
        $pdf->Line(10, 38, 287, 38);

        if (is_file($logoPath)) {
            $pdf->Image($logoPath, 14, 14, 30, 18);
        }

        if ($qrFile !== null) {
            $pdf->Image($qrFile, 254, 13, 24, 24);
        }

        $pdf->SetFont('Helvetica', 'B', 11);
        $pdf->SetXY(54, 14);
        $pdf->Cell(145, 6, $this->pdfText($branding['legalName']), 0, 0, 'C');
        $pdf->SetFont('Helvetica', '', 8);
        $pdf->SetXY(54, 20);
        $pdf->Cell(145, 5, $this->pdfText($branding['addressLine']), 0, 0, 'C');
        $pdf->SetXY(54, 25);
        $pdf->Cell(145, 5, $this->pdfText($branding['contactLine']), 0, 0, 'C');
        $pdf->SetXY(54, 30);
        $pdf->Cell(145, 5, $this->pdfText('E-mail: ' . $branding['supportEmail']), 0, 0, 'C');

        $pdf->SetFont('Helvetica', 'B', 14);
        $pdf->SetXY(195, 14);
        $pdf->Cell(50, 7, $this->pdfText('FACTURA'), 0, 0, 'L');
        $pdf->SetFont('Helvetica', 'B', 10);
        $pdf->SetXY(195, 22);
        $pdf->Cell(50, 6, $this->pdfText('RIDE ELECTRÓNICO'), 0, 0, 'L');
        $pdf->SetFont('Helvetica', '', 8);
        $pdf->SetXY(195, 28);
        $pdf->Cell(50, 5, $this->pdfText('Ambiente: ' . $ambiente), 0, 0, 'L');

        $pdf->SetFillColor(18, 61, 116);
        $pdf->Rect(14, 45, 128, 9, 'F');
        $pdf->Rect(148, 45, 135, 9, 'F');
        $pdf->SetTextColor(255, 255, 255);
        $pdf->SetFont('Helvetica', 'B', 9);
        $pdf->SetXY(17, 47.2);
        $pdf->Cell(120, 4, $this->pdfText('Datos del comprobante'));
        $pdf->SetXY(151, 47.2);
        $pdf->Cell(120, 4, $this->pdfText('Datos del cliente y riesgo'));

        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetDrawColor(210, 218, 230);
        $pdf->Rect(14, 54, 128, 30);
        $pdf->Rect(148, 54, 135, 30);

        $pdf->SetFont('Helvetica', 'B', 8);
        $pdf->SetXY(18, 58);
        $pdf->Cell(28, 5, $this->pdfText('Factura No.'));
        $pdf->SetXY(18, 64.5);
        $pdf->Cell(28, 5, $this->pdfText('Clave acceso'));
        $pdf->SetXY(18, 71);
        $pdf->Cell(28, 5, $this->pdfText('Fecha emisión'));
        $pdf->SetXY(18, 77.5);
        $pdf->Cell(28, 5, $this->pdfText('Aplicación'));

        $pdf->SetFont('Helvetica', '', 8);
        $pdf->SetXY(48, 58);
        $pdf->Cell(88, 5, $this->pdfText($numeroFactura));
        $pdf->SetXY(48, 64.5);
        $pdf->Cell(88, 5, substr($this->pdfText((string) $xml->infoTributaria->claveAcceso), 0, 48));
        $pdf->SetXY(48, 71);
        $pdf->Cell(88, 5, $this->pdfText($fechaEmision));
        $pdf->SetXY(48, 77.5);
        $pdf->Cell(88, 5, $this->pdfText((string) $aplicacion));

        $pdf->SetFont('Helvetica', 'B', 8);
        $pdf->SetXY(152, 58);
        $pdf->Cell(26, 5, $this->pdfText('Cliente'));
        $pdf->SetXY(152, 64.5);
        $pdf->Cell(26, 5, $this->pdfText('RUC/CI'));
        $pdf->SetXY(152, 71);
        $pdf->Cell(26, 5, $this->pdfText('Trayecto'));
        $pdf->SetXY(152, 77.5);
        $pdf->Cell(26, 5, $this->pdfText('Ramo'));

        $pdf->SetFont('Helvetica', '', 8);
        $pdf->SetXY(181, 58);
        $pdf->Cell(96, 5, $this->pdfText($comprador));
        $pdf->SetXY(181, 64.5);
        $pdf->Cell(96, 5, $this->pdfText($identificacion));
        $pdf->SetXY(181, 71);
        $pdf->Cell(96, 5, $this->pdfText($trayecto !== ' - ' ? $trayecto : 'No definido'));
        $pdf->SetXY(181, 77.5);
        $pdf->Cell(96, 5, $this->pdfText($aplicacionSeguro));

        $pdf->SetFillColor(255, 255, 255);
        $pdf->Rect(14, 90, 269, 10, 'F');
        $pdf->Rect(14, 100, 269, 46);
        $pdf->Line(109, 90, 109, 146);
        $pdf->Line(128, 90, 128, 146);
        $pdf->Line(161, 90, 161, 146);
        $pdf->Line(192, 90, 192, 146);
        $pdf->Line(226, 90, 226, 146);
        $pdf->Line(14, 100, 283, 100);

        $pdf->SetFont('Helvetica', 'B', 8);
        $pdf->SetXY(16, 93);
        $pdf->Cell(90, 4, $this->pdfText('Descripción'));
        $pdf->SetXY(111, 93);
        $pdf->Cell(14, 4, $this->pdfText('Cant.'), 0, 0, 'C');
        $pdf->SetXY(130, 93);
        $pdf->Cell(29, 4, $this->pdfText('P. Unitario'), 0, 0, 'C');
        $pdf->SetXY(163, 93);
        $pdf->Cell(28, 4, $this->pdfText('Total'), 0, 0, 'C');
        $pdf->SetXY(194, 93);
        $pdf->Cell(31, 4, $this->pdfText('Valor asegurado'), 0, 0, 'C');
        $pdf->SetXY(228, 93);
        $pdf->Cell(53, 4, $this->pdfText('Observaciones'));

        $pdf->SetFont('Helvetica', '', 8);
        $pdf->SetXY(16, 104);
        $pdf->MultiCell(90, 5, $this->pdfText($descripcion . "\n" . $mercaderia));
        $pdf->SetXY(111, 104);
        $pdf->Cell(14, 5, $cantidad, 0, 0, 'C');
        $pdf->SetXY(130, 104);
        $pdf->Cell(29, 5, '$ ' . $precioUnitario, 0, 0, 'R');
        $pdf->SetXY(163, 104);
        $pdf->Cell(28, 5, '$ ' . $total, 0, 0, 'R');
        $pdf->SetXY(194, 104);
        $pdf->Cell(31, 5, '$ ' . $valorAsegurado, 0, 0, 'R');
        $pdf->SetXY(228, 104);
        $obsText = $observaciones !== '' ? $observaciones : 'Cobertura emitida para transporte de mercaderías.';
        $obsText .= "\n" . 'Lugar: ' . ($lugarEmision !== '' ? $lugarEmision : 'No definido');
        $pdf->MultiCell(50, 5, $this->pdfText($obsText));

        $pdf->SetFillColor(255, 255, 255);
        $pdf->Rect(14, 152, 175, 32, 'F');
        $pdf->Rect(193, 152, 90, 32, 'F');
        $pdf->Rect(14, 152, 175, 32);
        $pdf->Rect(193, 152, 90, 32);

        $pdf->SetFont('Helvetica', 'B', 8);
        $pdf->SetXY(18, 156);
        $pdf->Cell(90, 5, $this->pdfText('Resumen de transporte'));
        $pdf->SetXY(197, 156);
        $pdf->Cell(40, 5, $this->pdfText('Totales'));

        $pdf->SetFont('Helvetica', '', 8);
        $pdf->SetXY(18, 163);
        $pdf->Cell(35, 5, $this->pdfText('Póliza'));
        $pdf->SetXY(52, 163);
        $pdf->Cell(55, 5, $this->pdfText(str_pad((string) ($poliza['poliza'] ?? $aplicacion), 6, '0', STR_PAD_LEFT)));
        $pdf->SetXY(18, 169);
        $pdf->Cell(35, 5, $this->pdfText('Embarcado por'));
        $pdf->SetXY(52, 169);
        $pdf->Cell(100, 5, $this->pdfText($transportista));
        $pdf->SetXY(18, 175);
        $pdf->Cell(35, 5, $this->pdfText('Mercadería'));
        $pdf->SetXY(52, 175);
        $pdf->Cell(130, 5, $this->pdfText($mercaderia));

        $pdf->SetFont('Helvetica', '', 8);
        $pdf->SetXY(198, 163);
        $pdf->Cell(35, 5, $this->pdfText('Subtotal'));
        $pdf->SetXY(237, 163);
        $pdf->Cell(40, 5, '$ ' . $subtotal, 0, 0, 'R');
        $pdf->SetXY(198, 169);
        $pdf->Cell(35, 5, $this->pdfText('IVA'));
        $pdf->SetXY(237, 169);
        $pdf->Cell(40, 5, '$ 0.00', 0, 0, 'R');
        $pdf->SetFont('Helvetica', 'B', 9);
        $pdf->SetXY(198, 176);
        $pdf->Cell(35, 5, $this->pdfText('Total'));
        $pdf->SetXY(237, 176);
        $pdf->Cell(40, 5, '$ ' . $total, 0, 0, 'R');

        $pdf->SetTextColor(90, 100, 115);
        $pdf->SetFont('Helvetica', '', 7);
        $pdf->SetXY(14, 189);
        $pdf->Cell(220, 4, $this->pdfText('Documento generado electrónicamente para pólizas de seguro de transporte. Verifique la clave de acceso y conserve este RIDE como respaldo.'));
        $pdf->SetTextColor(0, 0, 0);

        if ($qrFile !== null && is_file($qrFile)) {
            @unlink($qrFile);
        }

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'inline; filename="ride_factura_' . $aplicacion . '.pdf"')
            ->setBody($pdf->Output('S'));
    }

    private function pdfText(?string $value): string
    {
        $value = $value ?? '';

        return iconv('UTF-8', 'ISO-8859-1//TRANSLIT', $value) ?: $value;
    }

    private function createQrFile(string $content, string $prefix): ?string
    {
        $dataUri = $this->renderQrCode($content);
        $encoded = explode(',', $dataUri)[1] ?? null;
        if ($encoded === null) {
            return null;
        }

        $decoded = base64_decode($encoded);
        if ($decoded === false) {
            return null;
        }

        $file = WRITEPATH . 'uploads/' . uniqid($prefix, true) . '.png';
        if (file_put_contents($file, $decoded) === false) {
            return null;
        }

        return $file;
    }
}