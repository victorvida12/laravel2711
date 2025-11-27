<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Produto;

class ProdutosSeeder extends Seeder
{
    public function run(): void
    {
        $produtos = [
            [
                'nome' => 'Smartphone Samsung Galaxy',
                'descricao' => 'Smartphone Samsung Galaxy S23 com 128GB, 8GB RAM, câmera tripla',
                'preco' => 1299.99,
                'quantidade' => 15,
                'categoria' => 'Eletrônicos',
                'imagem' => null,
            ],
            [
                'nome' => 'Notebook Dell Inspiron',
                'descricao' => 'Notebook Dell Inspiron 15, Intel i5, 8GB RAM, SSD 256GB',
                'preco' => 2499.90,
                'quantidade' => 8,
                'categoria' => 'Eletrônicos',
                'imagem' => null,
            ],
            [
                'nome' => 'Camiseta Nike Dry-Fit',
                'descricao' => 'Camiseta esportiva Nike tecnologia dry-fit, tamanhos P/M/G',
                'preco' => 89.90,
                'quantidade' => 30,
                'categoria' => 'Roupas',
                'imagem' => null,
            ],
            [
                'nome' => 'Tênis Adidas Runfalcon',
                'descricao' => 'Tênis Adidas Runfalcon 3.0 para corrida, amortecimento comfort',
                'preco' => 199.99,
                'quantidade' => 12,
                'categoria' => 'Esportes',
                'imagem' => null,
            ],
            [
                'nome' => 'Livro PHP e Laravel',
                'descricao' => 'Livro completo sobre desenvolvimento web com PHP e Laravel',
                'preco' => 59.90,
                'quantidade' => 25,
                'categoria' => 'Livros',
                'imagem' => null,
            ],
            [
                'nome' => 'Panela de Pressão Elétrica',
                'descricao' => 'Panela de pressão elétrica 6L, digital, com timer',
                'preco' => 189.90,
                'quantidade' => 10,
                'categoria' => 'Casa',
                'imagem' => null,
            ],
        ];

        foreach ($produtos as $produto) {
            Produto::create($produto);
        }
    }
}