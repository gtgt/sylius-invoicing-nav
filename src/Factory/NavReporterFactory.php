<?php

declare(strict_types=1);

namespace SyliusInvoicingNav\Factory;

final class NavReporterFactory
{
    /**
     * @param array{username: string, password: string, tax_number: string, sign_key: string, exchange_key: string} $credentials
     * @param array{
     *     software_id: string,
     *     software_name: string,
     *     software_operation: string,
     *     software_main_version: string,
     *     software_dev_name: string,
     *     software_dev_contact: string,
     *     software_dev_country_code: string,
     *     software_dev_tax_number: string
     * } $software
     */
    public static function create(string $apiUrl, array $credentials, array $software): \NavOnlineInvoice\Reporter
    {
        $userData = [
            'login' => $credentials['username'],
            'password' => $credentials['password'],
            'taxNumber' => $credentials['tax_number'],
            'signKey' => $credentials['sign_key'],
            'exchangeKey' => $credentials['exchange_key'],
        ];

        $softwareData = [
            'softwareId' => $software['software_id'],
            'softwareName' => $software['software_name'],
            'softwareOperation' => $software['software_operation'],
            'softwareMainVersion' => $software['software_main_version'],
            'softwareDevName' => $software['software_dev_name'],
            'softwareDevContact' => $software['software_dev_contact'],
            'softwareDevCountryCode' => $software['software_dev_country_code'],
            'softwareDevTaxNumber' => $software['software_dev_tax_number'],
        ];

        $config = new \NavOnlineInvoice\Config($apiUrl, $userData, $softwareData);

        return new \NavOnlineInvoice\Reporter($config);
    }
}
