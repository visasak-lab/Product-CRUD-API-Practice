<!DOCTYPE html>
<html>
<head>
    <title>Student Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2 class="mb-3">Student Details</h2>

<div class="card p-4">
    <p><strong>ID:</strong> {{ $student->id }}</p>
    <p><strong>Name:</strong> {{ $student->name }}</p>
    <p><strong>Email:</strong> {{ $student->email }}</p>
    <p><strong>Phone:</strong> {{ $student->phone }}</p>
    <p><strong>Created:</strong> {{ $student->created_at }}</p>
</div>

<a href="{{ route('students.edit', $student->id) }}" class="btn btn-warning mt-3">Edit</a>
<a href="{{ route('students.index') }}" class="btn btn-secondary mt-3">Back</a>

</body>
</html>
