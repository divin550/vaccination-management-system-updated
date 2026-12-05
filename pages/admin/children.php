<?php
require_once __DIR__ . '/admin-auth.php';
require_once __DIR__ . "/../../config/db.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>All Children | LittleShield</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DynaPuff:wght@400;500;600&family=Fredoka:wght@500;600;700&family=Nunito:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="../../assets/css/style.css" rel="stylesheet">
</head>

<body data-root="../../" data-role="admin" data-page="children" data-title="All Children">
    <div data-include="sidebar-admin"></div>
    <div class="dash-main">
        <div data-include="dash-topbar"></div>
        <main class="dash-content">
            <div class="panel">
                <div class="toolbar"><input class="form-control" type="search" placeholder="Search children or parents..." data-filter="#chTbl" aria-label="Search"></div>
                <div class="table-wrap">
                    <table class="ls-table" id="chTbl">
                        <thead>
                            <tr>
                                <th>Child</th>
                                <th>Date of birth</th>
                                <th>Gender</th>
                                <th>Parent</th>
                                <th>Blood group</th>
                                <th>Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Zayan Khan</td>
                                <td>2024-03-14</td>
                                <td>Boy</td>
                                <td>Ayesha Khan</td>
                                <td>B+</td>
                                <td><button class="btn-sm-ls b-view">View</button></td>
                            </tr>
                            <tr>
                                <td>Mariam Khan</td>
                                <td>2025-06-02</td>
                                <td>Girl</td>
                                <td>Ayesha Khan</td>
                                <td>O+</td>
                                <td><button class="btn-sm-ls b-view">View</button></td>
                            </tr>
                            <tr>
                                <td>Hamza Ali</td>
                                <td>2025-01-20</td>
                                <td>Boy</td>
                                <td>Sara Ali</td>
                                <td>A+</td>
                                <td><button class="btn-sm-ls b-view">View</button></td>
                            </tr>
                            <tr>
                                <td>Noor Fatima</td>
                                <td>2026-02-11</td>
                                <td>Girl</td>
                                <td>Imran Raza</td>
                                <td>AB+</td>
                                <td><button class="btn-sm-ls b-view">View</button></td>
                            </tr>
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