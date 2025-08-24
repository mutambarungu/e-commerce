@extends('layout.main_page')
@section('content')
<h1>create new product</h1>
<form method="post" action="{{ route('reister')}}" enctype="multipart/from-data">
    @csrf
    <div class="from-row">
        <label for="name">Product Name :</label>
        <input type="text" name="name" class="from-control">
</div>
 <div class="from-row">
        <label for="Stock Quantity">Stock Quantity :</label>
        <input type="text" name="quantity" class="from-control"></div>
<div class="from-row">
        <label for="price">Price:</label>
        <input type="text" name="price" class="from-control"></div>
<div class="from-row">
        <label for="Image">Product Image :</label>
        <input type="file" name="image" class="from-control">
    </div>
<div class="from-row">

        <button type="submit" class="button"> Create Product </button>
    </div>
</form>
@endsection
