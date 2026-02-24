<?php

namespace App\Livewire;

use App\Models\Produto;
use Livewire\Component;

class CadastroProdutoIndex extends Component
{
      public function render()
    {
    
        $produtos = Produto::all();

         return view('livewire.cadastro-produto-index', compact('produtos'));
    }
}
