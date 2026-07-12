<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reçu de transaction #<?= $tx['id'] ?></title>
    <style>
        body { font-family: sans-serif; padding: 40px; }
        h1 { color: #0d6efd; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 10px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background: #f8f9fa; }
        .badge { display: inline-block; padding: 4px 8px; border-radius: 4px; font-size: 12px; }
        .bg-success { background: #198754; color: white; }
        .bg-warning { background: #ffc107; color: black; }
    </style>
</head>
<body>
    <h1>Kourawel Exchanger</h1>
    <h3>Reçu de transaction #<?= $tx['id'] ?></h3>
    <p>Date : <?= date('d/m/Y H:i', strtotime($tx['created_at'])) ?></p>

    <table>
        <tr><th>Expéditeur</th><td>#<?= $tx['user_id'] ?> (<?= htmlspecialchars($tx['user_country_code']) ?>)</td></tr>
        <tr><th>Bénéficiaire</th><td><?= htmlspecialchars($tx['recipient_name']) ?> - <?= htmlspecialchars($tx['recipient_phone_number']) ?> (<?= htmlspecialchars($tx['recipient_country_code']) ?>)</td></tr>
        <tr><th>Montant envoyé</th><td><?= number_format($tx['amount_local'], 2) ?> <?= htmlspecialchars($tx['currency_local']) ?></td></tr>
        <tr><th>Équivalent USD</th><td>$<?= number_format($tx['amount_usd'], 2) ?></td></tr>
        <tr><th>Frais</th><td>$<?= number_format($tx['transaction_fee'], 2) ?></td></tr>
        <tr><th>Méthode de paiement</th><td><?= htmlspecialchars($tx['payment_method']) ?></td></tr>
        <tr><th>Statut</th><td><span class="badge bg-<?= $tx['status'] === 'completed' ? 'success' : 'warning' ?>"><?= htmlspecialchars($tx['status']) ?></span></td></tr>
    </table>

    <p style="margin-top: 40px; color: #666; font-size: 12px;">
        Ce reçu est généré automatiquement par Kourawel Exchanger.
    </p>
</body>
</html>
