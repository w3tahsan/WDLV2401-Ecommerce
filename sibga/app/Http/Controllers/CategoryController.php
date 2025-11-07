<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\SubCategory;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    function add_category(){
        $categories = Category::all();
        return view('backend.category.add_category', [
            'categories'=>$categories,
        ]);
    }
    function store_category(Request $request){

        $request->validate([
            'category_name'=>['required', 'unique:categories'],
            'category_image'=>['required', 'mimes:jpg,png', 'max:1024'],
        ]);

        $image = $request->category_image;
        $extension = $image->extension();
        $file_name = uniqid().'.'.$extension;

        $manager = new ImageManager(new Driver());
        $image = $manager->read($image);
        $image->scale(200,200);
        $image->save(public_path('uploads/category/'.$file_name));

        Category::insert([
            'category_name'=>$request->category_name,
            'category_image'=>$file_name,
            'slug'=>Str::lower(str_replace(' ', '-', $request->category_name)).'-'.random_int(60000000, 70000000),
            'created_at'=>Carbon::now(),
        ]);
        return back()->with('success', 'New Category Added');
    }

    function edit_category($id){
        $category = Category::find($id);
        return view('backend.category.edit', [
            'category'=>$category,
        ]);
    }

    function update_category(Request $request, $id){
        $category = Category::find($id);
        $delete_from = public_path('uploads/category/'.$category->category_image);
        unlink($delete_from);

        $image = $request->category_image;
        $extension = $image->extension();
        $file_name = uniqid().'.'.$extension;

        $manager = new ImageManager(new Driver());
        $image = $manager->read($image);
        $image->scale(200,200);
        $image->save(public_path('uploads/category/'.$file_name));

        Category::find($id)->update([
            'category_name'=>$request->category_name,
            'category_image'=>$file_name,
            'slug'=>Str::lower(str_replace(' ', '-', $request->category_name)).'-'.random_int(60000000, 70000000),
        ]);
        return redirect()->route('add.category');

    }

    function delete_category($id){
        $category = Category::find($id);
        if($category->category_name != 'Uncategorized'){
            Category::find($id)->delete();
            return back();
        }
        return back();
        
    }

    function trash_category(){
        $trashed = Category::onlyTrashed()->get();
        return view('backend.category.trash', [
            'trashed'=>$trashed,
        ]);
    }

    function restore_category($id){
        Category::onlyTrashed()->find($id)->restore();
        return back();
    }

    function pdelete_category($id){
        $category = Category::onlyTrashed()->find($id);
        $delete_from = public_path('uploads/category/'.$category->category_image);
        unlink($delete_from);

        $subcate =  SubCategory::where('category_id', $id)->get();

        foreach($subcate as $sub){
            SubCategory::find($sub->id)->update([
                'category_id'=>13,
            ]);
        }
        Category::onlyTrashed()->find($id)->forceDelete();
        return back()->with('del_success', 'Category Deleted Permanently');
    }

    // sub category
    function store_subcategory(Request $request){
        SubCategory::insert([
            'category_id'=>$request->category,
            'subcategory_name'=>$request->subcategory_name,
            'created_at'=>Carbon::now(),
        ]);
        return back();
    }

    function edit_subcategory($id){
        $categories = Category::all();
        $subcategory = SubCategory::find($id);
        return view('backend.category.edit_sub', [
            'categories'=>$categories,
            'subcategory'=>$subcategory,
        ]);
    }

    function update_subcategory(Request $request, $id){
        SubCategory::find($id)->update([
            'category_id'=>$request->category,
            'subcategory_name'=>$request->subcategory_name,
        ]);
        return redirect()->route('add.category');
    }

}
