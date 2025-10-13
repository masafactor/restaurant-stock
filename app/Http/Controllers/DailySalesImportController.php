<?php

namespace App\Http\Controllers;

use App\Http\Requests\ImportDailySalesRequest;
use App\Models\DailySale;
use App\Models\MenuItem;
use App\Models\StockMovement;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

class DailySalesImportController extends Controller
{
    use AuthorizesRequests;

    public function page()
    {
        // $this->authorize('viewAny', DailySale::class);

    // 実行可否をフロントに渡す（任意）
    return Inertia::render('DailySales/Import', [
        'title'     => '売上CSVインポート',
        'canImport' => Gate::allows('create', DailySale::class),
    ]);
    
    }

    public function import(ImportDailySalesRequest $request)
    {
        //  $this->authorize('create', DailySale::class);

        $soldAt = $request->date('sold_at');
        $source = $request->input('source');
        $path   = $request->file('file')->getRealPath();

        $rows = [];
        if (($h = fopen($path, 'r')) !== false) {
            while (($data = fgetcsv($h)) !== false) {
                [$menuItemId, $qty] = [$data[0] ?? null, $data[1] ?? null];
                if (!is_numeric($menuItemId) || !is_numeric($qty)) continue;
                $rows[] = ['menu_item_id'=>(int)$menuItemId, 'qty_sold'=>(float)$qty];
            }
            fclose($h);
        }

        DB::transaction(function () use ($rows, $soldAt, $source) {
            foreach ($rows as $r) {
                $sale = \App\Models\DailySale::firstOrNew([
                    'sold_at' => $soldAt,
                    'menu_item_id' => $r['menu_item_id'],
                ]);
                $sale->qty_sold = ($sale->qty_sold ?: 0) + $r['qty_sold'];
                $sale->source = $sale->source ?: $source;
                $sale->save();

                $menu = \App\Models\MenuItem::with('ingredients.item:id,standard_cost')->find($r['menu_item_id']);
                foreach ($menu->ingredients as $ing) {
                    $waste = $ing->wastage_rate ? (1 - ($ing->wastage_rate / 100)) : 1;
                    $need  = ($ing->qty / max($waste, 0.000001)) * $r['qty_sold'];
                    \App\Models\StockMovement::create([
                        'item_id'   => $ing->item_id,
                        'type'      => 'consume',
                        'qty'       => $need,
                        'unit_cost' => $ing->item->standard_cost,
                        'moved_at'  => $soldAt,
                        'note'      => "Daily sales consume for menu #{$menu->id}",
                    ]);
                }
            }
        });

        return redirect()
            ->route('daily-sales.import.page')
            ->with('success', count($rows) . ' 件をインポートしました。');
    }

}