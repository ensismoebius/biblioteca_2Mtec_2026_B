<?php

namespace App\Models;

// ?????
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model representando a tabela de empréstimos.
 */
class Emprestimo extends Model
{
    protected $table = 'EMPRESTIMOS';

    protected $primaryKey = 'EMPCODIGO';

    public $timestamps = false;

    protected $fillable = [
        'EMPLIVRO',
        'EMPUSUARIO',
        'EMPCLIENTE',
        'EMPDTEMPR',
        'EMPDTDEVOL',
    ];

    protected $casts = [
        'EMPDTEMPR' => 'date',
        'EMPDTDEVOL' => 'date',
    ];

    /**
     * Livro relacionado ao empréstimo
     */
    public function livro(): BelongsTo
    {
        return $this->belongsTo(Livro::class, 'EMPLIVRO', 'LVRCODIGO');
    }

    /**
     * Cliente responsável pelo empréstimo
     */
    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'EMPCLIENTE', 'CLICODIGO');
    }

    /**
     * Usuário que registrou o empréstimo
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'EMPUSUARIO', 'USRCODIGO');
    }

    /**
     * Filtra os empréstimos que ainda não foram devolvidos
     */
    public function scopeAtivos(Builder $query): Builder
    {
        return $query->whereNull('EMPDTDEVOL');
    }

    /**
     * Filtra os empréstimos que já foram devolvidos
     */
    public function scopeDevolvidos(Builder $query): Builder
    {
        return $query->whereNotNull('EMPDTDEVOL');
    }
}
