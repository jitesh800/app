<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProductModel;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class ProductController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:product-list', only: ['index']),
            new Middleware('permission:product-create', only: ['create']),
            new Middleware('permission:product-edit', only: ['edit']),
            new Middleware('permission:product-delete', only: ['delete']),
          
        ];
    } 
    public function index()
    {
        $products = ProductModel::all();
        return view('admin.products.index',compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.products.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validateData = $request->validate([
            'name'=> 'required',
        ]);
        $product = ProductModel::create($validateData);
        if($product){
            return redirect()->route('products.index')->with('success','product created successfully');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $products = ProductModel::findOrFail($id);
        return view('admin.products.edit',compact('products'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validateData = $request->validate([
            'name'=> 'required',
        ]);
       $products = ProductModel::findOrFail($id);
       $products->name = $request->name;
       $products->save();
       return redirect()->route('products.index')->with('success','product updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $products = ProductModel::findOrFail($id);
        $products->delete();
        return redirect()->route('products.index')->with('success','product deleted successfully');
    }
}
