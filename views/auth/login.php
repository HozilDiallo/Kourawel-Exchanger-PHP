<div class="row justify-content-center mt-5">
    <div class="col-md-5">
        <div class="card shadow">
            <div class="card-body p-4">
                <h3 class="text-center mb-4">Connexion</h3>
                <form method="POST" action="/auth/login">
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars(oldInput('email')) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mot de passe</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Se connecter</button>
                </form>
                <div class="text-center mt-3">
                    <a href="/auth/forgot-password" class="text-decoration-none">Mot de passe oublié ?</a>
                    <br>
                    <a href="/auth/register" class="text-decoration-none">Créer un compte</a>
                </div>
            </div>
        </div>
    </div>
</div>
