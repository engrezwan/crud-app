<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    

    public function index(){
            $products = Product::all();
          
        return view('admin.products.index', compact('products'));
    }

    public function create(){
        return view('admin.products.create');
    }

    public function store(Request $request){

   
        // Validate the request data
         $request->validate([
            'name' => 'required|string|max:255',
            'des' => 'nullable|string',
            'price' => 'required|numeric',
            'status' => 'required|boolean',
        ]);

        // Create a new product using the validated data
        Product::create([
            'status' => $request->status,
            'name' => $request->name,
            'description' => $request->des,
            'price' => $request->price,
            
        ]);

        // Redirect to the product list page with a success message
        return redirect()->route('product.list')->with('success', 'Product created successfully.');
    }


}
