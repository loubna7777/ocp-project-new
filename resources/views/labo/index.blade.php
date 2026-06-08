<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Labo Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
body{
    margin:0;
    font-family:Arial;
    background:#f1f5f9;
}

/* NAVBAR */
.top-menu{
    background:white;
    padding:14px 30px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 2px 15px rgba(0,0,0,0.08);
}

.logo{
    font-weight:900;
    color:#0f3d2e;
    font-size:18px;
}

.top-menu ul{
    list-style:none;
    display:flex;
    gap:25px;
    margin:0;
    padding:0;
}

.top-menu ul li a{
    text-decoration:none;
    color:#2f6f55;
    font-weight:600;
}

.badge-notif{
    background:linear-gradient(90deg,#ff4d4d,#ff1a1a);
    color:white;
    padding:5px 12px;
    border-radius:20px;
    font-size:12px;
    font-weight:700;
}

/* NOTIFICATIONS */
.container{
    margin-top:30px;
}

.notif-card{
    background:white;
    padding:14px;
    margin-bottom:10px;
    border-radius:10px;
    box-shadow:0 4px 10px rgba(0,0,0,0.05);
    display:flex;
    gap:10px;
}

.icon{
    width:40px;
    height:40px;
    border-radius:50%;
    background:#00a86b;
    color:white;
    display:flex;
    align-items:center;
    justify-content:center;
}

/* TABLE */
.card{
    border:none;
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 8px 25px rgba(0,0,0,0.08);
}

.card-header{
    background:#00a86b;
    color:white;
    text-align:center;
}
</style>

</head>

<body>

<!-- NAVBAR -->
<div class="top-menu">

    <div class="logo">OCP LABORATOIRE</div>

    <ul>
        <li><a href="/">Home</a></li>

        <li>
            🔔
            <span class="badge-notif">
                {{ auth()->check() ? auth()->user()->unreadNotifications->count() : 0 }}
            </span>
        </li>

        <li><a href="/logout">Logout</a></li>
    </ul>

</div>

<!-- NOTIFICATIONS -->
<div class="container">

    <h5>Notifications</h5>

    @if(auth()->check())

        @forelse(auth()->user()->unreadNotifications ?? collect() as $notif)

            <div class="notif-card">

                <div class="icon">🔔</div>

                <div>
                    <strong>
                        {{ $notif->data['message'] ?? 'Notification' }}
                    </strong><br>

                    <small>
                        🆔 Operation: {{ $notif->data['operation_id'] ?? '' }} <br>
                        👤 {{ $notif->data['agent'] ?? '' }} <br>
                        ⏰ {{ $notif->data['time'] ?? '' }}
                    </small>
                </div>

            </div>

        @empty

            <div class="alert alert-secondary">
                Aucune notification
            </div>

        @endforelse

    @else

        <div class="alert alert-warning">
            Vous devez vous connecter
        </div>

    @endif

</div>

<!-- TABLE -->
<div class="container">

<div class="card">

<div class="card-header">
Liste des opérations à analyser
</div>

<div class="card-body">

<table class="table text-center">

<thead>
<tr>
<th>ID</th>
<th>Agent</th>
<th>Date</th>
<th>Action</th>
</tr>
</thead>

<tbody>

@forelse($operations as $op)

<tr>
<td>{{ $op->id }}</td>
<td>{{ $op->nom_agent_prod }} {{ $op->prenom_agent_prod }}</td>
<td>{{ $op->date_controle }}</td>
<td>
    <a href="{{ route('labo.edit', $op->id) }}" class="btn btn-success btn-sm">
        Analyser
    </a>
</td>
</tr>

@empty

<tr>
<td colspan="4" class="text-danger">
Aucune opération
</td>
</tr>

@endforelse

</tbody>

</table>

</div>
</div>

</div>

<!-- ALERT -->
@if(session('success'))
<script>
Swal.fire({
    icon: 'success',
    title: 'Succès',
    text: "{{ session('success') }}",
    timer: 2000,
    showConfirmButton: false
});
</script>
@endif

</body>
</html>