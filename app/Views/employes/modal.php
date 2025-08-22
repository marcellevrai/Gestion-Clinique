<!-- Modal de modification pour l'employé -->
<div class="modal fade" id="editModal<?= $emp['id'] ?>" tabindex="-1" aria-labelledby="editModalLabel<?= $emp['id'] ?>" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content border-0 rounded-4 shadow-lg">
      <div class="modal-header bg-warning text-white">
        <h5 class="modal-title" id="editModalLabel<?= $emp['id'] ?>">
            <i class="bi bi-pencil-square me-1"></i> Modifier l'employé
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
      </div>
      <form action="<?= base_url('employes/update/' . $emp['id']) ?>" method="post">
        <div class="modal-body">
          <div class="row mb-3">
            <div class="col-md-6">
              <label>Nom</label>
              <input type="text" name="nom" value="<?= $emp['nom'] ?>" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label>Prénom</label>
              <input type="text" name="prenom" value="<?= $emp['prenom'] ?>" class="form-control" required>
            </div>
          </div>
          <div class="row mb-3">
            <div class="col-md-6">
              <label>Email</label>
              <input type="email" name="email" value="<?= $emp['email'] ?>" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label>Département</label>
              <select name="departement_id" class="form-select" required>
                <?php foreach ($departements as $dep): ?>
                  <option value="<?= $dep['id'] ?>" <?= $dep['id'] == $emp['departement_id'] ? 'selected' : '' ?>>
                    <?= $dep['nom'] ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">
            <i class="bi bi-check-circle me-1"></i> Enregistrer
          </button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
        </div>
      </form>
    </div>
  </div>
</div>
