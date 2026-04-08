<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Create Stock</h1>

<form action="{{ route('Inventory.store') }}" method="POST">
    @csrf

    <label>Product:</label><br>
    <input type="text" name="product"><br><br>

    <label>Description:</label><br>
    <textarea name="description"></textarea><br><br>

    <button type="submit">Create</button>
</form>
</body>
</html>