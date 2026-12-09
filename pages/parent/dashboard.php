
<?php

require_once __DIR__ . '/parent_auth.php';
require_once __DIR__ . '/../../config/db.php';

$parentId = (int) $_SESSION['parent_id'];


// 1. Count children
$childrenSql = "SELECT COUNT(*) AS total
                FROM children
                WHERE parent_id = ?";

$childrenStmt = mysqli_prepare($con, $childrenSql);
mysqli_stmt_bind_param($childrenStmt, "i", $parentId);
mysqli_stmt_execute($childrenStmt);

$childrenResult = mysqli_stmt_get_result($childrenStmt);
$childrenCount = mysqli_fetch_assoc($childrenResult)['total'];


// 2. Count completed vaccinations
$completedSql = "SELECT COUNT(*) AS total
                 FROM vaccination_records AS vr
                 INNER JOIN appointments AS a
                    ON vr.appointment_id = a.appointment_id
                 INNER JOIN children AS c
                    ON a.child_id = c.child_id
                 WHERE c.parent_id = ?";

$completedStmt = mysqli_prepare($con, $completedSql);
mysqli_stmt_bind_param($completedStmt, "i", $parentId);
mysqli_stmt_execute($completedStmt);

$completedResult = mysqli_stmt_get_result($completedStmt);
$completedCount = mysqli_fetch_assoc($completedResult)['total'];


// 3. Count pending appointment requests
$pendingSql = "SELECT COUNT(*) AS total
               FROM appointments AS a
               INNER JOIN children AS c
                    ON a.child_id = c.child_id
               WHERE c.parent_id = ?
               AND a.status = 'Pending'";

$pendingStmt = mysqli_prepare($con, $pendingSql);
mysqli_stmt_bind_param($pendingStmt, "i", $parentId);
mysqli_stmt_execute($pendingStmt);

$pendingResult = mysqli_stmt_get_result($pendingStmt);
$pendingCount = mysqli_fetch_assoc($pendingResult)['total'];


// 4. Fetch upcoming approved appointments
$upcomingSql = "SELECT
                    a.appointment_date,
                    a.appointment_time,
                    c.full_name AS child_name,
                    v.vaccine_name
                FROM appointments AS a
                INNER JOIN children AS c
                    ON a.child_id = c.child_id
                INNER JOIN vaccines AS v
                    ON a.vaccine_id = v.vaccine_id
                WHERE c.parent_id = ?
                AND a.status = 'Approved'
                AND a.appointment_date >= CURDATE()
                ORDER BY a.appointment_date ASC,
                         a.appointment_time ASC";

$upcomingStmt = mysqli_prepare($con, $upcomingSql);
mysqli_stmt_bind_param($upcomingStmt, "i", $parentId);
mysqli_stmt_execute($upcomingStmt);

$upcomingResult = mysqli_stmt_get_result($upcomingStmt);


// 5. Count completed vaccinations for each child
$progressSql = "SELECT
                    c.child_id,
                    c.full_name,
                    COUNT(vr.record_id) AS completed_vaccinations
                FROM children AS c
                LEFT JOIN appointments AS a
                    ON c.child_id = a.child_id
                LEFT JOIN vaccination_records AS vr
                    ON a.appointment_id = vr.appointment_id
                WHERE c.parent_id = ?
                GROUP BY c.child_id, c.full_name
                ORDER BY c.full_name";

$progressStmt = mysqli_prepare($con, $progressSql);
mysqli_stmt_bind_param($progressStmt, "i", $parentId);
mysqli_stmt_execute($progressStmt);

$progressResult = mysqli_stmt_get_result($progressStmt);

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

            <!-- Dashboard Statistics -->
            <div class="row g-3 mb-3">

                <div class="col-6 col-xl-3">
                    <div class="stat-card">
                        <span class="ic ic-peach">
                            <i class="bi bi-people-fill"></i>
                        </span>

                        <div>
                            <div class="num">
                                <?php echo $childrenCount; ?>
                            </div>
                            <small>Children</small>
                        </div>
                    </div>
                </div>


                <div class="col-6 col-xl-3">
                    <div class="stat-card">
                        <span class="ic ic-butter">
                            <i class="bi bi-calendar-heart"></i>
                        </span>

                        <div>
                            <div class="num">
                                <?php echo mysqli_num_rows($upcomingResult); ?>
                            </div>
                            <small>Upcoming vaccines</small>
                        </div>
                    </div>
                </div>


                <div class="col-6 col-xl-3">
                    <div class="stat-card">
                        <span class="ic ic-sage">
                            <i class="bi bi-patch-check"></i>
                        </span>

                        <div>
                            <div class="num">
                                <?php echo $completedCount; ?>
                            </div>
                            <small>Vaccines completed</small>
                        </div>
                    </div>
                </div>


                <div class="col-6 col-xl-3">
                    <div class="stat-card">
                        <span class="ic ic-sky">
                            <i class="bi bi-hourglass-split"></i>
                        </span>

                        <div>
                            <div class="num">
                                <?php echo $pendingCount; ?>
                            </div>
                            <small>Pending requests</small>
                        </div>
                    </div>
                </div>

            </div>


            <!-- Upcoming Vaccinations and Vaccination Progress -->
            <div class="row g-3">

                <!-- Upcoming Vaccinations -->
                <div class="col-lg-6">

                    <div class="panel">

                        <h2>Upcoming vaccinations</h2>

                        <?php if (mysqli_num_rows($upcomingResult) > 0): ?>

                            <?php while ($upcoming = mysqli_fetch_assoc($upcomingResult)): ?>

                                <div class="upcoming">

                                    <div class="date">
                                        <?php echo date('d', strtotime($upcoming['appointment_date'])); ?>

                                        <small>
                                            <?php echo date('M', strtotime($upcoming['appointment_date'])); ?>
                                        </small>
                                    </div>

                                    <div class="flex-grow-1">

                                        <strong>
                                            <?php echo htmlspecialchars($upcoming['vaccine_name']); ?>
                                            -
                                            <?php echo htmlspecialchars($upcoming['child_name']); ?>
                                        </strong>

                                        <div class="small">
                                            <?php echo date('h:i A', strtotime($upcoming['appointment_time'])); ?>
                                        </div>

                                    </div>

                                </div>

                            <?php endwhile; ?>

                        <?php else: ?>

                            <p class="text-muted mb-0">
                                No upcoming approved appointments.
                            </p>

                        <?php endif; ?>

                    </div>

                </div>


                <!-- Vaccination Progress -->
                <div class="col-lg-6">

                    <div class="panel">

                        <h2>Vaccination progress</h2>

                        <?php if (mysqli_num_rows($progressResult) > 0): ?>

                            <?php while ($child = mysqli_fetch_assoc($progressResult)): ?>

                                <p class="mb-1 fw-bold">
                                    <?php echo htmlspecialchars($child['full_name']); ?>
                                </p>

                                <p class="small text-muted mb-3">
                                    <?php echo $child['completed_vaccinations']; ?>
                                    vaccinations completed
                                </p>

                            <?php endwhile; ?>

                        <?php else: ?>

                            <p class="text-muted">
                                No children registered yet.
                            </p>

                        <?php endif; ?>

                        <a href="book-hospital.php" class="btn btn-ls btn-sage">
                            Book a vaccine
                        </a>

                    </div>

                </div>

            </div>

        </main>

    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="../../assets/js/main.js"></script>

</body>

</html>
