<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMenuItemRequest;
use App\Models\MenuItem;
use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;

class MenuItemController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', MenuItem::class);

        $kw = (string) $request->string('keyword')?->trim();

        $menuItems = MenuItem::query()
            ->with('category')
            ->when($kw, fn($q) =>
                $q->where('name', 'like', "%{$kw}%")
            )
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('MenuItems/Index', [
            'menuItems' => $menuItems,
            'filters'   => ['keyword' => $kw],
            'can'       => [
                'create' => $request->user()->can('create', MenuItem::class),
            ],
        ]);
    }

    public function create()
    {
        $this->authorize('create', MenuItem::class);

        return Inertia::render('MenuItems/Create', [
            'categories' => Category::orderBy('name')->get(['id', 'name']),
            'items'      => Item::orderBy('name')->get(['id', 'sku', 'name', 'standard_cost']),
        ]);
    }

    public function store(StoreMenuItemRequest $request)
    {
        $this->authorize('create', \App\Models\MenuItem::class);

        $data = $request->validated();

        DB::transaction(function () use ($data) {
            $menu = MenuItem::create([
                'name'        => $data['name'],
                'category_id' => $data['category_id'] ?? null,
                'price'       => $data['price'] ?? null,
                'is_active'   => $data['is_active'] ?? true,
                'cost'        => 0,
            ]);

            foreach ($data['ingredients'] ?? [] as $ing) {
                DB::table('recipe_ingredients')->insert([
                    'menu_item_id' => $menu->id,
                    'item_id'      => $ing['item_id'],
                    'qty'          => $ing['qty'],
                    'wastage_rate' => $ing['wastage_rate'] ?? null,
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ]);
            }

            $menu->update(['cost' => $menu->calcCost()]);
        });

        return redirect()->route('menu-items.index')->with('success', 'メニューを登録しました');
    }



    public function show(MenuItem $menu_item)
    {
        $this->authorize('view', $menu_item);

        $menu_item->load(['category', 'ingredients.item']);

        return Inertia::render('MenuItems/Show', [
            'menu' => $menu_item,
            'can'  => [
                'update' => request()->user()->can('update', $menu_item),
                'delete' => request()->user()->can('delete', $menu_item),
            ],
        ]);
    }

    public function edit(MenuItem $menu_item)
    {
        $this->authorize('update', $menu_item);

        $menu_item->load(['ingredients.item']);

        return Inertia::render('MenuItems/Edit', [
            'menu'       => $menu_item,
            'categories' => Category::orderBy('name')->get(['id', 'name']),
            'items'      => Item::orderBy('name')->get(['id', 'sku', 'name', 'standard_cost']),
        ]);
    }


    public function update(StoreMenuItemRequest $request, MenuItem $menu_item)
    {
        $this->authorize('update', $menu_item);

        $data = $request->validated();

        DB::transaction(function () use ($menu_item, $data) {
            $menu_item->update([
                'name'        => $data['name'],
                'category_id' => $data['category_id'] ?? null,
                'price'       => $data['price'] ?? null,
                'is_active'   => $data['is_active'] ?? true,
            ]);

            DB::table('recipe_ingredients')->where('menu_item_id', $menu_item->id)->delete();

            foreach ($data['ingredients'] ?? [] as $ing) {
                DB::table('recipe_ingredients')->insert([
                    'menu_item_id' => $menu_item->id,
                    'item_id'      => $ing['item_id'],
                    'qty'          => $ing['qty'],
                    'wastage_rate' => $ing['wastage_rate'] ?? null,
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ]);
            }

            $menu_item->update(['cost' => $menu_item->calcCost()]);
        });

        return redirect()->route('menu-items.show', $menu_item)->with('success', 'メニューを更新しました');
    }
      public function destroy(MenuItem $menu_item)
    {
        $this->authorize('delete', $menu_item);

        $menu_item->delete();

        return redirect()->route('menu-items.index')->with('success', 'メニューを削除しました');
    }

    public function recalcCost(MenuItem $menu_item)
    {
        $this->authorize('update', $menu_item);
        $menu_item->recalcCost(); // ← 既存のrecalcCost()を呼ぶ
        return redirect()
            ->route('menu-items.show', $menu_item)
            ->with('success', '原価を再計算して保存しました');
    }

}
  

