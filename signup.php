<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign Up | LittleShield</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DynaPuff:wght@400;500;600&family=Fredoka:wght@500;600;700&family=Nunito:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body data-root="" data-page="signup">
    <div data-include="navbar"></div>

    <div class="auth">
        <div class="container">
            <div class="row justify-content-center align-items-center g-5">
                <div class="col-lg-5 d-none d-lg-block text-center">
                    <img src="assets/images/mascot.png" alt="" class="img-fluid" style="max-height:420px">
                </div>

                <div class="col-md-10 col-lg-7">
                    <div class="auth-card">
                        <h2 class="mb-1">Join LittleShield</h2>
                        <p>Register as a parent or a hospital.</p>

                        <form class="needs-validation" method="post" action="parent_register.php" novalidate>
                            <input type="hidden" name="role" value="parent">

                            <div class="role-tabs">
                                <button type="button" class="active" data-role="parent">Parent</button>
                                <button type="button" data-role="hospital">Hospital</button>
                            </div>

                            <div class="row g-3">
                                <div class="col-12" data-for="parent">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label" for="pname">Full name</label>
                                            <input class="form-control" id="pname" name="parent-name" type="text"
                                                placeholder="Ayesha Khan" required>
                                            <div class="invalid-feedback">Please fill in this field.</div>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label" for="pphone">Phone</label>
                                            <input class="form-control" id="pphone" name="parent-phone" type="tel"
                                                placeholder="03xx xxxxxxx" required>
                                            <div class="invalid-feedback">Please fill in this field.</div>
                                        </div>

                                        <div class="col-12">
                                            <label class="form-label" for="paddr">Address</label>
                                            <input class="form-control" id="paddr" name="parent-address" type="text"
                                                placeholder="Street, city" required>
                                            <div class="invalid-feedback">Please fill in this field.</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12" data-for="hospital" hidden>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label" for="hname">Hospital name</label>
                                            <input class="form-control" id="hname" name="hospital-name" type="text"
                                                placeholder="Sunshine Children's Hospital" required>
                                            <div class="invalid-feedback">Please fill in this field.</div>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label" for="hphone">Phone</label>
                                            <input class="form-control" id="hphone" name="hospital-phone" type="tel"
                                                placeholder="021-xxxxxxx" required>
                                            <div class="invalid-feedback">Please fill in this field.</div>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label" for="haddr">Address</label>
                                            <input class="form-control" id="haddr" name="hospital-addr" type="text"
                                                placeholder="Street address" required>
                                            <div class="invalid-feedback">Please fill in this field.</div>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label" for="hloc">Location / area</label>
                                            <input class="form-control" id="hloc" name="hospital-loc" type="text"
                                                placeholder="e.g. Karachi, Clifton" required>
                                            <div class="invalid-feedback">Please fill in this field.</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="email">Email</label>
                                    <input class="form-control" id="email" name="email" type="email"
                                        placeholder="you@example.com" required>
                                    <div class="invalid-feedback">Please fill in this field.</div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="password">Password</label>
                                    <input class="form-control" id="password" name="password" type="password"
                                        placeholder="At least 8 characters" required minlength="8">
                                    <div class="invalid-feedback">Please fill in this field.</div>
                                </div>
                            </div>

                            <button class="btn btn-ls btn-forest w-100 mt-4" type="submit">Create Account</button>
                        </form>

                        <p class="text-center mt-3 mb-0">
                            Already registered?
                            <a class="ls-link" href="login.php">Login</a>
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
