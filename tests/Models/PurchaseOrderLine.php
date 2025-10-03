<?php


namespace Obuchmann\OdooJsonRpc\Tests\Models;


use Obuchmann\OdooJsonRpc\Attributes\BelongsTo;
use Obuchmann\OdooJsonRpc\Attributes\Field;
use Obuchmann\OdooJsonRpc\Attributes\Model;
use Obuchmann\OdooJsonRpc\Odoo\OdooModel;
use Obuchmann\OdooJsonRpc\Tests\Models\Product;

#[Model('purchase.order.line')]
class PurchaseOrderLine extends OdooModel
{
    #[Field]
    public string $name;

    #[Field('product_id')]
    public int $productId;

    #[BelongsTo(Product::class, 'product_id')]
    public ?Product $product = null;

    #[Field('product_qty')]
    public int $productQuantity;

    #[Field('price_unit')]
    public float $priceUnit;
}