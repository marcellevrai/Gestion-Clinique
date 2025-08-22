<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="container mt-5">
    <div class="row mb-3">
        <div class="col-12">
            <div class="card shadow-sm border-0 rounded-1">
                <div class="card-body text-left">
                    <h3 class="fw-bold text-primary">
                    <i class="bi bi-diagram-3-fill text-primary fs-1"></i> Gestion des Départements
                    </h3>
                    <p class="text-muted mb-0">Entrer le nom d'un département et ajoutez le à la liste .</p>
                </div>
            </div>
        </div>
    </div>

    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <!-- Formulaire d'ajout -->
    
    <div class="row mb-3">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-1">
                <div class="card-body">
                <form action="<?= base_url('departements/store') ?>" method="post" class="mb-2">
                 <div class="row">
                    <div class="col-md-8">
                        <input type="text" name="nom" class="form-control" placeholder="Nom du département" required>
                    </div>
                    <div class="col-md-4">
                        <button class="btn btn-primary w-100">Ajouter</button>
                    </div>
                 </div>
                </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des départements -->
    <table class="table table-bordered">
        <thead class="table-light">
            <tr>
                <th>#</th>
                <th>Nom du Département</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($departements)) : ?>
                <?php foreach ($departements as $index => $dept) : ?>
                    <tr>
                        <td><?= esc($dept['id']) ?></td>
                        <td><?= esc($dept['nom']) ?></td>
                        <td>
                        <a href="<?= base_url('departements/delete/' . $dept['id'] ) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet departement ?')">
                          <i class="bi bi-trash"></i>
                        </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else : ?>
                <tr>
                    <td colspan="2">Aucun département ajouté.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
