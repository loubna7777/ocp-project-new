<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Create User</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f4f6f9;
    font-family:Arial;
}

.card{
    max-width:500px;
    margin:auto;
    margin-top:60px;
    border:none;
    border-radius:15px;
    box-shadow:0 10px 30px rgba(0,0,0,0.1);
}

.card-header{
    background:#198754;
    color:white;
    text-align:center;
    font-weight:bold;
}

.btn-success{
    width:100%;
}
</style>

</head>

<body>

<div class="card">

<div class="card-header">
➕ Create User
</div>

<div class="card-body">

<form method="POST" action="/admin/users/store">
@csrf

<div class="mb-3">
<input type="text" name="name" class="form-control" placeholder="Name" required>
</div>

<div class="mb-3">
<input type="email" name="email" class="form-control" placeholder="Email" required>
</div>

<div class="mb-3">
<input type="password" name="password" class="form-control" placeholder="Password" required>
</div>

<div class="mb-3">
<select name="role" class="form-control" required>
<option value="admin">Admin</option>
<option value="labo">Labo</option>
<option value="production">Production</option>
</select>
</div>

<button class="btn btn-success">
Save User
</button>

</form>

</div>

</div>

</body>
</html>