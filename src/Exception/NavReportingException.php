<?php

declare(strict_types=1);

namespace SyliusInvoicingNav\Exception;

final class NavReportingException extends \RuntimeException
{
    public static function forInvoice(string $invoiceNumber, string $operation, \Throwable $previous): self
    {
        return new self(
            sprintf('NAV reporting failed for invoice "%s" with operation "%s": %s', $invoiceNumber, $operation, $previous->getMessage()),
            0,
            $previous,
        );
    }
}
