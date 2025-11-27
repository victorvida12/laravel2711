@extends('layouts.app')

@section('title', $produto->nome)

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Detalhes do Produto</h4>
                    <div>
                        <a href="{{ route('produtos.edit', $produto) }}" class="btn btn-warning btn-sm">Editar</a>
                        <a href="{{ route('produtos.index') }}" class="btn btn-secondary btn-sm">Voltar</a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        @if($produto->imagem)
                            <img src="{{ Storage::url($produto->imagem) }}" alt="{{ $produto->nome }}" class="img-fluid rounded">
                        @else
                            <div class="bg-light d-flex align-items-center justify-content-center rounded" style="height: 300px;">
                                <span class="text-muted">Sem imagem</span>
                            </div>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <h3>{{ $produto->nome }}</h3>
                        <p class="text-muted">{{ $produto->descricao }}</p>
                        
                        <div class="mt-4">
                            <p><strong>Preço:</strong> R$ {{ number_format($produto->preco, 2, ',', '.') }}</p>
                            <p><strong>Estoque:</strong> {{ $produto->quantidade }} unidades</p>
                            <p>
                                <strong>Categoria:</strong> 
                                <span class="badge bg-primary">{{ $produto->categoria }}</span>
                            </p>
                            <p><strong>Cadastrado em:</strong> {{ $produto->created_at->format('d/m/Y H:i') }}</p>
                            <p><strong>Última atualização:</strong> {{ $produto->updated_at->format('d/m/Y H:i') }}</p>
                        </div>

                        <div class="mt-4">
                            <form action="{{ route('produtos.destroy', $produto) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" 
                                        onclick="return confirm('Tem certeza que deseja excluir este produto? Esta ação não pode ser desfeita.')">
                                    Excluir Produto
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection