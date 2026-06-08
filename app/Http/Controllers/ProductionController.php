<?php

namespace App\Http\Controllers;

use App\Models\Operation;
use App\Models\Stock;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Notification;
use App\Notifications\NewOperationNotification;

class ProductionController extends Controller
{
    public function create()
    {
        return view('production.create');
    }

    public function store(Request $request)
    {
        $now = Carbon::now();

        // =====================
        // VALIDATION
        // =====================
        $request->validate([
            'nom_agent_prod' => 'required',
            'prenom_agent_prod' => 'required',
            'nom_operateur_oksa' => 'required',
            'prenom_operateur_oksa' => 'required',
        ]);

        // =====================
        // CREATE OPERATION
        // =====================
        $operation = Operation::create([

            // INFO PRODUCTION
            'nom_agent_prod' => $request->nom_agent_prod,
            'prenom_agent_prod' => $request->prenom_agent_prod,
            'nom_operateur_oksa' => $request->nom_operateur_oksa,
            'prenom_operateur_oksa' => $request->prenom_operateur_oksa,

            'date_controle' => $now->toDateString(),
            'heure_controle' => $now->format('H:i'),

            // TS (SAFE CHECKBOXES)
            'ts106' => $request->ts106 ?? 'Non fait',
            'ts112' => $request->ts112 ?? 'Non fait',
            'ts104' => $request->ts104 ?? 'Non fait',
            'ts105' => $request->ts105 ?? 'Non fait',
            'ts111' => $request->ts111 ?? 'Non fait',
            'ts101' => $request->ts101 ?? 'Non fait',

            // P2O5 LS
            'p2o5_ls_106' => $request->p2o5_ls_106,
            'p2o5_ls_112' => $request->p2o5_ls_112,
            'p2o5_ls_104' => $request->p2o5_ls_104,

            // P2O5 LN
            'p2o5_ln_105' => $request->p2o5_ln_105,
            'p2o5_ln_111' => $request->p2o5_ln_111,
            'p2o5_ln_101' => $request->p2o5_ln_101,

            // SC LS
            'sc_ls_106' => $request->sc_ls_106,
            'sc_ls_112' => $request->sc_ls_112,
            'sc_ls_104' => $request->sc_ls_104,

            // SC LN
            'sc_ln_105' => $request->sc_ln_105,
            'sc_ln_111' => $request->sc_ln_111,
            'sc_ln_101' => $request->sc_ln_101,

            // AL LS
            'al_ls_106' => $request->al_ls_106,
            'al_ls_112' => $request->al_ls_112,
            'al_ls_104' => $request->al_ls_104,

            // AL LN
            'al_ln_105' => $request->al_ln_105,
            'al_ln_111' => $request->al_ln_111,
            'al_ln_101' => $request->al_ln_101,

            'status' => 'pending',
        ]);

        // =====================
        // STOCK SAFE
        // =====================
        if ($request->gants === 'oui') {
            $stock = Stock::where('name', 'Gants')->first();
            if ($stock && $stock->quantity > 0) {
                $stock->decrement('quantity');
            }
        }

        if ($request->casque === 'oui') {
            $stock = Stock::where('name', 'Casque')->first();
            if ($stock && $stock->quantity > 0) {
                $stock->decrement('quantity');
            }
        }

        // =====================
        // NOTIFICATIONS SAFE
        // =====================
        $laboUsers = User::where('role', 'labo')->get();

        if ($laboUsers->isNotEmpty()) {
            Notification::send($laboUsers, new NewOperationNotification($operation));
        }

        return back()->with('success', 'Operation saved successfully');
    }
}