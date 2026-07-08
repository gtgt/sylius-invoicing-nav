<?php

declare(strict_types=1);

namespace SyliusInvoicingNav\DependencyInjection;

use NavOnlineInvoice\Config;
use NavOnlineInvoice\Reporter;
use Symfony\Component\Config\Definition\ConfigurationInterface;
use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\Extension;
use Symfony\Component\DependencyInjection\Loader\YamlFileLoader;
use Symfony\Component\DependencyInjection\Reference;

class SyliusInvoicingNavExtension extends Extension
{
    public function load(array $configs, ContainerBuilder $container): void
    {
        $configs = $this->processEnvConfig($configs);
        $config = $this->processConfiguration($this->getConfiguration([], $container), $configs);

        $loader = new YamlFileLoader($container, new FileLocator(__DIR__.'/../../config'));
        $loader->load('services.yaml');

        $container->setParameter('sylius_invoicing_nav.enabled', $config['enabled']);
        $container->setParameter('sylius_invoicing_nav.invoice_defaults', $config['invoice_defaults']);

        $credentials = $config['credentials'];
        $software = $config['software'];

        $container
            ->register(Config::class)
            ->setArguments([
                $config['api_url'],
                [
                    'login' => $credentials['username'],
                    'password' => $credentials['password'],
                    'taxNumber' => $credentials['tax_number'],
                    'signKey' => $credentials['sign_key'],
                    'exchangeKey' => $credentials['exchange_key'],
                ],
                [
                    'softwareId' => $software['software_id'],
                    'softwareName' => $software['software_name'],
                    'softwareOperation' => $software['software_operation'],
                    'softwareMainVersion' => $software['software_main_version'],
                    'softwareDevName' => $software['software_dev_name'],
                    'softwareDevContact' => $software['software_dev_contact'],
                    'softwareDevCountryCode' => $software['software_dev_country_code'],
                    'softwareDevTaxNumber' => $software['software_dev_tax_number'],
                ],
            ])
        ;

        $container
            ->register(Reporter::class)
            ->setArguments([new Reference(Config::class)])
        ;
    }

    public function getConfiguration(array $config, ContainerBuilder $container): ConfigurationInterface
    {
        return new Configuration();
    }

    /**
     * @param array<int, array<string, mixed>> $configs
     *
     * @return array<int, array<string, mixed>>
     */
    private function processEnvConfig(array $configs): array
    {
        $envConfig = [];

        if (($enabled = $this->getEnv('SYLIUS_INVOICING_NAV_ENABLED')) !== null) {
            $envConfig['enabled'] = filter_var($enabled, \FILTER_VALIDATE_BOOLEAN, \FILTER_NULL_ON_FAILURE) ?? false;
        }

        if (($apiUrl = $this->getEnv('SYLIUS_INVOICING_NAV_API_URL')) !== null) {
            $envConfig['api_url'] = $apiUrl;
        }

        $credentials = [];
        foreach ([
            'username' => 'SYLIUS_INVOICING_NAV_USERNAME',
            'password' => 'SYLIUS_INVOICING_NAV_PASSWORD',
            'tax_number' => 'SYLIUS_INVOICING_NAV_TAX_NUMBER',
            'sign_key' => 'SYLIUS_INVOICING_NAV_SIGN_KEY',
            'exchange_key' => 'SYLIUS_INVOICING_NAV_EXCHANGE_KEY',
        ] as $key => $envName) {
            if (($value = $this->getEnv($envName)) !== null) {
                $credentials[$key] = $value;
            }
        }

        if ($credentials !== []) {
            $envConfig['credentials'] = $credentials;
        }

        $software = [];
        foreach ([
            'software_id' => 'SYLIUS_INVOICING_NAV_SOFTWARE_ID',
            'software_name' => 'SYLIUS_INVOICING_NAV_SOFTWARE_NAME',
            'software_main_version' => 'SYLIUS_INVOICING_NAV_SOFTWARE_VERSION',
            'software_dev_name' => 'SYLIUS_INVOICING_NAV_SOFTWARE_DEV_NAME',
            'software_dev_contact' => 'SYLIUS_INVOICING_NAV_SOFTWARE_DEV_CONTACT',
            'software_dev_tax_number' => 'SYLIUS_INVOICING_NAV_SOFTWARE_DEV_TAX_NUMBER',
        ] as $key => $envName) {
            if (($value = $this->getEnv($envName)) !== null) {
                $software[$key] = $value;
            }
        }

        if ($software !== []) {
            $envConfig['software'] = $software;
        }

        if ($envConfig !== []) {
            $configs[] = $envConfig;
        }

        return $configs;
    }

    private function getEnv(string $name): ?string
    {
        if (\array_key_exists($name, $_ENV)) {
            return $_ENV[$name];
        }

        if (\array_key_exists($name, $_SERVER)) {
            return $_SERVER[$name];
        }

        $value = getenv($name);

        return $value === false ? null : $value;
    }
}
