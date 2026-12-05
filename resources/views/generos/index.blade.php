@extends('layouts.app')

@section('header')
    <h2 class="text-xl font-semibold leading-tight text-gray-800">
        Gêneros
    </h2>
@endsection

@section('content')
    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            @if (session('success'))
                <x-alerta tipo="sucesso">
                    {{ session('success') }}
                </x-alerta>
            @endif

            <div class="flex items-center justify-between">
                <h3 class="text-lg font-medium text-gray-900">
                    Lista de gêneros
                </h3>

                <a href="{{ route('generos.create') }}">
                    <x-botao variante="primario">
                        Novo gênero
                    </x-botao>
                </a>
            </div>

            @if ($generos->isEmpty())
                <div class="rounded-lg border border-gray-200 bg-white p-8 text-center">
                    <h4 class="text-lg font-semibold text-gray-800">
                        Nenhum gênero cadastrado
                    </h4>

                    <p class="mt-2 text-sm text-gray-600">
                        Ainda não existem gêneros registrados no sistema.
                    </p>

                    <div class="mt-4">
                        <a href="{{ route('generos.create') }}">
                            <x-botao variante="primario">
                                Cadastrar primeiro gênero
                            </x-botao>
                        </a>
                    </div>
                </div>
            @else
                <x-tabela>
                    <thead>
                        <tr>
                            <th scope="col">Nome do gênero</th>
                            <th scope="col" class="text-right">Ações</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($generos as $genero)
                            <tr>
                                <td>{{ $genero->GNRNOME }}</td>

                                <td class="text-right">
                                    <div class="flex justify-end gap-2">

                                        <a href="{{ route('generos.edit', $genero) }}">
                                            <x-botao variante="secundario">
                                                Editar
                                            </x-botao>
                                        </a>

                                        <form
                                            action="{{ route('generos.destroy', $genero) }}"
                                            method="POST"
                                            onsubmit="return confirm('Tem certeza de que deseja excluir este gênero?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <x-botao variante="perigo" type="submit">
                                                Excluir
                                            </x-botao>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </x-tabela>

                <div class="mt-4">
                    {{ $generos->links() }}
                </div>
            @endif

        </div>
    </div>
@endsection