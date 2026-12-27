<!DOCTYPE html>
<html>
<head>
<!-- Font Awesome -->
<link
  href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
  rel="stylesheet"
/>
<!-- Google Fonts -->
<link
  href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap"
  rel="stylesheet"
/>
<!-- MDB -->
<link
  href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/4.2.0/mdb.min.css"
  rel="stylesheet"
/>
<?php if (! empty($turnstileEnabled)): ?>
<script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
<?php endif; ?>
<style>
body {
  min-height: 100vh;
  margin: 0;
  background:
    radial-gradient(circle at top left, rgba(13, 110, 253, 0.18), transparent 30%),
    linear-gradient(135deg, #f7fbff 0%, #eef4fb 45%, #fdf7ee 100%);
}

.login-shell {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 32px 16px;
}

.login-card {
  width: 100%;
  max-width: 960px;
  border: 0;
  border-radius: 28px;
  overflow: hidden;
  box-shadow: 0 24px 70px rgba(26, 55, 95, 0.18);
}

.login-brand {
  background: linear-gradient(160deg, #0d6efd 0%, #0b4db3 100%);
  color: #fff;
  padding: 48px 40px;
  text-align: center;
}

.login-brand-mark {
  width: 248px;
  height: 248px;
  margin: 0 auto 24px;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 36px;
  background: radial-gradient(circle at center, rgba(255, 255, 255, 0.78) 0%, rgba(255, 255, 255, 0.44) 30%, rgba(255, 255, 255, 0.14) 56%, rgba(255, 255, 255, 0.03) 74%, rgba(255, 255, 255, 0) 100%);
  box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.12);
}

.login-brand-mark.is-wide {
  width: 320px;
  height: 176px;
  border-radius: 28px;
}

.login-brand img {
  width: 150px;
  height: 150px;
  object-fit: contain;
  margin: 0;
  filter: drop-shadow(0 10px 18px rgba(11, 32, 68, 0.14));
}

.login-brand-mark.is-wide img {
  width: 282px;
  height: auto;
  max-height: 132px;
}

.login-brand h1 {
  font-size: 2rem;
  font-weight: 700;
  margin: 0;
}

.login-form {
  background: rgba(255, 255, 255, 0.92);
  padding: 48px 40px;
}

.login-form h2 {
  font-size: 1.75rem;
  font-weight: 700;
  margin-bottom: 8px;
  color: #193153;
}

.login-form .form-outline .form-control {
  background: #fff;
}

.login-submit {
  width: 100%;
  border-radius: 12px;
  padding: 12px 16px;
  font-weight: 600;
}

.turnstile-wrap {
  display: flex;
  justify-content: center;
  margin: 20px 0 24px;
}

.turnstile-note {
  font-size: 0.9rem;
  color: #6c7d90;
  text-align: center;
  margin-top: 10px;
}

@media (max-width: 767.98px) {
  .login-brand,
  .login-form {
    padding: 32px 24px;
  }

  .login-brand h1 {
    font-size: 1.6rem;
  }

  .login-brand-mark.is-wide {
    width: 100%;
    max-width: 290px;
    height: 150px;
  }

  .login-brand-mark.is-wide img {
    width: 246px;
  }
}
</style>
</head>
<body>
<?php $branding = branding_config(); ?>
<div class="login-shell">
  <div class="card login-card">
    <div class="row g-0">
      <div class="col-md-5 login-brand d-flex flex-column justify-content-center">
        <div class="login-brand-mark<?= $branding['logoMode'] === 'wide' ? ' is-wide' : '' ?>">
          <img src="<?= esc(branding_asset_url($branding['logoPath'])) ?>" alt="<?= esc($branding['logoAlt']) ?>">
        </div>
        <h1><?= esc($branding['companyName']) ?></h1>
      </div>
      <div class="col-md-7 login-form">
        <h2>Iniciar sesion</h2>
        <form action="/login" method="post">
          <?php if(session()->getFlashdata('msg')):?>
          <div class="alert alert-warning">
            <?= session()->getFlashdata('msg') ?>
          </div>
          <?php endif;?>

          <div class="form-outline mb-4 mt-2">
            <input type="text" id="loginUser" name="user" class="form-control" required />
            <label class="form-label" for="loginUser">Usuario</label>
          </div>

          <div class="form-outline mb-4">
            <input type="password" id="loginPassword" name="password" class="form-control" required />
            <label class="form-label" for="loginPassword">Clave</label>
          </div>

          <?php if (! empty($turnstileEnabled) && ! empty($turnstileSiteKey)): ?>
          <div class="turnstile-wrap">
            <div class="cf-turnstile" data-sitekey="<?= esc($turnstileSiteKey) ?>" data-theme="light"></div>
          </div>
          <div class="turnstile-note">Validacion protegida por Cloudflare Turnstile.</div>
          <?php endif; ?>

          <button type="submit" class="btn btn-primary login-submit">Ingresar</button>
        </form>
      </div>
    </div>
  </div>
</div>
<!-- MDB -->
<script
  type="text/javascript"
  src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/4.2.0/mdb.min.js"
></script>
</body>
</html>