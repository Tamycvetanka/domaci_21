<!DOCTYPE html>
<html>
<head>
    <title>Laravel Shop</title>
    <style>
        body{font-family:Arial;background:#f5f5f5;text-align:center}
        nav{background:#222;padding:15px}
        nav a{color:white;margin:10px;text-decoration:none;font-weight:bold}
        h1{margin-top:40px}
    </style>
</head>
<body>

<nav>
    <a href="{{ route('home') }}">Home</a>
    <a href="{{ route('shop.index') }}">Shop</a>
    <a href="{{ route('contact.index') }}">Contact</a>
    <a href="{{ route('products.create') }}">Add Product</a>
</nav>

<h1>Welcome to Laravel Shop</h1>
<p>Simple Laravel product application</p>

</body>
</html>
