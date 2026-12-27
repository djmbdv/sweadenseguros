<?php

namespace App\Services;

class SriFacturacionService
{
    private array $config;
    private string $certPath;
    private string $certPass;
    private ?array $certificateData;

    private const ENDPOINTS = [
        '1' => [
            'recepcion' => 'https://celcer.sri.gob.ec/comprobantes-electronicos-ws/RecepcionComprobantesOffline',
            'autorizacion' => 'https://celcer.sri.gob.ec/comprobantes-electronicos-ws/AutorizacionComprobantesOffline',
        ],
        '2' => [
            'recepcion' => 'https://cel.sri.gob.ec/comprobantes-electronicos-ws/RecepcionComprobantesOffline',
            'autorizacion' => 'https://cel.sri.gob.ec/comprobantes-electronicos-ws/AutorizacionComprobantesOffline',
        ],
    ];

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
            'razonSocial' => trim((string) env('sri.razonSocial', 'SWEADEN ASSICURAZIONE S.A.S.')),
            'ruc' => trim((string) env('sri.ruc', '0993410503001')),
            'environment' => trim((string) env('sri.environment', '1')),
            'estab' => str_pad(trim((string) env('sri.estab', '001')), 3, '0', STR_PAD_LEFT),
            'ptoEmi' => str_pad(trim((string) env('sri.ptoEmi', '001')), 3, '0', STR_PAD_LEFT),
            'codigoNumerico' => str_pad(substr(preg_replace('/\D+/', '', (string) env('sri.codigoNumerico', '12345678')), 0, 8), 8, '0', STR_PAD_LEFT),
            'dirMatriz' => trim((string) env('sri.dirMatriz', 'Av. Joaquin Orrantia 736 y Av. Leopoldo Benitez')),
            'dirEstablecimiento' => trim((string) env('sri.dirEstablecimiento', 'Av. Joaquin Orrantia 736 y Av. Leopoldo Benitez')),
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
        $length = strlen((string) $digits);

        if ($length === 13) {
            return $digits === '9999999999999' ? '07' : '04';
        }

        if ($length === 10) {
            return '05';
        }

