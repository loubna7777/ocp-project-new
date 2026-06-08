<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\LaboTime;

class Operation extends Model
{
    protected $fillable = [

        // =====================
        // 👷 PRODUCTION INFO
        // =====================
        'nom_agent_prod',
        'prenom_agent_prod',
        'nom_operateur_oksa',
        'prenom_operateur_oksa',
        'date_controle',
        'heure_controle',

        // =====================
        // TS
        // =====================
        'ts106',
        'ts112',
        'ts104',
        'ts105',
        'ts111',
        'ts101',

        // =====================
        // P2O5 LS
        // =====================
        'p2o5_ls_106',
        'p2o5_ls_112',
        'p2o5_ls_104',

        // =====================
        // P2O5 LN
        // =====================
        'p2o5_ln_105',
        'p2o5_ln_111',
        'p2o5_ln_101',

        // =====================
        // SE LS
        // =====================
        'se_ls_106',
        'se_ls_112',
        'se_ls_104',

        // =====================
        // SE LN
        // =====================
        'se_ln_105',
        'se_ln_111',
        'se_ln_101',

        // =====================
        // AL LS
        // =====================
        'al_ls_106',
        'al_ls_112',
        'al_ls_104',

        // =====================
        // AL LN
        // =====================
        'al_ln_105',
        'al_ln_111',
        'al_ln_101',

        // =====================
        // STATUS
        // =====================
        'status',

        // =====================
        // JSON
        // =====================
        'samples',
    ];

    protected $casts = [
        'samples' => 'array',
    ];

    protected $attributes = [
        'status' => 'pending',
    ];

    // relation
    public function laboTimes()
    {
        return $this->hasMany(LaboTime::class, 'operation_id');
    }
}