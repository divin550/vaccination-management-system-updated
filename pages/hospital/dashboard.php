<?php

session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'hospital') {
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

<body data-root="../../" data-role="hospital" data-page="dashboard" data-title="Dashboard">
    <div data-include="sidebar-hospital"></div>
    <div class="dash-main">
        <div data-include="dash-topbar"></div>
        <main class="dash-content">
            <div class="row g-3 mb-3">
                <div class="col-6 col-xl-3">
                    <div class="stat-card"><span class="ic ic-butter"><i class="bi bi-calendar-day"></i></span>
                        <div>
                            <div class="num">4</div><small>Today's appointments</small>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-xl-3">
                    <div class="stat-card"><span class="ic ic-peach"><i class="bi bi-hourglass-split"></i></span>
                        <div>
                            <div class="num">3</div><small>Waiting for update</small>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-xl-3">
                    <div class="stat-card"><span class="ic ic-sage"><i class="bi bi-patch-check"></i></span>
                        <div>
                            <div class="num">58</div><small>Vaccinated this month</small>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-xl-3">
                    <div class="stat-card"><span class="ic ic-sky"><i class="bi bi-people"></i></span>
                        <div>
                            <div class="num">212</div><small>Total children served</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="panel ">
                <h2>Today's appointments</h2>
                <div class="upcoming">
                    <div class="date">29<small>Nov</small></div>
                    <div class="flex-grow-1"><strong>Zayan Khan - Polio (OPV)</strong>
                        <div class="small">10:30 AM</div>
                    </div>
                </div>
                <div class="upcoming">
                    <div class="date">29<small>Nov</small></div>
                    <div class="flex-grow-1"><strong>Mariam Khan - Measles</strong>
                        <div class="small">11:15 AM</div>
                    </div>
                </div>
                <div class="upcoming">
                    <div class="date">29<small>Nov</small></div>
                    <div class="flex-grow-1"><strong>Hamza Ali - BCG</strong>
                        <div class="small">01:00 PM</div>
                    </div>
                </div><a href="appointments.php" class="btn btn-ls btn-sage mt-2">Update statuses</a>
            </div>
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../../assets/js/main.js"></script>
</body>

</html>