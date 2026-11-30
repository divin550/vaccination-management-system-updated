<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | LittleShield</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DynaPuff:wght@400;500;600&family=Fredoka:wght@500;600;700&family=Nunito:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body data-root="" data-page="login">
    <div data-include="navbar"></div>

    <div class="auth">
        <div class="container">
            <div class="row justify-content-center align-items-center g-5">
                <div class="col-lg-5 d-none d-lg-block text-center">
                    <img src="assets/images/mascot.png" alt="" class="img-fluid" style="max-height:420px">
                </div>

                <div class="col-md-8 col-lg-5">
                    <div class="auth-card">
                        <h2 class="mb-1">Welcome back!</h2>
                        <p>Choose your role and log in.</p>

                        <form class="needs-validation" method="post" action="login_check.php" novalidate>
                            <input type="hidden" name="role" value="parent">

                            <div class="role-tabs">
                                <button type="button" class="active" data-role="parent">Parent</button>
                                <button type="button" data-role="hospital">Hospital</button>
                                <button type="button" data-role="admin">Admin</button>
                            </div>

                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label" for="email">Email</label>
                                    <input class="form-control" id="email" name="email" type="email"
                                        placeholder="you@example.com" required>
                                    <div class="invalid-feedback">Please fill in this field.</div>
                                </div>

                                <div class="col-12">
                                    <label class="form-label" for="password">Password</label>
                                    <input class="form-control" id="password" name="password" type="password"
                                        placeholder="Your password" required>
                                    <div class="invalid-feedback">Please fill in this field.</div>
                                </div>
                            </div>

                            <button class="btn btn-ls btn-forest w-100 mt-4" type="submit">Login</button>
                        </form>

                        <p class="text-center mt-3 mb-0">
                            New here?
                            <a class="ls-link" href="signup.php">Create an account</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div data-include="footer"></div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
