<h2 class="mb-4"><i class="fas fa-tachometer-alt me-2"></i>Dashboard Admin</h2>
<p class="text-muted">Bienvenue, <?= htmlspecialchars($admin['name'] . ' ' . $admin['surname']) ?> (<?= htmlspecialchars($admin['country'] ?? 'N/A') ?>)</p>

<div class="row g-3 mb-4">
    <?php
    $cards = [
        ['label' => 'Échouées/Annulées', 'count' => ($counts['failed'] ?? 0) + ($counts['cancelled'] ?? 0), 'color' => 'danger', 'icon' => 'fa-times-circle'],
        ['label' => 'Confirmées', 'count' => $counts['confirmed'] ?? 0, 'color' => 'info', 'icon' => 'fa-check-circle'],
        ['label' => 'Complétées', 'count' => $counts['completed'] ?? 0, 'color' => 'success', 'icon' => 'fa-check-double'],
        ['label' => 'Total transactions', 'count' => array_sum($counts), 'color' => 'primary', 'icon' => 'fa-list'],
    ];
    ?>
    <?php foreach ($cards as $card): ?>
        <div class="col-md-3">
            <div class="card bg-<?= $card['color'] ?> text-white">
                <div class="card-body text-center">
                    <i class="fas <?= $card['icon'] ?> fa-2x mb-2"></i>
                    <h5><?= $card['label'] ?></h5>
                    <h3><?= $card['count'] ?></h3>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Transactions récentes</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Expéditeur</th>
                        <th>Bénéficiaire</th>
                        <th>Montant</th>
                        <th>Statut</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentTransactions as $tx): ?>
                        <tr>
                            <td>#<?= $tx['id'] ?></td>
                            <td><?= htmlspecialchars($tx['sender_name'] ?? 'N/A') ?></td>
                            <td><?= htmlspecialchars($tx['recipient_name']) ?></td>
                            <td>$<?= number_format($tx['amount_usd'], 2) ?></td>
                            <td><span class="badge bg-<?= $tx['status'] === 'completed' ? 'success' : ($tx['status'] === 'pending' ? 'warning' : ($tx['status'] === 'confirmed' ? 'info' : 'danger')) ?>"><?= htmlspecialchars($tx['status']) ?></span></td>
                            <td><?= date('d/m/Y H:i', strtotime($tx['created_at'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<canvas id="dashboardChart" height="100" class="mt-4"></canvas>
<script>
const ctx = document.getElementById('dashboardChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Échouées/Annulées', 'Confirmées', 'Complétées', 'Total'],
        datasets: [{
            label: 'Transactions',
            data: [<?= ($counts['failed'] ?? 0) + ($counts['cancelled'] ?? 0) ?>, <?= $counts['confirmed'] ?? 0 ?>, <?= $counts['completed'] ?? 0 ?>, <?= array_sum($counts) ?>],
            backgroundColor: ['#dc3545', '#0dcaf0', '#198754', '#0d6efd']
        }]
    }
});
</script>
