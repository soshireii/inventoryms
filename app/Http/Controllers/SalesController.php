<?php

namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\Sales;
use Illuminate\Http\Request;

class SalesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;
        $sales = Sales::with(['product','supplier'])->when($search, function($query) use ($search){
            $query->whereHas('product', function($q) use ($search){
                $q->where('product_name', 'like', "%{$search}%");
            })->orWhereHas('supplier', function($q) use ($search){
                $q->where('fname', 'like', "%{$search}%")
                ->orWhere('lname', 'like', "%{$search}%");
            })->orWhere('quantity', 'like', "%{$search}%")
            ->orWhere('total_sales', 'like', "%{$search}%");
        })->get();
        return view('sales.index', compact('sales', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $products = Product::all();
        $suppliers = Supplier::all();
        return view('sales.create', compact('products','suppliers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $product = Product::findOrFail($request->product_id);
        Sales::create([
            'product_id' => $request->product_id,
            'supplier_id' => $request->supplier_id,
            'quantity' => $request->quantity,
            'total_sales' => $product->price * $request->quantity,
        ]);
        $product->stock -= $request->quantity;
        $product->save();
        return redirect()->route('sales.index')->with('success', 'Sales added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Sales $sales)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $sales = Sales::findOrFail($id);
        $products = Product::all();
        $suppliers = Supplier::all();
        return view('sales.edit', compact('sales', 'products','suppliers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $sale = Sales::findOrFail($id);
        $product = Product::findOrFail($request->product_id);
        $upd_quantity = $request->quantity - $sale->quantity;
        $sale->update([
            'product_id' => $request->product_id,
            'supplier_id' => $request->supplier_id,
            'quantity' => $request->quantity,
            'total_sales' => $product->price * $request->quantity,
        ]);
        $product->stock -= $upd_quantity;
        $product->save();
        return redirect()->route('sales.index')->with('success', 'Sales updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $sale = Sales::findOrFail($id);
        $sale->delete();
        return redirect()->route('sales.index')->with('success', 'Sales deleted successfully.');
    }
}
