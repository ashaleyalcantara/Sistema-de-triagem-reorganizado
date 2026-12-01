<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SolicitacaoConta extends Model
{
    use HasFactory;

    public const STATUS_PENDENTE = 'pendente';

    protected $table = 'solicitacoes_contas';

    protected $fillable = [
        'nome_completo',
        'cpf',
        'telefone',
        'email',
        'cargo',
        'status',
    ];
}
