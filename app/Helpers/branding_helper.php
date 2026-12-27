<?php

use CodeIgniter\HTTP\IncomingRequest;

if (! function_exists('branding_config')) {
    function branding_config(): array
    {
        static $branding;

        if ($branding !== null) {
            return $branding;
        }

        $companyName = trim((string) env('branding.companyName', 'Sweaden Seguros'));
        $legalName = trim((string) env('branding.legalName', $companyName));
        $supportEmail = trim((string) env('branding.supportEmail', 'serviciocliente@sweadenseguros.online'));

        $branding = [
            'companyName' => $companyName,
            'legalName' => $legalName,
            'tagline' => trim((string) env('branding.tagline', 'Emision y gestion documental')),
            'logoPath' => trim((string) env('branding.logoPath', 'icon.jpg')),
            'logoAlt' => trim((string) env('branding.logoAlt', $companyName . ' logo')),
            'logoMode' => trim((string) env('branding.logoMode', 'default')),
            'policyTemplate' => trim((string) env('branding.policyTemplate', 'formato_sweaden.pdf')),
            'policySealText' => trim((string) env('branding.policySealText', 'SELLO SWEADEN')),
            'signedQrText' => trim((string) env('branding.signedQrText', 'FIRMADO POR SWEADEN')),
            'addressLine' => trim((string) env('branding.addressLine', 'Sanchez de Avila N37-35 y Av. Naciones Unidas')),
            'contactLine' => trim((string) env('branding.contactLine', 'PBX: (04) 516 1115 · Telf: (04) 516 1115 · Quito - Ecuador')),
            'supportEmail' => $supportEmail,
        ];

        return $branding;
    }
}

if (! function_exists('branding_public_path')) {
    function branding_public_path(string $path): string
    {
        if ($path === '') {
            return '';
        }

        if ($path[0] === '/' || preg_match('/^[A-Za-z]:\\\\/', $path) === 1) {
            return $path;
        }

        return rtrim(FCPATH, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . ltrim($path, DIRECTORY_SEPARATOR);
    }
}

if (! function_exists('branding_asset_url')) {
    function branding_asset_url(string $path): string
    {
        return app_url(ltrim($path, '/'));
    }
}

if (! function_exists('app_request_base_url')) {
    function app_request_base_url(): string
    {
        $appConfig = config('App');
        $configuredBaseUrl = rtrim((string) $appConfig->baseURL, '/');

        try {
            $request = service('request');
        } catch (\Throwable $exception) {
            return $configuredBaseUrl;
        }

        if (! $request instanceof IncomingRequest) {
            return $configuredBaseUrl;
        }

        $hostHeader = trim((string) $request->getHeaderLine('Host'));
        if ($hostHeader === '') {
            return $configuredBaseUrl;
        }

        $host = strtolower(preg_replace('/:\d+$/', '', $hostHeader) ?? $hostHeader);
        $configuredHost = strtolower((string) parse_url($configuredBaseUrl, PHP_URL_HOST));
        $allowedHosts = array_map('strtolower', $appConfig->allowedHostnames ?? []);

        if ($host !== $configuredHost && ! in_array($host, $allowedHosts, true)) {
            return $configuredBaseUrl;
        }

        $scheme = $request->isSecure()
            ? 'https'
            : ((string) parse_url($configuredBaseUrl, PHP_URL_SCHEME) ?: 'http');

        return $scheme . '://' . $hostHeader;
    }
}

if (! function_exists('app_url')) {
    function app_url(string $path = ''): string
    {
        $baseUrl = app_request_base_url();
        if ($path === '') {
            return $baseUrl . '/';
        }

        return $baseUrl . '/' . ltrim($path, '/');
    }
}