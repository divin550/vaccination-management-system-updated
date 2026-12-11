
<?php
require_once __DIR__ . '/admin-auth.php';
require_once __DIR__ . '/../../config/db.php';


// 1. COUNT REGISTERED CHILDREN
$sql = "SELECT COUNT(*) AS total FROM children";
$result = mysqli_query($con, $sql);
$children_count = mysqli_fetch_assoc($result);


// 2. COUNT HOSPITALS
$sql = "SELECT COUNT(*) AS total FROM hospitals";
$result = mysqli_query($con, $sql);
$hospitals_count = mysqli_fetch_assoc($result);


// 3. COUNT PENDING REQUESTS
$sql = "SELECT COUNT(*) AS total FROM appointments
        WHERE status = 'Pending'";
$result = mysqli_query($con, $sql);
$pending_count = mysqli_fetch_assoc($result);


// 4. COUNT ALL VACCINES
$sql = "SELECT COUNT(*) AS total FROM vaccines";
$result = mysqli_query($con, $sql);
$vaccines_count = mysqli_fetch_assoc($result);


// 5. FETCH PARENT REQUESTS
$sql = "SELECT
            appointments.appointment_id,
            appointments.appointment_date,
            appointments.status,
            children.full_name AS child_name,
            parents.full_name AS parent_name,
            vaccines.vaccine_name,
            hospitals.hospital_name

        FROM appointments

        INNER JOIN children
        ON appointments.child_id = children.child_id

        INNER JOIN parents
        ON children.parent_id = parents.parent_id

        INNER JOIN vaccines
        ON appointments.vaccine_id = vaccines.vaccine_id

        INNER JOIN hospitals
        ON appointments.hospital_id = hospitals.hospital_id

        ORDER BY appointments.appointment_id DESC
        LIMIT 5";

$requests = mysqli_query($con, $sql);


// 6. FETCH ALL VACCINES AND THEIR AVAILABILITY
$sql = "SELECT vaccine_name, availability FROM vaccines";

$vaccines = mysqli_query($con, $sql);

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

            <!-- DASHBOARD COUNTS -->

            <div class="row g-3 mb-3">

                <div class="col-6 col-xl-3">

                    <div class="stat-card">

                        <span class="ic ic-peach">
                            <i class="bi bi-people-fill"></i>
                        </span>

                        <div>
                            <div class="num">
                                <?php echo $children_count["total"]; ?>
                            </div>

                            <small>Registered children</small>
                        </div>

                    </div>

                </div>


                <div class="col-6 col-xl-3">

                    <div class="stat-card">

                        <span class="ic ic-sky">
                            <i class="bi bi-hospital"></i>
                        </span>

                        <div>
                            <div class="num">
                                <?php echo $hospitals_count["total"]; ?>
                            </div>

                            <small>Hospitals</small>
                        </div>

                    </div>

                </div>


                <div class="col-6 col-xl-3">

                    <div class="stat-card">

                        <span class="ic ic-butter">
                            <i class="bi bi-inbox-fill"></i>
                        </span>

                        <div>
                            <div class="num">
                                <?php echo $pending_count["total"]; ?>
                            </div>

                            <small>Pending requests</small>
                        </div>

                    </div>

                </div>


                <div class="col-6 col-xl-3">

                    <div class="stat-card">

                        <span class="ic ic-sage">
                            <i class="bi bi-capsule"></i>
                        </span>

                        <div>
                            <div class="num">
                                <?php echo $vaccines_count["total"]; ?>
                            </div>

                            <small>Vaccines</small>
                        </div>

                    </div>

                </div>

            </div>


            <!-- REQUESTS AND VACCINE AVAILABILITY -->

            <div class="row g-3">

                <!-- LATEST PARENT REQUESTS -->

                <div class="col-xl-8">

                    <div class="panel">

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
                                    </tr>
                                </thead>

                                <tbody>

                                    <?php while ($request = mysqli_fetch_assoc($requests)) { ?>

                                        <tr>

                                            <td>
                                                <?php echo htmlspecialchars($request["child_name"]); ?>
                                            </td>

                                            <td>
                                                <?php echo htmlspecialchars($request["parent_name"]); ?>
                                            </td>

                                            <td>
                                                <?php echo htmlspecialchars($request["vaccine_name"]); ?>
                                            </td>

                                            <td>
                                                <?php echo htmlspecialchars($request["hospital_name"]); ?>
                                            </td>

                                            <td>
                                                <?php echo htmlspecialchars($request["appointment_date"]); ?>
                                            </td>

                                            <td>

                                                <?php if ($request["status"] === "Pending") { ?>

                                                    <span class="st st-pending">Pending</span>

                                                <?php } elseif ($request["status"] === "Approved") { ?>

                                                    <span class="st st-approved">Approved</span>

                                                <?php } elseif ($request["status"] === "Rejected") { ?>

                                                    <span class="st st-rejected">Rejected</span>

                                                <?php } elseif ($request["status"] === "Completed") { ?>

                                                    <span class="st st-done">Completed</span>

                                                <?php } ?>

                                            </td>

                                        </tr>

                                    <?php } ?>

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>


                <!-- VACCINE AVAILABILITY -->

                <div class="col-xl-4">

                    <div class="panel">

                        <h2>Vaccine availability</h2>

                        <?php while ($vaccine = mysqli_fetch_assoc($vaccines)) { ?>

                            <div class="d-flex justify-content-between align-items-center mb-2">

                                <span>
                                    <?php echo htmlspecialchars($vaccine["vaccine_name"]); ?>
                                </span>

                                <?php if ($vaccine["availability"] === "Available") { ?>

                                    <span class="st st-available">
                                        Available
                                    </span>

                                <?php } else { ?>

                                    <span class="st st-unavailable">
                                        Unavailable
                                    </span>

                                <?php } ?>

                            </div>

                        <?php } ?>

                    </div>

                </div>

            </div>

        </main>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="../../assets/js/main.js"></script>

</body>
</html>
