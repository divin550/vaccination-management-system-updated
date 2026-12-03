<?php
session_start();
require_once __DIR__ . "/../../config/db.php";
if (!isset($_SESSION["parent_id"]) || $_SESSION["role"] !== "parent") {
    header("Location: ../../index.php");
    exit();
}

$parent_id = $_SESSION["parent_id"];

$sql = "SELECT * FROM children WHERE parent_id = ?";
$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "i", $parent_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Children | LittleShield</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DynaPuff:wght@400;500;600&family=Fredoka:wght@500;600;700&family=Nunito:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="../../assets/css/style.css" rel="stylesheet">
</head>

<body data-root="../../" data-role="parent" data-page="children" data-title="My Children">
    <div data-include="sidebar-parent"></div>

    <div class="dash-main">
        <div data-include="dash-topbar"></div>

        <main class="dash-content">
            <div class="row g-3">
                <div class="col-xl-7">
                    <div class="panel">
                        <h2>Registered children</h2>
                        <div class="toolbar">
                            <input class="form-control" type="search" placeholder="Search children..."
                                data-filter="#kidTbl" aria-label="Search">
                        </div>

                        <div class="table-wrap">
                            <table class="ls-table" id="kidTbl">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Date of birth</th>
                                        <th>Gender</th>
                                        <th>Blood group</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (mysqli_num_rows($result) > 0):  ?>
                                        <?php while ($child = mysqli_fetch_assoc($result)): ?>

                                            <tr>
                                                <td><?php echo htmlspecialchars($child["full_name"]); ?></td>
                                                <td><?php echo htmlspecialchars($child["date_of_birth"]); ?></td>
                                                <td><?php echo htmlspecialchars($child["gender"]); ?></td>
                                                <td><?php echo htmlspecialchars($child["blood_group"]); ?></td>
                                                <td><button class="btn-sm-ls b-edit">Edit</button></td>
                                            </tr>
                                        <?php endwhile; ?>

                                    <?php else: ?>

                                        <tr>
                                            <td colspan="5" class="text-center">
                                                No children registered yet.
                                            </td>
                                        </tr>

                                    <?php endif; ?>
                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-xl-5">
                    <div class="panel">
                        <h2>Add a child</h2>
                        <form class="needs-validation" method="post" action="child_register.php" novalidate>
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label" for="cname">Child name</label>
                                    <input class="form-control" id="cname" name="child-name" type="text"
                                        placeholder="Full name" required>
                                    <div class="invalid-feedback">Please fill in this field.</div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="dob">Date of birth</label>
                                    <input class="form-control" id="dob" name="dob" type="date" required>
                                    <div class="invalid-feedback">Please fill in this field.</div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="gender">Gender</label>
                                    <select class="form-select" id="gender" name="gender" required>
                                        <option value="">Choose...</option>
                                        <option value="Male">Boy</option>
                                        <option value="Female">Girl</option>
                                    </select>
                                    <div class="invalid-feedback">Please choose an option.</div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="bg">Blood group</label>
                                    <select class="form-select" id="bg" name="bg" required>
                                        <option value="">Choose...</option>
                                        <option>A+</option>
                                        <option>A-</option>
                                        <option>B+</option>
                                        <option>B-</option>
                                        <option>O+</option>
                                        <option>O-</option>
                                        <option>AB+</option>
                                        <option>AB-</option>
                                    </select>
                                    <div class="invalid-feedback">Please choose an option.</div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="wt">Weight (kg)</label>
                                    <input class="form-control" id="wt" name="wt" type="number" placeholder="e.g. 9.5">
                                    <div class="invalid-feedback">Please fill in this field.</div>
                                </div>

                                <div class="col-12">
                                    <label class="form-label" for="notes">Health notes (optional)</label>
                                    <textarea class="form-control" id="notes" name="notes" rows="3"></textarea>
                                </div>
                            </div>

                            <button class="btn btn-ls btn-forest mt-4" type="submit">Save child</button>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../../assets/js/main.js"></script>
</body>

</html>