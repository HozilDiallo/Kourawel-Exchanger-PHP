<div class="row justify-content-center mt-4">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-body p-4">
                <h3 class="text-center mb-4">Inscription</h3>
                <form method="POST" action="/auth/register">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Prénom</label>
                            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars(oldInput('name')) ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nom</label>
                            <input type="text" name="surname" class="form-control" value="<?= htmlspecialchars(oldInput('surname')) ?>" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars(oldInput('email')) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Téléphone</label>
                        <input type="text" name="phone_number" class="form-control" value="<?= htmlspecialchars(oldInput('phone_number')) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Pays</label>
                        <select name="country" class="form-select" id="registerCountry">
                            <option value="">Sélectionnez un pays</option>
                        </select>
                        <input type="hidden" name="country_code" id="registerCountryCode">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mot de passe</label>
                        <input type="password" name="password" class="form-control" required minlength="6">
                    </div>
                    <button type="submit" class="btn btn-primary w-100">S'inscrire</button>
                </form>
                <div class="text-center mt-3">
                    <a href="/auth/login" class="text-decoration-none">Déjà un compte ? Connectez-vous</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
fetch('/api/countries')
    .then(r => r.json())
    .then(countries => {
        const sel = document.getElementById('registerCountry');
        const sorted = countries.sort((a,b) => a.name.localeCompare(b.name));
        sorted.forEach(c => {
            const opt = document.createElement('option');
            opt.value = c.code;
            opt.textContent = c.name + ' (' + c.dial_code + ')';
            opt.dataset.dialCode = c.dial_code;
            sel.appendChild(opt);
        });
        sel.addEventListener('change', function() {
            const opt = this.options[this.selectedIndex];
            document.getElementById('registerCountryCode').value = opt ? opt.value : '';
        });
    });
</script>
