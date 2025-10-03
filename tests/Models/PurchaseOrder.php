<?php


namespace Obuchmann\OdooJsonRpc\Tests\Models;

use Obuchmann\OdooJsonRpc\Attributes\BelongsTo;
use Obuchmann\OdooJsonRpc\Attributes\Field;
use Obuchmann\OdooJsonRpc\Attributes\HasMany;
use Obuchmann\OdooJsonRpc\Attributes\Key;
use Obuchmann\OdooJsonRpc\Attributes\Model;
use Obuchmann\OdooJsonRpc\Odoo\OdooModel;
use Obuchmann\OdooJsonRpc\Tests\Models\Partner;

#[Model('purchase.order')]
class PurchaseOrder extends OdooModel
{
    #[HasMany(PurchaseOrderLine::class, 'order_line')]
    public array $lines;

    #[BelongsTo(Partner::class, 'partner_id')]
    public ?Partner $partner = null;

    #[Field('partner_id'), Key]
    public int $partnerId;

    #[Field('date_order')]
    public \DateTime $orderDate;

    #[Field('date_approve')]
    public ?\DateTime $approveDate;
}