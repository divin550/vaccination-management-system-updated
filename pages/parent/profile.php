<?php
require_once __DIR__ . '/parent_auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>My Profile | LittleShield</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DynaPuff:wght@400;500;600&family=Fredoka:wght@500;600;700&family=Nunito:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="../../assets/css/style.css" rel="stylesheet">
</head>
<body data-root="../../" data-role="parent" data-page="profile" data-title="My Profile">
<div data-include="sidebar-parent"></div>
<div class="dash-main">
<div data-include="dash-topbar"></div>
<main class="dash-content">
<div class="row g-3"><div class="col-lg-4"><div class="panel text-center"><img src="../../assets/images/girl-teddy.png" alt="" style="height:130px"><h2 class="mt-3 mb-0">Ayesha Khan</h2><p>Parent account</p></div></div><div class="col-lg-8"><div class="panel "><h2>Edit details</h2><form class="needs-validation " method="post" action="" novalidate data-demo="Profile updated" ><div class="row g-3"><div class="col-md-6"><label class="form-label" for="name">Full name</label><input class="form-control" id="name" name="name" type="text" placeholder="" required value="Ayesha Khan"><div class="invalid-feedback">Please fill in this field.</div></div><div class="col-md-6"><label class="form-label" for="phone">Phone</label><input class="form-control" id="phone" name="phone" type="tel" placeholder="" required value="0300 1234567"><div class="invalid-feedback">Please fill in this field.</div></div><div class="col-12"><label class="form-label" for="email">Email</label><input class="form-control" id="email" name="email" type="email" placeholder="" required value="ayesha@example.com"><div class="invalid-feedback">Please fill in this field.</div></div><div class="col-12"><label class="form-label" for="addr">Address</label><input class="form-control" id="addr" name="addr" type="text" placeholder="" required value="Clifton, Karachi"><div class="invalid-feedback">Please fill in this field.</div></div><div class="col-12"><label class="form-label" for="pw">New password (optional)</label><input class="form-control" id="pw" name="pw" type="password" placeholder="Leave empty to keep current"  ><div class="invalid-feedback">Please fill in this field.</div></div></div><button class="btn btn-ls btn-forest mt-4" type="submit">Save changes</button></form></div></div></div>
</main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../../assets/js/main.js"></script>
</body>
</html>
