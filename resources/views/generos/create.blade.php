@extends('layouts.app')

@section('header')
    <h2 class="text-xl font-semibold leading-tight text-gray-800">
        Cadastrar novo gênero
    </h2>
@endsection

@section('content')
    <div class="py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-lg bg-white p-6 shadow-sm">

                <h3 class="mb-6 text-lg font-medium text-gray-900">
                    Informações do gênero
                </h3>

                <form action="{{ route('generos.store') }}" method="POST">
                    @csrf

                    @include('generos._form', ['genero' => null])
                </form>

            </div>
        </div>
    </div>
@endsection