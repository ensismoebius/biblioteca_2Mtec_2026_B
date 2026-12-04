<?php

namespace App\Http\Controllers;

use App\Models\Emprestimo;
use App\Models\Reserva; // IMPLEMENTAR LOGICA NO MODELS EMPRESTIMO
use Carbon\Carbon; // Framework que manipula data e hora

/**
 * Controller responsável pela gestão de empréstimos.
 */
class EmprestimoController extends Controller
{
    /**
     * Realiza a renovação de um empréstimo ativo.
     */
    public function renovar($id)
    {
        $emprestimo = Emprestimo::findOrFail($id);

        // Ve se o emprestimo ja foi encerado
        if (! is_null($emprestimo->EMPDTDEVOL)) {
            return redirect()->back()->with('error', 'Este empréstimo já foi finalizado.');
        }

        // Validação se o emprestimo esta em dia
        $hoje = Carbon::now()->startOfDay();
        $dataLimite = Carbon::parse($emprestimo->EMPDTLIMITE)->startOfDay();

        if ($hoje->gt($dataLimite)) {
            return redirect()->back()->with('error', 'Renovação disponível apenas para empréstimos em dia.');
        }

        // essa parte(if inteiro) abaixo faz com que capte se o usuario clicou 2x tenatndo burlar o sistema. Impedindo uma segunda tentativa
        if ($emprestimo->vezes_renovado >= 1) {
            return redirect()->back()->with('error', 'Segunda tentativa de renovação do mesmo empréstimo é bloqueada.');
        }

        $temFilaDeEspera = Reserva::where('RSVLIVRO', $emprestimo->EMPLIVRO)
            ->where('status', 'pendente')
            ->exists();

        $emprestimo->EMPDTLIMITE = Carbon::parse($emprestimo->EMPDTLIMITE)->addDays(7);
        $emprestimo->vezes_renovado += 1;
        $emprestimo->save();

        return redirect()->route('emprestimos.index')->with('success', 'Empréstimo renovado com sucesso!');
    }
}
