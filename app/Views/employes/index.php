<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid mt-4">
    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>
    <!-- EN-TÊTE -->
    <div class="row mb-3">
        <div class="col-12">
            <div class="card shadow-sm border-0 rounded-1">
                <div class="card-body text-left">
                    <h3 class="fw-bold text-primary">
                        <i class="bi bi-people-fill me-2"></i> Liste des Employés
                    </h3>
                    <p class="text-muted mb-0">Visualisez tous les employés enregistrés avec leur département respectif.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- BARRE DE RECHERCHE -->
    <div class="row mb-3">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-1">
                <div class="card-body">
                    <form method="get" class="row g-2">
                        <div class="col-md-10">
                            <input type="text" name="search" class="form-control" placeholder="Rechercher un employé par nom ou prénom..." value="<?= esc($search ?? '') ?>">
                        </div>
                        <div class="col-md-2 text-end">
                            <button class="btn btn-outline-primary w-100">
                                <i class="bi bi-search"></i> Rechercher
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- TABLEAU DES EMPLOYÉS -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-lg rounded-1">
                <div class="card-body">
                    <?php

                                                                                                                                                    use App\Models\Employe;

 if (count($employes) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Nom</th>
                                        <th>Prénom</th>
                                        <th>Email</th>
                                        <th>Département</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($employes as $index => $emp): ?>
                                        <tr>
                                            <td><?= $index + 1 ?></td>
                                            <td><?= esc($emp['nom']) ?></td>
                                            <td><?= esc($emp['prenom']) ?></td>
                                            <td><?= esc($emp['email']) ?></td>
                                            <td><?= esc($emp['departement_nom']) ?></td>
                                            <td>
                                            <button class="btn btn-sm btn-warning" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#editModal<?= $emp['id'] ?>">
                                            <i class="bi bi-pencil"></i>
                                            </button>

                                                <a href="<?= base_url('employes/delete/' . $emp['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet employé ?')">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        <?php foreach ($employes as $emp): ?>
                                          <?= view('Employes/modal', ['emp' => $emp, 'departements' => $departements]) ?>
                                        <?php endforeach; ?>

                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info text-center mb-0">
                            Aucun employé trouvé.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
