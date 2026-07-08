<?php

declare(strict_types=1);

namespace SyliusInvoicingNav\DependencyInjection;

use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\Extension;
use Symfony\Component\DependencyInjection\Extension\PrependExtensionInterface;
use Symfony\Component\DependencyInjection\Loader\YamlFileLoader;

final class SyliusInvoicingNavExtension extends Extension implements PrependExtensionInterface
{
    public function load(array $configs, ContainerBuilder $container): void
    {
        $configuration = new Configuration();
        $config = $this->processConfiguration($configuration, $configs);

        $loader = new YamlFileLoader($container, new FileLocator(__DIR__.'/../../config'));
        $loader->load('services.yaml');

        $container->setParameter('sylius_invoicing_nav.enabled', $config['enabled']);
        $container->setParameter('sylius_invoicing_nav.api_url', $config['api_url']);
        $container->setParameter('sylius_invoicing_nav.credentials', $config['credentials']);
        $container->setParameter('sylius_invoicing_nav.software', $config['software']);
        $container->setParameter('sylius_invoicing_nav.invoice_defaults', $config['invoice_defaults']);
    }

    public function prepend(ContainerBuilder $container): void
    {
        $loader = new YamlFileLoader($container, new FileLocator(__DIR__.'/../../config'));
        $loader->load('packages/sylius_invoicing_nav.yaml');
    }
}