        return '06';
    }

    private function resolveIvaConfig(array $poliza): array
    {
        $rawIva = isset($poliza['iva']) && is_numeric($poliza['iva']) ? (float) $poliza['iva'] : 0.15;
        if ($rawIva > 1) {
            $rawIva = $rawIva / 100.0;
        }
        $rawIva = max(0.0, round($rawIva, 4));
        $tarifaInt = (int) round($rawIva * 100);

        $map = [
            0 => '0',
            5 => '5',
            12 => '2',
            13 => '10',
            14 => '3',
            15 => '4',
        ];

        $codigoPorcentaje = $map[$tarifaInt] ?? '4';

        return [
            'rate' => $rawIva,
            'tarifa' => number_format($tarifaInt, 2, '.', ''),
            'codigoPorcentaje' => $codigoPorcentaje,
        ];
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
    private function obtenerDigitoVerificador(string $clave): int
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
    private function generarClaveAcceso(
        string $fecha,
        string $tipoDoc,
        string $ruc,
        string $ambiente,
        string $estab,
        string $ptoEmi,
        string $secuencial,
        string $codigoNumerico,
        string $emision
    ): string {
        $fechaEmision = date('dmY', strtotime(str_replace('/', '-', $fecha)));
        $clave48 = $fechaEmision . $tipoDoc . $ruc . $ambiente . $estab . $ptoEmi . $secuencial . $codigoNumerico . $emision;
        $dVerificador = $this->obtenerDigitoVerificador($clave48);
        return $clave48 . $dVerificador;
    }

    /**
     * Genera la cadena XML de la factura basada en la póliza (esquema SRI v1.1.0 con IVA real y pagos)
     */
    public function generarXmlFactura(array $poliza): string
    {
        $razonSocial = $this->config['razonSocial'];
        $ruc = $this->config['ruc'];
        $ambiente = $this->config['environment']; // 1 Pruebas, 2 Produccion
        $numFactura = str_pad((string) ($poliza['aplicacion'] ?? '1'), 9, '0', STR_PAD_LEFT);

        $tz = new \DateTimeZone('America/Guayaquil');
        $now = new \DateTimeImmutable('now', $tz);
        $fechaActual = $now->format('d/m/Y');

        $valorAsegurado = (float) ($poliza['asegurado'] ?? 0);
        $porcentajePrima = (float) ($poliza['porcentaje'] ?? 0);
        $prima = round(($valorAsegurado * $porcentajePrima) / 100, 2);
        if ($prima <= 0) {
            $prima = 100.00;
        }

        $cscvsRate = isset($poliza['cscvs']) && is_numeric($poliza['cscvs']) ? (float) $poliza['cscvs'] : 0.0;
        $sscRate = isset($poliza['ssc']) && is_numeric($poliza['ssc']) ? (float) $poliza['ssc'] : 0.0;
        $dde = isset($poliza['dde']) && is_numeric($poliza['dde']) ? round((float) $poliza['dde'], 2) : 0.0;

        $cscvs = round($prima * $cscvsRate, 2);
        $ssc = round($prima * $sscRate, 2);
        $subtotal = round($prima + $cscvs + $ssc + $dde, 2);

        $ivaCfg = $this->resolveIvaConfig($poliza);
        $ivaValor = round($subtotal * $ivaCfg['rate'], 2);
        $importeTotal = round($subtotal + $ivaValor, 2);

        $comprador = trim((string) ($poliza['a_favor'] ?? 'Consumidor Final'));
        if ($comprador === '') {
            $comprador = 'Consumidor Final';
        }
        $identificacion = preg_replace('/\s+/', '', (string) ($poliza['cliente_ruc'] ?? '9999999999999')) ?: '9999999999999';
        $tipoIdentificacion = $this->inferTipoIdentificacionComprador($identificacion);
        $descripcion = 'Poliza de Seguro de Transporte';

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
        $document->formatOutput = false;

        $factura = $document->createElement('factura');
        $factura->setAttribute('id', 'comprobante');
        $factura->setAttribute('version', '1.1.0');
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
        $this->appendXmlElement($document, $infoFactura, 'fechaEmision', $fechaActual);
        $this->appendXmlElement($document, $infoFactura, 'dirEstablecimiento', $this->config['dirEstablecimiento']);
        $this->appendXmlElement($document, $infoFactura, 'obligadoContabilidad', $this->config['obligadoContabilidad']);
        $this->appendXmlElement($document, $infoFactura, 'tipoIdentificacionComprador', $tipoIdentificacion);
        $this->appendXmlElement($document, $infoFactura, 'razonSocialComprador', $comprador);
        $this->appendXmlElement($document, $infoFactura, 'identificacionComprador', $identificacion);
        $this->appendXmlElement($document, $infoFactura, 'totalSinImpuestos', number_format($subtotal, 2, '.', ''));
        $this->appendXmlElement($document, $infoFactura, 'totalDescuento', '0.00');

        $totalConImpuestos = $document->createElement('totalConImpuestos');
        $infoFactura->appendChild($totalConImpuestos);
        $totalImpuesto = $document->createElement('totalImpuesto');
        $totalConImpuestos->appendChild($totalImpuesto);
        $this->appendXmlElement($document, $totalImpuesto, 'codigo', '2');
        $this->appendXmlElement($document, $totalImpuesto, 'codigoPorcentaje', $ivaCfg['codigoPorcentaje']);
        $this->appendXmlElement($document, $totalImpuesto, 'baseImponible', number_format($subtotal, 2, '.', ''));
        $this->appendXmlElement($document, $totalImpuesto, 'valor', number_format($ivaValor, 2, '.', ''));

        $this->appendXmlElement($document, $infoFactura, 'propina', '0.00');
        $this->appendXmlElement($document, $infoFactura, 'importeTotal', number_format($importeTotal, 2, '.', ''));
        $this->appendXmlElement($document, $infoFactura, 'moneda', 'DOLAR');

        // Forma de pago (20 = Otros con utilización del sistema financiero)
        $pagos = $document->createElement('pagos');
        $infoFactura->appendChild($pagos);
        $pago = $document->createElement('pago');
        $pagos->appendChild($pago);
        $this->appendXmlElement($document, $pago, 'formaPago', '20');
        $this->appendXmlElement($document, $pago, 'total', number_format($importeTotal, 2, '.', ''));

        $detalles = $document->createElement('detalles');
        $factura->appendChild($detalles);
        $detalle = $document->createElement('detalle');
        $detalles->appendChild($detalle);
        $this->appendXmlElement($document, $detalle, 'codigoPrincipal', 'TRN-' . ($poliza['poliza'] ?? '1'));
        $this->appendXmlElement($document, $detalle, 'descripcion', $descripcion);
        $this->appendXmlElement($document, $detalle, 'cantidad', '1.000000');
        $this->appendXmlElement($document, $detalle, 'precioUnitario', number_format($subtotal, 6, '.', ''));
        $this->appendXmlElement($document, $detalle, 'descuento', '0.00');
        $this->appendXmlElement($document, $detalle, 'precioTotalSinImpuesto', number_format($subtotal, 2, '.', ''));

        $impuestos = $document->createElement('impuestos');
        $detalle->appendChild($impuestos);
        $impuesto = $document->createElement('impuesto');
        $impuestos->appendChild($impuesto);
        $this->appendXmlElement($document, $impuesto, 'codigo', '2');
        $this->appendXmlElement($document, $impuesto, 'codigoPorcentaje', $ivaCfg['codigoPorcentaje']);
        $this->appendXmlElement($document, $impuesto, 'tarifa', $ivaCfg['tarifa']);
        $this->appendXmlElement($document, $impuesto, 'baseImponible', number_format($subtotal, 2, '.', ''));
        $this->appendXmlElement($document, $impuesto, 'valor', number_format($ivaValor, 2, '.', ''));

        $clienteEmail = trim((string) ($poliza['cliente_email'] ?? ''));
        if ($clienteEmail !== '') {
            $infoAdicional = $document->createElement('infoAdicional');
            $factura->appendChild($infoAdicional);
            $campo = $document->createElement('campoAdicional');
            $campo->setAttribute('nombre', 'Email');
            $campo->appendChild($document->createTextNode($clienteEmail));
            $infoAdicional->appendChild($campo);
        }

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
     * Convierte un nombre DN de OpenSSL a RFC2253 (orden inverso) para XAdES-BES IssuerName.
     */
    private function formatIssuerNameRfc2253(array $issuer): string
    {
        $parts = [];
        foreach ($issuer as $k => $v) {
            if (is_array($v)) {
                foreach ($v as $sub) {
                    $parts[] = $k . '=' . $sub;
                }
            } else {
                $parts[] = $k . '=' . $v;
            }
        }
        return implode(',', array_reverse($parts));
    }

    /**
     * Convierte un número hexadecimal (serial de certificado) a decimal arbitrario.
     */
    private function hexToDecString(string $hex): string
    {
        $hex = ltrim(strtolower(preg_replace('/[^0-9a-f]/i', '', $hex)), '0');
        if ($hex === '') {
            return '0';
        }
        if (function_exists('gmp_init')) {
            return gmp_strval(gmp_init($hex, 16), 10);
        }
        if (function_exists('bcmul')) {
            $dec = '0';
            for ($i = 0, $len = strlen($hex); $i < $len; $i++) {
                $dec = bcadd(bcmul($dec, '16', 0), (string) hexdec($hex[$i]), 0);
            }
            return $dec;
        }
        return (string) hexdec($hex);
    }

    private function extractCertDer(string $pemCert): string
    {
        $cleaned = preg_replace('/-----BEGIN CERTIFICATE-----|-----END CERTIFICATE-----|\s+/', '', $pemCert);
        $der = base64_decode((string) $cleaned, true);
        if ($der === false) {
            throw new \RuntimeException('No se pudo decodificar el certificado X.509.');
        }
        return $der;
    }

    private function extractCertPemBase64(string $pemCert): string
    {
        $cleaned = preg_replace('/-----BEGIN CERTIFICATE-----|-----END CERTIFICATE-----|\s+/', '', $pemCert);
        return chunk_split((string) $cleaned, 76, "\n");
    }

    /**
     * Firma XML con estándar XAdES-BES exigido por el SRI de Ecuador (SHA-1 + RSA-SHA1 + C14N)
     */
    public function firmarXml(string $xmlString): string
    {
        $certs = $this->loadCertificateData();
        $pkeyPem = $certs['pkey'];
        $certPem = $certs['cert'];

        $pkeyResource = openssl_pkey_get_private($pkeyPem);
        if ($pkeyResource === false) {
            throw new \RuntimeException('No se pudo cargar la clave privada del certificado.');
        }

        $pkeyDetails = openssl_pkey_get_details($pkeyResource);
        if (! is_array($pkeyDetails) || empty($pkeyDetails['rsa']['n']) || empty($pkeyDetails['rsa']['e'])) {
            throw new \RuntimeException('El certificado debe ser de tipo RSA.');
        }

        $parsedCert = openssl_x509_parse($certPem);
        if (! is_array($parsedCert)) {
            throw new \RuntimeException('No se pudo analizar el certificado público X.509.');
        }

        $certDer = $this->extractCertDer($certPem);
        $certDigest = base64_encode(sha1($certDer, true));
        $certBase64 = trim($this->extractCertPemBase64($certPem));

        $issuerName = $this->formatIssuerNameRfc2253($parsedCert['issuer'] ?? []);
        $serialDecimal = isset($parsedCert['serialNumberHex'])
            ? $this->hexToDecString((string) $parsedCert['serialNumberHex'])
            : (string) ($parsedCert['serialNumber'] ?? '0');

        $modulus = trim(chunk_split(base64_encode($pkeyDetails['rsa']['n']), 76, "\n"));
        $exponent = base64_encode($pkeyDetails['rsa']['e']);

        $tz = new \DateTimeZone('America/Guayaquil');
        $signingTime = (new \DateTimeImmutable('now', $tz))->format('Y-m-d\TH:i:sP');

        // IDs únicos para XAdES-BES
        $rnd = fn (): int => random_int(100000, 999999);
        $signatureId = 'Signature' . $rnd();
        $signedInfoId = 'Signature-SignedInfo' . $rnd();
        $signedPropsId = 'SignedPropertiesID' . $rnd();
        $signedPropsRefId = 'SignedProperties-' . $signatureId;
        $certificateId = 'Certificate' . $rnd();
        $objectId = $signatureId . '-Object' . $rnd();
        $refComprobanteId = 'Reference-ID-' . $rnd();
        $sigValueId = 'SignatureValue' . $rnd();

        // 1. Canonicalizar comprobante original (sin firma) para Reference #comprobante
        $doc = new \DOMDocument('1.0', 'UTF-8');
        $doc->preserveWhiteSpace = false;
        $doc->formatOutput = false;
        if (! $doc->loadXML($xmlString)) {
            throw new \RuntimeException('XML de factura inválido antes de firmar.');
        }
        $comprobanteDigest = base64_encode(sha1($doc->documentElement->C14N(false, false), true));

        // 2. Construir y canonicalizar SignedProperties (etsi)
        $xmlnsDs = 'http://www.w3.org/2000/09/xmldsig#';
        $xmlnsEtsi = 'http://uri.etsi.org/01903/v1.3.2#';

        $signedPropertiesXml =
            '<etsi:SignedProperties xmlns:ds="' . $xmlnsDs . '" xmlns:etsi="' . $xmlnsEtsi . '" Id="' . $signedPropsRefId . '">'
            . '<etsi:SignedSignatureProperties>'
            . '<etsi:SigningTime>' . $signingTime . '</etsi:SigningTime>'
            . '<etsi:SigningCertificate>'
            . '<etsi:Cert>'
            . '<etsi:CertDigest>'
            . '<ds:DigestMethod Algorithm="http://www.w3.org/2000/09/xmldsig#sha1"/>'
            . '<ds:DigestValue>' . $certDigest . '</ds:DigestValue>'
            . '</etsi:CertDigest>'
            . '<etsi:IssuerSerial>'
            . '<ds:X509IssuerName>' . htmlspecialchars($issuerName, ENT_XML1, 'UTF-8') . '</ds:X509IssuerName>'
            . '<ds:X509SerialNumber>' . $serialDecimal . '</ds:X509SerialNumber>'
            . '</etsi:IssuerSerial>'
            . '</etsi:Cert>'
            . '</etsi:SigningCertificate>'
            . '</etsi:SignedSignatureProperties>'
            . '<etsi:SignedDataObjectProperties>'
            . '<etsi:DataObjectFormat ObjectReference="#' . $refComprobanteId . '">'
            . '<etsi:Description>contenido comprobante</etsi:Description>'
            . '<etsi:MimeType>text/xml</etsi:MimeType>'
            . '</etsi:DataObjectFormat>'
            . '</etsi:SignedDataObjectProperties>'
            . '</etsi:SignedProperties>';

        $spDoc = new \DOMDocument('1.0', 'UTF-8');
        $spDoc->loadXML($signedPropertiesXml);
        $signedPropsDigest = base64_encode(sha1($spDoc->documentElement->C14N(false, false), true));

        // 3. Construir y canonicalizar KeyInfo
        $keyInfoXml =
            '<ds:KeyInfo xmlns:ds="' . $xmlnsDs . '" xmlns:etsi="' . $xmlnsEtsi . '" Id="' . $certificateId . '">'
            . '<ds:X509Data>'
            . '<ds:X509Certificate>' . "\n" . $certBase64 . "\n" . '</ds:X509Certificate>'
            . '</ds:X509Data>'
            . '<ds:KeyValue>'
            . '<ds:RSAKeyValue>'
            . '<ds:Modulus>' . "\n" . $modulus . "\n" . '</ds:Modulus>'
            . '<ds:Exponent>' . $exponent . '</ds:Exponent>'
            . '</ds:RSAKeyValue>'
            . '</ds:KeyValue>'
            . '</ds:KeyInfo>';

        $kiDoc = new \DOMDocument('1.0', 'UTF-8');
        $kiDoc->loadXML($keyInfoXml);
        $keyInfoDigest = base64_encode(sha1($kiDoc->documentElement->C14N(false, false), true));

        // 4. Construir y canonicalizar SignedInfo con las 3 referencias requeridas por el SRI
        $signedInfoXml =
            '<ds:SignedInfo xmlns:ds="' . $xmlnsDs . '" xmlns:etsi="' . $xmlnsEtsi . '" Id="' . $signedInfoId . '">'
            . '<ds:CanonicalizationMethod Algorithm="http://www.w3.org/TR/2001/REC-xml-c14n-20010315"/>'
            . '<ds:SignatureMethod Algorithm="http://www.w3.org/2000/09/xmldsig#rsa-sha1"/>'
            . '<ds:Reference Id="' . $signedPropsId . '" Type="http://uri.etsi.org/01903#SignedProperties" URI="#' . $signedPropsRefId . '">'
            . '<ds:DigestMethod Algorithm="http://www.w3.org/2000/09/xmldsig#sha1"/>'
            . '<ds:DigestValue>' . $signedPropsDigest . '</ds:DigestValue>'
            . '</ds:Reference>'
            . '<ds:Reference URI="#' . $certificateId . '">'
            . '<ds:DigestMethod Algorithm="http://www.w3.org/2000/09/xmldsig#sha1"/>'
            . '<ds:DigestValue>' . $keyInfoDigest . '</ds:DigestValue>'
            . '</ds:Reference>'
            . '<ds:Reference Id="' . $refComprobanteId . '" URI="#comprobante">'
            . '<ds:Transforms>'
            . '<ds:Transform Algorithm="http://www.w3.org/2000/09/xmldsig#enveloped-signature"/>'
            . '</ds:Transforms>'
            . '<ds:DigestMethod Algorithm="http://www.w3.org/2000/09/xmldsig#sha1"/>'
            . '<ds:DigestValue>' . $comprobanteDigest . '</ds:DigestValue>'
            . '</ds:Reference>'
            . '</ds:SignedInfo>';

        $siDoc = new \DOMDocument('1.0', 'UTF-8');
        $siDoc->loadXML($signedInfoXml);
        $signedInfoC14n = $siDoc->documentElement->C14N(false, false);

        // 5. Firmar SignedInfo canonicalizado con RSA-SHA1
        $rawSig = '';
        if (! openssl_sign($signedInfoC14n, $rawSig, $pkeyResource, OPENSSL_ALGO_SHA1)) {
            throw new \RuntimeException('No se pudo generar la firma RSA-SHA1.');
        }
        $signatureValue = trim(chunk_split(base64_encode($rawSig), 76, "\n"));

        // 6. Ensamblar nodo <ds:Signature> XAdES-BES (sin redeclarar xmlns en hijos para mantener C14N idéntico)
        $signedInfoInner = preg_replace('/^<ds:SignedInfo[^>]*>/', '<ds:SignedInfo Id="' . $signedInfoId . '">', $signedInfoXml);
        $keyInfoInner = preg_replace('/^<ds:KeyInfo[^>]*>/', '<ds:KeyInfo Id="' . $certificateId . '">', $keyInfoXml);
        $signedPropsInner = preg_replace('/^<etsi:SignedProperties[^>]*>/', '<etsi:SignedProperties Id="' . $signedPropsRefId . '">', $signedPropertiesXml);

        $signatureBlock =
            '<ds:Signature xmlns:ds="' . $xmlnsDs . '" xmlns:etsi="' . $xmlnsEtsi . '" Id="' . $signatureId . '">'
            . $signedInfoInner
            . '<ds:SignatureValue Id="' . $sigValueId . '">' . "\n" . $signatureValue . "\n" . '</ds:SignatureValue>'
            . $keyInfoInner
            . '<ds:Object Id="' . $objectId . '">'
            . '<etsi:QualifyingProperties Target="#' . $signatureId . '">'
            . $signedPropsInner
            . '</etsi:QualifyingProperties>'
            . '</ds:Object>'
            . '</ds:Signature>';

        $sigFragment = new \DOMDocument('1.0', 'UTF-8');
        $sigFragment->loadXML($signatureBlock);
        $imported = $doc->importNode($sigFragment->documentElement, true);
        $doc->documentElement->appendChild($imported);

        return $doc->saveXML() ?: '';
    }

    private function getEndpoint(string $service): string
    {
        $env = $this->config['environment'] === '2' ? '2' : '1';
        return self::ENDPOINTS[$env][$service];
    }

    private function soapPost(string $url, string $envelope): string
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $envelope,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTPHEADER => [
                'Content-Type: text/xml; charset=utf-8',
                'SOAPAction: ""',
                'Content-Length: ' . strlen($envelope),
            ],
        ]);
        $response = curl_exec($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err = curl_error($ch);
        curl_close($ch);

        if ($response === false) {
            throw new \RuntimeException('Error de conexión SOAP con el SRI: ' . $err);
        }
        if ($httpCode >= 500) {
            throw new \RuntimeException('El webservice del SRI devolvió HTTP ' . $httpCode);
        }
        return (string) $response;
    }

    private function extractSoapMensajes(\SimpleXMLElement $root): array
    {
        $mensajes = [];
        $nodes = $root->xpath('//*[local-name()="mensaje"]');
        if (! is_array($nodes)) {
            return [];
        }
        foreach ($nodes as $n) {
            $item = [
                'identificador' => (string) ($n->xpath('./*[local-name()="identificador"]')[0] ?? ''),
                'mensaje' => (string) ($n->xpath('./*[local-name()="mensaje"]')[0] ?? ''),
                'informacionAdicional' => (string) ($n->xpath('./*[local-name()="informacionAdicional"]')[0] ?? ''),
                'tipo' => (string) ($n->xpath('./*[local-name()="tipo"]')[0] ?? ''),
            ];
            if ($item['mensaje'] !== '' || $item['identificador'] !== '') {
                $mensajes[] = $item;
            }
        }
        return $mensajes;
    }

    /**
     * Envía el XML firmado al webservice RecepcionComprobantesOffline del SRI.
     */
    public function enviarRecepcion(string $xmlFirmado): array
    {
        $xmlB64 = base64_encode($xmlFirmado);
        $envelope =
            '<?xml version="1.0" encoding="UTF-8"?>'
            . '<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:ec="http://ec.gob.sri.ws.recepcion">'
            . '<soapenv:Header/>'
            . '<soapenv:Body>'
            . '<ec:validarComprobante>'
            . '<xml>' . $xmlB64 . '</xml>'
            . '</ec:validarComprobante>'
            . '</soapenv:Body>'
            . '</soapenv:Envelope>';

        $raw = $this->soapPost($this->getEndpoint('recepcion'), $envelope);
        $xml = @simplexml_load_string($raw);
        if ($xml === false) {
            return [
                'estado' => 'ERROR',
                'mensajes' => [['identificador' => 'SOAP', 'mensaje' => 'Respuesta XML inválida de recepción SRI', 'tipo' => 'ERROR', 'informacionAdicional' => substr($raw, 0, 300)]],
                'raw' => $raw,
            ];
        }

        $estadoNodes = $xml->xpath('//*[local-name()="estado"]');
        $estado = $estadoNodes ? strtoupper(trim((string) $estadoNodes[0])) : 'DESCONOCIDO';

        return [
            'estado' => $estado,
            'mensajes' => $this->extractSoapMensajes($xml),
            'raw' => $raw,
        ];
    }

    /**
     * Consulta la autorización en AutorizacionComprobantesOffline usando la clave de acceso.
     */
    public function consultarAutorizacion(string $claveAcceso): array
    {
        $envelope =
            '<?xml version="1.0" encoding="UTF-8"?>'
            . '<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:ec="http://ec.gob.sri.ws.autorizacion">'
            . '<soapenv:Header/>'
            . '<soapenv:Body>'
            . '<ec:autorizacionComprobante>'
            . '<claveAccesoComprobante>' . htmlspecialchars($claveAcceso, ENT_XML1, 'UTF-8') . '</claveAccesoComprobante>'
            . '</ec:autorizacionComprobante>'
            . '</soapenv:Body>'
            . '</soapenv:Envelope>';

        $raw = $this->soapPost($this->getEndpoint('autorizacion'), $envelope);
        $xml = @simplexml_load_string($raw);
        if ($xml === false) {
            return [
                'estado' => 'ERROR',
                'numeroAutorizacion' => '',
                'fechaAutorizacion' => '',
                'comprobante' => '',
                'mensajes' => [['identificador' => 'SOAP', 'mensaje' => 'Respuesta XML inválida de autorización SRI', 'tipo' => 'ERROR', 'informacionAdicional' => substr($raw, 0, 300)]],
                'raw' => $raw,
            ];
        }

        $authNode = $xml->xpath('//*[local-name()="autorizacion"]')[0] ?? null;
        if (! $authNode) {
            return [
                'estado' => 'EN PROCESO',
                'numeroAutorizacion' => '',
                'fechaAutorizacion' => '',
                'comprobante' => '',
                'mensajes' => $this->extractSoapMensajes($xml),
                'raw' => $raw,
            ];
        }

        return [
            'estado' => strtoupper(trim((string) ($authNode->xpath('./*[local-name()="estado"]')[0] ?? 'DESCONOCIDO'))),
            'numeroAutorizacion' => (string) ($authNode->xpath('./*[local-name()="numeroAutorizacion"]')[0] ?? ''),
            'fechaAutorizacion' => (string) ($authNode->xpath('./*[local-name()="fechaAutorizacion"]')[0] ?? ''),
            'comprobante' => (string) ($authNode->xpath('./*[local-name()="comprobante"]')[0] ?? ''),
            'mensajes' => $this->extractSoapMensajes($authNode),
            'raw' => $raw,
        ];
    }

    /**
     * Flujo completo: generar XML -> firmar XAdES-BES -> Recepción SRI -> Autorización SRI
     */
    public function procesarConSri(array $poliza): array
    {
        $xmlFactura = $this->generarXmlFactura($poliza);
        $sx = simplexml_load_string($xmlFactura);
        $claveAcceso = (string) ($sx->infoTributaria->claveAcceso ?? '');

        $xmlFirmado = $this->firmarXml($xmlFactura);
        $recepcion = $this->enviarRecepcion($xmlFirmado);

        $autorizacion = null;
        if ($recepcion['estado'] === 'RECIBIDA' && $claveAcceso !== '') {
            sleep(2);
            $autorizacion = $this->consultarAutorizacion($claveAcceso);
        }

        return [
            'claveAcceso' => $claveAcceso,
            'xmlFirmado' => $xmlFirmado,
            'recepcion' => $recepcion,
            'autorizacion' => $autorizacion,
        ];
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