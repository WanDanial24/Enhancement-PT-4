
<?php
require_once "core/config.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>RECIPETARY | Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js"
            async defer></script>
</head>

<body class="bg-light">

    <div class="container min-vh-100 d-flex align-items-center justify-content-center">

        <div class="card shadow border-0" style="max-width: 430px; width: 100%;">

            <div class="card-body p-4 p-md-5">

                <div class="text-center mb-4">

                    <h2 class="fw-bold text-primary">
                        RECIPETARY
                    </h2>

                    <p class="text-muted">
                        Staff Management System
                    </p>

                </div>

                <h5 class="mb-3">Staff Login</h5>

                <?php if (!empty($error)): ?>

                    <div class="alert alert-danger" role="alert">
                        <?= htmlspecialchars($error) ?>
                    </div>

                <?php endif; ?>

                <form action="<?= BASE_URL ?>authcontroller/login"
                      method="POST">

                    <div class="mb-3">

                        <label for="staff_num" class="form-label">
                            Staff ID
                        </label>

                        <input type="text"
                               name="staff_num"
                               id="staff_num"
                               class="form-control"
                               placeholder="Enter your Staff ID"
                               required>

                    </div>

                    <div class="mb-3">

                        <label for="staff_password" class="form-label">
                            Password
                        </label>

                        <input type="password"
                               name="staff_password"
                               id="staff_password"
                               class="form-control"
                               placeholder="Enter your password"
                               required>

                    </div>

                    <!-- Cloudflare Turnstile CAPTCHA -->
                    <div class="mb-3">

                        <div class="cf-turnstile"
                             data-sitekey="<?= htmlspecialchars(TURNSTILE_SITE_KEY) ?>">
                        </div>

                    </div>

                    <button type="submit"
                            class="btn btn-primary w-100">

                        <i class="bi bi-box-arrow-in-right"></i>
                        Login

                    </button>

                </form>

            </div>

        </div>

    </div>

</body>
</html>
