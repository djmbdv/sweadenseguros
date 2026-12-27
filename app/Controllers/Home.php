<?php

namespace App\Controllers;

use App\Models\Poliza;
use Config\Services;
use setasign\Fpdi\Fpdi;
use setasign\Fpdi\PdfReader;

use chillerlan\QRCode\Data\QRMatrix;
use chillerlan\QRCode\Common\EccLevel;

class Home extends BaseController
{
    private const HISTORY_PAGE_SIZE = 25;
    private const DOCUMENT_MIME_TYPE = 'application/pdf';
    private const HISTORY_SEARCH_LIMIT = 25;

    private function getStringRequestVar(string $key): string
    {
        return trim((string) $this->request->getVar($key));
    }

    private function getPolizaPayload(): array
    {
        return [
            'poliza' => $this->request->getVar('poliza'),
            'aplicacion' => $this->request->getVar('aplicacion'),
            'a_favor' => $this->request->getVar('a_favor'),
            'cliente_ruc' => $this->getStringRequestVar('cliente_ruc'),
            'cliente_email' => strtolower($this->getStringRequestVar('cliente_email')),
            'cliente_direccion' => $this->getStringRequestVar('cliente_direccion'),
            'cliente_telefono' => $this->getStringRequestVar('cliente_telefono'),
            'cliente_ciudad' => $this->getStringRequestVar('cliente_ciudad'),
            'cliente_observaciones_facturacion' => $this->getStringRequestVar('cliente_observaciones_facturacion'),
            'desde' => $this->request->getVar('desde'),
            'hasta' => $this->request->getVar('hasta'),
            'sobre' => $this->request->getVar('sobre'),
            'anunciado' => $this->request->getVar('anunciado'),
            'lugar' => $this->request->getVar('lugar'),
            'marca' => $this->request->getVar('marca'),
            'nos' => $this->request->getVar('nos'),
            'peso' => $this->request->getVar('peso'),
            'bultos' => $this->request->getVar('bultos'),
            'contenido' => $this->request->getVar('contenido'),
            'asegurado' => $this->request->getVar('asegurado'),
            'porcentaje' => $this->request->getVar('porcentaje'),
            'embarcado_por' => $this->request->getVar('embarcado_por'),
            'cscvs' => $this->request->getVar('cscvs'),
            'ssc' => $this->request->getVar('ssc'),
            'iva' => $this->request->getVar('iva'),
            'dde' => $this->request->getVar('dde'),
            'estado' => $this->request->getVar('estado'),
            'observaciones' => $this->request->getVar('observaciones'),
        ];
    }

    private function validatePolizaPayload(array $data): ?array
    {
        if ($data['cliente_ruc'] === '') {
            return [
                'status' => 400,
                'message' => 'El RUC del cliente es obligatorio.',
            ];
        }

        if ($data['cliente_email'] === '') {
            return [
                'status' => 400,
                'message' => 'El email del cliente es obligatorio.',
            ];
        }

        if (! filter_var($data['cliente_email'], FILTER_VALIDATE_EMAIL)) {
            return [
                'status' => 400,
                'message' => 'El email del cliente no es valido.',
            ];
        }

        return null;
    }

    private function parseRecipientEmails(string $recipientInput): array
    {
        if ($recipientInput === '') {
            return [];
        }

        $parts = preg_split('/[\s,;]+/', $recipientInput) ?: [];
        $recipients = [];
        $seenRecipients = [];

        foreach ($parts as $part) {
            $email = strtolower(trim($part));
            if ($email === '' || isset($seenRecipients[$email])) {
                continue;
            }

            $recipients[] = $email;
            $seenRecipients[$email] = true;
        }

        return $recipients;
    }

    public function index()
    {
        $polizaModel = new \App\Models\PolizaModel();
        $paises = array("Afganistán","Albania","Alemania","Andorra","Angola","Antigua y Barbuda","Arabia Saudita","Argelia","Argentina","Armenia","Australia","Austria","Azerbaiyán","Bahamas","Bangladés","Barbados","Baréin","Bélgica","Belice","Benín","Bielorrusia","Birmania","Bolivia","Bosnia y Herzegovina","Botsuana","Brasil","Brunéi","Bulgaria","Burkina Faso","Burundi","Bután","Cabo Verde","Camboya","Camerún","Canadá","Catar","Chad","Chile","China","Chipre","Ciudad del Vaticano","Colombia","Comoras","Corea del Norte","Corea del Sur","Costa de Marfil","Costa Rica","Croacia","Cuba","Dinamarca","Dominica","Ecuador","Egipto","El Salvador","Emiratos Árabes Unidos","Eritrea","Eslovaquia","Eslovenia","España","Estados Unidos","Estonia","Etiopía","Filipinas","Finlandia","Fiyi","Francia","Gabón","Gambia","Georgia","Ghana","Granada","Grecia","Guatemala","Guyana","Guinea","Guinea ecuatorial","Guinea-Bisáu","Haití","Honduras","Hungría","India","Indonesia","Irak","Irán","Irlanda","Islandia","Islas Marshall","Islas Salomón","Israel","Italia","Jamaica","Japón","Jordania","Kazajistán","Kenia","Kirguistán","Kiribati","Kuwait","Laos","Lesoto","Letonia","Líbano","Liberia","Libia","Liechtenstein","Lituania","Luxemburgo","Madagascar","Malasia","Malaui","Maldivas","Malí","Malta","Marruecos","Mauricio","Mauritania","México","Micronesia","Moldavia","Mónaco","Mongolia","Montenegro","Mozambique","Namibia","Nauru","Nepal","Nicaragua","Níger","Nigeria","Noruega","Nueva Zelanda","Omán","Países Bajos","Pakistán","Palaos","Palestina","Panamá","Papúa Nueva Guinea","Paraguay","Perú","Polonia","Portugal","Reino Unido","República Centroafricana","República Checa","República de Macedonia","República del Congo","República Democrática del Congo","República Dominicana","República Sudafricana","Ruanda","Rumanía","Rusia","Samoa","San Cristóbal y Nieves","San Marino","San Vicente y las Granadinas","Santa Lucía","Santo Tomé y Príncipe","Senegal","Serbia","Seychelles","Sierra Leona","Singapur","Siria","Somalia","Sri Lanka","Suazilandia","Sudán","Sudán del Sur","Suecia","Suiza","Surinam","Tailandia","Taiwan","Tanzania","Tayikistán","Timor Oriental","Togo","Tonga","Trinidad y Tobago","Túnez","Turkmenistán","Turquía","Tuvalu","Ucrania","Uganda","Uruguay","Uzbekistán","Vanuatu","Venezuela","Vietnam","Yemen","Yibuti","Zambia","Zimbabue");
        $page = intval($_GET["page"] ?? "0") ;
        $polizas = $this->getHistoryPolizas($polizaModel, $page);
        
        return view('welcome_message',["paises"=> $paises, "polizas" => $polizas, "page" => $page, "historyPageSize" => self::HISTORY_PAGE_SIZE]);

    }
    public function login(){
        return view('login');
    }

