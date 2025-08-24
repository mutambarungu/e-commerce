@extends('layout.main_page')
@section('content')
<h1>User registration</h1>
<form method="post" action="{{route ('store_user')}}">
    @csrf
    <div class="from-row">
        <label for="name">Name :</label>
        <input type="text" name="name" class="from-control">
</div>
 <div class="from-row">
        <label for="Stock Quantity">Email :</label>
        <input type="email" name="email" class="from-control"></div>
<div class="from-row">
        <label for="price">Password:</label>
        <input type="password" name="password" class="from-control"></div>

<div class="from-row">

        <button type="submit" class="button">save</button>
    </div>
</form>
@endsection
