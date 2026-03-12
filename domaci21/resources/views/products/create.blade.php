<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>

    <style>

        body{
            font-family:Arial;
            background:#f5f5f5;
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

        .form{
            width:400px;
            background:white;
            padding:25px;
            margin:40px auto;
            border-radius:8px;
            box-shadow:0 0 5px rgba(0,0,0,0.1);
        }

        input,textarea{
            width:100%;
            padding:10px;
            margin:10px 0;
        }

        button{
            background:#28a745;
            color:white;
            border:none;
            padding:10px;
            cursor:pointer;
        }

    </style>

</head>

<body>

<nav>
    <a href="{{ route('home') }}">Home</a>
    <a href="{{ route('shop.index') }}">Shop</a>
    <a href="{{ route('contact.index') }}">Contact</a>
</nav>

<div class="form">

    <h2>Add Product</h2>

    @if ($errors->any())
        <ul style="color:red">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('products.store') }}" method="POST">

        @csrf

        <input type="text" name="name" placeholder="Product name">

        <input type="text" name="price" placeholder="Price">

        <textarea name="description" placeholder="Description"></textarea>

        <button type="submit">Save Product</button>

    </form>

</div>

</body>
</html>
