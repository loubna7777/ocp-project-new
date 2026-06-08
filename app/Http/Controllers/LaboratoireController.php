<?php

namespace App\Http\Controllers;

use App\Models\Operation;
use App\Models\LaboTime;
use Illuminate\Http\Request;

class LaboratoireController extends Controller
{
    // list
    public function index()
    {
        $operations = Operation::where('status', 'pending')->get();
        return view('labo.index', compact('operations'));
    }

    // form analyse
    public function edit($id)
    {
        $operation = Operation::findOrFail($id);
        return view('labo.edit', compact('operation'));
    }

    // save analyse 
    public function update(Request $request, $id)
    {
        $operation = Operation::findOrFail($id);

        // TABLEAU 2 
        $operation->update([

            'p2o5_ln_105' => $request->p2o5[0] ?? null,
            'p2o5_ln_111' => $request->p2o5[1] ?? null,
            'p2o5_ln_101' => $request->p2o5[2] ?? null,
            'p2o5_ls_106' => $request->p2o5[3] ?? null,
            'p2o5_ls_112' => $request->p2o5[4] ?? null,
            'p2o5_ls_104' => $request->p2o5[5] ?? null,

            'sc_ln_105' => $request->sc[0] ?? null,
            'sc_ln_111' => $request->sc[1] ?? null,
            'sc_ln_101' => $request->sc[2] ?? null,
            'sc_ls_106' => $request->sc[3] ?? null,
            'sc_ls_112' => $request->sc[4] ?? null,
            'sc_ls_104' => $request->sc[5] ?? null,

            'al_ln_105' => $request->al[0] ?? null,
            'al_ln_111' => $request->al[1] ?? null,
            'al_ln_101' => $request->al[2] ?? null,
            'al_ls_106' => $request->al[3] ?? null,
            'al_ls_112' => $request->al[4] ?? null,
            'al_ls_104' => $request->al[5] ?? null,

            'status' => 'completed'
        ]);

        // TABLEAU 1 
        $operation->laboTimes()->delete();

        $heures = ['07','09','11','13','15','17','19','21','23','02','05'];

        foreach ($heures as $index => $heure) {

            LaboTime::create([
                'operation_id' => $operation->id,
                'heure' => $heure,

                'p2o5' => $request->p2o5_time[$index] ?? null,
                'se' => $request->se_time[$index] ?? null,
                'h2o' => $request->h2o_time[$index] ?? null,
                'acide' => $request->acide_time[$index] ?? null,

                'mm4' => $request->mm4_time[$index] ?? null,
                'mm315' => $request->mm315_time[$index] ?? null,
                'mm25' => $request->mm25_time[$index] ?? null,
                'mm2' => $request->mm2_time[$index] ?? null,
            ]);
        }

        return redirect('/labo')->with('success', 'Analyse enregistrée');
    }

    // show result 
    public function show($id)
    {
        
        $operation = Operation::with('laboTimes')->findOrFail($id);

        return view('labo.show', compact('operation'));
    }
}