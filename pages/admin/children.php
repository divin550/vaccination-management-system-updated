
<?php
require_once __DIR__ . '/admin-auth.php';
require_once __DIR__ . "/../../config/db.php";

// Fetch all children along with their parents' names
$sql = "SELECT
            children.child_id,
            children.full_name,
            children.date_of_birth,
            children.gender,
            children.blood_group,
            parents.full_name AS parent_name
        FROM children
        INNER JOIN parents
        ON children.parent_id = parents.parent_id";

$result = mysqli_query($con, $sql);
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

                <div class="toolbar">
                    <input class="form-control"
                        type="search"
                        placeholder="Search children or parents..."
                        data-filter="#chTbl"
                        aria-label="Search">
                </div>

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

                            <?php if (mysqli_num_rows($result) > 0): ?>

                                <?php while ($child = mysqli_fetch_assoc($result)): ?>

                                    <tr>

                                        <td>
                                            <?php echo htmlspecialchars($child["full_name"]); ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($child["date_of_birth"]); ?>
                                        </td>

                                        <td>
                                            <?php
                                            if ($child["gender"] === "Male") {
                                                echo "Boy";
                                            } else {
                                                echo "Girl";
                                            }
                                            ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($child["parent_name"]); ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($child["blood_group"]); ?>
                                        </td>

                                        <td>
                                            <button class="btn-sm-ls b-view" type="button">
                                                View
                                            </button>
                                        </td>

                                    </tr>

                                <?php endwhile; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="6" class="text-center">
                                        No children registered yet.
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
