@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Criar Categoria</h1>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('categorias.store') }}" method="POST">
        @csrf

        <div>
            <label for="nome">Nome</label><br>
            <input type="text" name="nome" id="nome" value="{{ old('nome') }}">
        </div>

        <div style="margin-top: 10px;">
            <label for="descricao">Descrição</label><br>
            <textarea name="descricao" id="descricao" rows="4">{{ old('descricao') }}</textarea>
        </div>

        <div style="margin-top: 10px;">
            <button type="submit">Salvar</button>
            <a href="{{ route('categorias.index') }}">Voltar</a>
        </div>
    </form>
</div>
@endsection
