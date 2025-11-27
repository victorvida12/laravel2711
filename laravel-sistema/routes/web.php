<?php

use App\Http\Controllers\ProdutoController;
use Illuminate\Support\Facades\Route;

// Rota principal
Route::get('/', function () {
    return redirect()->route('produtos.index');
});

// TODAS as rotas públicas (sem middleware de autenticação)
Route::resource('produtos', ProdutoController::class);
Route::get('/produtos/categoria/{categoria}', [ProdutoController::class, 'filtrarPorCategoria'])->name('produtos.filtrar');

// Rotas de autenticação
Route::get('/login', function () {
    if (session()->has('usuario')) {
        return redirect()->route('produtos.index');
    }
    return view('auth.login');
})->name('login');

Route::post('/login', function () {
    request()->validate([
        'usuario' => 'required|string',
        'senha' => 'required|string'
    ]);

    if (request('usuario') === 'admin' && request('senha') === '123456') {
        session(['usuario' => request('usuario')]);
        return redirect()->route('produtos.index')
            ->with('success', 'Login realizado com sucesso!');
    }

    return back()->with('error', 'Credenciais inválidas!');
});

// ADICIONE ESTA ROTA QUE ESTAVA FALTANDO:
Route::get('/logout', function () {
    session()->forget('usuario');
    return redirect()->route('produtos.index')
        ->with('success', 'Logout realizado com sucesso!');
})->name('logout'); // <- Este name('logout') é importante!