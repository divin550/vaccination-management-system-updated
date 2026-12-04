<?php
require_once __DIR__ . '/admin-auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Vaccination Schedule | LittleShield</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DynaPuff:wght@400;500;600&family=Fredoka:wght@500;600;700&family=Nunito:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="../../assets/css/style.css" rel="stylesheet">
</head>
<body data-root="../../" data-role="admin" data-page="schedule" data-title="Vaccination Schedule">
<div data-include="sidebar-admin"></div>
<div class="dash-main">
<div data-include="dash-topbar"></div>
<main class="dash-content">
<div class="panel"><div class="toolbar"><input class="form-control" type="search" placeholder="Search by child, vaccine or date..." data-filter="#scTbl" aria-label="Search"></div><div class="table-wrap"><table class="ls-table" id="scTbl"><thead><tr><th>Date</th><th>Time</th><th>Child</th><th>Vaccine</th><th>Hospital</th><th>Status</th></tr></thead><tbody><tr><td>2026-12-12</td><td>10:30</td><td>Zayan Khan</td><td>Polio (OPV)</td><td>Sunshine Children's Hospital</td><td><span class="st st-pending">Upcoming</span></td></tr><tr><td>2026-12-15</td><td>09:00</td><td>Hamza Ali</td><td>Pentavalent</td><td>Little Hearts Clinic</td><td><span class="st st-pending">Upcoming</span></td></tr><tr><td>2026-12-28</td><td>11:15</td><td>Mariam Khan</td><td>Measles</td><td>Rainbow Kids Hospital</td><td><span class="st st-pending">Upcoming</span></td></tr><tr><td>2027-01-05</td><td>12:00</td><td>Noor Fatima</td><td>Rotavirus</td><td>Green Valley Medical</td><td><span class="st st-pending">Upcoming</span></td></tr></tbody></table></div></div>
</main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../../assets/js/main.js"></script>
</body>
</html>
