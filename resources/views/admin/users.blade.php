<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Users List</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f4f6f9;
    font-family:Arial;
}

.container{
    margin-top:40px;
}

.card{
    border:none;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
}

.card-header{
    background:#198754;
    color:white;
    font-weight:bold;
}

.table th{
    background:#212529;
    color:white;
}

.btn-add{
    margin-bottom:15px;
}
</style>

</head>

<body>

<div class="container">

<div class="card">

<div class="card-header">
👥 Users List
</div>

<div class="card-body">

<!-- ➕ ADD USER BUTTON -->
<a href="/admin/users/create" class="btn btn-success btn-add">
➕ Add User
</a>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="alert alert-danger">
    {{ session('error') }}
</div>
@endif

<table class="table table-bordered text-center align-middle">

<tr>
<th>ID</th>
<th>Name</th>
<th>Username</th>
<th>Role</th>
<th>Action</th>
</tr>

@foreach($users as $user)
<tr>
<td>{{ $user->id }}</td>
<td>{{ $user->name }}</td>
<td>{{ $user->username }}</td>
<td>{{ $user->role }}</td>

<td>

<form method="POST" action="{{ url('/admin/users/'.$user->id) }}"
      onsubmit="return confirm('Delete this user?')">

@csrf
@method('DELETE')

<button class="btn btn-danger btn-sm">
Delete
</button>

</form>

</td>
</tr>
@endforeach

</table>

</div>

</div>

</div>

</body>
</html>