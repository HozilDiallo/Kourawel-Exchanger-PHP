<h2 class="mb-4"><i class="fas fa-cog me-2"></i>Paramètres</h2>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Taux de change</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="/admin/settings/exchange-rates" class="row g-2 mb-3">
                    <div class="col-md-4">
                        <input type="text" name="currency_code" class="form-control" placeholder="Devise (XOF)" required>
                    </div>
                    <div class="col-md-4">
                        <input type="number" step="0.000001" name="rate_to_usd" class="form-control" placeholder="Taux vs USD" required>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary w-100">Ajouter</button>
                    </div>
                </form>

                <?php if (empty($rates)): ?>
                    <p class="text-muted">Aucun taux de change configuré.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Devise</th>
                                    <th>Taux (vs 1 USD)</th>
                                    <th>Source</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($rates as $r): ?>
                                    <tr>
                                        <td><strong><?= htmlspecialchars($r['currency_code']) ?></strong></td>
                                        <td><?= number_format($r['rate_to_usd'], 6) ?></td>
                                        <td><?= htmlspecialchars($r['source'] ?? '—') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Frais de transaction</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="/admin/settings/transaction-fees" class="row g-2 mb-3">
                    <div class="col-md-3">
                        <input type="text" name="sender_country_code" class="form-control" placeholder="Expéditeur (SEN)" required>
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="recipient_country_code" class="form-control" placeholder="Destinataire (GMB)" required>
                    </div>
                    <div class="col-md-3">
                        <input type="number" step="0.01" name="fee" class="form-control" placeholder="Frais %" required>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100">Ajouter</button>
                    </div>
                </form>

                <?php if (empty($fees)): ?>
                    <p class="text-muted">Aucun frais configuré.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>De</th>
                                    <th>Vers</th>
                                    <th>Frais (%)</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($fees as $f): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($f['sender_country_code']) ?></td>
                                        <td><?= htmlspecialchars($f['recipient_country_code']) ?></td>
                                        <td><?= number_format($f['fee'], 2) ?>%</td>
                                        <td>
                                            <form method="POST" action="/admin/settings/transaction-fees/<?= $f['id'] ?>" onsubmit="return confirm('Supprimer ces frais ?')">
                                                <input type="hidden" name="_method" value="DELETE">
                                                <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
