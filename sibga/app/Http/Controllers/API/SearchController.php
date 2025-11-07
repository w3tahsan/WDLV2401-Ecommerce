<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    function search (Request $request){
        $categoryIds = $request->input('category_ids', []);
        $colorIds = $request->input('colors_ids', []);
        $minPrice = $request->input('min_price', 0);
        $maxPrice = $request->input('max_price', 500000);

        $query = Product::query();

        if(!empty($categoryIds)){
            $query->whereIn('category_id', $categoryIds);
        }

        if(!empty($colorIds) || $minPrice > 0 || $maxPrice < 500000){
            $query->whereHas('rel_to_inventories', function($q) use ($colorIds, $minPrice, $maxPrice){
                $q->whereBetween('discount_price', [$minPrice, $maxPrice]);
                if(!empty($colorIds)){
                    $q->whereIn('color_id', $colorIds);
                }
            });
        }

        $query->whereHas('rel_to_inventories', function ($q) use ($colorIds, $minPrice, $maxPrice) {
            $q->whereBetween('discount_price', [$minPrice, $maxPrice]);
            if (!empty($colorIds)) {
                $q->whereIn('color_id', $colorIds);
            }
        });


        $products = $query->with('rel_to_inventories')->get();
        return response()->json([
            'products'=> $products,
        ]);

    }
}
