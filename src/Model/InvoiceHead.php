<?php

declare(strict_types=1);

namespace SyliusInvoicingNav\Model;

class InvoiceHead
{
    private ?SupplierInfo $supplierInfo = null;

    private ?CustomerInfo $customerInfo = null;

    private ?InvoiceDetail $invoiceDetail = null;

    public function getSupplierInfo(): ?SupplierInfo
    {
        return $this->supplierInfo;
    }

    public function setSupplierInfo(SupplierInfo $supplierInfo): self
    {
        $this->supplierInfo = $supplierInfo;

        return $this;
    }

    public function getCustomerInfo(): ?CustomerInfo
    {
        return $this->customerInfo;
    }

    public function setCustomerInfo(CustomerInfo $customerInfo): self
    {
        $this->customerInfo = $customerInfo;

        return $this;
    }

    public function getInvoiceDetail(): ?InvoiceDetail
    {
        return $this->invoiceDetail;
    }

    public function setInvoiceDetail(InvoiceDetail $invoiceDetail): self
    {
        $this->invoiceDetail = $invoiceDetail;

        return $this;
    }
}
