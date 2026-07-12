<h2 class="mb-4"><i class="fas fa-user me-2"></i>Mon profil</h2>

<div class="row">
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <div class="mb-3">
                    <?php if ($user['profile_picture_url']): ?>
                        <img src="<?= htmlspecialchars($user['profile_picture_url']) ?>" class="rounded-circle" width="120" height="120" style="object-fit: cover;">
                    <?php else: ?>
                        <div class="bg-secondary rounded-circle d-inline-flex align-items-center justify-content-center text-white" style="width: 120px; height: 120px;">
                            <i class="fas fa-user fa-3x"></i>
                        </div>
                    <?php endif; ?>
                </div>
                <h5><?= htmlspecialchars($user['name'] . ' ' . $user['surname']) ?></h5>
                <p class="text-muted"><?= htmlspecialchars($user['email']) ?></p>
                <span class="badge bg-<?= $user['role'] === 'admin' ? 'danger' : 'primary' ?>"><?= htmlspecialchars($user['role']) ?></span>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="/user/profile" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Prénom</label>
                            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($user['name']) ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nom</label>
                            <input type="text" name="surname" class="form-control" value="<?= htmlspecialchars($user['surname']) ?>" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Téléphone</label>
                        <input type="text" name="phone_number" class="form-control" value="<?= htmlspecialchars($user['phone_number'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Pays</label>
                        <select name="country" class="form-select" id="profileCountry">
                            <option value="">Sélectionnez...</option>
                        </select>
                        <input type="hidden" name="country_code" id="profileCountryCode" value="<?= htmlspecialchars($user['country_code'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Photo de profil</label>
                        <input type="file" name="profile_picture" class="form-control" accept="image/*">
                    </div>
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
fetch('/api/countries')
    .then(r => r.json())
    .then(countries => {
        const sorted = countries.sort((a,b) => a.name.localeCompare(b.name));
        const sel = document.getElementById('profileCountry');
        const currentCode = document.getElementById('profileCountryCode').value;
        sorted.forEach(c => {
            const opt = document.createElement('option');
            opt.value = c.code;
            opt.textContent = c.name;
            if (c.code === currentCode) opt.selected = true;
            sel.appendChild(opt);
        });
        sel.addEventListener('change', function() {
            document.getElementById('profileCountryCode').value = this.value;
        });
    });
</script>
