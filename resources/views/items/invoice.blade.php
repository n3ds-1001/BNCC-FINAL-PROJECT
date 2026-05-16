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
          <a class="nav-link" aria-current="page" href="{{ route('items.catalog') }}">Item Catalog</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" href="{{ route('invoice.create') }}">View Cart</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ route('invoice.indexview') }}">View Invoices</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-5">

    <h1>Create Invoice</h1>

    <form action="{{ route('invoice.store') }}" method="POST">
        @csrf
        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>Category</th>
                    <th>Item</th>
                    <th>Price</th>
                    <th width="150">Quantity</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $grandTotal = 0;
                @endphp

                @foreach ($cart as $item)
                    @php
                        $subtotal = $item['price'] * $item['quantity'];
                        $grandTotal += $subtotal;
                    @endphp
                    <tr>

                        <td>
                            {{ $item['category'] }}
                        </td>

                        <td>
                            {{ $item['name'] }}
                        </td>

                        <td>
                            Rp{{ number_format($item['price'], 0, ',', '.') }}
                        </td>

                        <td>
                            <input
                                type="number"
                                min="1"
                                class="form-control quantity"
                                data-price="{{ $item['price'] }}"
                                value="{{ $item['quantity'] }}"
                                name="items[{{ $item['id'] }}]"
                            >
                        </td>

                        <td class="subtotal">
                            Rp{{ number_format($subtotal, 0, ',', '.') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>

        </table>

        <div class="mb-3">
            <label class="form-label">Shipping Address</label>
            <textarea name="address" class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Postal Code</label>
            <input type="text" name="postal_code" class="form-control">
        </div>

        <div class="text-end mb-4">
            <h4>
                Final Total:
                <span id="grandTotal">
                    Rp{{ number_format($grandTotal, 0, ',', '.') }}
                </span>
            </h4>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger mt-3">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <button class="btn btn-primary">
            Create Invoice
        </button>

    </form>

</div>

<script>

    function formatRupiah(number) {
        return 'Rp' + number.toLocaleString('id-ID');
    }

    function recalculate() {

        let total = 0;

        document.querySelectorAll('tbody tr').forEach(row => {

            const quantityInput = row.querySelector('.quantity');

            const price = parseInt(quantityInput.dataset.price);

            const quantity = parseInt(quantityInput.value);

            const subtotal = price * quantity;

            row.querySelector('.subtotal').innerText =
                formatRupiah(subtotal);

            total += subtotal;
        });

        document.getElementById('grandTotal').innerText =
            formatRupiah(total);
    }

    document.querySelectorAll('.quantity').forEach(input => {

        input.addEventListener('input', recalculate);

    });

</script>

</body>
</html>