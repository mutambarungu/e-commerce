@extends('layout.main_page');
@section('content')
<h1>ALL Products</h1>
<div class="product-grid">
    @foreach ($products as $one_product)
    <div class="product-card">
        <img 
        src="{{ asset('images/' . $one_product->image)}}" 
        alt="{{$one_product->name}}">
         <h2>{{$one_product->name}}</h2>
         <p> Price : {{$one_product->price}}</p>
         <p> Quantity : {{$one_product->quantity}}</p>
         <p><a href="{{route('delete_product',$one_product->id)}}">Delete</a></p>
           <p><a href="{{route('edit_product',$one_product->id)}}">Edit</a></p>

         <form method="post" action="{{route('sell_product',$one_product->id)}}">
         @csrf
        <input type="text" name="sold_quantity" placeholder="sold_qt">
        <button type="submit">sell</button>
        </form>    

        <form method="post" action="{{route('purchase_product',$one_product->id)}}">
        @csrf
        <input type="text" name="purchase_quantity" placeholder="purchase_qt">
        <button type="submit">purchase</button>
        </form>    
    </div>
    @endforeach
</div>
@endsection