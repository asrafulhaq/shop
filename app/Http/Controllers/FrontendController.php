<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

class FrontendController extends Controller
{
    public function showShopPage($slug = null){

        $route = Route::current();
        $nameRoute =  $route -> getName();


        // get shop page regular data 
        $products = Product::latest() -> get();
        $category = Category::latest() -> get();
        $tags     = Tag::latest() -> get();
        $brands     = Brand::latest() -> get();

        // get category with product 
        if($slug){

            if( $nameRoute == "category.product" ){
                $products = Category::where('slug', $slug) -> first() -> products;
            }else if($nameRoute == "brand.product"){
                $products = Brand::where('slug', $slug) -> first() -> products;
            }else if($nameRoute == "tag.product"){
                $products = Tag::where('slug', $slug) -> first() -> products;
            }

        }
        





        return view('frontend.pages.shop', compact('products', 'category', 'brands', 'tags'));
    }


    public function showSingleProduct($slug){

        $product = Product::where('slug', $slug) -> first();

        $related_products = Category::find($product -> categories[0] -> id) -> products;

        return view('frontend.pages.single-product', compact('product', 'related_products'));

    }


   
}
