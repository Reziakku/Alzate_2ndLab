<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Edit Stock</h1>

<form action="{{ route('Inventory.update', $Inventory->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Title:</label><br>
    <input type="text" name="product" value="{{ $Inventory->product }}"><br><br>

    <label>Body:</label><br>
    <textarea name="description">{{ $Inventory->description }}</textarea><br><br>

    <button type="submit">Update Stock</button>
</form>
</body>
</html>