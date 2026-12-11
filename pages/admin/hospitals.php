
<?php
require_once __DIR__ . '/admin-auth.php';
require_once __DIR__ . '/../../config/db.php';

$message = "";

// ADD OR UPDATE HOSPITAL
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["save_hospital"])) {

    $hospital_id = $_POST["hospital_id"];
    $name = $_POST["hname"];
    $phone = $_POST["hphone"];
    $address = $_POST["haddr"];
    $location = $_POST["hloc"];
    $email = $_POST["hemail"];
    $password = $_POST["hpw"];

    // EDIT EXISTING HOSPITAL
    if ($hospital_id != "") {

        // If password is empty, keep the old password
        if ($password == "") {

            $sql = "UPDATE hospitals
                    SET hospital_name = ?, phone = ?, address = ?,
                        location = ?, email = ?
                    WHERE hospital_id = ?";

            $stmt = mysqli_prepare($con, $sql);

            mysqli_stmt_bind_param(
                $stmt,
                "sssssi",
                $name,
                $phone,
                $address,
                $location,
                $email,
                $hospital_id
            );

        } else {

            // Update hospital details and password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $sql = "UPDATE hospitals
                    SET hospital_name = ?, phone = ?, address = ?,
                        location = ?, email = ?, password = ?
                    WHERE hospital_id = ?";

            $stmt = mysqli_prepare($con, $sql);

            mysqli_stmt_bind_param(
                $stmt,
                "ssssssi",
                $name,
                $phone,
                $address,
                $location,
                $email,
                $hashed_password,
                $hospital_id
            );
        }

    } else {

        // ADD NEW HOSPITAL
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO hospitals
                (hospital_name, phone, address, location, email, password)
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($con, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "ssssss",
            $name,
            $phone,
            $address,
            $location,
            $email,
            $hashed_password
        );
    }

    if (mysqli_stmt_execute($stmt)) {

        mysqli_stmt_close($stmt);

        header("Location: hospitals.php");
        exit();

    } else {

        $message = "Error: " . mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);
    }
}


// DELETE HOSPITAL
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete_hospital"])) {

    $hospital_id = $_POST["hospital_id"];

    $sql = "DELETE FROM hospitals WHERE hospital_id = ?";

    $stmt = mysqli_prepare($con, $sql);

    mysqli_stmt_bind_param($stmt, "i", $hospital_id);

    if (mysqli_stmt_execute($stmt)) {

        mysqli_stmt_close($stmt);

        header("Location: hospitals.php");
        exit();

    } else {

        $message = "This hospital cannot be deleted because it may have existing bookings.";

        mysqli_stmt_close($stmt);
    }
}


