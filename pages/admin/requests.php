<?php
require_once __DIR__ . '/admin-auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Parent Requests | LittleShield</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DynaPuff:wght@400;500;600&family=Fredoka:wght@500;600;700&family=Nunito:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="../../assets/css/style.css" rel="stylesheet">
</head>
<body data-root="../../" data-role="admin" data-page="requests" data-title="Parent Requests">
<div data-include="sidebar-admin"></div>
<div class="dash-main">
<div data-include="dash-topbar"></div>
<main class="dash-content">
<div class="panel"><div class="toolbar"><input class="form-control" type="search" placeholder="Search requests..." data-filter="#rqTbl" aria-label="Search"><select class="form-select" data-filter-status="#rqTbl" aria-label="Status"><option value="">All statuses</option><option>pending</option><option>approved</option><option>rejected</option></select></div><div class="table-wrap"><table class="ls-table" id="rqTbl"><thead><tr><th>Child</th><th>Parent</th><th>Vaccine</th><th>Hospital</th><th>Date</th><th>Status</th><th>Action</th></tr></thead><tbody><tr><td>Zayan Khan</td><td>Ayesha Khan</td><td>Polio (OPV)</td><td>Sunshine Children's Hospital</td><td>2026-12-12</td><td><span class="st st-pending">Pending</span></td><td><button class="btn-sm-ls b-ok" data-act="approve">Approve</button> <button class="btn-sm-ls b-no" data-act="reject">Reject</button></td></tr><tr><td>Hamza Ali</td><td>Sara Ali</td><td>BCG</td><td>Little Hearts Clinic</td><td>2026-12-15</td><td><span class="st st-pending">Pending</span></td><td><button class="btn-sm-ls b-ok" data-act="approve">Approve</button> <button class="btn-sm-ls b-no" data-act="reject">Reject</button></td></tr><tr><td>Mariam Khan</td><td>Ayesha Khan</td><td>Measles</td><td>Rainbow Kids Hospital</td><td>2026-12-28</td><td><span class="st st-approved">Approved</span></td><td>-</td></tr><tr><td>Noor Fatima</td><td>Imran Raza</td><td>Rotavirus</td><td>Green Valley Medical</td><td>2027-01-05</td><td><span class="st st-rejected">Rejected</span></td><td>-</td></tr></tbody></table></div></div>
</main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../../assets/js/main.js"></script>
</body>
</html>
