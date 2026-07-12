<h2 class="mb-4"><i class="fas fa-tachometer-alt me-2"></i>Tableau de bord</h2>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card bg-primary text-white">
            <div class="card-body text-center">
                <i class="fas fa-dollar-sign fa-2x mb-2"></i>
                <h5>Total envoyé</h5>
                <h3>$<?= number_format($totalSent, 2) ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-warning text-white">
            <div class="card-body text-center">
                <i class="fas fa-clock fa-2x mb-2"></i>
                <h5>En attente</h5>
                <h3><?= $pendingCount ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-success text-white">
            <div class="card-body text-center">
                <i class="fas fa-check-circle fa-2x mb-2"></i>
                <h5>Complétées</h5>
                <h3><?= $completedCount ?></h3>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Transferts récents</h5>
        <a href="/user/transaction" class="btn btn-primary btn-sm">Nouveau transfert</a>
    </div>
    <div class="card-body">
        <?php if (empty($transactions)): ?>
            <p class="text-muted text-center mb-0">Aucun transfert pour le moment.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Bénéficiaire</th>
                            <th>Montant</th>
                            <th>Statut</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (array_slice($transactions, 0, 5) as $tx): ?>
                            <tr>
                                <td><?= date('d/m/Y H:i', strtotime($tx['created_at'])) ?></td>
                                <td><?= htmlspecialchars($tx['recipient_name']) ?></td>
                                <td><?= number_format($tx['amount_local'], 2) ?> <?= htmlspecialchars($tx['currency_local']) ?></td>
                                <td>
                                    <span class="badge bg-<?= $tx['status'] === 'completed' ? 'success' : ($tx['status'] === 'pending' ? 'warning' : ($tx['status'] === 'confirmed' ? 'info' : 'danger')) ?>">
                                        <?= htmlspecialchars($tx['status']) ?>
                                    </span>
                                </td>
                                <td><a href="/user/transaction/<?= $tx['id'] ?>/pdf" class="btn btn-sm btn-outline-secondary"><i class="fas fa-download"></i></a></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
