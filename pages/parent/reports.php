<?php
require_once __DIR__ . '/parent_auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Vaccination Reports | LittleShield</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DynaPuff:wght@400;500;600&family=Fredoka:wght@500;600;700&family=Nunito:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="../../assets/css/style.css" rel="stylesheet">
</head>
<body data-root="../../" data-role="parent" data-page="reports" data-title="Vaccination Reports">
<div data-include="sidebar-parent"></div>
<div class="dash-main">
<div data-include="dash-topbar"></div>
<main class="dash-content">
<div class="panel"><div class="toolbar"><input class="form-control" type="search" placeholder="Search reports..." data-filter="#repTbl" aria-label="Search"><button class="btn btn-ls btn-sage py-1" onclick="window.print()"><i class="bi bi-printer"></i> Print</button></div><div class="table-wrap"><table class="ls-table" id="repTbl"><thead><tr><th>Child</th><th>Vaccine</th><th>Date given</th><th>Hospital</th><th>Status</th></tr></thead><tbody><tr><td>Zayan Khan</td><td>BCG</td><td>2024-03-14</td><td>Sunshine Children's Hospital</td><td><span class="st st-done">Vaccinated</span></td></tr><tr><td>Zayan Khan</td><td>Hepatitis B</td><td>2024-03-14</td><td>Sunshine Children's Hospital</td><td><span class="st st-done">Vaccinated</span></td></tr><tr><td>Mariam Khan</td><td>Pentavalent</td><td>2025-08-12</td><td>Rainbow Kids Hospital</td><td><span class="st st-done">Vaccinated</span></td></tr><tr><td>Mariam Khan</td><td>Rotavirus</td><td>2025-09-09</td><td>Rainbow Kids Hospital</td><td><span class="st st-missed">Not vaccinated</span></td></tr></tbody></table></div></div>
</main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../../assets/js/main.js"></script>
</body>
</html>
