<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePurchaseOrderRequest;
use App\Models\Item;
use App\Models\Location;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderLine;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class PurchaseOrderController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', PurchaseOrder::class);

        $kw     = (string) $request->string('keyword')?->trim();
        $status = (string) $request->string('status')?->trim(); // 例: draft/submitted/received/closed

        $orders = PurchaseOrder::query()
            // supplier はモデルの $with で自動ロード
            ->when($kw, fn($q) =>
                $q->whereHas('supplier', fn($s) => $s->where('name', 'like', "%{$kw}%"))
            )
            ->status($status)      // ← 追加（モデルのスコープを活用）
            ->orderByDesc('id')
            ->paginate(20);

        return Inertia::render('PurchaseOrders/Index', [
            'orders'  => $orders,
            'filters' => ['keyword' => $kw, 'status' => $status],
            'can'     => [
                'create' => $request->user()->can('create', PurchaseOrder::class),
            ],
        ]);
    }

    public function create()
    {
        $this->authorize('create', PurchaseOrder::class);

        return Inertia::render('PurchaseOrders/Create', [
            'suppliers' => Supplier::orderBy('name')->get(['id','name']),
            'items'     => Item::orderBy('name')->get(['id','sku','name','standard_cost']),
        ]);
    }

    public function store(StorePurchaseOrderRequest $request)
    {
        $data = $request->validated();

        DB::transaction(function () use ($data) {
            /** @var PurchaseOrder $po */
            $po = PurchaseOrder::create([
                'supplier_id' => $data['supplier_id'],
                'ordered_at'  => $data['ordered_at'] ?? now(),
                'expected_at' => $data['expected_at'] ?? null,
                // status はモデル booted() で自動的に draft
                'note'        => $data['note'] ?? null,
            ]);

            foreach (($data['lines'] ?? []) as $ln) {
                PurchaseOrderLine::create([
                    'purchase_order_id' => $po->id,
                    'item_id'    => $ln['item_id'],
                    'qty'        => $ln['qty'],
                    'unit_cost'  => $ln['unit_cost'],
                    'line_total' => round($ln['qty'] * $ln['unit_cost'], 2),
                ]);
            }
            $po->recalcTotal();
        });

        return redirect()->route('purchase-orders.index')->with('success', '発注を登録しました');
    }

    public function show(PurchaseOrder $purchase_order)
    {
        $this->authorize('view', $purchase_order);

        // lines.item だけ追加ロード（supplier は $with 済み）
        $purchase_order->load(['lines.item']);

        // Vue 側での分岐が楽になるよう状態フラグも一緒に渡す
        return Inertia::render('PurchaseOrders/Show', [
            'order' => [
                ...$purchase_order->toArray(),
                'isDraft'     => $purchase_order->isDraft(),
                'isSubmitted' => $purchase_order->isSubmitted(),
                'isReceived'  => $purchase_order->isReceived(),
                'isClosed'    => $purchase_order->isClosed(),
            ],
            'locations' => Location::where('is_active', true)->orderBy('name')->get(['id','name']),
            'can' => [
                'update'  => request()->user()->can('update',  $purchase_order),
                'delete'  => request()->user()->can('delete',  $purchase_order),
                'submit'  => request()->user()->can('submit',  $purchase_order),
                'receive' => request()->user()->can('receive', $purchase_order),
                'close'   => request()->user()->can('close',   $purchase_order),
            ],
        ]);
    }

    public function edit(PurchaseOrder $purchase_order)
    {
        $this->authorize('update', $purchase_order);

        $purchase_order->load(['lines.item']);

        return Inertia::render('PurchaseOrders/Edit', [
            'order'     => $purchase_order,
            'suppliers' => Supplier::orderBy('name')->get(['id','name']),
            'items'     => Item::orderBy('name')->get(['id','sku','name','standard_cost']),
        ]);
    }

    public function update(StorePurchaseOrderRequest $request, PurchaseOrder $purchase_order)
    {
        $data = $request->validated();

        DB::transaction(function () use ($purchase_order, $data) {
            $purchase_order->update([
                'supplier_id' => $data['supplier_id'],
                'ordered_at'  => $data['ordered_at'] ?? $purchase_order->ordered_at,
                'expected_at' => $data['expected_at'] ?? $purchase_order->expected_at,
                'note'        => $data['note'] ?? $purchase_order->note,
            ]);

            if (isset($data['lines'])) {
                $purchase_order->lines()->delete();
                foreach ($data['lines'] as $ln) {
                    PurchaseOrderLine::create([
                        'purchase_order_id' => $purchase_order->id,
                        'item_id'    => $ln['item_id'],
                        'qty'        => $ln['qty'],
                        'unit_cost'  => $ln['unit_cost'],
                        'line_total' => round($ln['qty'] * $ln['unit_cost'], 2),
                    ]);
                }
            }
            $purchase_order->recalcTotal();
        });

        return redirect()->route('purchase-orders.show', $purchase_order)->with('success', '発注を更新しました');
    }

    public function destroy(PurchaseOrder $purchase_order)
    {
        $this->authorize('delete', $purchase_order);

        $purchase_order->delete();

        return redirect()->route('purchase-orders.index')->with('success', '発注を削除しました');
    }

    // ---- 状態遷移 ----

    public function submit(PurchaseOrder $purchase_order)
{
    $this->authorize('submit', $purchase_order);

    $purchase_order->update(['status' => PurchaseOrder::STATUS_SUBMITTED]);

    return redirect()
        ->route('purchase-orders.show', $purchase_order)
        ->with('success', '発注を提出しました');
}

