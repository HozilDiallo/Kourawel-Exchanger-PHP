<h2 class="mb-4"><i class="fas fa-list me-2"></i>Toutes les transactions</h2>

<div class="card">
    <div class="card-body">
        <?php if (empty($transactions)): ?>
            <p class="text-muted text-center mb-0">Aucune transaction.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Expéditeur</th>
                            <th>Bénéficiaire</th>
                            <th>Pays envoi</th>
                            <th>Pays destination</th>
                            <th>Montant</th>
                            <th>Devise</th>
                            <th>Montant USD</th>
                            <th>Méthode</th>
                            <th>Agent A</th>
                            <th>Agent B</th>
                            <th>Statut</th>
                            <th>Date</th>
                            <th>Reçu</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($transactions as $tx): ?>
                            <tr>
                                <td>#<?= $tx['id'] ?></td>
                                <td><?= htmlspecialchars($senderMap[$tx['user_id']] ?? 'N/A') ?></td>
                                <td><?= htmlspecialchars($tx['recipient_name']) ?></td>
                                <td><?= htmlspecialchars($tx['user_country_code']) ?></td>
                                <td><?= htmlspecialchars($tx['recipient_country_code']) ?></td>
                                <td><?= number_format($tx['amount_local'], 2) ?></td>
                                <td><?= htmlspecialchars($tx['currency_local']) ?></td>
                                <td>$<?= number_format($tx['amount_usd'], 2) ?></td>
                                <td><?= htmlspecialchars($tx['payment_method']) ?></td>
                                <td><?= $tx['agent_a_id'] ? '#' . $tx['agent_a_id'] : '—' ?></td>
                                <td><?= $tx['agent_b_id'] ? '#' . $tx['agent_b_id'] : '—' ?></td>
                                <td>
                                    <span class="badge bg-<?= $tx['status'] === 'completed' ? 'success' : ($tx['status'] === 'pending' ? 'warning' : ($tx['status'] === 'confirmed' ? 'info' : 'danger')) ?>">
                                        <?= htmlspecialchars($tx['status']) ?>
                                    </span>
                                </td>
                                <td><?= date('d/m/Y', strtotime($tx['created_at'])) ?></td>
                                <td>
                                    <a href="/api/transactions/<?= $tx['id'] ?>/pdf" class="btn btn-sm btn-outline-primary"><i class="fas fa-file-pdf"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
