<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    @livewireStyles
    <title>Sistema de Lanchonete</title>
</head>

<body class="d-flex flex-column min-vh-100 bg-light">

    <!-- Header -->
    <header class="bg-primary text-white py-3">
        <div class="container text-center">
            <h1 class="fw-bold mb-1">Sistema de Pedidos</h1>
            <span class="badge bg-light text-primary">Faça seu pedido</span>
        </div>
    </header>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="#">Lanchonete</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Alternar navegação">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <div class="navbar-nav">
                    <a href="/cliente" class="nav-link text-primary">Clientes</a>
                    <a href="/produto" class="nav-link text-primary">Produtos</a>
                    <a href="/funcionario" class="nav-link text-primary">Funcionarios</a>
                    <a href="/pedido" class="nav-link text-primary">Pedidos</a>
                </div>
            </div>
        </div>
    </nav>

    <main class="container my-4 flex-grow-1">
        {{ $slot }}
    </main>

    
    <footer class="bg-primary text-white text-center py-3 mt-auto">
        &copy; 2026 Sistema de Lanchonete
    </footer>

    @livewireScripts
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>