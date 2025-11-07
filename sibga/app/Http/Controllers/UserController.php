<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class UserController extends Controller
{
    function edit_profile(){
        return view('backend.users.edit_profile');
    }

    function update_profile(Request $raquest){
        User::find(Auth::id())->update([
            'name'=>$raquest->name,
            'email'=>$raquest->email,
        ]);
        return back()->with('success', 'Profile Update success');
    }

    function update_password(Request $request){
        $request->validate([
            'current_password'=>'required',
            'password'=>['required','confirmed', Password::min(8)
            ->letters()
            ->mixedCase()
            ->numbers()
            ->symbols()],
            'password_confirmation'=>'required',
        ]);


        if(password_verify($request->current_password, Auth::user()->password)){
            User::find(Auth::id())->update([
                'password'=>bcrypt($request->password),
            ]);
            return back()->with('pass_update', 'Password Updated!');
        }
        else{
            return back()->with('wrong', 'Current Password Not Match!');
        }
    }

    function update_photo(Request $request){
        if(Auth::user()->photo != null){
            $delete_from = public_path('/uploads/user/'.Auth::user()->photo);
            unlink($delete_from);
        }
        $photo = $request->photo;
        $extension = $photo->extension();
        $file_name = uniqid().'.'.$extension;
        $manager = new ImageManager(new Driver());
        $image = $manager->read($photo);
        $image->scale(width: 300);
        $image->toPng()->save(public_path('uploads/user/'.$file_name));

        User::find(Auth::id())->update([
            'photo'=>$file_name
        ]);
        return back()->with('photo_update', 'Photo Updated!');

    }


}
