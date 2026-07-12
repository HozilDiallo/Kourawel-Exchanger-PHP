<div class="row justify-content-center mt-5">
    <div class="col-md-5">
        <div class="card shadow">
            <div class="card-body p-4">
                <h3 class="text-center mb-4">Mot de passe oublié</h3>
                <p class="text-muted text-center">Entrez votre email pour recevoir un lien de réinitialisation.</p>
                <form method="POST" action="/auth/forgot-password">
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Envoyer</button>
                </form>
                <div class="text-center mt-3">
                    <a href="/auth/login" class="text-decoration-none">Retour à la connexion</a>
                </div>
            </div>
        </div>
    </div>
</div>
