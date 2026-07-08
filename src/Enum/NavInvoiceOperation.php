<?php

declare(strict_types=1);

namespace SyliusInvoicingNav\Enum;

enum NavInvoiceOperation: string
{
    case Create = 'CREATE';
    case Storno = 'STORNO';
}
