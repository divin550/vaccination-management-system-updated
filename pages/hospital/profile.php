
<?php
require_once __DIR__ . '/hospital_auth.php';
require_once __DIR__ . '/../../config/db.php';

// Get the logged-in hospital ID
$hospital_id = $_SESSION["hospital_id"];

// UPDATE PROFILE WHEN FORM IS SUBMITTED
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = $_POST["name"];
    $address = $_POST["addr"];
    $location = $_POST["loc"];
    $phone = $_POST["phone"];
    $email = $_POST["email"];

    $sql = "UPDATE hospitals
            SET hospital_name = ?,
                address = ?,
                location = ?,
                phone = ?,
                email = ?
            WHERE hospital_id = ?";

    $stmt = mysqli_prepare($con, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "sssssi",
        $name,
        $address,
        $location,
        $phone,
        $email,
        $hospital_id
    );

    if (mysqli_stmt_execute($stmt)) {

        mysqli_stmt_close($stmt);

        header("Location: profile.php");
        exit();

    } else {

        echo "Error updating profile: " . mysqli_stmt_error($stmt);
    }

    mysqli_stmt_close($stmt);
}


// FETCH LOGGED-IN HOSPITAL DETAILS
$sql = "SELECT * FROM hospitals WHERE hospital_id = ?";

$stmt = mysqli_prepare($con, $sql);

mysqli_stmt_bind_param($stmt, "i", $hospital_id);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$hospital = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Hospital Profile | LittleShield</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DynaPuff:wght@400;500;600&family=Fredoka:wght@500;600;700&family=Nunito:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link href="../../assets/css/style.css" rel="stylesheet">
</head>

<body data-root="../../" data-role="hospital" data-page="profile" data-title="Hospital Profile">

    <div data-include="sidebar-hospital"></div>

    <div class="dash-main">

        <div data-include="dash-topbar"></div>

        <main class="dash-content">

            <div class="row g-3">

                <div class="col-lg-4">

                    <div class="panel text-center">

                        <img
                            src="../../assets/images/hospital.png"
                            alt="Hospital"
                            class="img-fluid"
                        >

                        <h2 class="mt-3 mb-0">
                            <?php echo htmlspecialchars($hospital["hospital_name"]); ?>
                        </h2>

                    </div>

                </div>


                <div class="col-lg-8">

                    <div class="panel">

                        <h2>Edit details</h2>

                        <form method="POST" action="">

                            <div class="row g-3">

                                <div class="col-12">

                                    <label class="form-label" for="name">
                                        Hospital name
                                    </label>

                                    <input
                                        class="form-control"
                                        id="name"
                                        name="name"
                                        type="text"
                                        required
                                        value="<?php echo htmlspecialchars($hospital["hospital_name"]); ?>"
                                    >

                                </div>


                                <div class="col-md-6">

                                    <label class="form-label" for="addr">
                                        Address
                                    </label>

                                    <input
                                        class="form-control"
                                        id="addr"
                                        name="addr"
                                        type="text"
                                        required
                                        value="<?php echo htmlspecialchars($hospital["address"]); ?>"
                                    >

                                </div>


                                <div class="col-md-6">

                                    <label class="form-label" for="loc">
                                        Location / area
                                    </label>

                                    <input
                                        class="form-control"
                                        id="loc"
                                        name="loc"
                                        type="text"
                                        required
                                        value="<?php echo htmlspecialchars($hospital["location"]); ?>"
                                    >

                                </div>


                                <div class="col-md-6">

                                    <label class="form-label" for="phone">
                                        Phone
                                    </label>

                                    <input
                                        class="form-control"
                                        id="phone"
                                        name="phone"
                                        type="tel"
                                        required
                                        value="<?php echo htmlspecialchars($hospital["phone"]); ?>"
                                    >

                                </div>


                                <div class="col-md-6">

                                    <label class="form-label" for="email">
                                        Email
                                    </label>

                                    <input
                                        class="form-control"
                                        id="email"
                                        name="email"
                                        type="email"
                                        required
                                        value="<?php echo htmlspecialchars($hospital["email"]); ?>"
                                    >

                                </div>

                            </div>

                            <button
                                class="btn btn-ls btn-forest mt-4"
                                type="submit"
                            >
                                Save changes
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
