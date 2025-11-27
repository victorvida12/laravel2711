@extends('layouts.app')

@section('title', 'Editar Produto')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">Editar Produto: {{ $produto->nome }}</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('produtos.update', $produto) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="nome" class="form-label">Nome do Produto *</label>
                        <input type="text" class="form-control @error('nome') is-invalid @enderror" 
                               id="nome" name="nome" value="{{ old('nome', $produto->nome) }}" required>
                        @error('nome')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="descricao" class="form-label">Descrição *</label>
                        <textarea class="form-control @error('descricao') is-invalid @enderror" 
                                  id="descricao" name="descricao" rows="3" required>{{ old('descricao', $produto->descricao) }}</textarea>
                        @error('descricao')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="preco" class="form-label">Preço (R$) *</label>
                                <input type="number" step="0.01" min="0" class="form-control @error('preco') is-invalid @enderror" 
                                       id="preco" name="preco" value="{{ old('preco', $produto->preco) }}" required>
                                @error('preco')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="quantidade" class="form-label">Quantidade em Estoque *</label>
                                <input type="number" min="0" class="form-control @error('quantidade') is-invalid @enderror" 
                                       id="quantidade" name="quantidade" value="{{ old('quantidade', $produto->quantidade) }}" required>
                                @error('quantidade')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="categoria" class="form-label">Categoria *</label>
                        <select class="form-select @error('categoria') is-invalid @enderror" 
                                id="categoria" name="categoria" required>
                            <option value="">Selecione uma categoria</option>
                            <option value="Eletrônicos" {{ old('categoria', $produto->categoria) == 'Eletrônicos' ? 'selected' : '' }}>Eletrônicos</option>
                            <option value="Roupas" {{ old('categoria', $produto->categoria) == 'Roupas' ? 'selected' : '' }}>Roupas</option>
                            <option value="Livros" {{ old('categoria', $produto->categoria) == 'Livros' ? 'selected' : '' }}>Livros</option>
                            <option value="Casa" {{ old('categoria', $produto->categoria) == 'Casa' ? 'selected' : '' }}>Casa</option>
                            <option value="Esportes" {{ old('categoria', $produto->categoria) == 'Esportes' ? 'selected' : '' }}>Esportes</option>
                            <option value="Beleza" {{ old('categoria', $produto->categoria) == 'Beleza' ? 'selected' : '' }}>Beleza</option>
                            <option value="Automotivo" {{ old('categoria', $produto->categoria) == 'Automotivo' ? 'selected' : '' }}>Automotivo</option>
                        </select>
                        @error('categoria')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="imagem" class="form-label">Imagem do Produto</label>
                        
                        @if($produto->imagem)
                            <div class="mb-2">
                                <img src="{{ Storage::url($produto->imagem) }}" alt="Imagem atual" class="img-thumbnail" style="max-height: 150px;">
                                <div class="form-text">Imagem atual</div>
                            </div>
                        @endif
                        
                        <input type="file" class="form-control @error('imagem') is-invalid @enderror" 
                               id="imagem" name="imagem" accept=".jpg,.jpeg,.png">
                        @error('imagem')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Deixe em branco para manter a imagem atual. Formatos: JPG, PNG (max: 2MB)</div>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('produtos.index') }}" class="btn btn-secondary me-md-2">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Atualizar Produto</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection