<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Representa um clientecadastrado na biblioteca
 */
class Cliente extends Model
{
    protected $table = 'CLIENTES';

    protected $primaryKey = 'CLICODIGO';

    public $timestamps = false;

    protected $fillable = [
        'CLINOME',
        'CLICPF',
        'CLITELEFONE',
        'CLIEMAIL',
        'CLIDTNASC',
        'CLIDTCAD',
    ];

    protected $casts = [
        'CLIDTNASC' => 'date',
        'CLIDTCAD' => 'date',
    ];

    /**
     * Empréstimos realizados pelo cliente
     */
    public function emprestimos(): HasMany
    {
        return $this->hasMany(Emprestimo::class, 'EMPCLIENTE', 'CLICODIGO');
    }

    /**
     * Retorna a idade atual do cliente
     */
    public function getIdadeAttribute(): ?int
    {
        if (! $this->CLIDTNASC) {
            return null;
        }

        return $this->CLIDTNASC->age;
    }
}
