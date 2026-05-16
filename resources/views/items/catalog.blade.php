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
    <a class="navbar-brand" href="/">PT Londo Beli</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page">Item Catalog</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ route('invoice.create') }}">View Cart</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ route('invoice.indexview') }}">View Invoices</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<br>
<br>


<div class="container">
      <h1>Item Catalog</h1>
          <hr><br>
    <div class="row">
        @foreach ($items as $item)
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                @if ($item->image)
                    <img src="{{ asset('storage/' . $item->image) }}"
                        class="card-img-top"
                        alt="{{ $item->Name }}">
                @endif
                <div class="card-body">
                    <h5 class="card-title">{{ $item->Name }}</h5>
                    <h6 class="text-muted">{{ $item->category->category }}</h6>
                    <h5>Rp{{ number_format($item->Price, 0, ',', '.') }}</h5>
                    <h6>{{ $item->Quantity }} left</h6>
                    <form action="{{ route('cart.add', $item->id) }}" method="POST">
                        @csrf
                        <button class="btn btn-success">Add to Cart</button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
</body>
</html>