<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSupplierRequest;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Inertia\Inertia;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Supplier::class);

        $kw = (string) $request->string('keyword')?->trim();

        $suppliers = Supplier::query()
            ->when($kw, fn($q) =>
                $q->where('name', 'like', "%{$kw}%")
                  ->orWhere('note', 'like', "%{$kw}%")
            )
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('Suppliers/Index', [
            'suppliers' => $suppliers,
            'filters'   => ['keyword' => $kw],
            'can'       => [
                'create' => $request->user()->can('create', Supplier::class),
            ],
        ]);
    }

    public function create()
    {
        $this->authorize('create', Supplier::class);
        return Inertia::render('Suppliers/Create');
    }

    public function store(StoreSupplierRequest $request)
    {
        $this->authorize('create', Supplier::class);

        $supplier = Supplier::create($request->validated());

        return redirect()
            ->route('suppliers.show', $supplier)
            ->with('success', '仕入先を登録しました');
    }

    public function show(Supplier $supplier)
    {
        $this->authorize('view', $supplier);

        return Inertia::render('Suppliers/Show', [
            'supplier' => $supplier,
            'can' => [
                'update' => request()->user()->can('update', $supplier),
                'delete' => request()->user()->can('delete', $supplier),
            ],
        ]);
    }

    public function edit(Supplier $supplier)
    {
        $this->authorize('update', $supplier);

        return Inertia::render('Suppliers/Edit', [
            'supplier' => $supplier,
        ]);
    }

    public function update(StoreSupplierRequest $request, Supplier $supplier)
    {
        $this->authorize('update', $supplier);

        $supplier->update($request->validated());

        return redirect()
            ->route('suppliers.show', $supplier)
            ->with('success', '仕入先を更新しました');
    }

    public function destroy(Supplier $supplier)
    {
        $this->authorize('delete', $supplier);

        $supplier->delete();

        return redirect()
            ->route('suppliers.index')
            ->with('success', '仕入先を削除しました');
    }
}
