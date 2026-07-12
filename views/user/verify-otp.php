<h2 class="mb-4"><i class="fas fa-shield-alt me-2"></i>Vérification téléphone</h2>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body text-center p-4">
                <i class="fas fa-mobile-alt fa-4x text-primary mb-3"></i>
                <h5>Vérifiez votre numéro de téléphone</h5>
                <p class="text-muted">Un code OTP a été envoyé à votre numéro.</p>

                <form method="POST" action="/verify">
                    <div class="mb-3">
                        <input type="text" name="otp" class="form-control text-center form-control-lg" placeholder="Code OTP" maxlength="6" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Vérifier</button>
                </form>

                <form method="POST" action="/verify/resend" class="mt-3">
                    <button type="submit" class="btn btn-link text-decoration-none">Renvoyer le code</button>
                </form>
            </div>
        </div>
    </div>
</div>
