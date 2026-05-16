<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <style>
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>

<nav class="navbar navbar-dark navbar-expand-lg bg-primary no-print">
  <div class="container-fluid">
    <a class="navbar-brand" href="/">PT Londo Beli</a>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" href="{{ route('items.catalog') }}">Item Catalog</a>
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

<div class="container mt-5">


    <hr>

    <h4>Invoice Number: {{ $invoice->invoice_number }}</h4>
    <p>Shipping Address: {{ $invoice->address }}</p>
    <p>Postal Code: {{ $invoice->postal_code }}</p>

    <table class="table table-bordered mt-4">
        <thead>
            <tr>
                <th>Category</th>
                <th>Item Name</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($invoice->items as $invoiceItem)
            <tr>
                <td>{{ $invoiceItem->item->category->category }}</td>
                <td>{{ $invoiceItem->item->Name }}</td>
                <td>{{ $invoiceItem->quantity }}</td>
                <td>Rp{{ number_format($invoiceItem->price, 0, ',', '.') }}</td>
                <td>Rp{{ number_format($invoiceItem->subtotal, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="4" class="text-end">Total</th>
                <th>Rp{{ number_format($invoice->total_price, 0, ',', '.') }}</th>
            </tr>
        </tfoot>
    </table>

</div>

</body>
</html>