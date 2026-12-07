<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegistroChamada extends Model
{
    protected $table = 'registros_chamadas';

    public $timestamps = false;

    protected $fillable = [
        'triagem_id',
        'paciente_id',
        'funcionario_id',
        'acao',
        'status_anterior',
        'status_novo',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function triagem()
    {
        return $this->belongsTo(Triagem::class);
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class);
    }

    public function funcionario()
    {
        return $this->belongsTo(Funcionario::class);
    }
}