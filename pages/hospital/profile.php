<?php
require_once __DIR__ . '/hospital_auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Hospital Profile | LittleShield</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DynaPuff:wght@400;500;600&family=Fredoka:wght@500;600;700&family=Nunito:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="../../assets/css/style.css" rel="stylesheet">
</head>
<body data-root="../../" data-role="hospital" data-page="profile" data-title="Hospital Profile">
<div data-include="sidebar-hospital"></div>
<div class="dash-main">
<div data-include="dash-topbar"></div>
<main class="dash-content">
<div class="row g-3"><div class="col-lg-4"><div class="panel text-center"><img src="../../assets/images/hospital.png" alt="" class="img-fluid"><h2 class="mt-3 mb-0">Sunshine Hospital</h2></div></div><div class="col-lg-8"><div class="panel "><h2>Edit details</h2><form class="needs-validation " method="post" action="" novalidate data-demo="Profile updated" ><div class="row g-3"><div class="col-12"><label class="form-label" for="name">Hospital name</label><input class="form-control" id="name" name="name" type="text" placeholder="" required value="Sunshine Children's Hospital"><div class="invalid-feedback">Please fill in this field.</div></div><div class="col-md-6"><label class="form-label" for="addr">Address</label><input class="form-control" id="addr" name="addr" type="text" placeholder="" required value="Clifton Block 5"><div class="invalid-feedback">Please fill in this field.</div></div><div class="col-md-6"><label class="form-label" for="loc">Location / area</label><input class="form-control" id="loc" name="loc" type="text" placeholder="" required value="Karachi"><div class="invalid-feedback">Please fill in this field.</div></div><div class="col-md-6"><label class="form-label" for="phone">Phone</label><input class="form-control" id="phone" name="phone" type="tel" placeholder="" required value="021-111-0001"><div class="invalid-feedback">Please fill in this field.</div></div><div class="col-md-6"><label class="form-label" for="email">Email</label><input class="form-control" id="email" name="email" type="email" placeholder="" required value="info@sunshine.example"><div class="invalid-feedback">Please fill in this field.</div></div></div><button class="btn btn-ls btn-forest mt-4" type="submit">Save changes</button></form></div></div></div>
</main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../../assets/js/main.js"></script>
</body>
</html>
