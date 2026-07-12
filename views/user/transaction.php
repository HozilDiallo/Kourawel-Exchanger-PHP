<h2 class="mb-4"><i class="fas fa-paper-plane me-2"></i>Nouveau transfert</h2>

<?php
$user = \Auth::user();
$userCurrency = '';
foreach ($rates as $r) {
    if ($r['currency_code'] === ($user['country_code'] ?? '')) {
        $userCurrency = $r['currency_code'];
        break;
    }
}
if (empty($userCurrency)) {
    $userCurrency = $user['country_code'] ?? 'XOF';
}
?>

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <form id="transactionForm">

                    <h5 class="mb-3">Expéditeur</h5>
                    <div class="mb-3">
                        <label class="form-label">Pays d'envoi</label>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($user['country'] ?? 'N/A') ?>" readonly>
                        <input type="hidden" name="user_country_code" id="senderCountry" value="<?= htmlspecialchars($user['country_code'] ?? '') ?>">
                        <input type="hidden" name="currency_local" id="currencyLocal" value="<?= htmlspecialchars($userCurrency) ?>">
                    </div>

                    <hr>
                    <h5 class="mb-3">Bénéficiaire</h5>
                    <div class="mb-3">
                        <label class="form-label">Pays de destination</label>
                        <select name="recipient_country_code" class="form-select" id="recipientCountry" required>
                            <option value="">Sélectionnez...</option>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nom du bénéficiaire</label>
                            <input type="text" name="recipient_name" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Téléphone du bénéficiaire</label>
                            <input type="text" name="recipient_phone_number" class="form-control" required>
                        </div>
                    </div>

                    <hr>
                    <h5 class="mb-3">Montant</h5>
                    <div class="mb-3">
                        <label class="form-label">Montant à envoyer (<?= htmlspecialchars($userCurrency) ?>)</label>
                        <input type="number" step="0.01" name="amount_local" id="amountLocal" class="form-control form-control-lg" required placeholder="0.00">
                    </div>

                    <input type="hidden" name="amount_usd" id="amountUsd" value="0">
                    <input type="hidden" name="transaction_fee" id="transactionFee" value="0">

                    <hr>
                    <h5 class="mb-3">Paiement</h5>
                    <div class="mb-3">
                        <label class="form-label">Méthode</label>
                        <select name="payment_method" class="form-select" id="paymentMethod" required>
                            <option value="">Sélectionnez...</option>
                            <option value="mobileMoney">Mobile Money</option>
                            <option value="creditCard">Carte de crédit</option>
                            <option value="bankTransfer">Virement bancaire</option>
                        </select>
                    </div>
                    <div class="mb-3 d-none" id="mobileProviderGroup">
                        <label class="form-label">Opérateur Mobile Money</label>
                        <input type="text" name="mobile_money_provider" class="form-control">
                    </div>
                    <div class="mb-3 d-none" id="bankProviderGroup">
                        <label class="form-label">Banque</label>
                        <input type="text" name="bank_transfer_provider" class="form-control">
                    </div>

                    <button type="submit" class="btn btn-primary w-100 btn-lg" id="submitBtn">
                        <i class="fas fa-paper-plane me-2"></i>Envoyer
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow-sm">
            <div class="card-header">
                <h5 class="mb-0">Récapitulatif</h5>
            </div>
            <div class="card-body" id="summary">
                <p class="text-muted mb-0">Saisissez un montant pour voir le récapitulatif.</p>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="successModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="fas fa-check-circle me-2"></i>Transfert réussi</h5>
            </div>
            <div class="modal-body" id="modalBody">
                <p class="text-muted">Chargement...</p>
            </div>
            <div class="modal-footer">
                <a href="/user/history" class="btn btn-primary"><i class="fas fa-list me-2"></i>Voir l'historique</a>
                <button type="button" class="btn btn-outline-secondary" onclick="location.reload()">
                    <i class="fas fa-plus me-2"></i>Nouveau transfert
                </button>
            </div>
        </div>
    </div>
</div>

<script>
const senderCountry = '<?= $user['country_code'] ?? '' ?>';
const senderCurrency = '<?= $userCurrency ?>';
const rates = <?= json_encode($rates) ?>;
const fees  = <?= json_encode($fees) ?>;
const rateMap = {};
let currencyMap = {};
rates.forEach(r => { rateMap[r.currency_code] = parseFloat(r.rate_to_usd); });

function getFee(sender, recipient) {
    const f = fees.find(f => f.sender_country_code === sender && f.recipient_country_code === recipient);
    return f ? parseFloat(f.fee) : 0;
}

