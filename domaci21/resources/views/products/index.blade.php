<!DOCTYPE html>
<html>
<head>
    <title>Admin Products</title>
    <style>
        body{font-family:Arial;background:#f5f5f5}
        nav{background:#222;padding:15px}
        nav a{color:white;margin:10px;text-decoration:none;font-weight:bold}
        .container{width:90%;margin:30px auto}
        table{width:100%;border-collapse:collapse;background:white}
        th,td{border:1px solid #ddd;padding:12px;text-align:left}
        th{background:#f0f0f0}
        .btn{padding:8px 12px;text-decoration:none;border:none;cursor:pointer}
        .edit{background:orange;color:white}
        .delete{background:red;color:white}
        .add{background:green;color:white;padding:10px 15px;text-decoration:none;display:inline-block;margin-bottom:15px}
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
    <h1>Admin Product List</h1>

    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    <a class="add" href="{{ route('products.create') }}">Add New Product</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Price</th>
            <th>Description</th>
            <th>Actions</th>
        </tr>

        @forelse($products as $product)
            <tr>
                <td>{{ $product->id }}</td>
                <td>{{ $product->name }}</td>
                <td>{{ $product->price }}</td>
                <td>{{ $product->description }}</td>
                <td>
                    <a class="btn edit" href="{{ route('products.edit', $product->id) }}">Edit</a>

                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button class="btn delete" type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5">No products found.</td>
            </tr>
        @endforelse
    </table>
</div>

</body>
</html>
