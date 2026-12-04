<?php
require_once __DIR__ . '/admin-auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Booking Details | LittleShield</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DynaPuff:wght@400;500;600&family=Fredoka:wght@500;600;700&family=Nunito:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="../../assets/css/style.css" rel="stylesheet">
</head>
<body data-root="../../" data-role="admin" data-page="bookings" data-title="Booking Details">
<div data-include="sidebar-admin"></div>
<div class="dash-main">
<div data-include="dash-topbar"></div>
<main class="dash-content">
<div class="panel"><div class="toolbar"><input class="form-control" type="search" placeholder="Search bookings..." data-filter="#bkTbl" aria-label="Search"></div><div class="table-wrap"><table class="ls-table" id="bkTbl"><thead><tr><th>Booking</th><th>Child</th><th>Parent</th><th>Vaccine</th><th>Hospital</th><th>Date</th><th>Status</th></tr></thead><tbody><tr><td>#1001</td><td>Mariam Khan</td><td>Ayesha Khan</td><td>Measles</td><td>Rainbow Kids Hospital</td><td>2026-12-28</td><td><span class="st st-approved">Approved</span></td></tr><tr><td>#1002</td><td>Hamza Ali</td><td>Sara Ali</td><td>BCG</td><td>Sunshine Children's Hospital</td><td>2026-11-28</td><td><span class="st st-done">Vaccinated</span></td></tr><tr><td>#1003</td><td>Zayan Khan</td><td>Ayesha Khan</td><td>Polio (OPV)</td><td>Sunshine Children's Hospital</td><td>2026-12-12</td><td><span class="st st-pending">Pending</span></td></tr></tbody></table></div></div>
</main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../../assets/js/main.js"></script>
</body>
</html>
