
<?php
require_once __DIR__ . '/admin-auth.php';
require_once __DIR__ . '/../../config/db.php';

// Approve or reject a parent request
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["action"])) {

    $appointment_id = $_POST["appointment_id"];
    $action = $_POST["action"];

    if ($action === "approve") {
        $new_status = "Approved";
    } elseif ($action === "reject") {
        $new_status = "Rejected";
    }

    // Update only if the appointment is still pending
    if (isset($new_status)) {

        $sql = "UPDATE appointments
                SET status = ?
                WHERE appointment_id = ?
                AND status = 'Pending'";

        $stmt = mysqli_prepare($con, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "si",
            $new_status,
            $appointment_id
        );

        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }

    // Refresh the page after updating
    header("Location: requests.php");
    exit();
}

// Fetch all appointment requests with related information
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

        ORDER BY appointments.appointment_date DESC";

$result = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Parent Requests | LittleShield</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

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

            <div class="panel">

                <div class="toolbar">

                    <input
                        class="form-control"
                        type="search"
                        placeholder="Search requests..."
                        data-filter="#rqTbl"
                        aria-label="Search"
                    >

                    <select
                        class="form-select"
                        data-filter-status="#rqTbl"
                        aria-label="Status"
                    >
                        <option value="">All statuses</option>
                        <option>Pending</option>
                        <option>Approved</option>
                        <option>Rejected</option>
                        <option>Completed</option>
                    </select>

                </div>

                <div class="table-wrap">

                    <table class="ls-table" id="rqTbl">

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

                            <?php while ($request = mysqli_fetch_assoc($result)) { ?>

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

                                    <td>

                                        <?php if ($request["status"] === "Pending") { ?>

                                            <div class="d-flex flex-column align-items-center gap-2 mt-2">

                                                <!-- Approve button -->
                                                <form method="POST" action="">

                                                    <input
                                                        type="hidden"
                                                        name="appointment_id"
                                                        value="<?php echo $request["appointment_id"]; ?>"
                                                    >

                                                    <button
                                                        class="btn-sm-ls b-ok"
                                                        type="submit"
                                                        name="action"
                                                        value="approve"
                                                    >
                                                        Approve
                                                    </button>

                                                </form>

                                                <!-- Reject button -->
                                                <form method="POST" action="">

                                                    <input
                                                        type="hidden"
                                                        name="appointment_id"
                                                        value="<?php echo $request["appointment_id"]; ?>"
                                                    >

                                                    <button
                                                        class="btn-sm-ls b-no"
                                                        type="submit"
                                                        name="action"
                                                        value="reject"
                                                    >
                                                        Reject
                                                    </button>

                                                </form>

                                            </div>

                                        <?php } else { ?>

                                            -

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
