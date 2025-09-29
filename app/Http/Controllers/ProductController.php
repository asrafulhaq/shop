<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Gallery;
use App\Models\Product;
use App\Models\Tag;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::latest() -> get();

        return view("backend.product.index", compact("products"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $brands = Brand::latest() -> get();
        $tags = Tag::latest() -> get();
        $categories = Category::latest() -> get();
        return view("backend.product.create", compact('brands', 'tags', 'categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       // validation 
       $request -> validate([
            "name"          => "required"
       ]);

       // slug checking 
      $name_check =  Product::where('name', $request -> name ) -> first();

      $product_slug = $this -> makeSlug($request -> name);
      if( $name_check ){
        $product_slug = $this -> makeSlug($request -> name ." ". rand(1,100));
      }


       // product data store
       $product = Product::create([
        "name"              => $request -> name,
        "slug"              => $product_slug,
        "subtitle"          => $request -> subtitle,
        "regular_price"     => $request -> regular_price,
        "sale_price"        => $request -> sale_price,
        "stock"             => $request -> stock,
        "rating"            => 5,
        "short_desc"        => $request -> short_desc,
        "long_desc"         => $request -> long_desc,
        "brand_id"          => $request -> brand,
       ]);

       // gallery upload 
       foreach( $request -> file('gallery') as $item  ){
            $file_name =  $this -> fileUpload($item, "media/product/");

            Gallery::create([
                "product_id"    => $product -> id, 
                "file_name"     => $file_name
            ]);
  
       }

       // category 
       $product -> categories() -> attach($request -> category);
       $product -> tags() -> attach($request -> tags);

       
       return back();

        

    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        return $product -> tags;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        //
    }
}
