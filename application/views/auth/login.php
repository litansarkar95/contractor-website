<!doctype html>
<html lang="bn">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>Login – MyAdmin</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
            rel="stylesheet"
        />
        <link
            href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap"
            rel="stylesheet"
        />
        <link href="<?= base_url() ?>backend/assets/css/style.css" rel="stylesheet" />
        <style>
            body {
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 24px 16px;
            }
            .login-box {
                width: 100%;
                max-width: 400px;
                margin-top: -60px;
            }
            .login-box h1 {
                text-align: center;
                font-size: 24px;
                font-weight: 700;
                margin-bottom: 24px;
                color: #1e293b;
            }
            .login-card {
                padding: 32px;
                border-radius: 8px;
                border: 0;
                box-shadow: 0 1px 3px rgba(15, 23, 42, 0.08);
            }
            .login-card .form-label {
                font-size: 14px;
                color: #475569;
                font-weight: 500;
            }
            .login-card .btn {
                width: 100%;
                font-weight: 600;
            }
            .login-card .btn-outline-secondary {
                background: #fff;
                color: #334155;
                border-color: var(--input-border);
            }
            .login-card .btn-outline-secondary:hover {
                background: var(--body-bg);
                color: #1e293b;
            }
            @media (max-width: 575.98px) {
                .login-box {
                    margin-top: 0;
                }
                .login-card {
                    padding: 24px 20px;
                }
            }
        </style>
    </head>
    <body>
        <div class="login-box">
            <h1>Login</h1>
            <div class="card login-card">
                <div class="alert alert-danger py-2 d-none" id="loginError">Please enter your username & password.</div>
               <?php if ( ! empty($error)): ?>
                    <div class="alert alert-danger py-2"><?= html_escape($error) ?></div>
                <?php endif; ?>
                <?php if ( ! empty($info)): ?>
                    <div class="alert alert-success py-2"><?= html_escape($info) ?></div>
                <?php endif; ?>
                        <?= form_open('login', array('autocomplete' => 'on')) ?>       
                    <div class="mb-3">
                        <label class="form-label" for="email">Username</label>
                        <input
                            type="text"
                            class="form-control"
                          id="login" name="login" value="<?= set_value('login') ?>" required autofocus autocomplete="username" autocapitalize="none" spellcheck="false"
                        />
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="password">Password</label>
                        <div class="pw-wrap">
                            <input
                                type="password"
                                class="form-control"
                            id="password" name="password" required autocomplete="current-password"
                             
                            />
                            <button
                                type="button"
                                class="pw-toggle"
                                id="pwToggle"
                                aria-label="Show password"
                                title="Show / hide password"
                            >
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="remember" />
                        <label class="form-check-label" for="remember" style="color: #475569">Remember me</label>
                    </div>
                    <button type="submit" class="btn btn-primary mb-3">Login</button>
                    <a href="#" class="d-block mb-3 text-primary text-decoration-none">Forgot Password?</a>
                    <a   href="<?= base_url() ?>" class="btn btn-outline-secondary">Back </a>
                   <?= form_close() ?>
            </div>
        </div>

        <script>
            const pw = document.getElementById("password"),
                tg = document.getElementById("pwToggle");
            tg.addEventListener("click", function () {
                const show = pw.type === "password";
                pw.type = show ? "text" : "password";
                tg.innerHTML = '<i class="bi ' + (show ? "bi-eye-slash" : "bi-eye") + '"></i>';
                tg.setAttribute("aria-label", show ? "Hide password" : "Show password");
            });
          
        </script>
    </body>
</html>