// FETCH ALL HOSPITALS
$sql = "SELECT * FROM hospitals ORDER BY hospital_id DESC";
$result = mysqli_query($con, $sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Hospitals | LittleShield</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DynaPuff:wght@400;500;600&family=Fredoka:wght@500;600;700&family=Nunito:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link href="../../assets/css/style.css" rel="stylesheet">
</head>

<body data-root="../../" data-role="admin" data-page="hospitals" data-title="Hospitals">

    <div data-include="sidebar-admin"></div>

    <div class="dash-main">

        <div data-include="dash-topbar"></div>

        <main class="dash-content">

            <div class="panel">

                <?php if ($message != "") { ?>
                    <div class="alert alert-danger">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php } ?>

                <div class="toolbar">

                    <input
                        class="form-control"
                        type="search"
                        placeholder="Search hospitals..."
                        data-filter="#hsTbl"
                        aria-label="Search"
                    >

                    <button
                        class="btn btn-ls btn-forest py-1"
                        data-bs-toggle="modal"
                        data-bs-target="#hosModal"
                        data-mode="add"
                    >
                        <i class="bi bi-plus-lg"></i> Add hospital
                    </button>

                </div>

                <div class="table-wrap">

                    <table class="ls-table" id="hsTbl">

                        <thead>
                            <tr>
                                <th>Hospital</th>
                                <th>Address</th>
                                <th>Area</th>
                                <th>Phone</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php while ($hospital = mysqli_fetch_assoc($result)) { ?>

                                <tr>

                                    <td>
                                        <?php echo htmlspecialchars($hospital["hospital_name"]); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($hospital["address"]); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($hospital["location"]); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($hospital["phone"]); ?>
                                    </td>

                                    <td>
                                        <div class="d-flex flex-column align-items-center gap-2">

                                            <!-- EDIT BUTTON -->
                                            <button
                                                class="btn-sm-ls b-edit"
                                                data-bs-toggle="modal"
                                                data-bs-target="#hosModal"
                                                data-mode="edit"
                                                data-id="<?php echo $hospital["hospital_id"]; ?>"
                                                data-name="<?php echo htmlspecialchars($hospital["hospital_name"], ENT_QUOTES); ?>"
                                                data-addr="<?php echo htmlspecialchars($hospital["address"], ENT_QUOTES); ?>"
                                                data-loc="<?php echo htmlspecialchars($hospital["location"], ENT_QUOTES); ?>"
                                                data-phone="<?php echo htmlspecialchars($hospital["phone"], ENT_QUOTES); ?>"
                                                data-email="<?php echo htmlspecialchars($hospital["email"], ENT_QUOTES); ?>"
                                            >
                                                Edit
                                            </button>

                                            <!-- DELETE BUTTON -->
                                            <form method="POST" action="">

                                                <input
                                                    type="hidden"
                                                    name="hospital_id"
                                                    value="<?php echo $hospital["hospital_id"]; ?>"
                                                >

                                                <button
                                                    class="btn-sm-ls b-no"
                                                    type="submit"
                                                    name="delete_hospital"
                                                    onclick="return confirm('Are you sure you want to delete this hospital?');"
                                                >
                                                    Delete
                                                </button>

                                            </form>
                                        </div>
                                    </td>

                                </tr>

                            <?php } ?>

                        </tbody>

                    </table>

                </div>

            </div>


            <!-- ADD / EDIT HOSPITAL MODAL -->
            <div class="modal fade" id="hosModal" tabindex="-1">

                <div class="modal-dialog modal-dialog-centered modal-lg">

                    <div class="modal-content p-3">

                        <div class="modal-header border-0">

                            <h3 id="hmTitle">Add hospital</h3>

                            <button
                                class="btn-close"
                                data-bs-dismiss="modal"
                                aria-label="Close"
                            ></button>

                        </div>

                        <div class="modal-body">

                            <form
                                class="needs-validation"
                                method="POST"
                                action=""
                                novalidate
                                id="hospitalForm"
                            >

                                <input type="hidden" name="hospital_id" id="hospital_id">

                                <div class="row g-3">

                                    <div class="col-md-6">

                                        <label class="form-label" for="hname">
                                            Hospital name
                                        </label>

                                        <input
                                            class="form-control"
                                            id="hname"
                                            name="hname"
                                            type="text"
                                            required
                                        >

                                        <div class="invalid-feedback">
                                            Please fill in this field.
                                        </div>

                                    </div>


                                    <div class="col-md-6">

                                        <label class="form-label" for="hphone">
                                            Phone
                                        </label>

                                        <input
                                            class="form-control"
                                            id="hphone"
                                            name="hphone"
                                            type="tel"
                                            required
                                        >

                                        <div class="invalid-feedback">
                                            Please fill in this field.
                                        </div>

                                    </div>


                                    <div class="col-md-6">

                                        <label class="form-label" for="haddr">
                                            Address
                                        </label>

                                        <input
                                            class="form-control"
                                            id="haddr"
                                            name="haddr"
                                            type="text"
                                            required
                                        >

                                        <div class="invalid-feedback">
                                            Please fill in this field.
                                        </div>

                                    </div>


                                    <div class="col-md-6">

                                        <label class="form-label" for="hloc">
                                            Location / area
                                        </label>

                                        <input
                                            class="form-control"
                                            id="hloc"
                                            name="hloc"
                                            type="text"
                                            required
                                        >

                                        <div class="invalid-feedback">
                                            Please fill in this field.
                                        </div>

                                    </div>


                                    <div class="col-md-6">

                                        <label class="form-label" for="hemail">
                                            Login email
                                        </label>

                                        <input
                                            class="form-control"
                                            id="hemail"
                                            name="hemail"
                                            type="email"
                                            required
                                        >

                                        <div class="invalid-feedback">
                                            Please enter a valid email.
                                        </div>

                                    </div>


                                    <div class="col-md-6">

                                        <label class="form-label" for="hpw">
                                            Temporary password
                                        </label>

                                        <input
                                            class="form-control"
                                            id="hpw"
                                            name="hpw"
                                            type="password"
                                            minlength="8"
                                        >

                                        <div class="invalid-feedback">
                                            Password must contain at least 8 characters.
                                        </div>

                                    </div>

                                </div>

                                <button
                                    class="btn btn-ls btn-forest mt-4"
                                    type="submit"
                                    name="save_hospital"
                                >
                                    Save hospital
                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            </div>

        </main>

    </div>

    <div data-include="confirm-modal"></div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="../../assets/js/main.js"></script>

    <script>

        var hm = document.getElementById("hosModal");

        var hmTitle = document.getElementById("hmTitle");

        var hospitalForm = document.getElementById("hospitalForm");

        var hospitalId = document.getElementById("hospital_id");

        var hname = document.getElementById("hname");
        var haddr = document.getElementById("haddr");
        var hloc = document.getElementById("hloc");
        var hphone = document.getElementById("hphone");
        var hemail = document.getElementById("hemail");
        var hpw = document.getElementById("hpw");


        hm.addEventListener("show.bs.modal", function(e) {

            var d = (e.relatedTarget && e.relatedTarget.dataset) || {};

            // ADD HOSPITAL
            if (d.mode === "add") {

                hmTitle.textContent = "Add hospital";

                hospitalForm.reset();

                hospitalId.value = "";

                hpw.required = true;

                hpw.placeholder = "Enter temporary password";

            }

            // EDIT HOSPITAL
            else {

                hmTitle.textContent = "Update hospital";

                hospitalId.value = d.id || "";

                hname.value = d.name || "";
                haddr.value = d.addr || "";
                hloc.value = d.loc || "";
                hphone.value = d.phone || "";
                hemail.value = d.email || "";

                // Password is optional when editing
                hpw.value = "";
                hpw.required = false;

                hpw.placeholder = "Leave empty to keep current password";

            }

        });

    </script>

</body>

</html>
