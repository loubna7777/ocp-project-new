<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Dashboard OCP Pro</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body {
    margin:0;
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #eef2f7, #ffffff);
}

.top-menu{
    background:white;
    padding:12px 25px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 5px 20px rgba(0,0,0,0.1);
}

.logo{
    font-weight:900;
    color:#1e4d3b;
}

.top-menu ul{
    list-style:none;
    display:flex;
    gap:20px;
}

.top-menu ul li a{
    text-decoration:none;
    color:#2f6f55;
    font-weight:600;
}

.card-box {
    border-radius:15px;
    padding:25px;
    color:white;
    box-shadow:0 10px 20px rgba(0,0,0,0.1);
}

.blue { background:#0d6efd; }
.orange { background:#ffc107; color:black; }
.green { background:#198754; }

table {
    width:100%;
    background:white;
    border-radius:10px;
    overflow:hidden;
}

th {
    background:#212529;
    color:white;
}

td, th {
    padding:12px;
    text-align:center;
}

.badge-pending {
    background:orange;
    padding:6px 12px;
    border-radius:6px;
    color:white;
}

.badge-done {
    background:green;
    padding:6px 12px;
    border-radius:6px;
    color:white;
}

.chart-box {
    background:white;
    padding:20px;
    border-radius:15px;
    margin-top:20px;
}
</style>
</head>

<body>

<!-- TOP MENU -->
<div class="top-menu">
    <div class="logo">OCP SYSTEM</div>

    <ul>
        <li><a href="/home">Home</a></li>
        <li><a href="/admin">Dashboard</a></li>
        <li><a href="/production">Production</a></li>
        <li><a href="/labo">Labo</a></li>
        <li><a href="/logout">Logout</a></li>
    </ul>
</div>

<div class="container mt-4">

<h2 class="text-center mb-4">Dashboard</h2>

<!-- BUTTON ADD USER -->
<div class="d-flex justify-content-end mb-3">
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal">
        + Ajouter Compte
    </button>
</div>

<!-- CARDS -->
<div class="row text-center">

<div class="col-md-4">
<div class="card-box blue">
<h3>{{ $total }}</h3>
<p>Total Operations</p>
</div>
</div>

<div class="col-md-4">
<div class="card-box orange">
<h3>{{ $pending }}</h3>
<p>Pending</p>
</div>
</div>

<div class="col-md-4">
<div class="card-box green">
<h3>{{ $completed }}</h3>
<p>Completed</p>
</div>
</div>

</div>

<!-- CHART -->
<div class="chart-box mt-4">
<h4>Operations Chart</h4>
<canvas id="opsChart"></canvas>
</div>

<!-- ================= OPERATIONS TABLE ================= -->
<h4 class="mt-4">Operations</h4>

<table class="table table-bordered mt-3">

<tr>
<th>ID</th>
<th>Agent</th>
<th>Date</th>
<th>Status</th>
<th>Labo</th>
</tr>

@foreach($operations as $op)
<tr>
<td>{{ $op->id }}</td>
<td>{{ $op->nom_agent_prod }}</td>
<td>{{ $op->date_controle }}</td>

<td>
@if($op->status == 'pending')
<span class="badge-pending">Pending</span>
@else
<span class="badge-done">Completed</span>
@endif
</td>

<td>
@if($op->status == 'pending')
<a href="{{ route('labo.edit', $op->id) }}" class="btn btn-sm btn-warning">Analyser</a>
@else
<a href="{{ route('labo.show', $op->id) }}" class="btn btn-sm btn-success">Voir</a>
@endif
</td>

</tr>
@endforeach

</table>

<!-- ================= USERS TABLE ================= -->
<h4 class="mt-5">Users</h4>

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

<table class="table table-bordered mt-3 text-center align-middle">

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

<td>
    <span class="badge bg-secondary">
        {{ $user->role }}
    </span>
</td>

<td>

<form action="{{ route('admin.users.delete', $user->id) }}"
      method="POST"
      onsubmit="return confirm('Delete this user?')">

@csrf
@method('DELETE')

<button class="btn btn-danger btn-sm">
🗑 Delete
</button>

</form>

</td>
</tr>
@endforeach

</table>

</div>

<!-- ================= MODAL ADD USER ================= -->
<div class="modal fade" id="addUserModal" tabindex="-1">
  <div class="modal-dialog">

    <form method="POST" action="{{ route('users.store') }}">
        @csrf

        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Ajouter un compte</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <input type="text" name="prenom" class="form-control mb-2" placeholder="Prénom" required>

                <input type="text" name="nom" class="form-control mb-2" placeholder="Nom" required>

                <select name="role" class="form-control">
                    <option value="admin">Admin</option>
                    <option value="labo">Labo</option>
                    <option value="production">Production</option>
                </select>

                <small class="text-muted">
                
                </small>

            </div>

            <div class="modal-footer">
                <button class="btn btn-success w-100">Créer</button>
            </div>

        </div>

    </form>

  </div>
</div>

<!-- CHART SCRIPT -->
<script>
new Chart(document.getElementById('opsChart'), {
    type: 'bar',
    data: {
        labels: ['Pending', 'Completed'],
        datasets: [{
            label: 'Operations',
            data: [{{ $pending }}, {{ $completed }}],
            backgroundColor: ['#ffc107', '#198754']
        }]
    }
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>