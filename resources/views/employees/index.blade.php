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
          <a class="nav-link active" aria-current="page">Staff List</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ route('employees.create') }}">Add</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<br>
<br>

<div class="container sm">
  @foreach ($employees as $employee)
    <div class="card" style="width: 18rem;">
      <div class="card-body">
        <h5 class="card-title">{{$employee->name}}</h5>
        <h6 class="card-subtitle mb-2 text-muted">Age: {{$employee->age}}</h6>
        <h6 class="card-subtitle mb-2 text-muted">Phone Number: {{$employee->phonenum}}</h6>
        <p class="card-text">{{$employee->address}}</p>
        <div class="mt-auto">
          <a href="{{ route('employees.edit', $employee) }}" class="btn btn-primary">Edit</a>
          <form action="{{ route('employees.destroy', $employee) }}" method="POST">
            @csrf
            @method('DELETE')
            <button onclick="return confirmation(;'Delete this data?')">Delete</button>
          </form>
        </div>
      </div>
    </div>
    <br>
  @endforeach

</body>
</html>