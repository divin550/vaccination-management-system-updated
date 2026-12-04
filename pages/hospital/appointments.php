<?php
require_once __DIR__ . '/hospital_auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Appointments | LittleShield</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DynaPuff:wght@400;500;600&family=Fredoka:wght@500;600;700&family=Nunito:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="../../assets/css/style.css" rel="stylesheet">
</head>
<body data-root="../../" data-role="hospital" data-page="appointments" data-title="Appointments">
<div data-include="sidebar-hospital"></div>
<div class="dash-main">
<div data-include="dash-topbar"></div>
<main class="dash-content">
<div class="panel"><div class="toolbar"><input class="form-control" type="search" placeholder="Search appointments..." data-filter="#apTbl" aria-label="Search"><select class="form-select" data-filter-status="#apTbl" aria-label="Status"><option value="">All statuses</option><option>pending</option><option>vaccinated</option><option>not vaccinated</option></select></div><div class="table-wrap"><table class="ls-table" id="apTbl"><thead><tr><th>Child</th><th>Parent</th><th>Vaccine</th><th>Date</th><th>Status</th><th>Update</th></tr></thead><tbody><tr><td>Zayan Khan</td><td>Ayesha Khan</td><td>Polio (OPV)</td><td>2026-11-29 10:30</td><td><span class="st st-pending">Pending</span></td><td><button class="btn-sm-ls b-ok" data-act="vaccinated">Vaccinated</button> <button class="btn-sm-ls b-no" data-act="notvaccinated">Not vaccinated</button></td></tr><tr><td>Mariam Khan</td><td>Ayesha Khan</td><td>Measles</td><td>2026-11-29 11:15</td><td><span class="st st-pending">Pending</span></td><td><button class="btn-sm-ls b-ok" data-act="vaccinated">Vaccinated</button> <button class="btn-sm-ls b-no" data-act="notvaccinated">Not vaccinated</button></td></tr><tr><td>Hamza Ali</td><td>Sara Ali</td><td>BCG</td><td>2026-11-28 09:00</td><td><span class="st st-done">Vaccinated</span></td><td>-</td></tr></tbody></table></div></div>
</main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../../assets/js/main.js"></script>
</body>
</html>
