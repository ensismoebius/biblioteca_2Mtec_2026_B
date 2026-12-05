<div class="space-y-4">

    <x-campo
        label="Nome do gênero"
        name="GNRNOME"
        :value="old('GNRNOME', $genero?->GNRNOME)"
        placeholder="Digite o nome do gênero"
        required
    />

    <div class="flex items-center gap-3">
        <x-botao variante="primario" type="submit">
            {{ $genero ? 'Atualizar gênero' : 'Cadastrar gênero' }}
        </x-botao>

        <x-botao
            variante="secundario"
            type="button"
            onclick="window.location='{{ route('generos.index') }}'"
        >
            Cancelar
        </x-botao>
    </div>

</div>