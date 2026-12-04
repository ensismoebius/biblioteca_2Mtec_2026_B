<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model representando a tabela de reservas e filas de espera.
 */
class Reserva extends Model
{
    use HasFactory;

    // Define o nome exato da tabela no banco de dados
    protected $table = 'RESERVAS';

    // Define a chave primária correta
    protected $primaryKey = 'RSVCODIGO';

    // Desativa os timestamps (created_at e updated_at) caso a tabela não os tenha
    public $timestamps = false;

    // Campos permitidos para salvamento em massa
    protected $fillable = [
        'RSVLIVRO',
        'RSVUSUARIO',
        'RSVDATA',
        'status',
    ];
}
