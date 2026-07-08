<?php

declare(strict_types=1);

namespace SyliusInvoicingNav\DependencyInjection;

use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

final class Configuration implements ConfigurationInterface
{
    public function getConfigTreeBuilder(): TreeBuilder
    {
        $treeBuilder = new TreeBuilder('sylius_invoicing_nav_plugin');
        $rootNode = $treeBuilder->getRootNode();

        $rootNode
            ->children()
                ->booleanNode('enabled')->defaultFalse()->end()
                ->scalarNode('api_url')
                    ->defaultValue('https://api-test.onlineszamla.nav.gov.hu/invoiceService/v3')
                ->end()
                ->arrayNode('credentials')
                    ->addDefaultsIfNotSet()
                    ->children()
                        ->scalarNode('username')->defaultValue('')->end()
                        ->scalarNode('password')->defaultValue('')->end()
                        ->scalarNode('tax_number')->defaultValue('')->end()
                        ->scalarNode('sign_key')->defaultValue('')->end()
                        ->scalarNode('exchange_key')->defaultValue('')->end()
                    ->end()
                ->end()
                ->arrayNode('software')
                    ->addDefaultsIfNotSet()
                    ->children()
                        ->scalarNode('software_id')->defaultValue('')->end()
                        ->scalarNode('software_name')->defaultValue('')->end()
                        ->scalarNode('software_operation')->defaultValue('ONLINE_SERVICE')->end()
                        ->scalarNode('software_main_version')->defaultValue('')->end()
                        ->scalarNode('software_dev_name')->defaultValue('')->end()
                        ->scalarNode('software_dev_contact')->defaultValue('')->end()
                        ->scalarNode('software_dev_country_code')->defaultValue('HU')->end()
                        ->scalarNode('software_dev_tax_number')->defaultValue('')->end()
                    ->end()
                ->end()
                ->arrayNode('invoice_defaults')
                    ->addDefaultsIfNotSet()
                    ->children()
                        ->scalarNode('payment_method')->defaultValue('TRANSFER')->end()
                        ->scalarNode('invoice_appearance')->defaultValue('ELECTRONIC')->end()
                        ->scalarNode('unit_of_measure')->defaultValue('PIECE')->end()
                    ->end()
                ->end()
            ->end()
        ;

        return $treeBuilder;
    }
}
