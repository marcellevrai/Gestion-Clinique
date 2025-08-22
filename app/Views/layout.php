<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?? 'Tableau de bord' ?> - Gestion Clinique</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">


    <style>
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .wrapper {
            flex: 1;
            display: flex;
        }
        .sidebar {
            width: 250px;
            background-color: #343a40;
            color: white;
            padding-top: 1rem;
            min-height: 100vh;
        }
        .sidebar a {
            color: #fff;
            text-decoration: none;
            padding: 10px;
            display: block;
        }
        .sidebar a:hover {
            background-color: #495057;
        }
        .main-content {
            flex: 1;
            padding: 20px;
            background-color: #f8f9fa;
        }
        footer {
            background-color: #343a40;
            color: #ddd;
            padding: 10px 0;
            text-align: center;
        }
      

    </style>
</head>
<body>

    <!-- Header -->
    <nav class="navbar navbar-dark bg-dark">
        <div class="container-fluid">
            <span class="navbar-brand">Gestion Clinique</span>
            <form action="<?= base_url('admin/logout') ?>" method="post">
                <button class="btn btn-outline-light btn-sm" type="submit">Déconnexion</button>
            </form>
        </div>
    </nav>

    <div class="wrapper">
        <!-- Sidebar -->
        <div class="sidebar">
    <h5 class="text-center mb-3">Menu</h5>

    <a href="<?= base_url('admin/dashboard') ?>">🏠 Dashboard</a>

    <!-- Départements -->
    <a  href="<?= route_to('DepartementIndex') ?>">
        🏢 Départements
    </a>
    

    <!-- Employés -->
    <a data-bs-toggle="collapse" href="#menuEmploye" role="button" aria-expanded="false" aria-controls="menuEmploye">
        👤 Employés
    </a>
    <div class="collapse ms-3" id="menuEmploye">
        <a href="<?= base_url('employes/create') ?>">➕ Ajouter</a>
        <a href="<?= base_url('employes/liste') ?>">📋 Liste</a>
    </div>
</div>


        <!-- Contenu principal -->
        <div class="main-content">
            <?= $this->renderSection('content') ?>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        &copy; <?= date('Y') ?> - Gestion Clinique
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
