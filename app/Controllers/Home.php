<?php

namespace App\Controllers;

use App\Models\Poliza;
use Config\Services;
use setasign\Fpdi\Fpdi;
use setasign\Fpdi\PdfReader;

use chillerlan\QRCode\{QRCode, QROptions};
use chillerlan\QRCode\Data\QRMatrix;
use chillerlan\QRCode\Common\EccLevel;

class Home extends BaseController
{
    private const HISTORY_PAGE_SIZE = 25;
    private const DOCUMENT_MIME_TYPE = 'application/pdf';
    private const HISTORY_SEARCH_LIMIT = 25;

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
            return [
                'href' => '/poliza/' . $poliza['aplicacion'],
                'label' => date('d/m/Y', strtotime($poliza['create_at'])) . ' ' . $poliza['poliza'] . ' ' . $poliza['aplicacion'],
                'aplicacion' => (string) $poliza['aplicacion'],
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

        $normalizedQuery = preg_replace('/\s+/', ' ', $query);
        $searchTerm = trim((string) $normalizedQuery);

        $polizaModel = new \App\Models\PolizaModel();
        $builder = $polizaModel
            ->groupStart()
                ->like('poliza', $searchTerm)
                ->orLike('aplicacion', $searchTerm)
                ->orLike('a_favor', $searchTerm)
                ->orLike('create_at', $searchTerm)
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

        $dataUri = (new QRCode())->render('FIRMADO POR SWEADEN');
        $dataUriVerification = (new QRCode())->render(base_url() . '/verify/' . md5($polizaId));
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

            $pdf = new Fpdi();
            $pdf->setSourceFile(FCPATH . 'formato_sweaden.pdf');
            $pageId = $pdf->importPage(1, PdfReader\PageBoundaries::MEDIA_BOX);
            $prima = $poliza['porcentaje'] * $poliza['asegurado'] / 100.0;

            $pdf->addPage();
            $pdf->useTemplate($pageId, ['adjustPageSize' => true]);
            $pdf->SetXY(250, 158);
            $pdf->Image($imgFile, null, null, 20, 20);
            $pdf->SetXY(55, 16);
            $pdf->Image($imgFileVerification, null, null, 25, 25);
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
        }
    }

    private function buildPdf2Document(int $polizaId, ?string $outputPath = null): ?array
    {
        $imgFile = WRITEPATH . 'uploads/' . uniqid('frontal_', true) . '.png';
        $dataUri = (new QRCode())->render(base_url() . '/verify/' . md5($polizaId));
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
        $dataUri = (new QRCode())->render(base_url() . '/verify/' . md5($polizaId));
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
        $aplicacion = (int) ($payload['aplicacion'] ?? 0);

        if ($aplicacion <= 0 || $documentKey === '' || $recipient === '') {
            return $this->response->setStatusCode(400)->setJSON([
                'message' => 'Debe indicar documento, aplicacion y correo destino.',
            ]);
        }

        if (! filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
            return $this->response->setStatusCode(400)->setJSON([
                'message' => 'El correo indicado no es valido.',
            ]);
        }

        $documents = $this->getDocumentDefinitions($aplicacion);
        $isBulkSend = $documentKey === 'todos';
        if (! $isBulkSend && ! isset($documents[$documentKey])) {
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
        $email->setFrom($emailConfig->fromEmail, $emailConfig->fromName ?: 'Sweaden Seguros');
        $email->setTo($recipient);
        if (! empty($emailConfig->replicaEmail) && filter_var($emailConfig->replicaEmail, FILTER_VALIDATE_EMAIL)) {
            $email->setBCC($emailConfig->replicaEmail);
        }

        $attachments = [];
        if ($isBulkSend) {
            $attachments = $this->storeAllPdfAttachments($aplicacion) ?? [];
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
                "Hola,\n\n" .
                "Se comparten los documentos de la poliza " . $poliza['poliza'] .
                " y aplicacion " . $poliza['aplicacion'] . ".\n\n" .
                "Los PDF van adjuntos en este correo.\n\n" .
                "Mensaje enviado desde Sweaden Seguros."
            );
        } else {
            $document = $documents[$documentKey];
            $documentUrl = base_url(ltrim($document['route'], '/'));
            $email->setSubject($document['label'] . ' de la poliza ' . $poliza['poliza']);
            $email->setMessage(
                "Hola,\n\n" .
                "Se comparte el documento " . $document['label'] . " correspondiente a la poliza " . $poliza['poliza'] .
                " y aplicacion " . $poliza['aplicacion'] . ".\n\n" .
                "Puede abrirlo en el siguiente enlace:\n" . $documentUrl . "\n\n" .
                "Tambien se adjunta el PDF en este correo.\n\n" .
                "Mensaje enviado desde Sweaden Seguros."
            );
        }

        foreach ($attachments as $attachment) {
            $email->attach($attachment['path'], 'attachment', $attachment['filename'], self::DOCUMENT_MIME_TYPE);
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
            'message' => 'Correo enviado a ' . $recipient . '.',
        ]);
    }

    public function save(){
        $db = \Config\Database::connect();
        $polizaModel = new \App\Models\PolizaModel();
        $scaped =  $db->escapeString( $this->request->getVar("anunciado"));
        $data = [
            "poliza" => $this->request->getVar('poliza'),
            "aplicacion" => $this->request->getVar('aplicacion'),
            "a_favor" => $this->request->getVar('a_favor'),
            "desde" => $this->request->getVar("desde"),
            "hasta" => $this->request->getVar("hasta"),
            "sobre" => $this->request->getVar("sobre"),
            "anunciado" => $scaped,
            "lugar" => $this->request->getVar("lugar"),
            "marca" => $this->request->getVar("marca"),
            "nos" => $this->request->getVar("nos"),
            "peso" => $this->request->getVar("lugar"),
            "bultos" => $this->request->getVar("bultos"),
            "contenido" => $this->request->getVar("contenido"),
            "asegurado" => $this->request->getVar("asegurado"),
            "porcentaje" => $this->request->getVar("porcentaje"),
            "embarcado_por" => $this->request->getVar("embarcado_por"),
            "cscvs" => $this->request->getVar("cscvs"),
            "ssc" => $this->request->getVar("ssc"),
            "iva" => $this->request->getVar("iva"),
            "dde" => $this->request->getVar("dde"),
            "estado" => $this->request->getVar("estado"),
            "observaciones" => $this->request->getVar("observaciones")
        ];
        $p = $polizaModel->find($data["aplicacion"]);
        if(is_null($p))
            $k = $polizaModel->insert($data);
        else {
            $poliza = $this->request->getVar('aplicacion');
            $data = [
                "aplicacion" => $this->request->getVar('aplicacion'),
                "a_favor" => $this->request->getVar('a_favor'),
                "desde" => $this->request->getVar("desde"),
                "hasta" => $this->request->getVar("hasta"),
                "sobre" => $this->request->getVar("sobre"),
                "anunciado" => $this->request->getVar("anunciado"),
                "lugar" => $this->request->getVar("lugar"),
                "marca" => $this->request->getVar("marca"),
                "nos" => $this->request->getVar("nos"),
                "peso" => $this->request->getVar("peso"),
                "bultos" => $this->request->getVar("bultos"),
                "contenido" => $this->request->getVar("contenido"),
                "asegurado" => $this->request->getVar("asegurado"),
                "porcentaje" => $this->request->getVar("porcentaje"),
                "embarcado_por" => $this->request->getVar("embarcado_por"),
                "cscvs" => $this->request->getVar("cscvs"),
                "ssc" => $this->request->getVar("ssc"),
                "iva" => $this->request->getVar("iva"),
                "dde" => $this->request->getVar("dde"),
                "estado" => $this->request->getVar("estado"),
                "observaciones" => $this->request->getVar("observaciones")
            ];
            $k = $polizaModel->update($poliza,$data);
            $r = [
                "data"=> $data,
                "message"=>"guardado",
                "k" => $poliza
            ];
            return $this->response->setJSON($r);
        }
        $r = [
            "data"=> $data,
            "message"=>"Ingresado nuevo #".$data["aplicacion"],
            "k" => $data["aplicacion"]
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
    public function pdf3($polizaId){
        $document = $this->buildPdf3Document((int) $polizaId);
        if ($document === null) {
            return $this->response->setStatusCode(404, 'No se pudo generar el documento PDF.');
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
        $polizaModel = new \App\Models\PolizaModel();
        $p = $polizaModel->where('md5(aplicacion)',$code)->first();
        $prima = $p["porcentaje"] * $p["asegurado"] / 100.0;
        return view("validacion", ["poliza" => $p, "prima" => $prima]);
    }
}