public function receive(Request $request, PurchaseOrder $purchase_order)
{
    $this->authorize('receive', $purchase_order);

    $data = $request->validate([
        'location_id'     => ['required','exists:locations,id'],
        'moved_at'        => ['nullable','date'],
        'note'            => ['nullable','string','max:1000'],
        // ★ 行ごとの受入数量を受け取る
        'lines'           => ['required','array'],
        'lines.*.id'      => ['required','exists:purchase_order_lines,id'],
        'lines.*.qty'     => ['required','numeric','min:0'],
    ]);

    DB::transaction(function () use ($purchase_order, $data) {
        $purchase_order->load('lines');

        $byId = collect($data['lines'])->keyBy('id');
        $movedAt = $data['moved_at'] ?? now()->toDateString();
        $note    = $data['note'] ?? "PO#{$purchase_order->id} 受入";

        foreach ($purchase_order->lines as $line) {
            // 入力された今回受入数量（なければ0）
            $reqQty = (float) ($byId[$line->id]['qty'] ?? 0);
            if ($reqQty <= 0) continue;

            // 受入可能上限（残数）
            $remaining = max(0, (float)$line->qty - (float)$line->received_qty);

            // 入力超過は切り詰める
            $apply = min($reqQty, $remaining);
            if ($apply <= 0) continue;

            // 在庫移動（受入）
            DB::table('stock_movements')->insert([
                'item_id'     => $line->item_id,
                'location_id' => $data['location_id'],
                'type'        => 'receive',
                'qty'         => $apply,
                'unit_cost'   => $line->unit_cost,
                'moved_at'    => $movedAt,
                'note'        => $note,
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);

            // 行の受入済数量を積み上げ
            $line->increment('received_qty', $apply);
        }

        // 全行が受入完了なら received、未完なら submitted のまま
        $freshLines = $purchase_order->lines()->get();
        $allReceived = $freshLines->every(
            fn ($l) => (float)$l->received_qty >= (float)$l->qty
        );

        $purchase_order->update([
            'status'      => $allReceived ? PurchaseOrder::STATUS_RECEIVED : PurchaseOrder::STATUS_SUBMITTED,
            'received_at' => $allReceived ? $movedAt : $purchase_order->received_at,
        ]);
    });

    return redirect()
        ->route('purchase-orders.show', $purchase_order)
        ->with('success', '受入を登録しました');
}



public function close(PurchaseOrder $purchase_order)
{
    $this->authorize('close', $purchase_order);

    $purchase_order->update(['status' => PurchaseOrder::STATUS_CLOSED]);

    return redirect()
        ->route('purchase-orders.show', $purchase_order)
        ->with('success', '発注をクローズしました');
}
}
