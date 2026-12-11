<?php
require_once __DIR__ . '/hospital_auth.php';
require_once __DIR__ . '/../../config/db.php';

$hospitalId = (int) $_SESSION['hospital_id'];

$sql = "SELECT 
            a.appointment_id,
            a.appointment_date,
            a.appointment_time,
            a.status,
            a.vaccination_status,
            c.full_name AS child_name,
            p.full_name AS parent_name,
            v.vaccine_name
        FROM appointments AS a
        INNER JOIN children AS c
            ON a.child_id = c.child_id
        INNER JOIN parents AS p
            ON c.parent_id = p.parent_id
        INNER JOIN vaccines AS v
            ON a.vaccine_id = v.vaccine_id
        WHERE a.hospital_id = ?
        ORDER BY a.appointment_date DESC";

$stmt = mysqli_prepare($con, $sql);

mysqli_stmt_bind_param($stmt, "i", $hospitalId);

mysqli_stmt_execute($stmt);

$appointmentsResult = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Appointments | LittleShield</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DynaPuff:wght@400;500;600&family=Fredoka:wght@500;600;700&family=Nunito:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="../../assets/css/style.css" rel="stylesheet">
</head>

<body data-root="../../" data-role="hospital" data-page="appointments" data-title="Appointments">
    <div data-include="sidebar-hospital"></div>
    <div class="dash-main">
        <div data-include="dash-topbar"></div>
        <main class="dash-content">
            <div class="panel">
                <div class="toolbar"><input class="form-control" type="search" placeholder="Search appointments..." data-filter="#apTbl" aria-label="Search"><select class="form-select" data-filter-status="#apTbl" aria-label="Status">
                        <option value="">All statuses</option>
                        <option>pending</option>
                        <option>vaccinated</option>
                        <option>not vaccinated</option>
                    </select></div>
                <div class="table-wrap">
                    <table class="ls-table" id="apTbl">
                        <thead>
                            <tr>
                                <th>Child</th>
                                <th>Parent</th>
                                <th>Vaccine</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Update</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($appointmentsResult) > 0): ?>

                                <?php while ($appointment = mysqli_fetch_assoc($appointmentsResult)): ?>

                                    <tr>
                                        <td>
                                            <?php echo htmlspecialchars($appointment['child_name']); ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($appointment['parent_name']); ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($appointment['vaccine_name']); ?>
                                        </td>

                                        <td>
                                            <?php
                                            echo htmlspecialchars(
                                                $appointment['appointment_date'] . ' ' .
                                                    date('H:i', strtotime($appointment['appointment_time']))
                                            );
                                            ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($appointment['status']); ?>
                                        </td>


                                        <td>
                                            <?php if ($appointment['status'] === 'Pending'): ?>

                                                <!-- Approve or reject appointment -->
                                                <form method="POST" action="update-appointment.php"
                                                    class="d-flex flex-column align-items-center gap-2">

                                                    <input type="hidden" name="appointment_id"
                                                        value="<?php echo $appointment['appointment_id']; ?>">

                                                    <button type="submit" name="status" value="Approved"
                                                        class="btn-sm-ls b-ok">
                                                        Approve
                                                    </button>

                                                    <button type="submit" name="status" value="Rejected"
                                                        class="btn-sm-ls b-no">
                                                        Reject
                                                    </button>

                                                </form>

                                            <?php elseif (
                                                $appointment['status'] === 'Approved' &&
                                                $appointment['vaccination_status'] === 'Pending'
                                            ): ?>

                                                <!-- Record actual vaccination -->
                                                <form method="POST" action="mark-vaccinated.php">

                                                    <input type="hidden" name="appointment_id"
                                                        value="<?php echo $appointment['appointment_id']; ?>">

                                                    <button type="submit" name="vaccination_status"
                                                        value="Vaccinated" class="btn-sm-ls b-ok">
                                                        Mark as Vaccinated
                                                    </button>

                                                </form>

                                            <?php else: ?>

                                                -

                                            <?php endif; ?>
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