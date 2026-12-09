
<?php
require_once __DIR__ . '/parent_auth.php';
require_once __DIR__ . '/../../config/db.php';

// Get the logged-in parent's ID from the session
$parent_id = $_SESSION["parent_id"];

$message = "";

// Fetch the parent's existing information
$sql = "SELECT * FROM parents WHERE parent_id = ?";
$stmt = mysqli_prepare($con, $sql);

mysqli_stmt_bind_param($stmt, "i", $parent_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$parent = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);


// Update profile when the form is submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = $_POST["name"];
    $phone = $_POST["phone"];
    $email = $_POST["email"];
    $address = $_POST["addr"];
    $password = $_POST["pw"];

    // If the password field is empty, don't change the password
    if ($password === "") {

        $sql = "UPDATE parents
                SET full_name = ?, phone = ?, email = ?, address = ?
                WHERE parent_id = ?";

        $stmt = mysqli_prepare($con, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "ssssi",
            $name,
            $phone,
            $email,
            $address,
            $parent_id
        );

    } else {

        // Hash the new password before saving it
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $sql = "UPDATE parents
                SET full_name = ?, phone = ?, email = ?, address = ?, password = ?
                WHERE parent_id = ?";

        $stmt = mysqli_prepare($con, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "sssssi",
            $name,
            $phone,
            $email,
            $address,
            $hashed_password,
            $parent_id
        );
    }

    if (mysqli_stmt_execute($stmt)) {

        // Refresh the page after updating
        header("Location: profile.php");
        exit();

    } else {
        $message = "Something went wrong: " . mysqli_stmt_error($stmt);
    }

    mysqli_stmt_close($stmt);
}


// Fetch the updated parent information again
$sql = "SELECT * FROM parents WHERE parent_id = ?";
$stmt = mysqli_prepare($con, $sql);

mysqli_stmt_bind_param($stmt, "i", $parent_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$parent = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Profile | LittleShield</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DynaPuff:wght@400;500;600&family=Fredoka:wght@500;600;700&family=Nunito:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link href="../../assets/css/style.css" rel="stylesheet">
</head>

<body data-root="../../" data-role="parent" data-page="profile" data-title="My Profile">

    <div data-include="sidebar-parent"></div>

    <div class="dash-main">

        <div data-include="dash-topbar"></div>

        <main class="dash-content">

            <div class="row g-3">

                <div class="col-lg-4">

                    <div class="panel text-center">

                        <img src="../../assets/images/girl-teddy.png"
                            alt=""
                            style="height:130px">

                        <h2 class="mt-3 mb-0">
                            <?php echo htmlspecialchars($parent["full_name"]); ?>
                        </h2>

                        <p>Parent account</p>

                    </div>

                </div>


                <div class="col-lg-8">

                    <div class="panel">

                        <h2>Edit details</h2>

                        <?php if ($message !== ""): ?>
                            <p class="text-danger">
                                <?php echo htmlspecialchars($message); ?>
                            </p>
                        <?php endif; ?>


                        <form class="needs-validation"
                            method="post"
                            action=""
                            novalidate>

                            <div class="row g-3">

                                <div class="col-md-6">

                                    <label class="form-label" for="name">
                                        Full name
                                    </label>

                                    <input class="form-control"
                                        id="name"
                                        name="name"
                                        type="text"
                                        required
                                        value="<?php echo htmlspecialchars($parent["full_name"]); ?>">

                                    <div class="invalid-feedback">
                                        Please fill in this field.
                                    </div>

                                </div>


                                <div class="col-md-6">

                                    <label class="form-label" for="phone">
                                        Phone
                                    </label>

                                    <input class="form-control"
                                        id="phone"
                                        name="phone"
                                        type="tel"
                                        required
                                        value="<?php echo htmlspecialchars($parent["phone"]); ?>">

                                    <div class="invalid-feedback">
                                        Please fill in this field.
                                    </div>

                                </div>


                                <div class="col-12">

                                    <label class="form-label" for="email">
                                        Email
                                    </label>

                                    <input class="form-control"
                                        id="email"
                                        name="email"
                                        type="email"
                                        required
                                        value="<?php echo htmlspecialchars($parent["email"]); ?>">

                                    <div class="invalid-feedback">
                                        Please enter a valid email.
                                    </div>

                                </div>


                                <div class="col-12">

                                    <label class="form-label" for="addr">
                                        Address
                                    </label>

                                    <input class="form-control"
                                        id="addr"
                                        name="addr"
                                        type="text"
                                        required
                                        value="<?php echo htmlspecialchars($parent["address"]); ?>">

                                    <div class="invalid-feedback">
                                        Please fill in this field.
                                    </div>

                                </div>


                                <div class="col-12">

                                    <label class="form-label" for="pw">
                                        New password (optional)
                                    </label>

                                    <input class="form-control"
                                        id="pw"
                                        name="pw"
                                        type="password"
                                        placeholder="Leave empty to keep current">

                                </div>

                            </div>


                            <button class="btn btn-ls btn-forest mt-4"
                                type="submit">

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
