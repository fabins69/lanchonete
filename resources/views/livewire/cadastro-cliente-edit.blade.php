<div>
<div class="mt-5">
    <div class="card">
        <h5 class="card-header">Cadastro de CLIENTES</h5>
        <div class="card-body">
            <form wire:submit.prevent="update">
                <div class="mb-3">
                    <label for="name" class="form-label">Nome</label>
                    <input type="text" class="form-control" wire:model="nome"
                    name="nome" id="nome" placeholder="Ex: jacinto">

                </div>

                <div class="mb-3">
                    <label for="endereco" class="form-label"> Endereco</label>
                    <input type="text" class="form-control" wire:model="endereco"
                    name="endereco" id="endereco" placeholder="Ex: jacinto pinto">
                </div>

                <div class="mb-3">
                    <label for="telefone" class="form-label">Telefone</label>
                    <input type="text" class="form-control" wire:model="telefone"
                    name="telefone" id="telefone" placeholder="Ex: 123456789">
                </div>

                <div class="mb-3">
                    <label for="cpf" class="form-label">Cpf</label>
                    <input type="text" class="form-control" wire:model="cpf"
                    name="cpf" id="cpf" placeholder="Ex: 123456789-01">
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="text" class="form-control" wire:model="email"
                    name="email" id="email" placeholder="Ex: clebis@gmail.com">
                </div>

                <div class="mb-3">
                    <label for="senha" class="form-label">Senha</label>
                    <input type="text" class="form-control" wire:model="senha"
                    name="senha" id="senha" placeholder="Ex: clebisgostoso69">
                </div>




                <div class="mb-3">
                    <button type="submit" class="btn btn-success">Salvar</button>

                </div>
            </form>

        </div>

    </div>
</div>