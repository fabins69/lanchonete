<?php

use App\Models\Cliente;
use App\Livewire\CadastroClienteCreate;
use App\Livewire\CadastroClienteEdit;
use App\Livewire\CadastroClienteIndex;
use App\Livewire\CadastroFuncionarioCreate;
use App\Livewire\CadastroFuncionarioEdit;
use App\Livewire\CadastroFuncionarioIndex;
use App\Livewire\CadastroProdutoCreate;
use App\Livewire\CadastroProdutoEdit;
use App\Livewire\CadastroProdutoIndex;
use Illuminate\Support\Facades\Route;

Route::get('/cliente/create', CadastroClienteCreate::class);
Route::get('cliente', CadastroClienteIndex::class)->name('cliente.index');;
Route::get('cliente/editar/{id}', CadastroClienteEdit::class)->name('cliente.edit');

Route::get('/produto/create', CadastroProdutoCreate::class);
Route::get('/produto', CadastroProdutoIndex::class)->name('produto.index');
Route::get('produto/editar/{id}', CadastroProdutoEdit::class)->name('produto.edit');

Route::get('/funcionario/create', CadastroFuncionarioCreate::class);
Route::get('/funcionario', CadastroFuncionarioIndex::class)->name('funcionario.index');
Route::get('funcionario/editar/{id}', CadastroFuncionarioEdit::class)->name('funcionario.edit');
Route::get('funcionario/delete/{id}', CadastroFuncionarioEdit::class)->name('funcionario.delete');  
