<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
  public function product_form()
  {
        return view('product.product_form');
   }

    public function store_product(Request $request)
    {
      $validated_data = $request->validate([
        'name'=>'required',
        'price'=> 'required',
        'quantity'=>'required',
        'image'=>'nullable'
      ]);

      if($request->hasFile('image')){
        $imageName = $request->file('image')->getClientOriginalName();
        $request->file('image')->move(
          public_path('images'),
          $imageName

        );
        $validated_data['image']=$imageName;
      }
      if(Product::create($validated_data))
        {
      return redirect()->back()->with('message','Product Saved');

        };
      return redirect()->back()->with('message','saved');

  }

  public function all_products()
  {
    $all_products=product::all();
    return view('product.all_products', ['products'=>$all_products]);
  }

 public function delete_product($product_id)
  {
    $product = Product::where('id',$product_id)->first();
    $product->delete();
    return redirect()->back()->with('message','Product Deleted');
  }

public function edit_product($id)
  {
    $prod = Product::where('id',$id)->first();
    return view('product.edit_product',['product'=>$prod]);
  }

  public function update_product(Request $request, $id)
  {
    $validated_data = $request->validate([
        'name'=>'required',
        'price'=> 'required',
        'quantity'=>'required',
        'image'=>'nullable'
      ]);

      if($request->hasFile('image')){
        $imageName = $request->file('image')->getClientOriginalName();
        $request->file('image')->move(
          public_path('images'),
          $imageName

        );
        $validated_data['image']=$imageName;
      }
      $product= Product::where('id',$id)->first();
      $product->update($validated_data);   
      return redirect()->back()->with('message','Product Updated');

  }

  public function sell_product(Request $request,$id){
   $validated_data = $request->validate([
        'sold_quantity'=>'required',
   ]);
   $product = Product::where('id',$id)->first();  
   $remaining_quantity= $product->quantity - $validated_data['sold_quantity'];
   $product->quantity = $remaining_quantity;
   $product->save();
   return redirect()->back()->with('message','Thank you');
  }
  
   public function purchase_product(Request $request,$id){
   $validated_data = $request->validate([
        'purchase_quantity'=>'required',
   ]);
   $product = Product::where('id',$id)->first();  
   $new_quantity= $product->quantity + $validated_data['purchase_quantity'];
   $product->quantity = $new_quantity;
   $product->save();
   return redirect()->back()->with('message','added successfully');
  }
}