    public function poliza($polizaId){
        $polizaModel = new \App\Models\PolizaModel();
        $paises = array("Afganistán","Albania","Alemania","Andorra","Angola","Antigua y Barbuda","Arabia Saudita","Argelia","Argentina","Armenia","Australia","Austria","Azerbaiyán","Bahamas","Bangladés","Barbados","Baréin","Bélgica","Belice","Benín","Bielorrusia","Birmania","Bolivia","Bosnia y Herzegovina","Botsuana","Brasil","Brunéi","Bulgaria","Burkina Faso","Burundi","Bután","Cabo Verde","Camboya","Camerún","Canadá","Catar","Chad","Chile","China","Chipre","Ciudad del Vaticano","Colombia","Comoras","Corea del Norte","Corea del Sur","Costa de Marfil","Costa Rica","Croacia","Cuba","Dinamarca","Dominica","Ecuador","Egipto","El Salvador","Emiratos Árabes Unidos","Eritrea","Eslovaquia","Eslovenia","España","Estados Unidos","Estonia","Etiopía","Filipinas","Finlandia","Fiyi","Francia","Gabón","Gambia","Georgia","Ghana","Granada","Grecia","Guatemala","Guyana","Guinea","Guinea ecuatorial","Guinea-Bisáu","Haití","Honduras","Hungría","India","Indonesia","Irak","Irán","Irlanda","Islandia","Islas Marshall","Islas Salomón","Israel","Italia","Jamaica","Japón","Jordania","Kazajistán","Kenia","Kirguistán","Kiribati","Kuwait","Laos","Lesoto","Letonia","Líbano","Liberia","Libia","Liechtenstein","Lituania","Luxemburgo","Madagascar","Malasia","Malaui","Maldivas","Malí","Malta","Marruecos","Mauricio","Mauritania","México","Micronesia","Moldavia","Mónaco","Mongolia","Montenegro","Mozambique","Namibia","Nauru","Nepal","Nicaragua","Níger","Nigeria","Noruega","Nueva Zelanda","Omán","Países Bajos","Pakistán","Palaos","Palestina","Panamá","Papúa Nueva Guinea","Paraguay","Perú","Polonia","Portugal","Reino Unido","República Centroafricana","República Checa","República de Macedonia","República del Congo","República Democrática del Congo","República Dominicana","República Sudafricana","Ruanda","Rumanía","Rusia","Samoa","San Cristóbal y Nieves","San Marino","San Vicente y las Granadinas","Santa Lucía","Santo Tomé y Príncipe","Senegal","Serbia","Seychelles","Sierra Leona","Singapur","Siria","Somalia","Sri Lanka","Suazilandia","Sudán","Sudán del Sur","Suecia","Suiza","Surinam","Tailandia","Taiwan","Tanzania","Tayikistán","Timor Oriental","Togo","Tonga","Trinidad y Tobago","Túnez","Turkmenistán","Turquía","Tuvalu","Ucrania","Uganda","Uruguay","Uzbekistán","Vanuatu","Venezuela","Vietnam","Yemen","Yibuti","Zambia","Zimbabue");
        $poliza = $polizaModel->find($polizaId);
        $page = intval($_GET["page"] ?? "0") ;
        $polizas = $this->getHistoryPolizas($polizaModel, $page);
        return view('welcome_message',["paises"=> $paises, "polizas" => $polizas, "poliza"=>$poliza, "page" => $page, "historyPageSize" => self::HISTORY_PAGE_SIZE]);
    }

    private function getHistoryPolizas(\App\Models\PolizaModel $polizaModel, int $page): array
    {
        return $polizaModel
            ->orderBy('create_at', 'DESC')
            ->orderBy('aplicacion', 'DESC')
            ->findAll(self::HISTORY_PAGE_SIZE, self::HISTORY_PAGE_SIZE * $page);
    }

    private function formatHistoryPolizas(array $polizas): array
    {
        return array_map(static function (array $poliza): array {
            $fecha = ! empty($poliza['create_at']) ? date('d/m/Y', strtotime((string) $poliza['create_at'])) : '';
            $polizaNum = (string) ($poliza['poliza'] ?? '');
            $aplicacion = (string) ($poliza['aplicacion'] ?? '');
            $aFavor = trim((string) ($poliza['a_favor'] ?? ''));
            $estado = trim((string) ($poliza['estado'] ?? ''));

            return [
                'href' => '/poliza/' . $aplicacion,
                'label' => trim($fecha . ' ' . $polizaNum . ' ' . $aplicacion),
                'aplicacion' => $aplicacion,
                'poliza' => $polizaNum,
                'a_favor' => $aFavor,
                'fecha' => $fecha,
                'estado' => $estado,
                'cliente_ruc' => trim((string) ($poliza['cliente_ruc'] ?? '')),
            ];
        }, $polizas);
    }

    public function searchPolizas()
    {
        $query = trim((string) $this->request->getGet('q'));
        if ($query === '') {
            return $this->response->setJSON([
                'items' => [],
                'count' => 0,
            ]);
        }

        if (mb_strlen($query) > 80) {
            return $this->response->setStatusCode(400)->setJSON([
                'message' => 'La busqueda es demasiado larga.',
            ]);
        }

        $normalizedQuery = preg_replace('/\s+/', ' ', ltrim($query, '#'));
        $searchTerm = trim((string) $normalizedQuery);

        $polizaModel = new \App\Models\PolizaModel();
        $builder = $polizaModel
            ->groupStart()
                ->like('poliza', $searchTerm)
                ->orLike('aplicacion', $searchTerm)
                ->orLike('a_favor', $searchTerm)
                ->orLike('create_at', $searchTerm)
                ->orLike('cliente_ruc', $searchTerm)
                ->orLike('cliente_email', $searchTerm)
                ->orLike('cliente_ciudad', $searchTerm)
                ->orLike('estado', $searchTerm)
                ->orLike('embarcado_por', $searchTerm)
                ->orLike('contenido', $searchTerm)
                ->orLike('lugar', $searchTerm)
                ->orLike('marca', $searchTerm)
            ->groupEnd()
            ->orderBy('create_at', 'DESC')
            ->orderBy('aplicacion', 'DESC');

        $polizas = $builder->findAll(self::HISTORY_SEARCH_LIMIT);

        return $this->response->setJSON([
            'items' => $this->formatHistoryPolizas($polizas),
            'count' => count($polizas),
        ]);
    }

