<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
</head>
<body>
<table class="table">
  <thead class="thead-dark">
    <tr>
      <th scope="col">ID</th>
      <th scope="col">name</th>
      <th scope="col">Description</th>
      <th scope="col">Create_At</th>
    </tr>
  </thead>
  <tbody>
    @forelse ($categories as $index => $category)
    <tr>
        <td>{{ $index + 1 }}</td>
        <td>{{ $category->name }}</td>
        <td>{{ $category->email}}</td>
        <td>{{ $category->phone }}</td>
    </tr>
    @empty
    <tr>
        <td colspan="4" class="text-center">No categories found. Please seed the database.</td>
    </tr>
    @endforelse
  </tbody>
</table>
</body>
</html>