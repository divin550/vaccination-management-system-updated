
<?php

session_start();

require_once 'config/db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $role = $_POST['role'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Set table, dashboard, ID column and name column
    if ($role === "parent") {
        $table = "parents";
        $dashboard = "pages/parent/dashboard.php";
        $idColumn = "parent_id";
        $nameColumn = "full_name";

    } elseif ($role === "hospital") {
        $table = "hospitals";
        $dashboard = "pages/hospital/dashboard.php";
        $idColumn = "hospital_id";
        $nameColumn = "hospital_name";

    } elseif ($role === "admin") {
        $table = "admin";
        $dashboard = "pages/admin/dashboard.php";
        $idColumn = "admin_id";
        $nameColumn = "full_name";

    } else {
        die("Invalid role selected.");
    }

    // Find user by email
    $sql = "SELECT * FROM $table WHERE email = ?";

    $stmt = mysqli_prepare($con, $sql);

    if (!$stmt) {
        die("Database error: " . mysqli_error($con));
    }

    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {

        $user = mysqli_fetch_assoc($result);

        // Verify password
        if (password_verify($password, $user['password'])) {

            // Generate a new session ID after login
            session_regenerate_id(true);

            // Common session data
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_name'] = $user[$nameColumn];
            $_SESSION['role'] = $role;

            // Store the correct ID according to the role
            if ($role === "parent") {
                $_SESSION['parent_id'] = $user[$idColumn];

            } elseif ($role === "hospital") {
                $_SESSION['hospital_id'] = $user[$idColumn];

            } elseif ($role === "admin") {
                $_SESSION['admin_id'] = $user[$idColumn];
            }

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

