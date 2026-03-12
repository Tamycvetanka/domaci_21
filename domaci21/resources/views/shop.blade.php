<!DOCTYPE html>
<html>
<head>
    <title>Shop</title>

    <style>
        body{
            font-family:Arial;
            background:#f5f5f5;
            margin:0;
            padding:0;
        }

        nav{
            background:#222;
            padding:15px;
        }

        nav a{
            color:white;
            margin:10px;
            text-decoration:none;
            font-weight:bold;
        }

        .container{
            width:90%;
            margin:auto;
            padding-top:30px;
        }

        .products{
            display:flex;
            flex-wrap:wrap;
        }

        .card{
            width:250px;
            background:white;
            margin:15px;
            padding:20px;
            border-radius:8px;
            box-shadow:0 0 5px rgba(0,0,0,0.1);
        }

        .price{
            color:green;
            font-weight:bold;
        }
    </style>
</head>
<body>

<nav>
    <a href="{{ route('home') }}">Home</a>
    <a href="{{ route('shop.index') }}">Shop</a>
    <a href="{{ route('contact.index') }}">Contact</a>
    <a href="{{ route('products.index') }}">Admin Products</a>
    <a href="{{ route('products.create') }}">Add Product</a>
</nav>

<div class="container">
    <h1>Products</h1>

    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    <div class="products">
        @forelse($products as $product)
            <div class="card">
                <h3>{{ $product->name }}</h3>
                <p class="price">{{ $product->price }} $</p>
                <p>{{ $product->description }}</p>
            </div>
        @empty
            <p>No products available</p>
        @endforelse
    </div>
</div>

</body>
</html>
