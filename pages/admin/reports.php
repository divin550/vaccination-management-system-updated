
<?php
require_once __DIR__ . '/admin-auth.php';
require_once __DIR__ . "/../../config/db.php";

// Fetch vaccination reports with child, vaccine and hospital names
$sql = "SELECT
            appointments.appointment_date,
            appointments.vaccination_status,
            children.full_name AS child_name,
            vaccines.vaccine_name,
            hospitals.hospital_name
        FROM appointments
        INNER JOIN children
            ON appointments.child_id = children.child_id
        INNER JOIN vaccines
            ON appointments.vaccine_id = vaccines.vaccine_id
        INNER JOIN hospitals
            ON appointments.hospital_id = hospitals.hospital_id
        WHERE appointments.vaccination_status = 'Vaccinated'
           OR appointments.vaccination_status = 'Not Vaccinated'
        ORDER BY appointments.appointment_date DESC";

$result = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reports | LittleShield</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DynaPuff:wght@400;500;600&family=Fredoka:wght@500;600;700&family=Nunito:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link href="../../assets/css/style.css" rel="stylesheet">
</head>

<body data-root="../../" data-role="admin" data-page="reports" data-title="Reports">

    <div data-include="sidebar-admin"></div>

    <div class="dash-main">

        <div data-include="dash-topbar"></div>

        <main class="dash-content">

            <div class="panel">

                <div class="toolbar">

                    <input class="form-control"
                        type="search"
                        placeholder="Search child or vaccine..."
                        data-filter="#rpTbl"
                        aria-label="Search">

                    <input class="form-control"
                        type="date"
                        aria-label="From date">

                    <input class="form-control"
                        type="date"
                        aria-label="To date">

                    <button class="btn btn-ls btn-sage py-1"
                        onclick="window.print()">

                        <i class="bi bi-printer"></i> Print

                    </button>

                </div>

                <div class="table-wrap">

                    <table class="ls-table" id="rpTbl">

                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Child</th>
                                <th>Vaccine</th>
                                <th>Hospital</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (mysqli_num_rows($result) > 0): ?>

                                <?php while ($report = mysqli_fetch_assoc($result)): ?>

                                    <tr>

                                        <td>
                                            <?php echo htmlspecialchars($report["appointment_date"]); ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($report["child_name"]); ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($report["vaccine_name"]); ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($report["hospital_name"]); ?>
                                        </td>

                                        <td>

                                            <?php if ($report["vaccination_status"] === "Vaccinated"): ?>

                                                <span class="st st-done">
                                                    Vaccinated
                                                </span>

                                            <?php elseif ($report["vaccination_status"] === "Not Vaccinated"): ?>

                                                <span class="st st-missed">
                                                    Not vaccinated
                                                </span>

                                            <?php endif; ?>

                                        </td>

                                    </tr>

                                <?php endwhile; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="5" class="text-center">
                                        No vaccination reports found.
                                    </td>
                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </main>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="../../assets/js/main.js"></script>

</body>
</html>