    private function getDocumentDefinitions(int $aplicacion): array
    {
        return [
            'documento' => [
                'label' => 'Documento',
                'route' => '/pdf1/' . $aplicacion,
                'filename' => 'documento-poliza-' . $aplicacion . '.pdf',
            ],
            'frontal' => [
                'label' => 'Frontal',
                'route' => '/pdf2/' . $aplicacion,
                'filename' => 'frontal-poliza-' . $aplicacion . '.pdf',
            ],
            'reverso' => [
                'label' => 'Reverso',
                'route' => '/pdf3/' . $aplicacion,
                'filename' => 'reverso-poliza-' . $aplicacion . '.pdf',
            ],
            'certificacion' => [
                'label' => 'Certificación',
                'route' => '/pdf4/' . $aplicacion,
                'filename' => 'certificacion-poliza-' . $aplicacion . '.pdf',
            ],
        ];
    }

    private function respondWithPdf(array $document)
    {
        return $this->response
            ->setHeader('Content-Type', self::DOCUMENT_MIME_TYPE)
            ->setHeader('Content-Disposition', 'inline; filename="' . $document['filename'] . '"')
            ->setBody($document['content']);
    }

    private function storePdfAttachment(string $documentKey, int $polizaId): ?array
    {
        $attachmentPath = WRITEPATH . 'uploads/' . uniqid('adjunto_', true) . '.pdf';
        $document = $this->buildDocumentPdf($documentKey, $polizaId, $attachmentPath);
        if ($document === null) {
            @unlink($attachmentPath);
            return null;
        }

        return [
            'path' => $attachmentPath,
            'filename' => $document['filename'],
        ];
    }

    private function storeAllPdfAttachments(int $polizaId): ?array
    {
        $attachments = [];

        foreach (array_keys($this->getDocumentDefinitions($polizaId)) as $documentKey) {
            $attachment = $this->storePdfAttachment($documentKey, $polizaId);
            if ($attachment === null) {
                foreach ($attachments as $createdAttachment) {
                    @unlink($createdAttachment['path']);
                }

                return null;
            }

            $attachments[] = $attachment;
        }

        return $attachments;
    }

    private function buildDocumentPdf(string $documentKey, int $polizaId, ?string $outputPath = null): ?array
    {
        return match ($documentKey) {
            'documento' => $this->buildPdf1Document($polizaId, $outputPath),
            'frontal' => $this->buildPdf2Document($polizaId, $outputPath),
            'reverso' => $this->buildPdf3Document($polizaId, $outputPath),
            'certificacion' => $this->buildPdf4Document($polizaId, $outputPath),
            default => null,
        };
    }

    private function finalizePdfDocument(Fpdi $pdf, string $filename, ?string $outputPath = null): ?array
    {
        if ($outputPath !== null) {
            $pdf->Output('F', $outputPath);

            if (! is_file($outputPath) || filesize($outputPath) === 0) {
                return null;
            }

            return [
                'filename' => $filename,
                'path' => $outputPath,
            ];
        }

        return [
            'filename' => $filename,
            'content' => $pdf->Output('S'),
        ];
    }

