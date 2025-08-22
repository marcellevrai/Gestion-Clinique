<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid mt-5">
    
    <div class="row mb-3">
        <div class="col-12">
            <div class="card shadow-sm border-0 rounded-1">
                <div class="card-body text-left">
                    <h3 class="fw-bold text-primary">
                    <i class="bi bi-speedometer2"></i> Tableau de bord
                    </h3>
                    <p class="text-muted mb-0">Vue d'ensemble des données de la clinique.</p>
                </div>
            </div>
        </div>
    </div>
    

    <div class="row g-4 justify-content-center mt-3">
        <div class="col-md-4">
            <div class="card shadow border-0 rounded-1 bg-light">
                <div class="card-body text-center">
                    <h5 class="card-title text-uppercase text-muted">Total Employés</h5>
                    <h2 class="fw-bold text-success"><?= $totalEmployes ?></h2>
                    <i class="bi bi-people-fill text-success fs-1"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow border-0 rounded-1 bg-light">
                <div class="card-body text-center">
                    <h5 class="card-title text-uppercase text-muted">Total Départements</h5>
                    <h2 class="fw-bold text-primary"><?= $totalDepartements ?></h2>
                    <i class="bi bi-diagram-3-fill text-primary fs-1"></i>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
