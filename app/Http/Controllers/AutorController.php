<?php

namespace App\Http\Controllers;

use App\Models\Autor;
use Illuminate\Http\Request;

/**
 * Controlador responsável pelo gerenciamento dos autores.
 *
 * Ele realiza operações de listagem, cadastro, consulta,
 * edição e exclusão de autores.
 */
class AutorController extends Controller
{
    /**
     * Consulta os autores com paginação de 15 registros,
     *armazenando temporariamente os resultados na sessão e
     *redireciona com uma mensagem de confirmação.
     */
    public function index()
    {
        $autores = Autor::paginate(15);

        session()->flash('autores', $autores);

        return redirect()->back()->with(
            'mensagem',
            'Sucesso ao carregar a lista de autores!!!'
        );
    }

    /**
     *Redireciona para a listagem de autores,
     *informando que o formulário de cadastro não está disponível.
     */
    public function create()
    {
        return redirect()->route('autores.index')
            ->with('mensagem', 'Formulário de cadastro de autores está indisponível.');
    }

    /**
     * Recebe os dados enviados na requisição,valida os campos,
     * cadastra o autor no banco e mostra uma mensagem de sucesso
     */
    public function store(Request $request)
    {
        $dados = $request->validate([
            'AUTNOME' => 'required|string|max:150',
            'AUTPSEUDONIMO' => 'nullable|string|max:150',
            'AUTBIOGRAFIA' => 'nullable|string',
            'AUTPAISNASC' => 'nullable|string|max:100',
        ]);

        Autor::create($dados);

        return redirect()->route('autores.index')
            ->with('mensagem', 'Sucesso ao cadastrar o autor!');
    }

    /**
     * Recebe o autor identificado através do Route Model Binding e retorna seu nome
     */
    public function show(Autor $autor)
    {
        return redirect()->route('autores.index')
            ->with('mensagem', 'Autor encontrado: '.$autor->AUTNOME);
    }

    /**
     * Identifica o autor pselecionado para a edição e mostra uma mensagem de confirmação
     */
    public function edit(Autor $autor)
    {
        return redirect()->route('autores.index')
            ->with('mensagem', 'Autor selecionado para edição: '.$autor->AUTNOME);
    }

    /**
     * // Recebe os novos dados do autor, valida as informações,
     * atualiza o registro no banco e mostra mensagem de confirmação
     */
    public function update(Request $request, Autor $autor)
    {
        $dados = $request->validate([
            'AUTNOME' => 'required|string|max:150',
            'AUTPSEUDONIMO' => 'nullable|string|max:150',
            'AUTBIOGRAFIA' => 'nullable|string',
            'AUTPAISNASC' => 'nullable|string|max:100',
        ]);

        $autor->update($dados);

        return redirect()->route('autores.index')
            ->with('mensagem', 'Sucesso ao atualizar o autor!!!');
    }

    /**
     * exclui o autor identificado através do Route Model Binding e mostra uma mensagem de sucesso
     */
    public function destroy(Autor $autor)
    {
        $autor->delete();

        return redirect()->route('autores.index')
            ->with('mensagem', 'Sucesso ao excluir o autor!!!');
    }
}
