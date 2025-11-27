@extends('layouts.app')

@section('title', 'Lista de Produtos')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Produtos Cadastrados</h1>
    <a href="{{ route('produtos.create') }}" class="btn btn-primary">Novo Produto</a>
</div>

@if($ultimaCategoria !== 'todas')
    <div class="alert alert-info">
        Última categoria visualizada: <strong>{{ $ultimaCategoria }}</strong>
        <a href="{{ route('produtos.index') }}" class="float-end">Ver todas</a>
    </div>
@endif

<div class="row">
    @foreach($produtos as $produto)
    <div class="col-md-4 mb-4">
        <div class="card product-card h-100">
            @if($produto->imagem)
                <img src="{{ Storage::url($produto->imagem) }}" class="card-img-top" alt="{{ $produto->nome }}" style="height: 200px; object-fit: cover;">
            @else
                <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                    <span class="text-muted">Sem imagem</span>
                </div>
            @endif
            
            <div class="card-body">
                <h5 class="card-title">{{ $produto->nome }}</h5>
                <p class="card-text">{{ Str::limit($produto->descricao, 100) }}</p>
                <p class="card-text">
                    <strong>Preço:</strong> R$ {{ number_format($produto->preco, 2, ',', '.') }}<br>
                    <strong>Estoque:</strong> {{ $produto->quantidade }}<br>
                    <strong>Categoria:</strong> 
                    <a href="{{ route('produtos.filtrar', $produto->categoria) }}" class="badge bg-secondary">
                        {{ $produto->categoria }}
                    </a>
                </p>
            </div>
            <div class="card-footer">
                <div class="btn-group w-100">
                    <a href="{{ route('produtos.show', $produto) }}" class="btn btn-sm btn-outline-primary">Ver</a>
                    <a href="{{ route('produtos.edit', $produto) }}" class="btn btn-sm btn-outline-warning">Editar</a>
                    <form action="{{ route('produtos.destroy', $produto) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger" 
                                onclick="return confirm('Tem certeza que deseja excluir?')">
                            Excluir
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

@if($produtos->isEmpty())
<div class="alert alert-warning text-center">
    Nenhum produto cadastrado. <a href="{{ route('produtos.create') }}">Cadastre o primeiro produto!</a>
</div>
@endif
@endsection