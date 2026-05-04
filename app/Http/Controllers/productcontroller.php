<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class productcontroller extends Controller
{
    public function index(Request $request)
{
    $search = $request->query('search', '');
    $status = $request->query('status', 'all');

    $product = Product::query();

    if ($search) {
        $product->where(function ($query) use ($search) {
            $query->where('name', 'like', "%$search%")
                  ->orWhere('price', 'like', "%$search%")
                  ->orWhere('discount', 'like', "%$search%");
        });
    }

    if ($status == 'out_of_stock') {
        $product->where('quantity', 0);
    } elseif ($status == 'low_stock') {
        $product->where('quantity', '>', 0)
                ->where('quantity', '<=', 5);
    } elseif ($status == 'in_stock') {
        $product->where('quantity', '>', 5);
    }


    $product = $product->paginate(5);

    return view('viewproduct', compact('product', 'search', 'status'));
}
    public function create(){
        return view('addproduct');
    }
    public function save(Request $request){
        $request->validate([
            'name'=>'required',
            'price'=>'required|numeric|min:1',
            'quantity'=>'required|integer|min:0',
            'discount'=>'integer|between:0,100'
        ],[
            'name.required'=>'Name required.',
            'price.required'=>'Price required.',
            'price.numeric'=>'Price should be in numbers.',
            'price.min'=>'Minumum 1 number is required.',
            'quantity.required'=>'Quantity is required.',
            'quantity.integer'=>'Quantity should be in integer.',
            'quantity.min'=>'Minumum quantity required.',
            'discount.integer'=>'Discount should be in integer.',
            'discount.between'=>'Should be between 0-100.'
        ]);

        $price = $request->price;
        $quantity = $request->quantity;
        $discount = $request->discount ?? 0;
        $total = $price * $quantity;
        $discount_amount = ($total * $discount) / 100;
        $final_price = $total - $discount_amount;

        Product::create([
        'name' => $request->name,
        'price' => $price,
        'quantity' => $quantity,
        'discount' => $discount,
        'final_price' => $final_price
        ]);
        return redirect('/product')->with('success','Product added successfully.');
    }
    public function edit($id){
        $product=Product::findOrFail($id);
        return view('editproduct',compact('product'));
    }
    public function update(Request $request,$id){
        $product=Product::find($id);
        $product->update($request->all()); 

        return redirect('/product')->with('success','Updated successfully.');
    }
    public function delete($id){
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect('/product');
    }
}

