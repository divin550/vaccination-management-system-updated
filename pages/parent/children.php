<?php

session_start();

require_once __DIR__ . "/../../config/db.php";

if (!isset($_SESSION["parent_id"]) || $_SESSION["role"] !== "parent") {
    header("Location: ../../index.php");
    exit();
}

$parent_id = $_SESSION["parent_id"];


// 1. Check if Edit button was clicked
$editChild = null;

if (isset($_GET["edit"])) {

    $child_id = (int) $_GET["edit"];

    $editSql = "SELECT * FROM children
                WHERE child_id = ?
                AND parent_id = ?";

    $editStmt = mysqli_prepare($con, $editSql);

    mysqli_stmt_bind_param($editStmt, "ii", $child_id, $parent_id);

    mysqli_stmt_execute($editStmt);

    $editResult = mysqli_stmt_get_result($editStmt);

    $editChild = mysqli_fetch_assoc($editResult);
}


// 2. Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["child-name"]);
    $dob = $_POST["dob"];
    $gender = $_POST["gender"];
    $blood_group = $_POST["bg"];
    $weight = $_POST["wt"];
    $health_notes = trim($_POST["notes"]);

    if ($weight === "") {
        $weight = null;
    }


    // Update existing child
    if (isset($_POST["update_child"])) {

        $child_id = (int) $_POST["child_id"];

        $sql = "UPDATE children
                SET full_name = ?,
                    date_of_birth = ?,
                    gender = ?,
                    blood_group = ?,
                    weight = ?,
                    health_notes = ?
                WHERE child_id = ?
                AND parent_id = ?";

        $stmt = mysqli_prepare($con, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "ssssssii",
            $name,
            $dob,
            $gender,
            $blood_group,
            $weight,
            $health_notes,
            $child_id,
            $parent_id
        );

        if (mysqli_stmt_execute($stmt)) {

            header("Location: children.php");
            exit();
        } else {

            echo "Error: " . mysqli_stmt_error($stmt);
        }

        mysqli_stmt_close($stmt);
    }


    // Add a new child
    elseif (isset($_POST["save_child"])) {

        $sql = "INSERT INTO children
                (parent_id, full_name, date_of_birth, gender, blood_group, weight, health_notes)
                VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($con, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "issssss",
            $parent_id,
            $name,
            $dob,
            $gender,
            $blood_group,
            $weight,
            $health_notes
        );

        if (mysqli_stmt_execute($stmt)) {

            header("Location: children.php");
            exit();
        } else {

            echo "Error: " . mysqli_stmt_error($stmt);
        }

        mysqli_stmt_close($stmt);
    }
}


