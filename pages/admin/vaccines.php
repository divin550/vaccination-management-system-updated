
<?php
require_once __DIR__ . '/admin-auth.php';
require_once __DIR__ . "/../../config/db.php";

// Change vaccine availability when Toggle is clicked
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["toggle"])) {

    $vaccine_id = $_POST["vaccine_id"];

    $sql = "UPDATE vaccines
            SET availability =
                CASE
                    WHEN availability = 'Available' THEN 'Unavailable'
                    ELSE 'Available'
                END
            WHERE vaccine_id = ?";

    $stmt = mysqli_prepare($con, $sql);

    mysqli_stmt_bind_param($stmt, "i", $vaccine_id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: vaccines.php");
        exit();
    } else {
        echo "Error: " . mysqli_stmt_error($stmt);
    }

    mysqli_stmt_close($stmt);
}


// Fetch all vaccines from the database
$sql = "SELECT * FROM vaccines";
$result = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Vaccines | LittleShield</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DynaPuff:wght@400;500;600&family=Fredoka:wght@500;600;700&family=Nunito:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link href="../../assets/css/style.css" rel="stylesheet">
</head>

<body data-root="../../" data-role="admin" data-page="vaccines" data-title="Vaccines">

    <div data-include="sidebar-admin"></div>

    <div class="dash-main">

        <div data-include="dash-topbar"></div>

        <main class="dash-content">

            <div class="row g-3">

                <div class="col-xl-8">

                    <div class="panel">

                        <h2>Vaccine list</h2>

                        <div class="table-wrap">

                            <table class="ls-table" id="vcTbl">

                                <thead>
                                    <tr>
                                        <th>Vaccine</th>
                                        <th>Recommended age</th>
                                        <th>Availability</th>
                                        <th>Change</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <?php if (mysqli_num_rows($result) > 0): ?>

                                        <?php while ($vaccine = mysqli_fetch_assoc($result)): ?>

                                            <tr>

                                                <td>
                                                    <?php echo htmlspecialchars($vaccine["vaccine_name"]); ?>
                                                </td>

                                                <td>
                                                    <?php echo htmlspecialchars($vaccine["recommended_age"]); ?>
                                                </td>

                                                <td>

                                                    <?php if ($vaccine["availability"] === "Available"): ?>

                                                        <span class="st st-available">
                                                            Available
                                                        </span>

                                                    <?php else: ?>

                                                        <span class="st st-unavailable">
                                                            Unavailable
                                                        </span>

                                                    <?php endif; ?>

                                                </td>

                                                <td>

                                                    <form method="post" action="">

                                                        <input type="hidden"
                                                            name="vaccine_id"
                                                            value="<?php echo $vaccine["vaccine_id"]; ?>">

                                                        <button class="btn-sm-ls b-edit"
                                                            type="submit"
                                                            name="toggle">

                                                            Toggle

                                                        </button>

                                                    </form>

                                                </td>

                                            </tr>

                                        <?php endwhile; ?>

                                    <?php else: ?>

                                        <tr>
                                            <td colspan="4" class="text-center">
                                                No vaccines registered yet.
                                            </td>
                                        </tr>

                                    <?php endif; ?>

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>


                <div class="col-xl-4">

                    <div class="panel">

                        <h2>Add a vaccine</h2>

                        <form class="needs-validation"
                            method="post"
                            action="vaccine_add.php"
                            novalidate>

                            <div class="row g-3">

                                <div class="col-12">

                                    <label class="form-label" for="vname">
                                        Vaccine name
                                    </label>

                                    <input class="form-control"
                                        id="vname"
                                        name="vname"
                                        type="text"
                                        required>

                                    <div class="invalid-feedback">
                                        Please fill in this field.
                                    </div>

                                </div>


                                <div class="col-12">

                                    <label class="form-label" for="vage">
                                        Recommended age
                                    </label>

                                    <input class="form-control"
                                        id="vage"
                                        name="vage"
                                        type="text"
                                        placeholder="e.g. 6 weeks"
                                        required>

                                    <div class="invalid-feedback">
                                        Please fill in this field.
                                    </div>

                                </div>


                                <div class="col-12">

                                    <label class="form-label" for="vdesc">
                                        Description
                                    </label>

                                    <textarea class="form-control"
                                        id="vdesc"
                                        name="vdesc"
                                        rows="3"
                                        required></textarea>

                                </div>


                                <div class="col-12">

                                    <label class="form-label" for="vav">
                                        Availability
                                    </label>

                                    <select class="form-select"
                                        id="vav"
                                        name="vav"
                                        required>

                                        <option value="">Choose...</option>
                                        <option>Available</option>
                                        <option>Unavailable</option>

                                    </select>

                                    <div class="invalid-feedback">
                                        Please choose an option.
                                    </div>

                                </div>

                            </div>

                            <button class="btn btn-ls btn-forest mt-4"
                                type="submit">

                                Add vaccine

                            </button>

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