    private function buildPdf1Document(int $polizaId, ?string $outputPath = null): ?array
    {
        $imgFile = WRITEPATH . 'uploads/' . uniqid('firma_', true) . '.png';
        $imgFileVerification = WRITEPATH . 'uploads/' . uniqid('verificacion_', true) . '.png';
        $imgFileTributario = null;

        $branding = branding_config();
        $dataUri = $this->renderQrCode($branding['signedQrText']);
        $dataUriVerification = $this->renderQrCode(app_url('verify/' . md5($polizaId)));
        $encodedImg = explode(',', $dataUri)[1] ?? null;
        $encodedVerificationImg = explode(',', $dataUriVerification)[1] ?? null;

        if ($encodedImg === null || $encodedVerificationImg === null) {
            return null;
        }

        $decodedImg = base64_decode($encodedImg);
        $decodedVerificationImg = base64_decode($encodedVerificationImg);
        if ($decodedImg === false || $decodedVerificationImg === false) {
            return null;
        }

        if (file_put_contents($imgFile, $decodedImg) === false || file_put_contents($imgFileVerification, $decodedVerificationImg) === false) {
            @unlink($imgFile);
            @unlink($imgFileVerification);
            return null;
        }

        try {
            $polizaModel = new \App\Models\PolizaModel();
            $poliza = $polizaModel->find($polizaId);
            if (! isset($poliza['poliza'])) {
                return null;
            }

            $facturaData = $this->loadFacturaSriData((int) ($poliza['aplicacion'] ?? $polizaId));
            if ($facturaData !== null) {
                $tributaryQrDataUri = $this->renderQrCode($facturaData['claveAcceso']);
                $encodedTributaryQr = explode(',', $tributaryQrDataUri)[1] ?? null;
                if ($encodedTributaryQr !== null) {
                    $decodedTributaryQr = base64_decode($encodedTributaryQr, true);
                    if ($decodedTributaryQr !== false) {
                        $candidateTributarioPath = WRITEPATH . 'uploads/' . uniqid('tributario_', true) . '.png';
                        if (file_put_contents($candidateTributarioPath, $decodedTributaryQr) !== false) {
                            $imgFileTributario = $candidateTributarioPath;
                        } else {
                            @unlink($candidateTributarioPath);
                        }
                    }
                }
            }

            $pdf = new Fpdi();
            $pdf->setSourceFile(branding_public_path($branding['policyTemplate']));
            $pageId = $pdf->importPage(1, PdfReader\PageBoundaries::MEDIA_BOX);
            $prima = $poliza['porcentaje'] * $poliza['asegurado'] / 100.0;

            $pdf->addPage();
            $pdf->useTemplate($pageId, ['adjustPageSize' => true]);
            $pdf->SetXY(55, 16);
            $pdf->Image($imgFileVerification, null, null, 25, 25);
            if ($facturaData !== null) {
                $panelX = 240;
                $panelY = 160;
                $panelWidth = 44;
                $panelHeight = 21;
                $qrX = 267;
                $qrY = 163;
                $qrSize = 14;

                $pdf->SetDrawColor(95, 95, 95);
                $pdf->SetFillColor(255, 255, 255);
                $pdf->Rect($panelX, $panelY, $panelWidth, $panelHeight);
                $pdf->Line($panelX + 23, $panelY, $panelX + 23, $panelY + $panelHeight);
                $pdf->Line($panelX, $panelY + 10.9, $panelX + 23, $panelY + 10.9);

                $pdf->SetFont('Helvetica', '');
                $pdf->SetFontSize(4.2);
                $pdf->SetXY($panelX + 1.6, $panelY + 1.9);
                $pdf->SetFont('Helvetica', 'B');
                $pdf->SetXY($panelX + 1.6, $panelY + 2);
                $pdf->Cell(13, 2.5, $facturaData['numeroFactura'], 0, 0, 'L');

                $pdf->SetFont('Helvetica', '');
                $pdf->SetXY($panelX + 1.6, $panelY + 5.5);
                $pdf->Cell(7.5, 2.5, 'Amb.', 0, 0, 'L');
                $pdf->SetFont('Helvetica', 'B');
                $pdf->SetXY($panelX + 8.8, $panelY + 5.7);
                $pdf->Cell(10, 2.5, $facturaData['ambiente'], 0, 0, 'L');

                $pdf->SetFont('Helvetica', '');
                $pdf->SetXY($panelX + 1.6, $panelY + 8);
                $pdf->Cell(7.5, 2.5, 'Fecha', 0, 0, 'L');
                $pdf->SetFont('Helvetica', 'B');
                $pdf->SetXY($panelX + 8.8, $panelY + 8);
                $pdf->Cell(10, 2.5, $facturaData['fechaEmision'] !== '' ? $facturaData['fechaEmision'] : 'N/D', 0, 0, 'L');

                $pdf->SetFont('Helvetica', 'B');
                $pdf->SetFontSize(4.1);
                $pdf->SetXY($panelX + 1.6, $panelY + 12.2);
                $pdf->Cell(15, 2.4, 'VALIDACION SRI', 0, 0, 'L');
                $pdf->SetFont('Courier', '');
                $pdf->SetFontSize(3.5);
                $pdf->SetXY($panelX + 1.6, $panelY + 14.6);
                $pdf->MultiCell(19.5, 1.9, $this->formatFacturaClaveAcceso($facturaData['claveAcceso']), 0, 'L');

                $qrFileToUse = $imgFileTributario ?? $imgFile;
                $pdf->Rect($qrX - 0.8, $qrY - 0.8, $qrSize + 1.6, $qrSize + 1.6);
                $pdf->Image($qrFileToUse, $qrX, $qrY, $qrSize, $qrSize);
            } else {
                $panelX = 230;
                $panelY = 157;
                $panelWidth = 56;
                $panelHeight = 24;
                $sealQrSize = 14;
                $sealQrX = $panelX + 2.5;
                $sealQrY = $panelY + 5.5;

                $pdf->SetDrawColor(23, 52, 92);
                $pdf->SetFillColor(255, 255, 255);
                $pdf->Rect($panelX, $panelY, $panelWidth, $panelHeight, 'DF');
                $pdf->SetTextColor(23, 52, 92);
                $pdf->SetFont('Helvetica', 'B', 4.8);
                $pdf->SetXY($panelX, $panelY + 1.2);
                $pdf->Cell($panelWidth, 3, $this->pdfIso('FIRMA ELECTRÓNICA AUTORIZADA'), 0, 0, 'C');
                $pdf->Image($imgFile, $sealQrX, $sealQrY, $sealQrSize, $sealQrSize);
                $pdf->SetFont('Helvetica', 'B', 5.2);
                $pdf->SetXY($panelX + 18, $panelY + 6.5);
                $pdf->MultiCell($panelWidth - 19.5, 2.7, $this->pdfIso($branding['legalName']), 0, 'L');
                $pdf->SetFont('Helvetica', '', 4.3);
                $pdf->SetTextColor(71, 85, 105);
                $pdf->SetXY($panelX + 18, $panelY + 13.8);
                $pdf->MultiCell($panelWidth - 19.5, 2.4, $this->pdfIso('Poliza: ' . str_pad((string) $poliza['poliza'], 6, '0', STR_PAD_LEFT) . "\n" . date('d/m/Y H:i')), 0, 'L');
                $pdf->SetTextColor(0, 0, 0);
            }
            $pdf->SetFont('Helvetica');
            $pdf->SetXY(30, 36);
            $pdf->SetFontSize(10);
            $pdf->Write(6, str_pad($poliza['poliza'], 6, '0', STR_PAD_LEFT));
            $pdf->SetXY(260, 36);
            $pdf->Write(8, $poliza['aplicacion']);
            $pdf->SetXY(147, 44);
            $pdf->Write(6, str_pad($poliza['poliza'], 6, '0', STR_PAD_LEFT));
            $pdf->SetXY(200, 44);
            $pdf->Write(6, $poliza['a_favor']);
            $pdf->SetXY(170, 50);
            $pdf->Write(6, iconv('UTF-8', 'ISO-8859-1', $poliza['desde']));
            $pdf->SetXY(30, 56);
            $pdf->Write(6, iconv('UTF-8', 'ISO-8859-1', $poliza['hasta']));
            $pdf->SetXY(180, 56);
            $pdf->Write(6, $poliza['sobre']);
            $pdf->SetXY(45, 61);
            $pdf->Write(6, date('d/m/Y', strtotime($poliza['anunciado'])));
            $pdf->SetXY(150, 61);
            $pdf->Write(6, $poliza['a_favor']);
            $pdf->SetXY(150, 67);
            $pdf->Write(6, iconv('UTF-8', 'ISO-8859-1', $poliza['lugar']));
            $pdf->SetFont('Courier');
            $pdf->SetFontSize(8);
            $pdf->SetXY(10, 85);
            $pdf->MultiCell(30, 6, iconv('UTF-8', 'ISO-8859-1', $poliza['marca']), 0, 'C');
            $pdf->SetXY(43, 85);
            $pdf->Cell(12, 6, $poliza['nos'], 0, 1, 'C');
            $pdf->SetXY(59, 85);
            $pdf->Cell(18, 6, $poliza['peso'], 0, 1, 'C');
            $pdf->SetXY(80, 85);
            $pdf->Cell(20, 6, $poliza['bultos'], 0, 1, 'C');
            $pdf->SetXY(105, 85);
            $pdf->SetFont('Helvetica');
            $pdf->SetFontSize(7);
            $pdf->MultiCell(30, 6, "MERCADERIAS SEGUN FACTURA COMERCIAL\n\n" . $poliza['contenido'] . "\nMERCADERIAS EN GENERAL");
            $pdf->SetFont('Courier');
            $pdf->SetFontSize(8);
            $pdf->SetXY(145, 85);
            $pdf->Cell(40, 6, $poliza['asegurado'], 0, 1, 'C');
            $pdf->SetXY(186, 85);
            $pdf->Write(6, 'PRIMA');
            $pdf->SetXY(186, 91);
            $pdf->Write(6, 'C.S.V.S');
            $pdf->SetXY(186, 97);
            $pdf->Write(6, 'S.C.C');
            $pdf->SetXY(186, 103);
            $pdf->Write(6, 'D.E.');
            $pdf->SetXY(186, 109);
            $pdf->Write(6, 'IVA');
            $pdf->SetXY(186, 117);
            $pdf->SetFont('Courier', 'b');
            $pdf->Write(6, 'TOTAL');
            $pdf->SetFont('Courier', '');
            $pdf->SetXY(202, 85);
            $pdf->Cell(25, 6, number_format($prima, 2), 0, 1, 'R');
            $pdf->SetXY(202, 91);
            $pdf->Cell(25, 6, number_format($poliza['cscvs'] * $prima, 2), 0, 1, 'R');
            $pdf->SetXY(202, 97);
            $pdf->Cell(25, 6, number_format($poliza['ssc'] * $prima, 2), 0, 1, 'R');
            $pdf->SetXY(202, 103);
            $pdf->Cell(25, 6, number_format($poliza['dde'], 2), 0, 1, 'R');
            $pdf->SetXY(202, 109);
            $pdf->Cell(25, 6, number_format($poliza['iva'] * ($prima + $poliza['dde'] + $poliza['ssc'] * $prima + $poliza['cscvs'] * $prima), 2), 0, 1, 'R');
            $pdf->SetXY(202, 117);
            $pdf->SetFont('Courier', 'b');
            $pdf->Cell(25, 6, number_format($poliza['iva'] * ($prima + $poliza['dde'] + $poliza['ssc'] * $prima + $poliza['cscvs'] * $prima) + ($prima + $poliza['dde'] + $poliza['ssc'] * $prima + $poliza['cscvs'] * $prima), 2), 0, 1, 'R');
            $pdf->SetFont('Helvetica', '');
            $pdf->SetXY(232, 85);
            $pdf->MultiCell(100, 6, iconv('UTF-8', 'ISO-8859-1', $poliza['observaciones']));
            $pdf->SetFont('Helvetica', 'b');
            $pdf->SetXY(50, 146);
            $pdf->Write(6, $poliza['embarcado_por']);

            return $this->finalizePdfDocument($pdf, 'poliza' . $poliza['poliza'] . '.pdf', $outputPath);
        } finally {
            @unlink($imgFile);
            @unlink($imgFileVerification);
            if ($imgFileTributario !== null) {
                @unlink($imgFileTributario);
            }
        }
    }

