<?php
require_once __DIR__ . '/admin-auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Reports | LittleShield</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DynaPuff:wght@400;500;600&family=Fredoka:wght@500;600;700&family=Nunito:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="../../assets/css/style.css" rel="stylesheet">
</head>
<body data-root="../../" data-role="admin" data-page="reports" data-title="Reports">
<div data-include="sidebar-admin"></div>
<div class="dash-main">
<div data-include="dash-topbar"></div>
<main class="dash-content">
<div class="panel"><div class="toolbar"><input class="form-control" type="search" placeholder="Search child or vaccine..." data-filter="#rpTbl" aria-label="Search"><input class="form-control" type="date" aria-label="From date"><input class="form-control" type="date" aria-label="To date"><button class="btn btn-ls btn-sage py-1" onclick="window.print()"><i class="bi bi-printer"></i> Print</button></div><div class="table-wrap"><table class="ls-table" id="rpTbl"><thead><tr><th>Date</th><th>Child</th><th>Vaccine</th><th>Hospital</th><th>Status</th></tr></thead><tbody><tr><td>2026-11-28</td><td>Hamza Ali</td><td>BCG</td><td>Sunshine Children's Hospital</td><td><span class="st st-done">Vaccinated</span></td></tr><tr><td>2026-11-20</td><td>Noor Fatima</td><td>Hepatitis B</td><td>Green Valley Medical</td><td><span class="st st-done">Vaccinated</span></td></tr><tr><td>2026-11-12</td><td>Mariam Khan</td><td>Rotavirus</td><td>Rainbow Kids Hospital</td><td><span class="st st-missed">Not vaccinated</span></td></tr><tr><td>2026-11-05</td><td>Zayan Khan</td><td>Typhoid</td><td>Little Hearts Clinic</td><td><span class="st st-done">Vaccinated</span></td></tr></tbody></table></div></div>
</main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../../assets/js/main.js"></script>
</body>
</html>
