<?php

namespace Obuchmann\OdooJsonRpc\Tests;

use Obuchmann\OdooJsonRpc\Attributes\BelongsTo;
use Obuchmann\OdooJsonRpc\Attributes\Field;
use Obuchmann\OdooJsonRpc\Attributes\HasMany;
use Obuchmann\OdooJsonRpc\Attributes\Model;
use Obuchmann\OdooJsonRpc\Odoo\OdooModel;
use Obuchmann\OdooJsonRpc\Odoo;
use Obuchmann\OdooJsonRpc\Tests\Models\Partner;
use Obuchmann\OdooJsonRpc\Tests\Models\PurchaseOrder;
use Obuchmann\OdooJsonRpc\Tests\Models\PurchaseOrderLine;

#[Model('sale.order')]
class SaleOrder extends OdooModel
{
    #[Field]
    public string $name;

    #[HasMany(SaleOrderLine::class, 'order_line')]
    public array $order_line;

    #[BelongsTo(ResPartner::class, 'partner_id')]
    public ResPartner $partner_id;
}

#[Model('sale.order.line')]
class SaleOrderLine extends OdooModel
{
    #[Field]
    public string $name;
}

#[Model('res.partner')]
class ResPartner extends OdooModel
{
    #[Field]
    public string $name;
}


class HydrateRelationsTest extends TestCase
{

    public function testHydrateHasMany()
    {
        $odoo = $this->getOdooClientMock();

        $odoo->expects($this->exactly(2))
            ->method('execute')
            ->withConsecutive(
                [$this->equalTo('sale.order'), $this->equalTo('read'), $this->anything()],
                [$this->equalTo('sale.order.line'), $this->equalTo('read'), $this->anything()]
            )
            ->willReturnOnConsecutiveCalls(
                [
                    [
                        'id' => 1,
                        'name' => 'SO001',
                        'order_line' => [10, 11]
                    ]
                ],
                [
                    [
                        'id' => 10,
                        'name' => 'Line 1'
                    ],
                    [
                        'id' => 11,
                        'name' => 'Line 2'
                    ]
                ]
            );


        OdooModel::boot(new Odoo($odoo));

        $order = SaleOrder::find(1);

        $this->assertInstanceOf(SaleOrder::class, $order);
        $this->assertCount(2, $order->order_line);
        $this->assertInstanceOf(SaleOrderLine::class, $order->order_line[0]);
        $this->assertEquals(10, $order->order_line[0]->id);
        $this->assertEquals('Line 1', $order->order_line[0]->name);
    }

    public function testHydrateBelongsTo()
    {
        $odoo = $this->getOdooClientMock();

        $odoo->expects($this->exactly(2))
            ->method('execute')
            ->withConsecutive(
                [$this->equalTo('sale.order'), $this->equalTo('read'), $this->anything()],
                [$this->equalTo('res.partner'), $this->equalTo('read'), $this->anything()]
            )
            ->willReturnOnConsecutiveCalls(
                [
                    [
                        'id' => 1,
                        'name' => 'SO001',
                        'partner_id' => [1, 'Test Partner']
                    ]
                ],
                [
                    [
                        'id' => 1,
                        'name' => 'Test Partner'
                    ]
                ]
            );


        OdooModel::boot(new Odoo($odoo));

        $order = SaleOrder::find(1);

        $this->assertInstanceOf(SaleOrder::class, $order);
        $this->assertInstanceOf(ResPartner::class, $order->partner_id);
        $this->assertEquals(1, $order->partner_id->id);
        $this->assertEquals('Test Partner', $order->partner_id->name);
    }
}