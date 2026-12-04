<?php
require_once __DIR__ . '/parent_auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Vaccination Dates | LittleShield</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DynaPuff:wght@400;500;600&family=Fredoka:wght@500;600;700&family=Nunito:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="../../assets/css/style.css" rel="stylesheet">
</head>
<body data-root="../../" data-role="parent" data-page="vaccination-dates" data-title="Vaccination Dates">
<div data-include="sidebar-parent"></div>
<div class="dash-main">
<div data-include="dash-topbar"></div>
<main class="dash-content">
<div class="panel"><div class="toolbar"><input class="form-control" type="search" placeholder="Search vaccine..." data-filter="#dateTbl" aria-label="Search"></div><div class="table-wrap"><table class="ls-table" id="dateTbl"><thead><tr><th>Child</th><th>Vaccine</th><th>Due date</th><th>Status</th></tr></thead><tbody><tr><td>Zayan Khan</td><td>BCG</td><td>2024-03-14</td><td><span class="st st-done">Vaccinated</span></td></tr><tr><td>Zayan Khan</td><td>Polio (OPV)</td><td>2026-12-12</td><td><span class="st st-pending">Upcoming</span></td></tr><tr><td>Zayan Khan</td><td>Typhoid</td><td>2027-01-15</td><td><span class="st st-pending">Upcoming</span></td></tr><tr><td>Mariam Khan</td><td>Pentavalent</td><td>2025-08-12</td><td><span class="st st-done">Vaccinated</span></td></tr><tr><td>Mariam Khan</td><td>Rotavirus</td><td>2025-09-09</td><td><span class="st st-missed">Missed</span></td></tr><tr><td>Mariam Khan</td><td>Measles</td><td>2026-12-28</td><td><span class="st st-pending">Upcoming</span></td></tr></tbody></table></div><p class="small mt-2 mb-0">Reminders for upcoming dates also appear on your dashboard.</p></div>
</main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../../assets/js/main.js"></script>
</body>
</html>
