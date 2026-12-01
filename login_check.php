
<?php

session_start();

require_once 'config/db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $role = $_POST['role'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    if ($role === "parent") {

        $table = "parents";
        $dashboard = "pages/parent/dashboard.php";

    } elseif ($role === "hospital") {

        $table = "hospitals";
        $dashboard = "pages/hospital/dashboard.php";

    } elseif ($role === "admin") {

        $table = "admins";
        $dashboard = "pages/admin/dashboard.php";

    } else {

        die("Invalid role selected.");
    }

    $sql = "SELECT * FROM $table WHERE email = ?";

    $stmt = mysqli_prepare($con, $sql);

    mysqli_stmt_bind_param($stmt, "s", $email);

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {

        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user['password'])) {

            $_SESSION['user_id'] = $user['parent_id'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['role'] = $role;

            header("Location: $dashboard");
            exit();

        } else {

            echo "Incorrect password.";

        }

    } else {

        echo "No account found with this email.";

    }

    mysqli_stmt_close($stmt);
}

?>
