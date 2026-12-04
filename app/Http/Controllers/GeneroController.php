<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGeneroRequest;
use App\Http\Requests\UpdateGeneroRequest;
use App\Models\Genero;

/**
 * Controlador responsável pelo gerenciamento de gêneros.
 */
class GeneroController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $generos = Genero::orderBy('GNRNOME')->paginate(15);

        return view('generos.index', compact('generos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('generos.create');
    }

    /**
     * Store a newly created resource in storage.
     */

    /**
     * Display the specified resource.
     */
    public function show(Genero $genero)
    {
        return view('generos.show', compact('genero'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Genero $genero)
    {
        return view('generos.edit', compact('genero'));
    }

    /**
     * Remove um gênero do banco de dados.
     */
    public function destroy(Genero $genero)
    {
        $genero->delete();

        return redirect()
            ->route('generos.index')
            ->with('success', 'Gênero excluído com sucesso.');
    }

    /**
     * Armazena um novo gênero no banco de dados.
     */
    public function store(StoreGeneroRequest $request)
    {

        $dados = $request->validated();

        Genero::create($dados);

        return redirect()->route('generos.index')
            ->with('success', 'Gênero cadastrado com sucesso!');
    }

    /**
     * Atualiza um gênero existente no banco de dados.
     */
    public function update(UpdateGeneroRequest $request, Genero $genero) // ou $id, conforme criado na issue #31
    {
        $dados = $request->validated();

        $genero->update($dados);

        return redirect()->route('generos.index')
            ->with('success', 'Gênero atualizado com sucesso!');
    }
}