    private function loadFacturaSriData(int $aplicacion): ?array
    {
        $filePath = WRITEPATH . 'uploads/factura_firmada_' . $aplicacion . '.xml';
        if (! is_file($filePath) || ! is_readable($filePath)) {
            return null;
        }

        $previousUseInternalErrors = libxml_use_internal_errors(true);
        try {
            $xml = simplexml_load_file($filePath);
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previousUseInternalErrors);
        }

        if ($xml === false || ! isset($xml->infoTributaria)) {
            return null;
        }

        $estab = trim((string) ($xml->infoTributaria->estab ?? ''));
        $ptoEmi = trim((string) ($xml->infoTributaria->ptoEmi ?? ''));
        $secuencial = trim((string) ($xml->infoTributaria->secuencial ?? ''));
        $numeroFactura = trim(implode('-', array_filter([$estab, $ptoEmi, $secuencial], static function (string $value): bool {
            return $value !== '';
        })));

        return [
            'claveAcceso' => trim((string) ($xml->infoTributaria->claveAcceso ?? '')),
            'numeroFactura' => $numeroFactura !== '' ? $numeroFactura : 'No disponible',
            'ambiente' => ((string) ($xml->infoTributaria->ambiente ?? '1')) === '2' ? 'PRODUCCION' : 'PRUEBAS',
            'fechaEmision' => trim((string) ($xml->infoFactura->fechaEmision ?? '')),
        ];
    }

    private function formatFacturaClaveAcceso(string $claveAcceso): string
    {
        $claveAcceso = preg_replace('/\s+/', '', trim($claveAcceso)) ?? '';
        if ($claveAcceso === '') {
            return 'No disponible';
        }

        return trim(implode("\n", str_split($claveAcceso, 16)));
    }

    private function buildPdf2Document(int $polizaId, ?string $outputPath = null): ?array
    {
        $imgFile = WRITEPATH . 'uploads/' . uniqid('frontal_', true) . '.png';
        $dataUri = $this->renderQrCode(app_url('verify/' . md5($polizaId)));
        $encodedImg = explode(',', $dataUri)[1] ?? null;
        if ($encodedImg === null) {
            return null;
        }

        $decodedImg = base64_decode($encodedImg);
        if ($decodedImg === false || file_put_contents($imgFile, $decodedImg) === false) {
            @unlink($imgFile);
            return null;
        }

        try {
            $polizaModel = new \App\Models\PolizaModel();
            $poliza = $polizaModel->find($polizaId);
            if (! isset($poliza['poliza'])) {
                return null;
            }

            $pdf = new Fpdi();
            $pdf->setSourceFile(FCPATH . 'pf.pdf');
            $pageId = $pdf->importPage(1, PdfReader\PageBoundaries::MEDIA_BOX);
            $pdf->SetFont('Helvetica');
            $pdf->addPage();
            $pdf->useTemplate($pageId, ['adjustPageSize' => true]);
            $pdf->SetXY(10, 10);
            $pdf->Image($imgFile, null, null, 20, 20);
            $pdf->SetXY(140, 48);
            $pdf->Write(4, $poliza['poliza']);

            return $this->finalizePdfDocument($pdf, 'frontal-poliza-' . $poliza['poliza'] . '.pdf', $outputPath);
        } finally {
            @unlink($imgFile);
        }
    }

    private function buildPdf3Document(int $polizaId, ?string $outputPath = null): ?array
    {
        $imgFile = WRITEPATH . 'uploads/' . uniqid('reverso_', true) . '.png';
        $dataUri = $this->renderQrCode(app_url('verify/' . md5($polizaId)));
        $encodedImg = explode(',', $dataUri)[1] ?? null;
        if ($encodedImg === null) {
            return null;
        }

        $decodedImg = base64_decode($encodedImg);
        if ($decodedImg === false || file_put_contents($imgFile, $decodedImg) === false) {
            @unlink($imgFile);
            return null;
        }

        try {
            $polizaModel = new \App\Models\PolizaModel();
            $poliza = $polizaModel->find($polizaId);
            if (! isset($poliza['poliza'])) {
                return null;
            }

            $pdf = new Fpdi();
            $pdf->setSourceFile(FCPATH . 'pr.pdf');
            $pageId = $pdf->importPage(1, PdfReader\PageBoundaries::MEDIA_BOX);
            $pdf->addPage();
            $pdf->useTemplate($pageId, ['adjustPageSize' => true]);
            $pdf->SetXY(16, 8);
            $pdf->Image($imgFile, null, null, 20, 20);

            return $this->finalizePdfDocument($pdf, 'reverso-poliza-' . $poliza['poliza'] . '.pdf', $outputPath);
        } finally {
            @unlink($imgFile);
        }
    }

    public function sendDocumentEmail()
    {
        $payload = $this->request->getJSON(true);
        if (! is_array($payload)) {
            $payload = $this->request->getPost();
        }

        $recipient = trim((string) ($payload['email'] ?? ''));
        $documentKey = strtolower(trim((string) ($payload['documentKey'] ?? '')));
        $documentKeys = $payload['documentKeys'] ?? [];
        $aplicacion = (int) ($payload['aplicacion'] ?? 0);
        $recipients = $this->parseRecipientEmails($recipient);

        if (! is_array($documentKeys)) {
            $documentKeys = [];
        }

        $documentKeys = array_values(array_unique(array_filter(array_map(static function ($key): string {
            return strtolower(trim((string) $key));
        }, $documentKeys), static function (string $key): bool {
            return $key !== '';
        })));

        if ($documentKey === '' && $documentKeys !== []) {
            $documentKey = 'seleccionados';
        }

        if ($aplicacion <= 0 || $documentKey === '' || $recipient === '') {
            return $this->response->setStatusCode(400)->setJSON([
                'message' => 'Debe indicar documento, aplicacion y correo destino.',
            ]);
        }

        if ($recipients === []) {
            return $this->response->setStatusCode(400)->setJSON([
                'message' => 'Debe indicar al menos un correo valido.',
            ]);
        }

        $invalidRecipients = array_values(array_filter($recipients, static function (string $email): bool {
            return ! filter_var($email, FILTER_VALIDATE_EMAIL);
        }));

        if ($invalidRecipients !== []) {
            return $this->response->setStatusCode(400)->setJSON([
                'message' => 'Hay correos invalidos en la lista: ' . implode(', ', $invalidRecipients) . '.',
            ]);
        }

        $documents = $this->getDocumentDefinitions($aplicacion);
        $isBulkSend = $documentKey === 'todos';
        $isSelectionSend = $documentKey === 'seleccionados';

        if ($isSelectionSend && $documentKeys === []) {
            return $this->response->setStatusCode(400)->setJSON([
                'message' => 'Debe seleccionar al menos un documento para enviar.',
            ]);
        }

        if ($isSelectionSend) {
            $invalidKeys = array_values(array_filter($documentKeys, static function (string $key) use ($documents): bool {
                return ! isset($documents[$key]);
            }));

            if ($invalidKeys !== []) {
                return $this->response->setStatusCode(404)->setJSON([
                    'message' => 'Hay documentos no reconocidos en la selección: ' . implode(', ', $invalidKeys) . '.',
                ]);
            }
        }

        if (! $isBulkSend && ! $isSelectionSend && ! isset($documents[$documentKey])) {
            return $this->response->setStatusCode(404)->setJSON([
                'message' => 'El documento solicitado no existe.',
            ]);
        }

        $polizaModel = new \App\Models\PolizaModel();
        $poliza = $polizaModel->find($aplicacion);
        if ($poliza === null) {
            return $this->response->setStatusCode(404)->setJSON([
                'message' => 'No se encontro la poliza a compartir.',
            ]);
        }

        /** @var \Config\Email $emailConfig */
        $emailConfig = config('Email');
        if (empty($emailConfig->fromEmail)) {
            return $this->response->setStatusCode(500)->setJSON([
                'message' => 'El remitente SMTP no esta configurado en app/Config/Email.php o environment.',
            ]);
        }

        $email = Services::email();
        $email->clear(true);
        $branding = branding_config();
        $email->setFrom($emailConfig->fromEmail, $emailConfig->fromName ?: $branding['companyName']);
        $email->setTo($recipients);
        if (! empty($emailConfig->replicaEmail) && filter_var($emailConfig->replicaEmail, FILTER_VALIDATE_EMAIL)) {
            $email->setBCC($emailConfig->replicaEmail);
        }

        $attachments = [];
        if ($isBulkSend) {
            $attachments = $this->storeAllPdfAttachments($aplicacion) ?? [];
        } elseif ($isSelectionSend) {
            foreach ($documentKeys as $selectedKey) {
                $attachment = $this->storePdfAttachment($selectedKey, $aplicacion);
                if ($attachment !== null) {
                    $attachments[] = $attachment;
                }
            }
        } else {
            $singleAttachment = $this->storePdfAttachment($documentKey, $aplicacion);
            if ($singleAttachment !== null) {
                $attachments[] = $singleAttachment;
            }
        }

        if ($attachments === []) {
            return $this->response->setStatusCode(500)->setJSON([
                'message' => 'No se pudo generar el PDF para adjuntarlo al correo.',
            ]);
        }

        if ($isBulkSend) {
            $email->setSubject('Documentos de la poliza ' . $poliza['poliza']);
            $email->setMessage(
                "Documentos de la poliza " . $poliza['poliza'] .
                " y aplicacion " . $poliza['aplicacion'] . ".\n\n" .
                "Los PDF van adjuntos en este correo.\n\n" .
                'Mensaje enviado desde ' . $branding['companyName'] . '.'
            );
        } elseif ($isSelectionSend) {
            $selectedLabels = array_map(static function (string $key) use ($documents): string {
                return $documents[$key]['label'];
            }, $documentKeys);

            $email->setSubject('Documentos seleccionados de la poliza ' . $poliza['poliza']);
            $email->setMessage(
                "Hola,\n\n" .
                "Se comparten los siguientes documentos de la poliza " . $poliza['poliza'] .
                " y aplicacion " . $poliza['aplicacion'] . ":\n- " . implode("\n- ", $selectedLabels) . "\n\n" .
                "Los PDF van adjuntos en este correo.\n\n" .
                'Mensaje enviado desde ' . $branding['companyName'] . '.'
            );
        } else {
            $document = $documents[$documentKey];
            $documentUrl = app_url(ltrim($document['route'], '/'));
            $email->setSubject($document['label'] . ' de la poliza ' . $poliza['poliza']);
            $email->setMessage(
                "Hola,\n\n" .
                "Se comparte el documento " . $document['label'] . " correspondiente a la poliza " . $poliza['poliza'] .
                " y aplicacion " . $poliza['aplicacion'] . ".\n\n" .
                "Puede abrirlo en el siguiente enlace:\n" . $documentUrl . "\n\n" .
                "Tambien se adjunta el PDF en este correo.\n\n" .
                'Mensaje enviado desde ' . $branding['companyName'] . '.'
            );
        }

        foreach ($attachments as $attachment) {
            $email->attach($attachment['path'], 'attachment', $attachment['filename']);
        }

        try {
            if (! $email->send()) {
                return $this->response->setStatusCode(500)->setJSON([
                    'message' => 'No se pudo enviar el correo con la configuracion SMTP actual.',
                ]);
            }
        } finally {
            foreach ($attachments as $attachment) {
                @unlink($attachment['path']);
            }
        }

        return $this->response->setJSON([
            'message' => 'Correo enviado a ' . implode(', ', $recipients) . '.',
        ]);
    }

    public function save(){
        $polizaModel = new \App\Models\PolizaModel();
        $data = $this->getPolizaPayload();
        $validationError = $this->validatePolizaPayload($data);
        if ($validationError !== null) {
            return $this->response->setStatusCode($validationError['status'])->setJSON([
                'message' => $validationError['message'],
            ]);
        }

        $p = $polizaModel->find($data["aplicacion"]);
        if (is_null($p)) {
            $polizaModel->insert($data);
        } else {
            $poliza = $this->request->getVar('aplicacion');
            $polizaModel->update($poliza, $data);
        }

        $savedPoliza = $polizaModel->find($data['aplicacion']) ?? $data;
        $historyItems = $this->formatHistoryPolizas([$savedPoliza]);

        $r = [
            'data' => $savedPoliza,
            'message' => is_null($p) ? 'Ingresado nuevo #' . $data['aplicacion'] : 'guardado',
            'k' => $data['aplicacion'],
            'historyItem' => $historyItems[0] ?? null,
            'redirectUrl' => '/poliza/' . $data['aplicacion'],
        ];

        return $this->response->setJSON($r);
    }
    public function pdf1($polizaId){
        $document = $this->buildPdf1Document((int) $polizaId);
        if ($document === null) {
            return $this->response->setStatusCode(404, 'No se pudo generar el documento PDF.');
        }

        return $this->respondWithPdf($document);
    }

    public function pdf2($polizaId){
        $document = $this->buildPdf2Document((int) $polizaId);
        if ($document === null) {
            return $this->response->setStatusCode(404, 'No se pudo generar el documento PDF.');
        }

        return $this->respondWithPdf($document);
    }

    private function formatSpanishMonth(int $month): string
    {
        $months = [
            1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
            5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
            9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre',
        ];
        return $months[$month] ?? '';
    }

    private function pdfIso(string $text): string
    {
        $converted = @iconv('UTF-8', 'ISO-8859-1//TRANSLIT', $text);
        return $converted === false ? $text : $converted;
    }

    private function buildPdf4Document(int $polizaId, ?string $outputPath = null): ?array
    {
        $imgFileSign = WRITEPATH . 'uploads/' . uniqid('cert_firma_', true) . '.png';
        $imgFileVerify = WRITEPATH . 'uploads/' . uniqid('cert_verify_', true) . '.png';

        $branding = branding_config();
        $polizaModel = new \App\Models\PolizaModel();
        $poliza = $polizaModel->find($polizaId);
        if (! isset($poliza['poliza'])) {
            return null;
        }

        $verifyUrl = app_url('verify/' . md5((string) $polizaId));
        $poliza7 = str_pad((string) $poliza['poliza'], 7, '0', STR_PAD_LEFT);
        $aplicacion7 = str_pad((string) $poliza['aplicacion'], 7, '0', STR_PAD_LEFT);
        $signQrPayload = $branding['legalName'] . ' | POLIZA: ' . $poliza7
            . ' | APLICACION: ' . $aplicacion7
            . ' | ' . $verifyUrl;

        $dataUriSign = $this->renderQrCode($signQrPayload);
        $dataUriVerify = $this->renderQrCode($verifyUrl);
        $encodedSign = explode(',', $dataUriSign)[1] ?? null;
        $encodedVerify = explode(',', $dataUriVerify)[1] ?? null;
        if ($encodedSign === null || $encodedVerify === null) {
            return null;
        }

        $decodedSign = base64_decode($encodedSign);
        $decodedVerify = base64_decode($encodedVerify);
        if ($decodedSign === false || $decodedVerify === false) {
            return null;
        }

        if (file_put_contents($imgFileSign, $decodedSign) === false || file_put_contents($imgFileVerify, $decodedVerify) === false) {
            @unlink($imgFileSign);
            @unlink($imgFileVerify);
            return null;
        }

        try {
            $prima = ((float) $poliza['porcentaje']) * ((float) $poliza['asegurado']) / 100.0;
            $cscvs = ((float) $poliza['cscvs']) * $prima;
            $ssc = ((float) $poliza['ssc']) * $prima;
            $dde = (float) $poliza['dde'];
            $subtotal = $prima + $dde + $ssc + $cscvs;
            $iva = ((float) $poliza['iva']) * $subtotal;
            $total = $subtotal + $iva;

            $poliza6 = str_pad((string) $poliza['poliza'], 6, '0', STR_PAD_LEFT);
            $aplicacion6 = str_pad((string) $poliza['aplicacion'], 6, '0', STR_PAD_LEFT);
            $yearNow = date('Y');
            $fechaHoy = 'Guayaquil, ' . date('d') . ' de ' . $this->formatSpanishMonth((int) date('n')) . ' de ' . $yearNow;

            $emisionTs = strtotime((string) ($poliza['anunciado'] ?? ''));
            if ($emisionTs !== false) {
                $fechaEmisionStr = date('d', $emisionTs) . '/' . $this->formatSpanishMonth((int) date('n', $emisionTs)) . '/' . date('Y', $emisionTs);
            } else {
                $fechaEmisionStr = (string) ($poliza['anunciado'] ?? '');
            }
            $lugarStr = trim((string) ($poliza['lugar'] ?? ''));
            $emisionValor = $lugarStr !== '' ? ($lugarStr . ', ' . $fechaEmisionStr) : $fechaEmisionStr;

            $pdf = new Fpdi('P', 'mm', 'A4');
            $pdf->SetAutoPageBreak(false);
            $pdf->SetMargins(22, 18, 22);
            $pdf->AddPage();

            // Header logo
            $logoPath = branding_public_path($branding['logoPath']);
            if (is_file($logoPath)) {
                $imgInfo = @getimagesize($logoPath);
                if (is_array($imgInfo) && $imgInfo[0] > 0 && $imgInfo[1] > 0) {
                    $maxW = 58;
                    $maxH = 26;
                    $ratio = min($maxW / $imgInfo[0], $maxH / $imgInfo[1]);
                    $pdf->Image($logoPath, 22, 14, $imgInfo[0] * $ratio, $imgInfo[1] * $ratio);
                }
            }

            // Verification QR top-right
            $pdf->Image($imgFileVerify, 166, 14, 22, 22);
            $pdf->SetFont('Helvetica', '', 6.5);
            $pdf->SetTextColor(90, 90, 90);
            $pdf->SetXY(162, 36.5);
            $pdf->Cell(30, 3.5, $this->pdfIso('Verificar póliza'), 0, 0, 'C');

            // Subtle header accent line
            $pdf->SetDrawColor(23, 52, 92);
            $pdf->SetLineWidth(0.5);
            $pdf->Line(22, 43, 188, 43);

            // Date & reference code
            $pdf->SetTextColor(15, 23, 42);
            $pdf->SetFont('Helvetica', '', 10.5);
            $pdf->SetXY(22, 50);
            $pdf->Cell(166, 6, $this->pdfIso($fechaHoy), 0, 1, 'L');

            $pdf->SetFont('Helvetica', 'B', 10.5);
            $pdf->SetXY(22, 57);
            $pdf->Cell(166, 6, $this->pdfIso('GSW-' . $poliza6 . '-' . $aplicacion6 . '-' . $yearNow), 0, 1, 'L');

            // Addressee
            $pdf->SetFont('Helvetica', '', 10.5);
            $pdf->SetXY(22, 68);
            $pdf->Cell(166, 5.5, $this->pdfIso('Señores'), 0, 1, 'L');
            $pdf->SetFont('Helvetica', 'B', 10.5);
            $pdf->SetXY(22, 73.5);
            $pdf->Cell(166, 5.5, $this->pdfIso('SERVICIO NACIONAL DE ADUANA DEL ECUADOR'), 0, 1, 'L');
            $pdf->SetFont('Helvetica', '', 10.5);
            $pdf->SetXY(22, 79);
            $pdf->Cell(166, 5.5, $this->pdfIso('Ciudad'), 0, 1, 'L');

            // Subject
            $pdf->SetFont('Helvetica', 'B', 10.5);
            $pdf->SetXY(22, 91);
            $pdf->Cell(166, 6, $this->pdfIso('Ref.- CERTIFICACION DE EMISION DE POLIZAS'), 0, 1, 'L');

            // Intro paragraph
            $pdf->SetFont('Helvetica', '', 10.5);
            $pdf->SetXY(22, 102);
            $pdf->Cell(166, 6, $this->pdfIso('De mi consideración'), 0, 1, 'L');

            $pdf->SetXY(22, 111);
            $pdf->MultiCell(166, 5.8, $this->pdfIso('Por medio de la presente comunicación confirmo la originalidad y validez de la siguiente póliza de Transporte que fue emitida con las siguientes características:'), 0, 'J');

            // Details table matching yellow highlights & comments in FORMATO DOCUMENTO A GENERARSE.docx
            $rows = [
                ['Asegurado:', (string) ($poliza['a_favor'] ?? '')],
                ['Ramo:', 'TRANSPORTE'],
                ['Número:', $poliza7],
                ['Aplicación:', $aplicacion7],
                ['Suma Asegurada CFR:', 'USD $ ' . number_format((float) $poliza['asegurado'], 2)],
                ['Emisión:', $emisionValor],
                ['Objeto:', 'Que dice contener: Mercaderías en general según Factura ' . (string) ($poliza['contenido'] ?? '')],
                ['Embarcador:', (string) ($poliza['embarcado_por'] ?? '')],
                ['Prima Neta:', 'USD $ ' . number_format($prima, 2)],
                ['Impuestos y Contribuciones:', 'USD $ ' . number_format($total, 2)],
            ];

            $y = 128;
            $labelW = 55;
            $valW = 111;
            foreach ($rows as $row) {
                $pdf->SetXY(22, $y);
                $pdf->SetFont('Helvetica', 'B', 10);
                $pdf->Cell($labelW, 6.5, $this->pdfIso($row[0]), 0, 0, 'L');
                $pdf->SetFont('Helvetica', '', 10);
                $pdf->SetXY(22 + $labelW, $y);
                $pdf->MultiCell($valW, 6.5, $this->pdfIso($row[1]), 0, 'L');
                $y = max($y + 7.2, $pdf->GetY() + 1.2);
            }

            // Closing
            $y = max($y + 6, 206);
            $pdf->SetFont('Helvetica', '', 10.5);
            $pdf->SetXY(22, $y);
            $pdf->Cell(166, 6, $this->pdfIso('Sin más por el momento, suscribo Atentamente,'), 0, 1, 'L');

            // Electronic signature block (company name instead of individual name)
            $sigY = $y + 12;
            $sigX = 22;
            $sigW = 92;
            $sigH = 26;
            $pdf->SetDrawColor(23, 52, 92);
            $pdf->SetFillColor(248, 250, 252);
            $pdf->Rect($sigX, $sigY, $sigW, $sigH, 'DF');
            $pdf->Image($imgFileSign, $sigX + 3, $sigY + 3, 20, 20);

            $pdf->SetTextColor(23, 52, 92);
            $pdf->SetFont('Helvetica', 'B', 7.2);
            $pdf->SetXY($sigX + 26, $sigY + 4.5);
            $pdf->Cell($sigW - 28, 4, $this->pdfIso('FIRMADO ELECTRÓNICAMENTE POR:'), 0, 1, 'L');
            $pdf->SetFont('Helvetica', 'B', 9.2);
            $pdf->SetXY($sigX + 26, $sigY + 9);
            $pdf->MultiCell($sigW - 28, 4.5, $this->pdfIso($branding['legalName']), 0, 'L');
            $pdf->SetTextColor(71, 85, 105);
            $pdf->SetFont('Helvetica', '', 7.2);
            $pdf->SetXY($sigX + 26, $sigY + 18.5);
            $pdf->Cell($sigW - 28, 4, $this->pdfIso('Fecha: ' . date('d/m/Y H:i:s')), 0, 1, 'L');

            $pdf->SetTextColor(15, 23, 42);
            $pdf->SetFont('Helvetica', 'B', 10);
            $pdf->SetXY(22, $sigY + $sigH + 4);
            $pdf->Cell(166, 5.5, $this->pdfIso('FIRMA ELECTRÓNICA'), 0, 1, 'L');
            $pdf->SetXY(22, $sigY + $sigH + 9.5);
            $pdf->Cell(166, 5.5, $this->pdfIso($branding['legalName']), 0, 1, 'L');

            // Footer
            $pdf->SetDrawColor(23, 52, 92);
            $pdf->SetLineWidth(0.3);
            $pdf->Line(22, 274, 188, 274);
            $pdf->SetTextColor(71, 85, 105);
            $pdf->SetFont('Helvetica', '', 8);
            $pdf->SetXY(22, 276);
            $pdf->Cell(166, 4.5, $this->pdfIso('Dirección: Av. Joaquín Orrantia 736 y Av. Leopoldo Benítez, Edif. Trade Building, Torre B, Of. 736'), 0, 1, 'C');
            $pdf->SetXY(22, 280.5);
            $pdf->Cell(166, 4.5, $this->pdfIso($branding['contactLine'] . ' · E-mail: ' . $branding['supportEmail']), 0, 1, 'C');

            return $this->finalizePdfDocument($pdf, 'certificacion-poliza-' . $poliza['poliza'] . '.pdf', $outputPath);
        } finally {
            @unlink($imgFileSign);
            @unlink($imgFileVerify);
        }
    }

    public function pdf3($polizaId){
        $document = $this->buildPdf3Document((int) $polizaId);
        if ($document === null) {
            return $this->response->setStatusCode(404, 'No se pudo generar el documento PDF.');
        }

        return $this->respondWithPdf($document);
    }
    public function pdf4($polizaId){
        $document = $this->buildPdf4Document((int) $polizaId);
        if ($document === null) {
            return $this->response->setStatusCode(404, 'No se pudo generar la certificación PDF.');
        }

        return $this->respondWithPdf($document);
    }
    public function polizas($pagination = 1){
        $polizaModel =  new \App\Models\PolizaModel();
        $polizas = $polizaModel->findAll();
 
    
         $this->response->setJSON(true);
        echo json_encode($polizas);
    }

    public function verify($code){
        $code = strtolower(trim((string) $code));
        if ($code === '' || ! preg_match('/^[a-f0-9]{32}$/i', $code)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $p = null;
        $polizaModel = new \App\Models\PolizaModel();
        foreach ($polizaModel->findAll() as $candidate) {
            if (hash_equals($code, md5((string) $candidate['aplicacion']))) {
                $p = $candidate;
                break;
            }
        }
        if ($p === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $prima = $p["porcentaje"] * $p["asegurado"] / 100.0;
        return view("validacion", ["poliza" => $p, "prima" => $prima]);
    }
}
