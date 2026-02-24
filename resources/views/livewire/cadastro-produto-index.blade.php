<div class="mt-5">
    @if(session()->has('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="close"></button>
    </div>    
    @endif

   
    <div class="mb-3 text-end">
        <a href="/produto/create" class="btn btn-success">
            <i class="bi me-1"></i> Cadastrar
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Nome</th>
                        <th>Ingredientes</th>
                        <th>Valor</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($produtos as $t)
                    <tr>
                        <td>{{ $t->id }}</td>
                        <td>{{ $t->nome }}</td>
                        <td>{{ $t->ingredientes }}</td>
                        <td>{{ $t->valor }}</td>
                        <td>
                            <a href="{{ route('produto.edit', ['id' => $t->id])}}" 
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