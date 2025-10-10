<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    use HasFactory;

    const STATUS_DRAFT     = 'draft';
    const STATUS_SUBMITTED = 'submitted';
    const STATUS_RECEIVED  = 'received';
    const STATUS_CLOSED    = 'closed';

    protected $fillable = [
        'supplier_id','status','ordered_at','expected_at','received_at','total','note'
    ];

    
    protected $casts = [
        'ordered_at'  => 'date',
        'expected_at' => 'date',
        'received_at' => 'date',
        'total'       => 'decimal:2',
    ];

    /** 状態の初期化 */
    protected static function booted()
    {
        static::creating(function ($po) {
            $po->status = $po->status ?? self::STATUS_DRAFT; // ← ② 新規作成時に draft 固定
        });
    }



    public function supplier(){ return $this->belongsTo(Supplier::class); }
    public function lines(){ return $this->hasMany(PurchaseOrderLine::class); }

    /** 合計を再計算 */
    public function recalcTotal(): void
    {
        $this->total = $this->lines()->sum('line_total');
        $this->save();
    }

    // ---------- 状態判定 ----------
    public function isDraft(): bool     { return $this->status === self::STATUS_DRAFT; }
    public function isSubmitted(): bool { return $this->status === self::STATUS_SUBMITTED; }
    public function isReceived(): bool  { return $this->status === self::STATUS_RECEIVED; }
    public function isClosed(): bool    { return $this->status === self::STATUS_CLOSED; }

        // ---------- スコープ ----------
    public function scopeStatus($q, ?string $status)
    {
        return $status ? $q->where('status', $status) : $q;
    }

    // ---------- N+1防止（任意） ----------
    protected $with = ['supplier']; // 一覧で常に supplier を読ませたいなら

}
