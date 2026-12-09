<?php

require_once __DIR__ . '/parent_auth.php';
require_once __DIR__ . '/../../config/db.php';

$parentId = (int) $_SESSION['parent_id'];

// Fetch vaccination reports for this parent
$sql = "SELECT
            a.appointment_id,
            c.full_name AS child_name,
            v.vaccine_name,
            h.hospital_name,
            a.vaccination_status,
            vr.vaccination_date
        FROM appointments AS a

        INNER JOIN children AS c
            ON a.child_id = c.child_id

        INNER JOIN vaccines AS v
            ON a.vaccine_id = v.vaccine_id

        INNER JOIN hospitals AS h
            ON a.hospital_id = h.hospital_id

        LEFT JOIN vaccination_records AS vr
            ON a.appointment_id = vr.appointment_id

        WHERE c.parent_id = ?
        AND a.vaccination_status IN ('Vaccinated', 'Not Vaccinated')

        ORDER BY a.appointment_date DESC";

$stmt = mysqli_prepare($con, $sql);

mysqli_stmt_bind_param($stmt, "i", $parentId);

mysqli_stmt_execute($stmt);

$reportsResult = mysqli_stmt_get_result($stmt);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Vaccination Reports | LittleShield</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DynaPuff:wght@400;500;600&family=Fredoka:wght@500;600;700&family=Nunito:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="../../assets/css/style.css" rel="stylesheet">
</head>

<body data-root="../../" data-role="parent" data-page="reports" data-title="Vaccination Reports">
    <div data-include="sidebar-parent"></div>
    <div class="dash-main">
        <div data-include="dash-topbar"></div>
        <main class="dash-content">
            <div class="panel">
                <div class="toolbar"><input class="form-control" type="search" placeholder="Search reports..." data-filter="#repTbl" aria-label="Search"><button class="btn btn-ls btn-sage py-1" onclick="window.print()"><i class="bi bi-printer"></i> Print</button></div>
                <div class="table-wrap">
                    <table class="ls-table" id="repTbl">
                        <thead>
                            <tr>
                                <th>Child</th>
                                <th>Vaccine</th>
                                <th>Date given</th>
                                <th>Hospital</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (mysqli_num_rows($reportsResult) > 0): ?>

                                <?php while ($report = mysqli_fetch_assoc($reportsResult)): ?>

                                    <tr>

                                        <td>
                                            <?php echo htmlspecialchars($report['child_name']); ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($report['vaccine_name']); ?>
                                        </td>

                                        <td>
                                            <?php
                                            if ($report['vaccination_status'] === 'Vaccinated') {
                                                echo htmlspecialchars($report['vaccination_date']);
                                            } else {
                                                echo '-';
                                            }
                                            ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($report['hospital_name']); ?>
                                        </td>

                                        <td>
                                            <?php if ($report['vaccination_status'] === 'Vaccinated'): ?>

                                                <span class="st st-done">Vaccinated</span>

                                            <?php elseif ($report['vaccination_status'] === 'Not Vaccinated'): ?>

                                                <span class="st st-missed">Not Vaccinated</span>

                                            <?php endif; ?>
                                        </td>

                                    </tr>

                                <?php endwhile; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="5" class="text-center">
                                        No vaccination reports available yet.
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