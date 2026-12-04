<?php

session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'parent') {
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

<body data-root="../../" data-role="parent" data-page="dashboard" data-title="Dashboard">
    <div data-include="sidebar-parent"></div>
    <div class="dash-main">
        <div data-include="dash-topbar"></div>
        <main class="dash-content">
            <div class="row g-3 mb-3">
                <div class="col-6 col-xl-3">
                    <div class="stat-card"><span class="ic ic-peach"><i class="bi bi-people-fill"></i></span>
                        <div>
                            <div class="num">2</div><small>Children</small>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-xl-3">
                    <div class="stat-card"><span class="ic ic-butter"><i class="bi bi-calendar-heart"></i></span>
                        <div>
                            <div class="num">3</div><small>Upcoming vaccines</small>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-xl-3">
                    <div class="stat-card"><span class="ic ic-sage"><i class="bi bi-patch-check"></i></span>
                        <div>
                            <div class="num">9</div><small>Vaccines completed</small>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-xl-3">
                    <div class="stat-card"><span class="ic ic-sky"><i class="bi bi-hourglass-split"></i></span>
                        <div>
                            <div class="num">1</div><small>Pending requests</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row g-3">
                <div class="col-lg-6">
                    <div class="panel ">
                        <h2>Upcoming vaccinations</h2>
                        <div class="upcoming">
                            <div class="date">12<small>Dec</small></div>
                            <div class="flex-grow-1"><strong>Polio (OPV) - Zayan</strong>
                                <div class="small">Due in 13 days</div>
                            </div>
                        </div>
                        <div class="upcoming">
                            <div class="date">28<small>Dec</small></div>
                            <div class="flex-grow-1"><strong>Measles - Mariam</strong>
                                <div class="small">Due in 29 days</div>
                            </div>
                        </div>
                        <div class="upcoming">
                            <div class="date">15<small>Jan</small></div>
                            <div class="flex-grow-1"><strong>Typhoid - Zayan</strong>
                                <div class="small">Due in 47 days</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="panel ">
                        <h2>Vaccination progress</h2>
                        <p class="mb-1 fw-bold">Zayan Khan</p>
                        <div class="progress-ls mb-3">
                            <div class="bar" style="width:70%"></div>
                        </div>
                        <p class="mb-1 fw-bold">Mariam Khan</p>
                        <div class="progress-ls mb-3">
                            <div class="bar" style="width:45%"></div>
                        </div><a href="book-hospital.php" class="btn btn-ls btn-sage">Book a vaccine</a>
                    </div>
                </div>
            </div>
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../../assets/js/main.js"></script>
</body>

</html>