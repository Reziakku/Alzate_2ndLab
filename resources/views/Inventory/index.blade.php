<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory</title>
</head>
<body>
    <h1>Inventory</h1>

<a href="{{ route('Inventory.create') }}">Create New Stock</a>   

@if(session('success'))
    <p style="color:green;">{{ session('success') }}</p>
@endif

@foreach($Inventory as $inventory)
    <hr>
    <h3>{{ $inventory->product }}</h3>
    <p>{{ $inventory->description }}</p>

    <a href="{{ route('Inventory.show', $inventory->id) }}">View</a>
    <a href="{{ route('Inventory.edit', $inventory->id) }}">Edit</a>

    <form action="{{ route('Inventory.destroy', $inventory->id) }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit">Delete</button>
    </form>
@endforeach
</body>
</html>