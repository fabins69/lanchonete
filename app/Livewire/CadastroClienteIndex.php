<?php

namespace App\Livewire;

use App\Models\Cliente;
use Livewire\Component;

class CadastroClienteIndex extends Component
{


      public function render()
    {
    
        $clientes = Cliente::all();

        return view('livewire.cadastro-cliente-index', compact('clientes'));
    }
    
}
