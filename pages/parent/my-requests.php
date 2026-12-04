<?php
require_once __DIR__ . '/parent_auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>My Requests | LittleShield</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DynaPuff:wght@400;500;600&family=Fredoka:wght@500;600;700&family=Nunito:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="../../assets/css/style.css" rel="stylesheet">
</head>
<body data-root="../../" data-role="parent" data-page="my-requests" data-title="My Requests">
<div data-include="sidebar-parent"></div>
<div class="dash-main">
<div data-include="dash-topbar"></div>
<main class="dash-content">
<div class="panel"><div class="toolbar"><input class="form-control" type="search" placeholder="Search requests..." data-filter="#reqTbl" aria-label="Search"><select class="form-select" data-filter-status="#reqTbl" aria-label="Status"><option value="">All statuses</option><option>pending</option><option>approved</option><option>rejected</option></select></div><div class="table-wrap"><table class="ls-table" id="reqTbl"><thead><tr><th>Child</th><th>Vaccine</th><th>Hospital</th><th>Date</th><th>Status</th></tr></thead><tbody><tr><td>Zayan Khan</td><td>Polio (OPV)</td><td>Sunshine Children's Hospital</td><td>2026-12-12</td><td><span class="st st-pending">Pending</span></td></tr><tr><td>Mariam Khan</td><td>Measles</td><td>Rainbow Kids Hospital</td><td>2026-12-28</td><td><span class="st st-approved">Approved</span></td></tr><tr><td>Zayan Khan</td><td>Typhoid</td><td>Little Hearts Clinic</td><td>2026-11-02</td><td><span class="st st-rejected">Rejected</span></td></tr></tbody></table></div></div>
</main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../../assets/js/main.js"></script>
</body>
</html>
