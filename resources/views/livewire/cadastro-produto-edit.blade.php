<div class="mt-5">
    <div class="card">
        <h5 class="card-header">Cadastro de Produtos</h5>
        <div class="card-body">
            <form wire:submit.prevent="update">
                <div class="mb-3">
                    <label for="name" class="form-label">Nome</label>
                    <input type="text" class="form-control" wire:model="nome"
                    name="nome" id="nome" placeholder="Ex: bolo">

                </div>

                <div class="mb-3">
                    <label for="ingredientes" class="form-label"> Ingredientes</label>
                    <input type="text" class="form-control" wire:model="ingredientes"
                    name="ingredientes" id="ingredientes" placeholder="Ex: ovo">
                </div>

                <div class="mb-3">
                    <label for="valor" class="form-label">valor</label>
                    <input type="number" class="form-control" wire:model="valor"
                    name="valor" step="0.01" id="valor" placeholder="Ex: 12,5">
                </div>

                <div class="mb-3">
                    <button type="submit" class="btn btn-success">Salvar</button>

                </div>
            </form>

        </div>

    </div>
</div>