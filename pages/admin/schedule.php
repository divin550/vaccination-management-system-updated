
<?php
require_once __DIR__ . '/admin-auth.php';
require_once __DIR__ . "/../../config/db.php";

// Fetch appointments with child, vaccine and hospital names
$sql = "SELECT
            appointments.appointment_date,
            appointments.appointment_time,
            appointments.status,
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
        ORDER BY appointments.appointment_date DESC";

$result = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Vaccination Schedule | LittleShield</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DynaPuff:wght@400;500;600&family=Fredoka:wght@500;600;700&family=Nunito:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link href="../../assets/css/style.css" rel="stylesheet">
</head>

<body data-root="../../" data-role="admin" data-page="schedule" data-title="Vaccination Schedule">

    <div data-include="sidebar-admin"></div>

    <div class="dash-main">

        <div data-include="dash-topbar"></div>

        <main class="dash-content">

            <div class="panel">

                <div class="toolbar">
                    <input class="form-control"
                        type="search"
                        placeholder="Search by child, vaccine or date..."
                        data-filter="#scTbl"
                        aria-label="Search">
                </div>

                <div class="table-wrap">

                    <table class="ls-table" id="scTbl">

                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Child</th>
                                <th>Vaccine</th>
                                <th>Hospital</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (mysqli_num_rows($result) > 0): ?>

                                <?php while ($appointment = mysqli_fetch_assoc($result)): ?>

                                    <tr>

                                        <td>
                                            <?php echo htmlspecialchars($appointment["appointment_date"]); ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($appointment["appointment_time"]); ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($appointment["child_name"]); ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($appointment["vaccine_name"]); ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($appointment["hospital_name"]); ?>
                                        </td>

                                        <td>
                                            <span class="st">
                                                <?php echo htmlspecialchars($appointment["status"]); ?>
                                            </span>
                                        </td>

                                    </tr>

                                <?php endwhile; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="6" class="text-center">
                                        No appointments found.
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
