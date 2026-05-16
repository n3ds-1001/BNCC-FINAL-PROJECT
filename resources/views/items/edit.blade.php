<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

</head>
<body>

<nav class="navbar navbar-dark navbar-expand-lg bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand" href="/">PT Londo Beli - (Admin)</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" aria-current="page" href="{{ route('items.index') }}">Back</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<br>
<br>

<div class="container sm">
    <form method="POST" enctype="multipart/form-data" action="{{ route('items.update', $item) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="Name" class="form-label">Name</label>
            <input type="text" class="form-control" id="Name" name="Name" 
                value="{{ old('Name', $item->Name) }}"> 
        </div>

<div class="mb-3">
    <label for="category_id" class="form-label">Category</label>

    <select name="category_id" id="category_id" class="form-control" required>
        @foreach ($categories as $kat)
            <option value="{{ $kat->id }}"
                {{ $kat->id == $item->category_id ? 'selected' : '' }}>
                {{ $kat->category }}
            </option>
        @endforeach
    </select>
</div>


        <div class="mb-3">
            <label for="Price" class="form-label">Price</label>
            <input type="number" class="form-control" id="Price" name="Price"
                value="{{ old('Price', $item->Price) }}">
        </div>

        <div class="mb-3">
            <label for="Quantity" class="form-label">Quantity</label>
            <input type="number" class="form-control" id="Quantity" name="Quantity"
                value="{{ old('Quantity', $item->Quantity) }}">
            
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Image</label>
            <input type="file" class="form-control" id="image" name="image" aria-describeby="emailHelp"
                value="{{ old('image', $item->image) }}">
        </div>

        <button type="submit" class="btn btn-primary">Submit</button>

        @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif
    </div>
    </form>
</body>
</html>