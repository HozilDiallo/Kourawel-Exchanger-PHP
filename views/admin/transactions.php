<h2 class="mb-4"><i class="fas fa-exchange-alt me-2"></i>Transactions en attente</h2>

<div class="card">
    <div class="card-body">
        <?php if (empty($transactions)): ?>
            <p class="text-muted text-center mb-0">Aucune transaction en attente.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Expéditeur</th>
                            <th>Bénéficiaire</th>
                            <th>Téléphone bénéficiaire</th>
                            <th>Montant</th>
                            <th>Devise</th>
                            <th>Méthode</th>
                            <th>Statut</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($transactions as $tx): ?>
                            <tr>
                                <td>#<?= $tx['id'] ?></td>
                                <td><?= htmlspecialchars($tx['sender_name'] ?? 'N/A') ?></td>
                                <td><?= htmlspecialchars($tx['recipient_name']) ?></td>
                                <td><?= htmlspecialchars($tx['recipient_phone_number']) ?></td>
                                <td><?= number_format($tx['amount_local'], 2) ?></td>
                                <td><?= htmlspecialchars($tx['currency_local']) ?></td>
                                <td><?= htmlspecialchars($tx['payment_method']) ?></td>
                                <td>
                                    <span class="badge bg-<?= $tx['status'] === 'confirmed' ? 'info' : 'warning' ?>">
                                        <?= htmlspecialchars($tx['status']) ?>
                                    </span>
                                </td>
                                <td><?= date('d/m/Y H:i', strtotime($tx['created_at'])) ?></td>
                                <td>
                                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#txModal<?= $tx['id'] ?>">
                                        <i class="fas fa-eye"></i> Détails
                                    </button>
                                </td>
                            </tr>

                            <div class="modal fade" id="txModal<?= $tx['id'] ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Transaction #<?= $tx['id'] ?></h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <table class="table">
                                                <tr><th>Expéditeur</th><td><?= htmlspecialchars($tx['sender_name'] ?? 'N/A') ?> (<?= htmlspecialchars($tx['user_country_code']) ?>)</td></tr>
                                                <tr><th>Bénéficiaire</th><td><?= htmlspecialchars($tx['recipient_name']) ?> - <?= htmlspecialchars($tx['recipient_phone_number']) ?></td></tr>
                                                <tr><th>Destination</th><td><?= htmlspecialchars($tx['recipient_country_code']) ?></td></tr>
                                                <tr><th>Montant</th><td><?= number_format($tx['amount_local'], 2) ?> <?= htmlspecialchars($tx['currency_local']) ?></td></tr>
                                                <tr><th>Montant USD</th><td>$<?= number_format($tx['amount_usd'], 2) ?></td></tr>
                                                <tr><th>Frais</th><td>$<?= number_format($tx['transaction_fee'], 2) ?></td></tr>
                                                <tr><th>Méthode</th><td><?= htmlspecialchars($tx['payment_method']) ?></td></tr>
                                                <tr><th>Statut</th><td><?= htmlspecialchars($tx['status']) ?></td></tr>
                                                <tr><th>Date</th><td><?= date('d/m/Y H:i', strtotime($tx['created_at'])) ?></td></tr>
                                            </table>
                                        </div>
                                        <div class="modal-footer">
                                            <?php if ($tx['status'] === 'pending'): ?>
                                                <form method="POST" action="/admin/transactions/update-status" class="d-inline">
                                                    <input type="hidden" name="transaction_id" value="<?= $tx['id'] ?>">
                                                    <input type="hidden" name="status" value="confirmed">
                                                    <input type="hidden" name="agent_type" value="agent_a">
                                                    <button type="submit" class="btn btn-success"><i class="fas fa-check"></i> Confirmer</button>
                                                </form>
                                                <form method="POST" action="/admin/transactions/update-status" class="d-inline">
                                                    <input type="hidden" name="transaction_id" value="<?= $tx['id'] ?>">
                                                    <input type="hidden" name="status" value="failed">
                                                    <input type="hidden" name="agent_type" value="agent_a">
                                                    <button type="submit" class="btn btn-danger"><i class="fas fa-times"></i> Annuler</button>
                                                </form>
                                            <?php elseif ($tx['status'] === 'confirmed'): ?>
                                                <form method="POST" action="/admin/transactions/update-status" class="d-inline">
                                                    <input type="hidden" name="transaction_id" value="<?= $tx['id'] ?>">
                                                    <input type="hidden" name="status" value="completed">
                                                    <input type="hidden" name="agent_type" value="agent_b">
                                                    <button type="submit" class="btn btn-success"><i class="fas fa-check-double"></i> Compléter</button>
                                                </form>
                                                <form method="POST" action="/admin/transactions/update-status" class="d-inline">
                                                    <input type="hidden" name="transaction_id" value="<?= $tx['id'] ?>">
                                                    <input type="hidden" name="status" value="failed">
                                                    <input type="hidden" name="agent_type" value="agent_b">
                                                    <button type="submit" class="btn btn-danger"><i class="fas fa-times"></i> Échouer</button>
                                                </form>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
