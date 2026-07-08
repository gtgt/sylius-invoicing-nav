<?php

declare(strict_types=1);

namespace SyliusInvoicingNav\DependencyInjection;

use NavOnlineInvoice\Config;
use NavOnlineInvoice\Reporter;
use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\Extension;
use Symfony\Component\DependencyInjection\Extension\PrependExtensionInterface;
use Symfony\Component\DependencyInjection\Loader\YamlFileLoader;
use Symfony\Component\DependencyInjection\Reference;

class SyliusInvoicingNavExtension extends Extension implements PrependExtensionInterface
{
    public function load(array $configs, ContainerBuilder $container): void
    {
        $configuration = new Configuration();
        $config = $this->processConfiguration($configuration, $configs);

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

    public function prepend(ContainerBuilder $container): void
    {
        $loader = new YamlFileLoader($container, new FileLocator(__DIR__.'/../../config'));
        $loader->load('packages/sylius_invoicing_nav.yaml');
        $loader->load('packages/sylius_invoicing_nav_serializer.yaml');
    }
}
