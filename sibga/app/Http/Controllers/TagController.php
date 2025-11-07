<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use Carbon\Carbon;
use Illuminate\Http\Request;

class TagController extends Controller
{
    function tag(){
        $tags = Tag::all();
        return view('backend.tag.tag', [
            'tags'=>$tags,
        ]);
    }
    function tag_store(Request $request){
        foreach($request->tag_name as $tag){
            Tag::insert([
                'tag_name'=>$tag,
                'created_at'=>Carbon::now(),
            ]);
        }
        
        return back();
    }
}
