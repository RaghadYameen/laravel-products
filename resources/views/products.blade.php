<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
</head>
<body>

<h1>Add Product</h1>

<!-- عرض الأخطاء -->
@if ($errors->any())
    <div style="color:red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="/products">
    @csrf
    <input type="text" name="name" placeholder="Product Name">
    <input type="number" name="price" placeholder="Price">
    <button type="submit">Add</button>
</form>

<hr>

<h1>All Products</h1>

@foreach($products as $product)
    <p>
        {{ $product->name }} - {{ $product->price }}

        <a href="/products/{{ $product->id }}/edit">Edit</a>

        <form method="POST" action="/products/{{ $product->id }}" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit">Delete</button>
        </form>
    </p>
@endforeach

</body>
</html>