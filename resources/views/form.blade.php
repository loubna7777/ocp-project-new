<form method="POST" action="/production">
    @csrf

    <input type="text" name="nom_agent_prod" placeholder="Nom Agent" required>
    <input type="text" name="prenom_agent_prod" placeholder="Prenom Agent" required>

    <input type="text" name="nom_operateur_oksa" placeholder="Nom OKSA" required>
    <input type="text" name="prenom_operateur_oksa" placeholder="Prenom OKSA" required>

    <h3>TS (Stations)</h3>

    <label>TS106 <input type="checkbox" name="ts106" value="Fait"></label>
    <label>TS112 <input type="checkbox" name="ts112" value="Fait"></label>
    <label>TS104 <input type="checkbox" name="ts104" value="Fait"></label>

    <label>TS105 <input type="checkbox" name="ts105" value="Fait"></label>
    <label>TS111 <input type="checkbox" name="ts111" value="Fait"></label>
    <label>TS101 <input type="checkbox" name="ts101" value="Fait"></label>

    <hr>

    <h3>P2O5</h3>

    <input type="number" step="0.01" name="p2o5_ln_105" placeholder="P2O5 LN 105">
    <input type="number" step="0.01" name="p2o5_ln_111" placeholder="P2O5 LN 111">
    <input type="number" step="0.01" name="p2o5_ln_101" placeholder="P2O5 LN 101">

    <input type="number" step="0.01" name="p2o5_ls_106" placeholder="P2O5 LS 106">
    <input type="number" step="0.01" name="p2o5_ls_112" placeholder="P2O5 LS 112">
    <input type="number" step="0.01" name="p2o5_ls_104" placeholder="P2O5 LS 104">

    <hr>

    <h3>SC</h3>

    <input type="number" step="0.01" name="sc_ln_105" placeholder="SC LN 105">
    <input type="number" step="0.01" name="sc_ln_111" placeholder="SC LN 111">
    <input type="number" step="0.01" name="sc_ln_101" placeholder="SC LN 101">

    <input type="number" step="0.01" name="sc_ls_106" placeholder="SC LS 106">
    <input type="number" step="0.01" name="sc_ls_112" placeholder="SC LS 112">
    <input type="number" step="0.01" name="sc_ls_104" placeholder="SC LS 104">

    <hr>

    <h3>AL</h3>

    <input type="number" step="0.01" name="al_ln_105" placeholder="AL LN 105">
    <input type="number" step="0.01" name="al_ln_111" placeholder="AL LN 111">
    <input type="number" step="0.01" name="al_ln_101" placeholder="AL LN 101">

    <input type="number" step="0.01" name="al_ls_106" placeholder="AL LS 106">
    <input type="number" step="0.01" name="al_ls_112" placeholder="AL LS 112">
    <input type="number" step="0.01" name="al_ls_104" placeholder="AL LS 104">

    <hr>

    <button type="submit">Enregistrer</button>
</form>