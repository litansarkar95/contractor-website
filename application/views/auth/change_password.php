<!doctype html>
<html lang="bn">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>Change Password</title>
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
            <h1>Change Password </h1>
            <div class="card login-card">
            
           
       


  <?php if ( ! empty($error)): ?>
    <div class="alert alert-danger py-2"><?= html_escape($error) ?></div>
  <?php endif; ?>
        <?= form_open('change-password') ?>     
                    <div class="mb-3">
                        <label class="form-label" for="current_password">Old Password</label>
                       <input type="password" class="form-control" name="current_password" id="current_password" required autocomplete="current-password">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="new_password">New Password</label>
                   <div class="form-text text-danger">At least 8 characters, including at least one letter and one number.</div>
                        <div class="pw-wrap">
                          <input type="password" class="form-control" name="new_password" id="password" required autocomplete="new-password">
     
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

                      <div class="mb-3">
                        <label class="form-label" for="confirm_password">Confirm Password</label>
                        <div class="pw-wrap">
                         <input type="password" class="form-control" name="confirm_password" id="confirm_password" required autocomplete="new-password">

                            <button
                                type="button"
                                class="pw-toggle"
                                id="cpwToggle"
                                aria-label="Show password"
                                title="Show / hide password"
                            >
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary mb-3">Chnage</button>

                     <?php if (empty($forced)): ?>
                         <a   href="<?= base_url(); ?>" class="btn btn-outline-secondary">← Back to Home</a>

                        <?php else: ?>
                            <?= form_open('logout', array('class' => 'text-center mt-3')) ?>
                            <button class="btn btn-link p-0" type="submit">Logout</button>
                            <?= form_close() ?>
                        <?php endif; ?>


                   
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

    const cpw = document.getElementById("confirm_password"),
        ctg = document.getElementById("cpwToggle");
    ctg.addEventListener("click", function () {
        const show = cpw.type === "password";
        cpw.type = show ? "text" : "password";
        ctg.innerHTML = '<i class="bi ' + (show ? "bi-eye-slash" : "bi-eye") + '"></i>';
        ctg.setAttribute("aria-label", show ? "Hide password" : "Show password");
    });
</script>
    </body>
</html>