// 3. Fetch all children belonging to this parent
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

                            <input class="form-control" type="search"
                                placeholder="Search children..."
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
                                                    <?php echo htmlspecialchars($child["gender"]); ?>
                                                </td>

                                                <td>
                                                    <?php echo htmlspecialchars($child["blood_group"] ?? ''); ?>
                                                </td>

                                                <td>

                                                    <a href="children.php?edit=<?php echo $child['child_id']; ?>"
                                                        class="btn-sm-ls b-edit">
                                                        Edit
                                                    </a>

                                                </td>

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

                        <h2>
                            <?php echo $editChild ? "Edit child" : "Add a child"; ?>
                        </h2>

                        <form class="needs-validation" method="post" action="" novalidate>

                            <?php if ($editChild): ?>

                                <input type="hidden" name="child_id"
                                    value="<?php echo $editChild['child_id']; ?>">

                            <?php endif; ?>

                            <div class="row g-3">

                                <div class="col-12">

                                    <label class="form-label" for="cname">
                                        Child name
                                    </label>

                                    <input class="form-control" id="cname"
                                        name="child-name" type="text"
                                        placeholder="Full name"
                                        value="<?php echo htmlspecialchars($editChild['full_name'] ?? ''); ?>"
                                        required>

                                    <div class="invalid-feedback">
                                        Please fill in this field.
                                    </div>

                                </div>


                                <div class="col-md-6">

                                    <label class="form-label" for="dob">
                                        Date of birth
                                    </label>

                                    <input class="form-control" id="dob"
                                        name="dob" type="date"
                                        value="<?php echo htmlspecialchars($editChild['date_of_birth'] ?? ''); ?>"
                                        required>

                                    <div class="invalid-feedback">
                                        Please fill in this field.
                                    </div>

                                </div>


                                <div class="col-md-6">

                                    <label class="form-label" for="gender">
                                        Gender
                                    </label>

                                    <select class="form-select" id="gender"
                                        name="gender" required>

                                        <option value="">Choose...</option>

                                        <option value="Male"
                                            <?php if (($editChild['gender'] ?? '') == 'Male') echo 'selected'; ?>>
                                            Boy
                                        </option>

                                        <option value="Female"
                                            <?php if (($editChild['gender'] ?? '') == 'Female') echo 'selected'; ?>>
                                            Girl
                                        </option>

                                    </select>

                                    <div class="invalid-feedback">
                                        Please choose an option.
                                    </div>

                                </div>


                                <div class="col-md-6">

                                    <label class="form-label" for="bg">
                                        Blood group
                                    </label>

                                    <select class="form-select" id="bg"
                                        name="bg" required>

                                        <option value="">Choose...</option>

                                        <option value="A+"
                                            <?php if (($editChild['blood_group'] ?? '') == 'A+') echo 'selected'; ?>>
                                            A+
                                        </option>

                                        <option value="A-"
                                            <?php if (($editChild['blood_group'] ?? '') == 'A-') echo 'selected'; ?>>
                                            A-
                                        </option>

                                        <option value="B+"
                                            <?php if (($editChild['blood_group'] ?? '') == 'B+') echo 'selected'; ?>>
                                            B+
                                        </option>

                                        <option value="B-"
                                            <?php if (($editChild['blood_group'] ?? '') == 'B-') echo 'selected'; ?>>
                                            B-
                                        </option>

                                        <option value="O+"
                                            <?php if (($editChild['blood_group'] ?? '') == 'O+') echo 'selected'; ?>>
                                            O+
                                        </option>

                                        <option value="O-"
                                            <?php if (($editChild['blood_group'] ?? '') == 'O-') echo 'selected'; ?>>
                                            O-
                                        </option>

                                        <option value="AB+"
                                            <?php if (($editChild['blood_group'] ?? '') == 'AB+') echo 'selected'; ?>>
                                            AB+
                                        </option>

                                        <option value="AB-"
                                            <?php if (($editChild['blood_group'] ?? '') == 'AB-') echo 'selected'; ?>>
                                            AB-
                                        </option>

                                    </select>

                                    <div class="invalid-feedback">
                                        Please choose an option.
                                    </div>

                                </div>


                                <div class="col-md-6">

                                    <label class="form-label" for="wt">
                                        Weight (kg)
                                    </label>

                                    <input class="form-control" id="wt"
                                        name="wt" type="number"
                                        step="0.01"
                                        placeholder="e.g. 9.5"
                                        value="<?php echo htmlspecialchars($editChild['weight'] ?? ''); ?>">

                                    <div class="invalid-feedback">
                                        Please fill in this field.
                                    </div>

                                </div>


                                <div class="col-12">

                                    <label class="form-label" for="notes">
                                        Health notes (optional)
                                    </label>

                                    <textarea class="form-control"
                                        id="notes" name="notes"
                                        rows="3"><?php echo htmlspecialchars($editChild['health_notes'] ?? ''); ?></textarea>

                                </div>

                            </div>


                            <button class="btn btn-ls btn-forest mt-4"
                                type="submit"
                                name="<?php echo $editChild ? 'update_child' : 'save_child'; ?>">

                                <?php echo $editChild ? 'Update child' : 'Save child'; ?>

                            </button>

                            <?php if ($editChild): ?>

                                <a href="children.php" class="btn  btn-ls btn-forest mt-4">
                                    Cancel
                                </a>

                            <?php endif; ?>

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