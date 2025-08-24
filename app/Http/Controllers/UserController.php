<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
   public function registration_form(){
    return view('product.registration');
   }
   
   public function store_user(Request $request){
       $validated_data = $request->validate([
        'name'=>'required',
        'email'=> 'required',
        'password'=>'required',
        
      ]);
$validated_data['password']=hash::make($request->password);
user::create($validated_data);
return redirect()->back()->with('message','user created');
}
}
