<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Production OCP</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(135deg,#eef2f7,#ffffff);
    font-family:'Segoe UI',sans-serif;
    padding-top:80px;
}

/* NAV */
.navbar{
    background:white;
    box-shadow:0 4px 20px rgba(0,0,0,0.05);
}

/* CARD MAIN */
.card{
    border:none;
    border-radius:18px;
    box-shadow:0 15px 40px rgba(0,0,0,0.08);
    overflow:hidden;
}

.card-header{
    background: linear-gradient(135deg,#198754,#20c997);
    color:white;
    font-weight:700;
    text-align:center;
    padding:18px;
    font-size:18px;
}

/* SECTION TITLE */
.section-title{
    font-weight:700;
    color:#198754;
    margin:25px 0 15px;
    border-left:5px solid #198754;
    padding-left:10px;
}

/* INPUTS */
.form-control{
    border-radius:10px;
    padding:10px;
}

/* TIME BADGE */
.time-badge{
    background:#198754;
    color:white;
    padding:6px 12px;
    border-radius:10px;
    font-weight:600;
}

.btn-outline-success,
.btn-danger{
    border-radius:10px;
    font-weight:600;
    padding:8px 18px;
}

/* GRID BOX */
.grid-box{
    background:white;
    border-radius:15px;
    padding:15px;
    box-shadow:0 8px 20px rgba(0,0,0,0.05);
    margin-bottom:15px;
}

/* LS / LN CARDS */
.station-card{
    border:1px solid #eee;
    border-radius:12px;
    padding:12px;
    background:#fff;
    transition:0.3s;
}

.station-card:hover{
    transform:translateY(-3px);
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

/* BUTTON */
.btn-success{
    border-radius:12px;
    padding:12px;
    font-weight:600;
}
</style>
</head>

<body>




<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">

        <a class="navbar-brand text-success fw-bold" href="/">
            OCP Production
        </a>

        <div class="ms-auto">
            <a href="/" class="btn btn-outline-success me-2">
                Home
            </a>

            <a href="/logout" class="btn btn-danger">
                Logout
            </a>
        </div>

    </div>
</nav>

<div class="container">

<div class="card">

<div class="card-header">
Formulaire Production OCP
</div>

<div class="card-body">

<form method="POST" action="/production">
@csrf

<!-- DATE / HEURE -->
<div class="row mb-3">
    <div class="col-md-6">
        <label>Date</label>
        <input type="text" id="date" class="form-control" readonly>
    </div>

    <div class="col-md-6">
        <label>Heure</label>
        <input type="text" id="heure" class="form-control" readonly>
    </div>
</div>

<!-- INFO -->
<h5 class="section-title">Informations</h5>

<div class="row">
    <div class="col-md-6">
        <input class="form-control mb-2" name="nom_agent_prod" placeholder="Nom Agent Production">
    </div>
    <div class="col-md-6">
        <input class="form-control mb-2" name="prenom_agent_prod" placeholder="Prénom Agent Production">
    </div>
</div>
<div class="row">
    <div class="col-md-6">
        <input class="form-control mb-2" name="nom_operateur_oksa" placeholder="Nom_operateur_Oksa">
    </div>
    <div class="col-md-6">
        <input class="form-control mb-2" name="prenom_operateur_oksa" placeholder="Prénom Agent Oksa">
    </div>
</div>

<!-- TIMES -->
<h5 class="section-title">Prélèvements de produit fini de pilotage</h5>

<div class="grid-box">

<div class="row g-2">

@php
$times = ['07','09','13','15','17','21','23','02','05'];
@endphp

@foreach($times as $t)
<div class="col-md-4">
    <div class="station-card d-flex justify-content-between align-items-center">
        <span class="time-badge">{{ $t }}:00</span>

        <select name="samples[{{ $t }}]" class="form-control w-50">
            <option>Fait</option>
            <option>Non</option>
        </select>
    </div>
</div>
@endforeach

</div>
</div>

<!-- LS -->
<h5 class="section-title">Stations LS</h5>

<div class="grid-box row g-2">

@foreach(['TS106','TS112','TS104'] as $ts)
<div class="col-md-4">
    <div class="station-card">
        <div class="fw-bold text-success mb-2">{{ $ts }}</div>
        <select name="ls[{{ $ts }}]" class="form-control">
            <option>Fait</option>
            <option>Non fait</option>
        </select>
    </div>
</div>
@endforeach

</div>

<!-- LN -->
<h5 class="section-title">Stations LN</h5>

<div class="grid-box row g-2">

@foreach(['TS105','TS111','TS101'] as $ts)
<div class="col-md-4">
    <div class="station-card">
        <div class="fw-bold text-success mb-2">{{ $ts }}</div>
        <select name="ln[{{ $ts }}]" class="form-control">
            <option>Fait</option>
            <option>Non fait</option>
        </select>
    </div>
</div>
@endforeach

</div>

<!-- EPI -->
<h5 class="section-title">Équipements</h5>

<div class="row">
    <div class="col-md-6">
        <select name="gants" class="form-control mb-2">
            <option>Non</option>
            <option>Oui</option>
        </select>
    </div>

    <div class="col-md-6">
        <select name="casque" class="form-control mb-2">
            <option>Non</option>
            <option>Oui</option>
        </select>
    </div>
</div>

<button class="btn btn-success w-100 mt-3">
Enregistrer
</button>

</form>

</div>
</div>

</div>

<script>
function update(){
    let now = new Date();
    document.getElementById("date").value = now.toLocaleDateString('fr-FR');
    document.getElementById("heure").value = now.toLocaleTimeString('fr-FR');
}
update();
setInterval(update,1000);
</script>

</body>
</html>