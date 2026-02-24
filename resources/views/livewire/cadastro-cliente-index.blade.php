<div class="mt-5">
    @if(session()->has('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}

        <button type="button" class="btn-close" data-bs-dismiss="alert"
        aria-label="close">

        </button>
        
    </div>    
    @endif


    <div class="mb-3 text-end">
        <a href="/cliente/create" class="btn btn-success">
            <i class="bi me-1"></i> Cadastrar
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nome</th>
                        <th>Endereco</th>
                        <th>Telefone</th>
                        <th>Cpf</th>
                        <th>Email</th>
                        <th>Senha</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($clientes as $t)
                        
                    
                    <tr>
                        <td>{{ $t->id}}</td>
                        <td>{{ $t->nome}}</td>
                        <td>{{ $t->endereco}}</td>
                        <td>{{ $t->telefone}}</td>
                        <td>{{ $t->cpf}}</td>
                        <td>{{ $t->email}}</td>
                        <td>{{ $t->senha}}</td>
                        <td>
                            <a href="{{ route('cliente.edit', ['id' => $t->id])}}" 
                                class="btn btn-primary btn-sm">Editar</a>


                            <button class="btn btn-danger btn-sm"
                            wire:confirm="Deseja excluir a tarefa">Excluir</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
