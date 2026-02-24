<?php

namespace App\Livewire;

use App\Models\Funcionario;
use Livewire\Component;

class CadastroFuncionarioIndex extends Component
{

    public function delete($id){
        $funcionario = Funcionario::find($id);
        
        

        if ($funcionario) {
            $funcionario->delete();
            
            session()->flash('message', 'Funcionario deletado com sucesso!');
           
        }

    }
    public function render()
    {

         $funcionarios = Funcionario::all();


        return view('livewire.cadastro-funcionario-index', compact('funcionarios'));
    }
}
