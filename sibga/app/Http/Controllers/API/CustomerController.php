<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\PassReset;
use App\Notifications\PassResetNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use PhpParser\Node\Stmt\TryCatch;
use Illuminate\Support\Facades\Notification;
use Throwable;

class CustomerController extends Controller
{

    function register(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'password' => 'required',
        ]);

        try {
            Customer::insert([
                'name' => $request->name,
                'email' => $request->email,
                'password' => bcrypt($request->password),
            ]);

            return response()->json([
                'success' => 'Customer Registered Successfully!',
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'error' => 'something went wrong',
            ]);
        }
    }

    function login(Request $request)
    {

        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);

        $customer = Customer::where('email', $request->email)->first();
        if (! $customer || ! Hash::check($request->password, $customer->password)) {
            return response()->json([
                'error' => 'Wrong Credintial!'
            ], 401);
        }

        $token = $customer->createToken('auth_token')->plainTextToken;

        return response()->json([
            'token' => $token,
        ]);
    }

    function customer_update(Request $request, $id)
    {

        if ($request->current_password == '') {
            try {
                Customer::find($id)->update([
                    'name' => $request->name,
                    'email' => $request->email,
                    'address' => $request->address,
                ]);
                return response()->json([
                    'success' => 'Profile Updated Successfully!',
                ]);
            } catch (\Throwable $th) {
                return response()->json([
                    'error' => 'something went wrong',
                ]);
            }
        } else {
            $customer = Customer::find($id);
            $request->validate([
                'password' => ['required', 'confirmed'],
                'password_confirmation' => 'required',
            ]);
            try {
                if (password_verify($request->current_password, $customer->password)) {
                    Customer::find($id)->update([
                        'name' => $request->name,
                        'email' => $request->email,
                        'address' => $request->address,
                        'password' => bcrypt($request->password),
                    ]);
                    return response()->json([
                        'success' => 'Profile Updated Successfully!',
                    ]);
                } else {
                    return response()->json([
                        'passError' => 'Current Password Not Matched!',
                    ]);
                }
            } catch (\Throwable $th) {
                return response()->json([
                    'error' => 'something went wrong',
                ]);
            }
        }
    }

    function forgot_password(Request $request){
        $request->validate([
            'email'=>'required',
        ]);

        if(Customer::where('email', $request->email)->exists()){
            $customer = Customer::where('email', $request->email)->first();
            $token = uniqid();

            PassReset::insert([
                'token'=>$token,
                'customer_id'=> $customer->id,
            ]);

            Notification::send($customer, new PassResetNotification($token));

            return response()->json([
                'success' => 'We have sent password reset link to your email',
            ]);
        }
        else{
            return response()->json([
                'notexist' => 'Email Does Not Exist',
            ]);
        }

        
    }

    function password_reset(Request $request){
        $request->validate([
            'password'=>['required', 'confirmed'],
            'password_confirmation'=>['required'],
        ]);

        if(PassReset::where('token', $request->token)->exists()){

            $customer = PassReset::where('token', $request->token)->first();

            Customer::find($customer->customer_id)->update([
                'password'=>bcrypt($request->password)
            ]);

            $customer->delete();

            return response()->json([
                'success' => 'Password Reset Succesdfully! now you can login',
            ]);
        }
        else{
            return response()->json([
                'expired' => 'Link Expired! Request for New Link',
            ]);
        }

        
    }
}
