@extends('layout.main_page')
@section('content')
<h1>Edit Product</h1>
<img style="width: 200px" src="{{asset('images/' . $product->image)}}" alt="{{$product->name}}"/>
<form method="post" action="{{route('update_product',$product->id)}}" enctype="multipart/from-data">
    @csrf
    <div class="from-row">
        <label for="name">Product Name :</label>
        <input type="text" name="name" value="{{$product->name}}" class="from-control">
</div>
 <div class="from-row">
        <label for="Stock Quantity">Stock Quantity :</label>
        <input type="text" name="quantity" value="{{$product->quantity}}" class="from-control"></div>
<div class="from-row">
        <label for="price">Price:</label>
        <input type="text" name="price" value="{{$product->price}}" class="from-control"></div>
<div class="from-row">
        <label for="Image">Product Image :</label>
        <input type="file" name="image" class="from-control">
    </div>
<div class="from-row">

        <button type="submit" class="button"> Update </button>
    </div>
</form>
@endsection
