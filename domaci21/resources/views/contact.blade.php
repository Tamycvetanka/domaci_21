<!DOCTYPE html>
<html>
<head>
    <title>Contact</title>

    <style>
        body{font-family:Arial;background:#f5f5f5;text-align:center}
        nav{background:#222;padding:15px}
        nav a{color:white;margin:10px;text-decoration:none;font-weight:bold}
    </style>

</head>

<body>

<nav>
    <a href="{{ route('home') }}">Home</a>
    <a href="{{ route('shop.index') }}">Shop</a>
    <a href="{{ route('contact.index') }}">Contact</a>
</nav>

<h1>Contact Page</h1>

<p>Email: shop@example.com</p>

</body>
</html>
