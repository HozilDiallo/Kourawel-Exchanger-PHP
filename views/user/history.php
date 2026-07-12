<h2 class="mb-4"><i class="fas fa-history me-2"></i>Historique des transferts</h2>

<div class="card">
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
                            <th>Pays destinataire</th>
                            <th>Montant</th>
                            <th>Devise</th>
                            <th>Montant USD</th>
                            <th>Frais</th>
                            <th>Méthode</th>
                            <th>Statut</th>
                            <th>Reçu</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($transactions as $tx): ?>
                            <tr>
                                <td><?= date('d/m/Y H:i', strtotime($tx['created_at'])) ?></td>
                                <td><?= htmlspecialchars($tx['recipient_name']) ?></td>
                                <td><?= htmlspecialchars($tx['recipient_country_code']) ?></td>
                                <td><?= number_format($tx['amount_local'], 2) ?></td>
                                <td><?= htmlspecialchars($tx['currency_local']) ?></td>
                                <td>$<?= number_format($tx['amount_usd'], 2) ?></td>
                                <td><?= number_format($tx['transaction_fee'], 2) ?></td>
                                <td><?= htmlspecialchars($tx['payment_method']) ?></td>
                                <td>
                                    <span class="badge bg-<?= $tx['status'] === 'completed' ? 'success' : ($tx['status'] === 'pending' ? 'warning' : ($tx['status'] === 'confirmed' ? 'info' : 'danger')) ?>">
                                        <?= htmlspecialchars($tx['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="/user/transaction/<?= $tx['id'] ?>/pdf" class="btn btn-sm btn-outline-primary" title="Télécharger le PDF">
                                        <i class="fas fa-file-pdf"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
