<?php

session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../login.php");
    exit();
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard | LittleShield</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DynaPuff:wght@400;500;600&family=Fredoka:wght@500;600;700&family=Nunito:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="../../assets/css/style.css" rel="stylesheet">
</head>

<body data-root="../../" data-role="admin" data-page="dashboard" data-title="Dashboard">
    <div data-include="sidebar-admin"></div>
    <div class="dash-main">
        <div data-include="dash-topbar"></div>
        <main class="dash-content">
            <div class="row g-3 mb-3">
                <div class="col-6 col-xl-3">
                    <div class="stat-card"><span class="ic ic-peach"><i class="bi bi-people-fill"></i></span>
                        <div>
                            <div class="num">248</div><small>Registered children</small>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-xl-3">
                    <div class="stat-card"><span class="ic ic-sky"><i class="bi bi-hospital"></i></span>
                        <div>
                            <div class="num">12</div><small>Hospitals</small>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-xl-3">
                    <div class="stat-card"><span class="ic ic-butter"><i class="bi bi-inbox-fill"></i></span>
                        <div>
                            <div class="num">7</div><small>Pending requests</small>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-xl-3">
                    <div class="stat-card"><span class="ic ic-sage"><i class="bi bi-capsule"></i></span>
                        <div>
                            <div class="num">8</div><small>Vaccines available</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row g-3">
                <div class="col-xl-8">
                    <div class="panel ">
                        <h2>Latest parent requests</h2>
                        <div class="table-wrap">
                            <table class="ls-table" id="dReq">
                                <thead>
                                    <tr>
                                        <th>Child</th>
                                        <th>Parent</th>
                                        <th>Vaccine</th>
                                        <th>Hospital</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Zayan Khan</td>
                                        <td>Ayesha Khan</td>
                                        <td>Polio (OPV)</td>
                                        <td>Sunshine Children's Hospital</td>
                                        <td>2026-12-12</td>
                                        <td><span class="st st-pending">Pending</span></td>
                                        <td><button class="btn-sm-ls b-ok" data-act="approve">Approve</button> <button class="btn-sm-ls b-no" data-act="reject">Reject</button></td>
                                    </tr>
                                    <tr>
                                        <td>Mariam Khan</td>
                                        <td>Ayesha Khan</td>
                                        <td>Measles</td>
                                        <td>Rainbow Kids Hospital</td>
                                        <td>2026-12-28</td>
                                        <td><span class="st st-approved">Approved</span></td>
                                        <td>-</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4">
                    <div class="panel ">
                        <h2>Vaccine availability</h2>
                        <div class="d-flex justify-content-between mb-2"><span>BCG</span><span class="st st-available">Available</span></div>
                        <div class="d-flex justify-content-between mb-2"><span>Hepatitis B</span><span class="st st-available">Available</span></div>
                        <div class="d-flex justify-content-between mb-2"><span>Polio (OPV)</span><span class="st st-available">Available</span></div>
                        <div class="d-flex justify-content-between mb-2"><span>Pentavalent</span><span class="st st-available">Available</span></div>
                        <div class="d-flex justify-content-between mb-2"><span>Pneumococcal (PCV)</span><span class="st st-available">Available</span></div>
                        <div class="d-flex justify-content-between mb-2"><span>Rotavirus</span><span class="st st-unavailable">Unavailable</span></div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../../assets/js/main.js"></script>
</body>

</html>