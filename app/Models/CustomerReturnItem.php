<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerReturnItem extends Model
{
    protected $fillable = ['customer_return_id','sale_item_id','product_id','product_variant_id','product_name','quantity','unit_price','total'];
    protected function casts(): array { return ['quantity' => 'decimal:3', 'unit_price' => 'decimal:2', 'total' => 'decimal:2']; }
    public function customerReturn(): BelongsTo { return $this->belongsTo(CustomerReturn::class); }
    public function saleItem(): BelongsTo { return $this->belongsTo(SaleItem::class); }
}
