<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid mt-4">
    
    <!-- En-tête dans une carte -->
    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-lg border-0 rounded-1">
                <div class="card-body text-left p-4">
                    <h2 class="fw-bold text-primary mb-2">
                        <i class="bi bi-person-plus-fill"></i> Ajouter un Employé
                    </h2>
                    <p class="text-muted">Complétez les informations pour enregistrer un nouvel employé dans la clinique.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Formulaire -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow-lg border-0 rounded-1">
                <div class="card-body p-5">

                    <form action="<?= base_url('employes/store') ?>" method="post">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Nom</label>
                                <input type="text" name="nom" class="form-control" placeholder="Entrez le nom" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Prénom</label>
                                <input type="text" name="prenom" class="form-control" placeholder="Entrez le prénom" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" placeholder="exemple@email.com" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Département</label>
                                <select name="departement_id" class="form-select" required>
                                    <option value="">-- Choisir un département --</option>
                                    <?php foreach ($departements as $dep): ?>
                                        <option value="<?= $dep['id'] ?>"><?= $dep['nom'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="text-end">
                            <button class="btn btn-primary px-4">
                                <i class="bi bi-check-circle me-1"></i> Enregistrer
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
