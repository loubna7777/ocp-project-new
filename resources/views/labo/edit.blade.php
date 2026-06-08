<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Analyse Laboratoire</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: #f1f5f9;
    font-family: 'Segoe UI', sans-serif;
}

.lab-wrapper {
    background: white;
    padding: 30px;
    border-radius: 20px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    margin-top: 40px;
}

h4 {
    font-weight: 600;
    color: #1e293b;
}

thead tr:first-child {
    background: #0ea5e9;
    color: white;
}

thead tr:nth-child(2) {
    background: #e0f2fe;
}

input {
    border-radius: 10px !important;
}

.btn-success {
    background: linear-gradient(135deg, #22c55e, #16a34a);
    border-radius: 12px;
}
</style>

</head>

<body>

<form method="POST" action="{{ route('labo.update', $operation->id) }}">
@csrf
@method('PUT')

<div class="container lab-wrapper">

<h4 class="text-center mb-4">Analyse Laboratoire - Résultats</h4>

<!--  TABLEAU 1 (LIGNE SUD AVEC HEURES) -->
<table class="table table-bordered text-center mb-5">

    <thead>
        <tr style="background:#0f172a; color:white;">
            <th>Heure</th>
            <th>P2O5</th>
            <th>SE</th>
            <th>H2O</th>
            <th>Acide libre</th>
            <th>> 4 mm</th>
            <th>> 3.15 mm</th>
            <th>> 2.5 mm</th>
            <th>> 2 mm</th>
        </tr>
    </thead>

    <tbody>

    @php
    $heures = ['07','09','11','13','15','17','19','21','23','02','05'];
    @endphp

    @foreach($heures as $h)
    <tr>
        <td class="fw-bold">{{ $h }}H</td>

        <td><input type="number" step="0.01" name="p2o5_time[]" class="form-control"></td>
        <td><input type="number" step="0.01" name="se_time[]" class="form-control"></td>
        <td><input type="number" step="0.01" name="h2o_time[]" class="form-control"></td>
        <td><input type="number" step="0.01" name="acide_time[]" class="form-control"></td>
        <td><input type="number" step="0.01" name="mm4_time[]" class="form-control"></td>
        <td><input type="number" step="0.01" name="mm315_time[]" class="form-control"></td>
        <td><input type="number" step="0.01" name="mm25_time[]" class="form-control"></td>
        <td><input type="number" step="0.01" name="mm2_time[]" class="form-control"></td>

    </tr>
    @endforeach

    </tbody>

</table>

<!--  TABLEAU 2 (ANALYSE) -->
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

<!-- 🔵 P2O5 -->
<tr>
<th class="bg-light">P₂O₅</th>

<td><input type="number" step="0.01" name="p2o5[]" value="{{ $operation->p2o5_ln_105 }}" class="form-control"></td>
<td><input type="number" step="0.01" name="p2o5[]" value="{{ $operation->p2o5_ln_111 }}" class="form-control"></td>
<td><input type="number" step="0.01" name="p2o5[]" value="{{ $operation->p2o5_ln_101 }}" class="form-control"></td>

<td><input type="number" step="0.01" name="p2o5[]" value="{{ $operation->p2o5_ls_106 }}" class="form-control"></td>
<td><input type="number" step="0.01" name="p2o5[]" value="{{ $operation->p2o5_ls_112 }}" class="form-control"></td>
<td><input type="number" step="0.01" name="p2o5[]" value="{{ $operation->p2o5_ls_104 }}" class="form-control"></td>
</tr>

<!-- 🟡 SE -->
<tr>
<th class="bg-light">SC</th>

<td><input type="number" step="0.01" name="se[]" value="{{ $operation->se_ln_105 }}" class="form-control"></td>
<td><input type="number" step="0.01" name="se[]" value="{{ $operation->se_ln_111 }}" class="form-control"></td>
<td><input type="number" step="0.01" name="se[]" value="{{ $operation->se_ln_101 }}" class="form-control"></td>

<td><input type="number" step="0.01" name="se[]" value="{{ $operation->se_ls_106 }}" class="form-control"></td>
<td><input type="number" step="0.01" name="se[]" value="{{ $operation->se_ls_112 }}" class="form-control"></td>
<td><input type="number" step="0.01" name="se[]" value="{{ $operation->se_ls_104 }}" class="form-control"></td>
</tr>

<!-- 🔴 AL -->
<tr>
<th class="bg-light">AL</th>

<td><input type="number" step="0.01" name="al[]" value="{{ $operation->al_ln_105 }}" class="form-control"></td>
<td><input type="number" step="0.01" name="al[]" value="{{ $operation->al_ln_111 }}" class="form-control"></td>
<td><input type="number" step="0.01" name="al[]" value="{{ $operation->al_ln_101 }}" class="form-control"></td>

<td><input type="number" step="0.01" name="al[]" value="{{ $operation->al_ls_106 }}" class="form-control"></td>
<td><input type="number" step="0.01" name="al[]" value="{{ $operation->al_ls_112 }}" class="form-control"></td>
<td><input type="number" step="0.01" name="al[]" value="{{ $operation->al_ls_104 }}" class="form-control"></td>
</tr>

</tbody>
</table>

<div class="text-center mt-4">
<button class="btn btn-success px-5">Enregistrer</button>
</div>

</div>

</form>

</body>
</html>