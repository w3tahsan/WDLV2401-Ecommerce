<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Color;
use App\Models\Product;
use App\Models\Tag;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    function new_products(){
        $new_products = Product::with('rel_to_inventories')->latest()->take(4)->get();

        return response()->json([
            'new_products'=>$new_products,
        ]);
    }

    function all_products(){
        $all_products = Product::with('rel_to_inventories')->latest()->get();

        return response()->json([
            'all_products' => $all_products,
        ]);
    }

    function product_details($id){
        $product_details = Product::with([
            'rel_to_inventories.rel_to_color',
            'rel_to_inventories.rel_to_size',
            'galleries',
        ])->find($id);
        
        $tagIds = explode(',', $product_details->tags);

        $tags = Tag::whereIn('id', $tagIds)->get();

        return response()->json([
            'product_details'=>$product_details,
            'tags'=>$tags
        ]);
    }

    function colors(){
        $colors = Color::all();

        return response()->json([
            'colors'=>$colors
        ]);
    }

    
}
