@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Categorias</h1>

    @if (session('success'))
        <div style="color: green; margin-bottom: 10px;">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('categorias.create') }}">Nova Categoria</a>

    <table border="1" cellpadding="8" cellspacing="0" style="margin-top: 10px; width: 100%;">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Descrição</th>
                <th>Criado em</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($categorias as $categoria)
            <tr>
                <td>{{ $categoria->id }}</td>
                <td>{{ $categoria->nome }}</td>
                <td>{{ $categoria->descricao }}</td>
                <td>{{ $categoria->created_at }}</td>
                <td>
                    <a href="{{ route('categorias.edit', $categoria) }}">Editar</a>

                    <form action="{{ route('categorias.destroy', $categoria) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Tem certeza que deseja excluir?')">
                            Excluir
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5">Nenhuma categoria cadastrada.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
