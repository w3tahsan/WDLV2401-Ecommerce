<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Color;
use App\Models\Inventory;
use App\Models\Product;
use App\Models\Size;
use App\Models\SubCategory;
use App\Models\Tag;
use App\Models\Thumbnail;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class ProductController extends Controller
{
    function add_product(){
        $categories = Category::all();
        $subcategories = SubCategory::all();
        $tags = Tag::all();
        return view('backend.product.add', [
            'categories'=>$categories,
            'subcategories'=>$subcategories,
            'tags'=>$tags,
        ]);
    }

    function getSubcategory(Request $request){
        $str = '<option value="">Select Sub Category</option>';
        $subcat =  SubCategory::where('category_id', $request->category_id)->get();
        foreach($subcat as $sub){
            $str .= '<option value="'.$sub->id.'">'.$sub->subcategory_name.'</option>';
        }
        echo $str;
    }

    function store_product(Request $request){
        $tags = implode(',', $request->tag);

        $photo = $request->preview;
        $extension = $photo->extension();
        $file_name = uniqid().'.'.$extension;
        $manager = new ImageManager(new Driver());
        $image = $manager->read($photo);
        $image->scale(width: 700);
        $image->save(public_path('uploads/product/preview/'.$file_name));

       $product_id = Product::insertGetId([
            'sku'=>random_int(100000,1000000),
            'product_name'=>$request->product_name,
            'product_name'=>$request->product_name,
            'slug'=>Str::lower(str_replace(' ', '-', $request->product_name)).'-'.random_int(60000000, 70000000),
            'discount'=>$request->discount,
            'category_id'=>$request->category_id,
            'subcategory_id'=>$request->subcategory_id,
            'tags'=>$tags,
            'short_desp'=>$request->short_desp,
            'long_desp'=>$request->long_desp,
            'preview'=>$file_name,
            'created_at'=>Carbon::now(),
       ]);

       foreach($request->thumbs as $thumb){
            $extension2 = $thumb->extension();
            $file_name2 = uniqid().'.'.$extension2;
            $manager = new ImageManager(new Driver());
            $image = $manager->read($thumb);
            $image->scale(width: 700);
            $image->save(public_path('uploads/product/thumbnails/'.$file_name2));

            Thumbnail::insert([
                'product_id'=>$product_id,
                'thumb'=>$file_name2,
            ]);
       }

       return back()->with('success', 'New Product Added!');
    }

    function product_list(){
        $products = Product::all();
        return view('backend.product.list', [
            'products'=>$products,
        ]);
    }

    function product_delete($id){
        //preview
        $preview_image = Product::find($id);
        $prev_from = public_path('uploads/product/preview/'.$preview_image->preview);
        unlink($prev_from);
        Product::find($id)->delete();

        //thumbnails
        $thumb_image = Thumbnail::where('product_id', $id)->get();
        foreach($thumb_image as $thumb){
            $thumb_from = public_path('uploads/product/thumbnails/'.$thumb->thumb);
            unlink($thumb_from);
            Thumbnail::find($thumb->id)->delete();
        }
        
        return back();
    }

    function variation(){
        $colors = Color::all();
        $sizes = Size::all();
        return view('backend.product.variation', [
            'colors'=>$colors,
            'sizes'=>$sizes,
        ]);
    }

    function color_store(Request $request){
        Color::insert([
            'color_name'=>$request->color_name,
            'color_code'=>$request->color_code,
        ]);
        return back();
    }
    function size_store(Request $request){
        Size::insert([
            'size_name'=>$request->size_name,
        ]);
        return back();
    }

    function inventory($id){
        $colors = Color::all();
        $sizes = Size::all();
        $product_info = Product::find($id);
        $inventories =  Inventory::where('product_id', $id)->get();
        return view('backend.product.inventory', [
            'product_info'=>$product_info,
            'colors'=>$colors,
            'sizes'=>$sizes,
            'inventories'=>$inventories,
        ]);
    }

    function inventory_store(Request $request, $id){
        $product = Product::find($id);

        if(Inventory::where('product_id', $id)->where('color_id', $request->color_id)->where('size_id', $request->size_id)->exists()){
            Inventory::where('product_id', $id)->where('color_id', $request->color_id)->where('size_id', $request->size_id)->increment('quantity', $request->quantity);
            return back();
        } 
        else{
            Inventory::insert([
                'product_id'=>$id,
                'color_id'=>$request->color_id,
                'size_id'=>$request->size_id,
                'price'=>$request->price,
                'discount_price'=>$request->price - ($request->price * $product->discount / 100),
                'quantity'=>$request->quantity,
            ]);
    
            return back();
        }

    }


}
