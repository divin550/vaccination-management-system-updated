<?php

require_once __DIR__ . '/parent_auth.php';
require_once __DIR__ . '/../../config/db.php';

$parentId = (int) $_SESSION['parent_id'];

// Fetch appointment requests belonging to this parent
$sql = "SELECT
            a.appointment_id,
            a.appointment_date,
            a.status,
            c.full_name AS child_name,
            v.vaccine_name,
            h.hospital_name
        FROM appointments AS a
        INNER JOIN children AS c
            ON a.child_id = c.child_id
        INNER JOIN vaccines AS v
            ON a.vaccine_id = v.vaccine_id
        INNER JOIN hospitals AS h
            ON a.hospital_id = h.hospital_id
        WHERE c.parent_id = ?
        ORDER BY a.created_at DESC";

$stmt = mysqli_prepare($con, $sql);

mysqli_stmt_bind_param($stmt, "i", $parentId);

mysqli_stmt_execute($stmt);

$requestsResult = mysqli_stmt_get_result($stmt);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Requests | LittleShield</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DynaPuff:wght@400;500;600&family=Fredoka:wght@500;600;700&family=Nunito:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="../../assets/css/style.css" rel="stylesheet">
</head>

<body data-root="../../" data-role="parent" data-page="my-requests" data-title="My Requests">
    <div data-include="sidebar-parent"></div>
    <div class="dash-main">
        <div data-include="dash-topbar"></div>
        <main class="dash-content">
            <div class="panel">
                <div class="toolbar"><input class="form-control" type="search" placeholder="Search requests..." data-filter="#reqTbl" aria-label="Search"><select class="form-select" data-filter-status="#reqTbl" aria-label="Status">
                        <option value="">All statuses</option>
                        <option>pending</option>
                        <option>approved</option>
                        <option>rejected</option>
                    </select></div>
                <div class="table-wrap">
                    <table class="ls-table" id="reqTbl">
                        <thead>
                            <tr>
                                <th>Child</th>
                                <th>Vaccine</th>
                                <th>Hospital</th>
                                <th>Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (mysqli_num_rows($requestsResult) > 0): ?>

                                <?php while ($request = mysqli_fetch_assoc($requestsResult)): ?>

                                    <tr>

                                        <td>
                                            <?php echo htmlspecialchars($request['child_name']); ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($request['vaccine_name']); ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($request['hospital_name']); ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($request['appointment_date']); ?>
                                        </td>

                                        <td>
                                            <?php
                                            $status = $request['status'];

                                            if ($status === 'Pending') {
                                                echo '<span class="st st-pending">Pending</span>';
                                            } elseif ($status === 'Approved') {
                                                echo '<span class="st st-approved">Approved</span>';
                                            } elseif ($status === 'Rejected') {
                                                echo '<span class="st st-rejected">Rejected</span>';
                                            } elseif ($status === 'Completed') {
                                                echo '<span class="st st-approved">Completed</span>';
                                            }
                                            ?>
                                        </td>

                                    </tr>

                                <?php endwhile; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="5" class="text-center">
                                        You haven't submitted any appointment requests yet.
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