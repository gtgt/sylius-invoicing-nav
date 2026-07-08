<h1 align="center">Sylius Invoicing NAV Plugin</h1>

Sylius 2.x plugin that reports invoices from [sylius/invoicing-plugin](https://github.com/Sylius/InvoicingPlugin) to the Hungarian NAV Online Invoice system (Online Számla).

The integration uses the official NAV M2M API (v3) via [pzs/nav-online-invoice](https://github.com/pzs/nav-online-invoice).

## Features

- Reports new outbound invoices to NAV (`CREATE`)
- Reports cancelled invoices as storno (`STORNO`) when a Sylius order is cancelled
- Listens to `sylius/invoicing-plugin` `OrderPaymentPaid` events
- Converts Sylius invoice data to NAV invoice XML (OSA 3.0 data schema)
- Configurable NAV test/production API endpoints and software metadata

## Requirements

- PHP 8.2+
- Sylius 2.1+
- sylius/invoicing-plugin 2.2+
- Valid NAV Online Invoice technical user credentials

NAV documentation and API references:

- https://github.com/nav-gov-hu/Online-Invoice
- Test API: https://api-test.onlineszamla.nav.gov.hu/
- Production API: https://api.onlineszamla.nav.gov.hu/

## Installation

### 1. Require the package

Add the VCS repository (until the package is on Packagist) and install:

```json
{
    "repositories": [
        {
            "type": "vcs",
            "url": "https://github.com/gtgt/sylius-invoicing-nav.git"
        }
    ]
}
```

```bash
composer require gtgt/sylius-invoicing-nav
```

### 2. Enable the bundle

Ensure the bundle is registered in `config/bundles.php`:

```php
SyliusInvoicingNav\SyliusInvoicingNavPlugin::class => ['all' => true],
```

### 3. Configure NAV credentials

Add the following environment variables to your `.env` file:

```dotenv
###> gtgt/sylius-invoicing-nav ###
SYLIUS_INVOICING_NAV_ENABLED=0
SYLIUS_INVOICING_NAV_API_URL=https://api-test.onlineszamla.nav.gov.hu/invoiceService/v3
SYLIUS_INVOICING_NAV_USERNAME=
SYLIUS_INVOICING_NAV_PASSWORD=
SYLIUS_INVOICING_NAV_TAX_NUMBER=
SYLIUS_INVOICING_NAV_SIGN_KEY=
SYLIUS_INVOICING_NAV_EXCHANGE_KEY=
SYLIUS_INVOICING_NAV_SOFTWARE_ID=
SYLIUS_INVOICING_NAV_SOFTWARE_NAME="Alemezes Sylius"
SYLIUS_INVOICING_NAV_SOFTWARE_VERSION=1.0.0
SYLIUS_INVOICING_NAV_SOFTWARE_DEV_NAME=
SYLIUS_INVOICING_NAV_SOFTWARE_DEV_CONTACT=
SYLIUS_INVOICING_NAV_SOFTWARE_DEV_TAX_NUMBER=
###< gtgt/sylius-invoicing-nav ###
```

Set `SYLIUS_INVOICING_NAV_ENABLED=1` when you are ready to submit invoices to NAV.

Configuration is read from environment variables (with defaults defined in the plugin `Configuration` class). You can override values in `config/packages/sylius_invoicing_nav.yaml` if needed:

```yaml
sylius_invoicing_nav:
    enabled: true
    api_url: 'https://api-test.onlineszamla.nav.gov.hu/invoiceService/v3'
```

For production, change the API URL to:

```dotenv
SYLIUS_INVOICING_NAV_API_URL=https://api.onlineszamla.nav.gov.hu/invoiceService/v3
```

### 4. Shop billing data

Make sure your Sylius channel shop billing data contains a valid Hungarian tax number (`12345678-2-41` format). This is used as the supplier tax number in NAV submissions.

## How it works

1. When `sylius/invoicing-plugin` dispatches `OrderPaymentPaid`, this plugin loads the related invoice and reports it to NAV with operation `CREATE`.
2. When a Sylius order workflow completes the `cancel` transition (`workflow.sylius_order.completed.cancel`), the plugin finds the related invoice and reports it to NAV with operation `STORNO`.

Both operations use NAV `manageInvoice` via `pzs/nav-online-invoice`.

## Development

```bash
composer install
vendor/bin/phpunit
```

## License

MIT
