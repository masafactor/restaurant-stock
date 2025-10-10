<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseOrderLine extends Model
{
     use HasFactory;
     
    protected $fillable = ['purchase_order_id','item_id','qty','received_qty', 'unit_cost','line_total'];

     protected $casts = [
        'qty'          => 'decimal:3',
        'received_qty' => 'decimal:3',   // ← 追加
        'unit_cost'    => 'decimal:4',
        'line_total'   => 'decimal:2',
    ];

    public function purchaseOrder(){ return $this->belongsTo(PurchaseOrder::class); }
    public function item(){ return $this->belongsTo(Item::class); }

        // 便利アクセサ（任意）
    public function getRemainingQtyAttribute(): float
    {
        return max(0, (float)$this->qty - (float)$this->received_qty);
    }
    
}
