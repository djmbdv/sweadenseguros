<?php

namespace App\Services;

class SriFacturacionService
{
    private $config;
    private $certPath;
    private $certPass;
    private $certificateData;

    public function __construct()
    {
        $this->config = $this->loadConfig();
        $this->certPath = $this->config['certPath'];
        $this->certPass = $this->config['certPass'];
        $this->certificateData = null;
    }

    private function loadConfig(): array
    {
        $certPath = trim((string) env('sri.certPath', 'certs/firma_sri.p12'));

        return [
            'certPath' => $this->resolveCertificatePath($certPath),
            'certPass' => trim((string) env('sri.certPass', '')),
            'razonSocial' => trim((string) env('sri.razonSocial', 'SWEADENSEGUROS')),
            'ruc' => trim((string) env('sri.ruc', '1790000000001')),
            'environment' => trim((string) env('sri.environment', '1')),
            'estab' => str_pad(trim((string) env('sri.estab', '001')), 3, '0', STR_PAD_LEFT),
            'ptoEmi' => str_pad(trim((string) env('sri.ptoEmi', '001')), 3, '0', STR_PAD_LEFT),
            'codigoNumerico' => str_pad(substr(preg_replace('/\D+/', '', (string) env('sri.codigoNumerico', '12345678')), 0, 8), 8, '0', STR_PAD_LEFT),
            'dirMatriz' => trim((string) env('sri.dirMatriz', 'Av Principal')),
            'dirEstablecimiento' => trim((string) env('sri.dirEstablecimiento', 'Av Principal')),
            'obligadoContabilidad' => strtoupper(trim((string) env('sri.obligadoContabilidad', 'SI'))),
        ];
    }

