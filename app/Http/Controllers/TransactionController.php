<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $product = Product::find($validated['product_id']);

        if($product->stock < $validated['quantity']){
            return response()->json([
                'message' => 'Stock is not enough',
            ]);
        }

        DB::transaction(function () use($product, $validated, &$transaction) {
            $totalPrice = $product->price * $validated['quantity'];

            $transaction = Transaction::create([
                'product_id' => $product->id,
                'quantity' => $validated['quantity'],
                'total_pricee' => $totalPrice
            ]);

            $product->decrement('stock', $validated['quantity']);
        });

        return response()->json([
            'message' => "Transaction has been successfully made",
            'transaction' => $transaction
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