document.getElementById('paymentMethod').addEventListener('change', function() {
    document.getElementById('mobileProviderGroup').classList.toggle('d-none', this.value !== 'mobileMoney');
    document.getElementById('bankProviderGroup').classList.toggle('d-none', this.value !== 'bankTransfer');
});

document.getElementById('amountLocal').addEventListener('input', function() {
    const recipient = document.getElementById('recipientCountry').value;
    const amount = parseFloat(this.value) || 0;
    const usdInput = document.getElementById('amountUsd');
    const feeInput = document.getElementById('transactionFee');
    const summary = document.getElementById('summary');

    if (senderCountry && amount > 0 && rateMap[senderCurrency]) {
        const usd = amount / rateMap[senderCurrency];
        usdInput.value = usd.toFixed(2);
        const feePct = getFee(senderCountry, recipient);
        const fee = usd * (feePct / 100);
        feeInput.value = fee.toFixed(2);

        const destCurrency = currencyMap[recipient] || recipient;
        summary.innerHTML = `
            <table class="table table-sm mb-0">
                <tr>
                    <td>Pays d'envoi</td>
                    <td class="text-end fw-bold">${senderCountry}</td>
                </tr>
                <tr>
                    <td>Montant envoyé</td>
                    <td class="text-end fw-bold">${amount.toFixed(2)} ${senderCurrency}</td>
                </tr>
                <tr>
                    <td>Équivalent USD</td>
                    <td class="text-end fw-bold">$${usd.toFixed(2)}</td>
                </tr>
                <tr>
                    <td>Frais (${feePct}%)</td>
                    <td class="text-end fw-bold text-danger">$${fee.toFixed(2)}</td>
                </tr>
                <tr class="table-active">
                    <td>Total USD</td>
                    <td class="text-end fw-bold">$${(usd + fee).toFixed(2)}</td>
                </tr>
                <tr>
                    <td>Devise destination</td>
                    <td class="text-end fw-bold">${destCurrency}</td>
                </tr>
            </table>
        `;
    } else {
        summary.innerHTML = '<p class="text-muted mb-0">Saisissez un montant pour voir le récapitulatif.</p>';
    }
});

document.getElementById('transactionForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const btn = document.getElementById('submitBtn');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Traitement...';

    const formData = new FormData(this);
    fetch('/user/transaction', { method: 'POST', body: formData })
        .then(r => r.json())
        .then(res => {
            if (res.success) {
                const tx = res.transaction;
                document.getElementById('modalBody').innerHTML = `
                    <div class="text-center mb-3">
                        <i class="fas fa-check-circle text-success fa-4x"></i>
                    </div>
                    <table class="table table-sm">
                        <tr><td>Transaction #</td><td class="fw-bold">${tx.id}</td></tr>
                        <tr><td>Bénéficiaire</td><td class="fw-bold">${tx.recipient_name}</td></tr>
                        <tr><td>Montant envoyé</td><td class="fw-bold">${parseFloat(tx.amount_local).toFixed(2)} ${tx.currency_local}</td></tr>
                        <tr><td>Équivalent USD</td><td class="fw-bold">$${parseFloat(tx.amount_usd).toFixed(2)}</td></tr>
                        <tr><td>Frais</td><td class="fw-bold">$${parseFloat(tx.transaction_fee).toFixed(2)}</td></tr>
                        <tr><td>Statut</td><td><span class="badge bg-info">${tx.status}</span></td></tr>
                        <tr><td>Date</td><td>${new Date().toLocaleString('fr-FR')}</td></tr>
                    </table>
                `;
                const modal = new bootstrap.Modal(document.getElementById('successModal'));
                modal.show();
            } else {
                alert('Erreur : ' + JSON.stringify(res.errors));
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-paper-plane me-2"></i>Envoyer';
            }
        })
        .catch(err => {
            alert('Erreur réseau : ' + err.message);
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-paper-plane me-2"></i>Envoyer';
        });
});

document.getElementById('recipientCountry').addEventListener('change', function() {
    document.getElementById('amountLocal').dispatchEvent(new Event('input'));
});

fetch('/api/countries')
    .then(r => r.json())
    .then(countries => {
        const sorted = countries.sort((a,b) => a.name.localeCompare(b.name));
        sorted.forEach(c => {
            currencyMap[c.code] = c.currency;
        });
        const opts = sorted
            .filter(c => c.code !== senderCountry)
            .map(c => `<option value="${c.code}">${c.name}</option>`)
            .join('');
        document.getElementById('recipientCountry').insertAdjacentHTML('beforeend', opts);
    });
</script>
