
<?php
require_once __DIR__ . '/admin-auth.php';
require_once __DIR__ . '/../../config/db.php';

// Fetch all booking details from the database
$sql = "SELECT
            appointments.appointment_id,
            appointments.appointment_date,
            appointments.status,
            appointments.vaccination_status,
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

        ORDER BY appointments.appointment_id DESC";

$result = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Booking Details | LittleShield</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DynaPuff:wght@400;500;600&family=Fredoka:wght@500;600;700&family=Nunito:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link href="../../assets/css/style.css" rel="stylesheet">
</head>

<body data-root="../../" data-role="admin" data-page="bookings" data-title="Booking Details">

    <div data-include="sidebar-admin"></div>

    <div class="dash-main">

        <div data-include="dash-topbar"></div>

        <main class="dash-content">

            <div class="panel">

                <div class="toolbar">

                    <input
                        class="form-control"
                        type="search"
                        placeholder="Search bookings..."
                        data-filter="#bkTbl"
                        aria-label="Search"
                    >

                </div>

                <div class="table-wrap">

                    <table class="ls-table" id="bkTbl">

                        <thead>
                            <tr>
                                <th>Booking</th>
                                <th>Child</th>
                                <th>Parent</th>
                                <th>Vaccine</th>
                                <th>Hospital</th>
                                <th>Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php while ($booking = mysqli_fetch_assoc($result)) { ?>

                                <tr>

                                    <td>
                                        #<?php echo $booking["appointment_id"]; ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($booking["child_name"]); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($booking["parent_name"]); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($booking["vaccine_name"]); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($booking["hospital_name"]); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($booking["appointment_date"]); ?>
                                    </td>

                                    <td>

                                        <?php if ($booking["vaccination_status"] === "Vaccinated") { ?>

                                            <span class="st st-done">Vaccinated</span>

                                        <?php } elseif ($booking["vaccination_status"] === "Not Vaccinated") { ?>

                                            <span class="st st-missed">Not Vaccinated</span>

                                        <?php } elseif ($booking["status"] === "Approved") { ?>

                                            <span class="st st-approved">Approved</span>

                                        <?php } elseif ($booking["status"] === "Pending") { ?>

                                            <span class="st st-pending">Pending</span>

                                        <?php } elseif ($booking["status"] === "Rejected") { ?>

                                            <span class="st st-rejected">Rejected</span>

                                        <?php } elseif ($booking["status"] === "Completed") { ?>

                                            <span class="st st-done">Completed</span>

                                        <?php } ?>

                                    </td>

                                </tr>

                            <?php } ?>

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
