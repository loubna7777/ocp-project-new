<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Résultat Labo</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body { background:#f1f5f9; font-family:'Segoe UI'; }

.box {
    background:white;
    padding:25px;
    border-radius:15px;
    margin-top:30px;
    box-shadow:0 5px 20px rgba(0,0,0,0.1);
}
</style>

</head>

<body>

<div class="container">

<h3 class="text-center mt-4">Résultat Labo</h3>

<div class="box">


<h5 class="mb-3">Analyse par Heure</h5>

<table class="table table-bordered text-center mb-4">
<thead class="table-dark">
<tr>
<th>Heure</th>
<th>P2O5</th>
<th>SE</th>
<th>H2O</th>
<th>Acide</th>
<th>>4mm</th>
<th>>3.15</th>
<th>>2.5</th>
<th>>2mm</th>
</tr>
</thead>

<tbody>
@foreach($operation->laboTimes as $t)
<tr>
<td><b>{{ $t->heure }}H</b></td>
<td>{{ $t->p2o5 }}</td>
<td>{{ $t->se }}</td>
<td>{{ $t->h2o }}</td>
<td>{{ $t->acide }}</td>
<td>{{ $t->mm4 }}</td>
<td>{{ $t->mm315 }}</td>
<td>{{ $t->mm25 }}</td>
<td>{{ $t->mm2 }}</td>
</tr>
@endforeach
</tbody>
</table>

<!-- ✅ TABLEAU 2 (ديالك القديم) -->
<h5 class="mb-3">Analyse Globale</h5>

<table class="table table-bordered text-center">
<thead>
<tr>
<th></th>
<th colspan="3">L-N</th>
<th colspan="3">L-S</th>
</tr>
<tr>
<th>Paramètre</th>
<th>TS 105</th>
<th>TS 111</th>
<th>TS 101</th>
<th>TS 106</th>
<th>TS 112</th>
<th>TS 104</th>
</tr>
</thead>

<tbody>

<tr>
<th>P2O5</th>
<td>{{ $operation->p2o5_ln_105 }}</td>
<td>{{ $operation->p2o5_ln_111 }}</td>
<td>{{ $operation->p2o5_ln_101 }}</td>
<td>{{ $operation->p2o5_ls_106 }}</td>
<td>{{ $operation->p2o5_ls_112 }}</td>
<td>{{ $operation->p2o5_ls_104 }}</td>
</tr>

<tr>
<th>SC</th>
<td>{{ $operation->sc_ln_105 }}</td>
<td>{{ $operation->sc_ln_111 }}</td>
<td>{{ $operation->sc_ln_101 }}</td>
<td>{{ $operation->sc_ls_106 }}</td>
<td>{{ $operation->sc_ls_112 }}</td>
<td>{{ $operation->sc_ls_104 }}</td>
</tr>

<tr>
<th>AL</th>
<td>{{ $operation->al_ln_105 }}</td>
<td>{{ $operation->al_ln_111 }}</td>
<td>{{ $operation->al_ln_101 }}</td>
<td>{{ $operation->al_ls_106 }}</td>
<td>{{ $operation->al_ls_112 }}</td>
<td>{{ $operation->al_ls_104 }}</td>
</tr>

</tbody>
</table>

</div>

</div>

</body>
</html>