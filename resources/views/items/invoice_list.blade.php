<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoices</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>

<nav class="navbar navbar-dark navbar-expand-lg bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand" href="/">PT Londo Beli</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" href="{{ route('items.catalog') }}">Item Catalog</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ route('invoice.create') }}">View Cart</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" href="{{ route('invoice.indexview') }}">View Invoices</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-5">
    <h1>Saved Invoices</h1>

    <table class="table table-bordered mt-4">
        <thead>
            <tr>
                <th>Invoice Number</th>
                <th>Shipping Address</th>
                <th>Postal Code</th>
                <th>Total</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($invoices as $invoice)
            <tr>
                <td>{{ $invoice->invoice_number }}</td>
                <td>{{ $invoice->address }}</td>
                <td>{{ $invoice->postal_code }}</td>
                <td>Rp{{ number_format($invoice->total_price, 0, ',', '.') }}</td>
                <td>{{ $invoice->created_at->format('d M Y') }}</td>
                <td>
                    <a href="{{ route('invoice.show', $invoice) }}" class="btn btn-primary btn-sm">View</a>
                </td>
            </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">No invoices found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

</body>
</html>