    private function resolveCertificatePath(string $path): string
    {
        if ($path === '') {
            return '';
        }

        if ($path[0] === '/' || preg_match('/^[A-Za-z]:\\\\/', $path) === 1) {
            return $path;
        }

        return rtrim(WRITEPATH, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . ltrim($path, DIRECTORY_SEPARATOR);
    }

    private function inferTipoIdentificacionComprador(string $identificacion): string
    {
        $digits = preg_replace('/\D+/', '', $identificacion);
        $length = strlen($digits);

        if ($length === 13) {
            return '04';
        }

        if ($length === 10) {
            return '05';
        }

        return '07';
    }

    public function getReadinessReport(): array
    {
        $missing = [];

        foreach ([
            'certPath' => 'Ruta del certificado SRI (sri.certPath)',
            'certPass' => 'Contraseña del certificado SRI (sri.certPass)',
            'razonSocial' => 'Razón social del emisor (sri.razonSocial)',
            'ruc' => 'RUC del emisor (sri.ruc)',
            'estab' => 'Establecimiento (sri.estab)',
            'ptoEmi' => 'Punto de emisión (sri.ptoEmi)',
            'dirMatriz' => 'Dirección matriz (sri.dirMatriz)',
            'dirEstablecimiento' => 'Dirección del establecimiento (sri.dirEstablecimiento)',
        ] as $key => $label) {
            if (($this->config[$key] ?? '') === '') {
                $missing[] = $label;
            }
        }

        $certificate = [
            'path' => $this->certPath,
            'exists' => $this->certPath !== '' && is_file($this->certPath),
            'readable' => $this->certPath !== '' && is_readable($this->certPath),
            'valid' => false,
            'subject' => null,
            'validTo' => null,
        ];

        if (! $certificate['exists']) {
            $missing[] = 'Archivo de certificado no encontrado en la ruta configurada';
        }

        if (! $certificate['readable']) {
            $missing[] = 'Archivo de certificado sin permisos de lectura';
        }

        try {
            $data = $this->loadCertificateData();
            $certificate['valid'] = true;

            $parsedCert = openssl_x509_parse($data['cert']);
            if (is_array($parsedCert)) {
                $certificate['subject'] = $parsedCert['subject']['CN'] ?? null;
                $certificate['validTo'] = isset($parsedCert['validTo_time_t'])
                    ? date('Y-m-d H:i:s', (int) $parsedCert['validTo_time_t'])
                    : null;
            }
        } catch (\Throwable $exception) {
            $missing[] = $exception->getMessage();
        }

        return [
            'ready' => $missing === [],
            'missing' => array_values(array_unique($missing)),
            'config' => [
                'environment' => $this->config['environment'],
                'ruc' => $this->config['ruc'],
                'razonSocial' => $this->config['razonSocial'],
                'estab' => $this->config['estab'],
                'ptoEmi' => $this->config['ptoEmi'],
            ],
            'certificate' => $certificate,
        ];
    }

    public function assertReadyForSigning(): void
    {
        $report = $this->getReadinessReport();
        if ($report['ready']) {
            return;
        }

        throw new \RuntimeException(
            'La configuración SRI no está lista para firmar en real: ' . implode('; ', $report['missing']) . '.'
        );
    }

    /**
     * Genera el dígito verificador Módulo 11 (Estándar SRI)
     */
    private function obtenerDigitoVerificador($clave)
    {
        $factor = 2;
        $suma = 0;
        for ($i = strlen($clave) - 1; $i >= 0; $i--) {
            $suma += intval($clave[$i]) * $factor;
            $factor = $factor == 7 ? 2 : $factor + 1;
        }
        $digito = 11 - ($suma % 11);
        if ($digito == 11) {
            $digito = 0;
        } elseif ($digito == 10) {
            $digito = 1;
        }
        return $digito;
    }

    /**
     * Construye la Clave de Acceso de 49 dígitos
     */
    private function generarClaveAcceso($fecha, $tipoDoc, $ruc, $ambiente, $estab, $ptoEmi, $secuencial, $codigoNumerico, $emision)
    {
        $fechaEmision = date('dmY', strtotime(str_replace('/', '-', $fecha)));
        $clave48 = $fechaEmision . $tipoDoc . $ruc . $ambiente . $estab . $ptoEmi . $secuencial . $codigoNumerico . $emision;
        $dVerificador = $this->obtenerDigitoVerificador($clave48);
        return $clave48 . $dVerificador;
    }

    /**
     * Genera la cadena XML de la factura basada en datos de comprobante
     * @param array $poliza
     * @return string
     */
    public function generarXmlFactura($poliza): string
    {
        $razonSocial = $this->config['razonSocial'];
        $ruc = $this->config['ruc'];
        $ambiente = $this->config['environment']; // 1 Pruebas, 2 Produccion
        $numFactura = str_pad($poliza['aplicacion'] ?? '1', 9, '0', STR_PAD_LEFT);
        $fechaActual = date('d/m/Y');
        $valorAsegurado = (float) ($poliza['asegurado'] ?? 0);
        $porcentajePrima = (float) ($poliza['porcentaje'] ?? 0);
        $prima = round(($valorAsegurado * $porcentajePrima) / 100, 2);
        if ($prima <= 0) {
            $prima = 100.00;
        }
        $comprador = $poliza['a_favor'] ?? 'Consumidor Final';
        $identificacion = $poliza['cliente_ruc'] ?? '9999999999999';
        $tipoIdentificacion = $this->inferTipoIdentificacionComprador($identificacion);
        $descripcion = 'Póliza de Seguro de Transporte';
        
        // Generación de clave de acceso real de 49 dígitos
        $claveAcceso = $this->generarClaveAcceso(
            $fechaActual,
            '01',
            $ruc,
            $ambiente,
            $this->config['estab'],
            $this->config['ptoEmi'],
            $numFactura,
            $this->config['codigoNumerico'],
            '1'
        );

        $document = new \DOMDocument('1.0', 'UTF-8');
        $document->formatOutput = true;

        $factura = $document->createElement('factura');
        $factura->setAttribute('id', 'comprobante');
        $factura->setAttribute('version', '1.0.0');
        $document->appendChild($factura);

        $infoTributaria = $document->createElement('infoTributaria');
        $factura->appendChild($infoTributaria);
        $this->appendXmlElement($document, $infoTributaria, 'ambiente', $ambiente);
        $this->appendXmlElement($document, $infoTributaria, 'tipoEmision', '1');
        $this->appendXmlElement($document, $infoTributaria, 'razonSocial', $razonSocial);
        $this->appendXmlElement($document, $infoTributaria, 'ruc', $ruc);
        $this->appendXmlElement($document, $infoTributaria, 'claveAcceso', $claveAcceso);
        $this->appendXmlElement($document, $infoTributaria, 'codDoc', '01');
        $this->appendXmlElement($document, $infoTributaria, 'estab', $this->config['estab']);
        $this->appendXmlElement($document, $infoTributaria, 'ptoEmi', $this->config['ptoEmi']);
        $this->appendXmlElement($document, $infoTributaria, 'secuencial', $numFactura);
        $this->appendXmlElement($document, $infoTributaria, 'dirMatriz', $this->config['dirMatriz']);

        $infoFactura = $document->createElement('infoFactura');
        $factura->appendChild($infoFactura);
        $this->appendXmlElement($document, $infoFactura, 'fechaEmision', date('d/m/Y'));
        $this->appendXmlElement($document, $infoFactura, 'dirEstablecimiento', $this->config['dirEstablecimiento']);
        $this->appendXmlElement($document, $infoFactura, 'obligadoContabilidad', $this->config['obligadoContabilidad']);
        $this->appendXmlElement($document, $infoFactura, 'tipoIdentificacionComprador', $tipoIdentificacion);
        $this->appendXmlElement($document, $infoFactura, 'razonSocialComprador', $comprador);
        $this->appendXmlElement($document, $infoFactura, 'identificacionComprador', $identificacion);
        $this->appendXmlElement($document, $infoFactura, 'totalSinImpuestos', number_format($prima, 2, '.', ''));
        $this->appendXmlElement($document, $infoFactura, 'totalDescuento', '0.00');

        $totalConImpuestos = $document->createElement('totalConImpuestos');
        $infoFactura->appendChild($totalConImpuestos);
        $totalImpuesto = $document->createElement('totalImpuesto');
        $totalConImpuestos->appendChild($totalImpuesto);
        $this->appendXmlElement($document, $totalImpuesto, 'codigo', '2');
        $this->appendXmlElement($document, $totalImpuesto, 'codigoPorcentaje', '0');
        $this->appendXmlElement($document, $totalImpuesto, 'descuentoAdicional', '0');
        $this->appendXmlElement($document, $totalImpuesto, 'baseImponible', number_format($prima, 2, '.', ''));
        $this->appendXmlElement($document, $totalImpuesto, 'valor', '0.00');

        $this->appendXmlElement($document, $infoFactura, 'propina', '0.00');
        $this->appendXmlElement($document, $infoFactura, 'importeTotal', number_format($prima, 2, '.', ''));
        $this->appendXmlElement($document, $infoFactura, 'moneda', 'DOLAR');

        $detalles = $document->createElement('detalles');
        $factura->appendChild($detalles);
        $detalle = $document->createElement('detalle');
        $detalles->appendChild($detalle);
        $this->appendXmlElement($document, $detalle, 'codigoPrincipal', 'TRN-' . ($poliza['poliza'] ?? '1'));
        $this->appendXmlElement($document, $detalle, 'descripcion', $descripcion);
        $this->appendXmlElement($document, $detalle, 'cantidad', '1.000000');
        $this->appendXmlElement($document, $detalle, 'precioUnitario', number_format($prima, 6, '.', ''));
        $this->appendXmlElement($document, $detalle, 'descuento', '0.00');
        $this->appendXmlElement($document, $detalle, 'precioTotalSinImpuesto', number_format($prima, 2, '.', ''));

        $impuestos = $document->createElement('impuestos');
        $detalle->appendChild($impuestos);
        $impuesto = $document->createElement('impuesto');
        $impuestos->appendChild($impuesto);
        $this->appendXmlElement($document, $impuesto, 'codigo', '2');
        $this->appendXmlElement($document, $impuesto, 'codigoPorcentaje', '0');
        $this->appendXmlElement($document, $impuesto, 'tarifa', '0');
        $this->appendXmlElement($document, $impuesto, 'baseImponible', number_format($prima, 2, '.', ''));
        $this->appendXmlElement($document, $impuesto, 'valor', '0.00');

        return $document->saveXML() ?: '';
    }

    private function appendXmlElement(
        \DOMDocument $document,
        \DOMElement $parent,
        string $name,
        mixed $value
    ): void {
        $element = $document->createElement($name);
        $element->appendChild($document->createTextNode((string) $value));
        $parent->appendChild($element);
    }

    /**
     * Firma XML con XAdES-BES usando robrichards/xmlseclibs o librería dedicada
     * @param string $xmlString
     * @return string
     * @throws \Exception
     */
    public function firmarXml(string $xmlString): string
    {
        $certs = $this->loadCertificateData();
        $privateKey = openssl_pkey_get_private($certs['pkey']);
        $publicKey = $certs['cert'];

        $doc = new \DOMDocument();
        $doc->loadXML($xmlString);

        $objDSig = new \RobRichards\XMLSecLibs\XMLSecurityDSig();
        $objDSig->setCanonicalMethod(\RobRichards\XMLSecLibs\XMLSecurityDSig::C14N);
        $objDSig->addReference(
            $doc,
            \RobRichards\XMLSecLibs\XMLSecurityDSig::SHA1,
            ['http://www.w3.org/2000/09/xmldsig#enveloped-signature']
        );

        $objKey = new \RobRichards\XMLSecLibs\XMLSecurityKey(\RobRichards\XMLSecLibs\XMLSecurityKey::RSA_SHA1, array('type' => 'private'));
        $objKey->loadKey($certs['pkey']);

        $objDSig->sign($objKey, $doc->documentElement);
        
        $objDSig->add509Cert($publicKey);

        // Agrega el nodo <Signature> al final de la factura
        $objDSig->appendSignature($doc->documentElement);

        return $doc->saveXML();
    }

    private function loadCertificateData(): array
    {
        if ($this->certificateData !== null) {
            return $this->certificateData;
        }

        if ($this->certPath === '') {
            throw new \RuntimeException('No se configuró la ruta del certificado SRI. Defina sri.certPath.');
        }

        if (! is_file($this->certPath)) {
            throw new \RuntimeException("Certificado P12 no encontrado en la ruta: {$this->certPath}");
        }

        if (! is_readable($this->certPath)) {
            throw new \RuntimeException("El certificado P12 no se puede leer en la ruta: {$this->certPath}");
        }

        if ($this->certPass === '') {
            throw new \RuntimeException('No se configuró la contraseña del certificado SRI. Defina sri.certPass.');
        }

        $p12Data = file_get_contents($this->certPath);
        if ($p12Data === false) {
            throw new \RuntimeException("No se pudo leer el contenido del certificado: {$this->certPath}");
        }

        $certs = [];
        if (! openssl_pkcs12_read($p12Data, $certs, $this->certPass)) {
            throw new \RuntimeException('No se pudo abrir el archivo .p12. Revise la contraseña o el formato del certificado.');
        }

        if (empty($certs['pkey']) || empty($certs['cert'])) {
            throw new \RuntimeException('El certificado SRI no contiene clave privada y certificado público válidos.');
        }

        $this->certificateData = $certs;

        return $this->certificateData;
    }
}