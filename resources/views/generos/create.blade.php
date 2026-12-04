@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Cadastrar Novo Gênero</h2>

    <form action="{{ route('generos.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="GNRNOME" class="form-label">Nome do Gênero</label>
            <input type="text" class="form-control @error('GNRNOME') is-invalid @enderror" id="GNRNOME" name="GNRNOME" value="{{ old('GNRNOME') }}">
            
            @error('GNRNOME')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Salvar</button>
        <a href="{{ route('generos.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection