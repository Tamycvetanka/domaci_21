<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
    <style>
        body{font-family:Arial;background:#f5f5f5}
        nav{background:#222;padding:15px}
        nav a{color:white;margin:10px;text-decoration:none;font-weight:bold}
        .form{width:400px;background:white;padding:25px;margin:40px auto;border-radius:8px;box-shadow:0 0 5px rgba(0,0,0,0.1)}
        input,textarea{width:100%;padding:10px;margin:10px 0}
        button{background:#007bff;color:white;border:none;padding:10px;cursor:pointer}
    </style>
</head>
<body>

<nav>
    <a href="{{ route('home') }}">Home</a>
    <a href="{{ route('shop.index') }}">Shop</a>
    <a href="{{ route('contact.index') }}">Contact</a>
    <a href="{{ route('products.index') }}">Admin Products</a>
</nav>

<div class="form">
    <h2>Edit Product</h2>

    @if ($errors->any())
        <ul style="color:red">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('products.update', $product->id) }}" method="POST">
        @csrf
        @method('PUT')

        <input type="text" name="name" value="{{ old('name', $product->name) }}" placeholder="Product name">
        <input type="text" name="price" value="{{ old('price', $product->price) }}" placeholder="Price">
        <textarea name="description" placeholder="Description">{{ old('description', $product->description) }}</textarea>

        <button type="submit">Update Product</button>
    </form>
</div>

</body>
</html>
