<html>
    <head>
        <title>My shop</title>
        <link rel="stylesheet" href="{{asset('css/style.css')}}">
    </head>
    <body>
        <nav class="navbar">
            <div class="container">
                <a href="{{ route('homepage') }}" class="brand"> My shop </a>
<ul class="menu">
    <li><a href="{{ route('homepage') }}">home</a></li>
     <li><a href="{{ route('all_products') }}">All Products</a></li>
    <li><a href="{{ route('product_form') }}">Create Product</a></li>
    <li><a href="{{ route('about') }}">About us</a></li>
    <li><a href="{{ route('contact') }}">contact</a></li>
    <li><a href="{{ route('registration_form') }}">Registration</a></li>
</ul>
</div>
</nav>
<div class="container">
@if (session('message'))
<p class="success">{{session('message')}}</p>
@endif
@if ($errors->any())
<ul>
    @foreach ($errors->all() as $one_error)
    <li class="error">{{$one_error}}</li>
    @endforeach
</ul>
@endif

    @yield('content')
</div>

    </body>
</html>
