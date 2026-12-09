<?php
require_once __DIR__ . "/../../config/db.php";
require_once __DIR__ . '/parent_auth.php';

// Get the logged-in parent's ID from the session
$parentId = (int) $_SESSION['parent_id'];

// Handle AJAX request for hospital vaccines
if (isset($_GET['get_vaccines'])) {

    $hospitalId = filter_var(
        $_GET['hospital_id'] ?? '',
        FILTER_VALIDATE_INT
    );

    header('Content-Type: application/json');

    // Check whether a valid hospital ID was received
    if ($hospitalId === false || $hospitalId <= 0) {
        echo json_encode([]);
        exit;
    }

    // Fetch vaccines available at the selected hospital
    $vaccineSql = "SELECT v.vaccine_id, v.vaccine_name
                   FROM hospital_vaccines AS hv
                   INNER JOIN vaccines AS v
                   ON hv.vaccine_id = v.vaccine_id
                   WHERE hv.hospital_id = ?
                   AND hv.available_quantity > 0
                   AND v.availability = 'Available'
                   ORDER BY v.vaccine_name";

    $vaccineStmt = mysqli_prepare($con, $vaccineSql);

    mysqli_stmt_bind_param($vaccineStmt, "i", $hospitalId);

    mysqli_stmt_execute($vaccineStmt);

    $vaccineResult = mysqli_stmt_get_result($vaccineStmt);

    $vaccines = [];

    while ($vaccine = mysqli_fetch_assoc($vaccineResult)) {
        $vaccines[] = $vaccine;
    }

    // Send the vaccine information back to JavaScript
    echo json_encode($vaccines);

    exit;
}


// Fetch only children belonging to this parent
$childSql = "SELECT child_id, full_name
             FROM children
             WHERE parent_id = ?";

$childStmt = mysqli_prepare($con, $childSql);

mysqli_stmt_bind_param($childStmt, "i", $parentId);

mysqli_stmt_execute($childStmt);

$childrenResult = mysqli_stmt_get_result($childStmt);


// Fetch hospitals
$sql = "SELECT * FROM hospitals";
$stmt = mysqli_query($con, $sql);
// Fetch hospitals for the table on the right
$tableSql = "SELECT * FROM hospitals";
$tableStmt = mysqli_query($con, $tableSql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Book Hospital | LittleShield</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DynaPuff:wght@400;500;600&family=Fredoka:wght@500;600;700&family=Nunito:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="../../assets/css/style.css" rel="stylesheet">
</head>

<body data-root="../../" data-role="parent" data-page="book-hospital" data-title="Book Hospital">
    <div data-include="sidebar-parent"></div>
    <div class="dash-main">
        <div data-include="dash-topbar"></div>
        <main class="dash-content">
            <div class="row g-3">
                <div class="col-xl-7">
                    <div class="panel ">
                        <h2>Request an appointment</h2>
                        <form class="needs-validation" method="post" action="book-appointment.php" novalidate>
                            <div class="row g-3">
                                <div class="col-md-6"><label class="form-label" for="child">Child</label><select class="form-select" id="child" name="child_id" required>
                                        <option value="">Choose...</option>
                                        <?php while ($child = mysqli_fetch_assoc($childrenResult)): ?>
                                            <option value="<?php echo $child['child_id']; ?>"><?php echo htmlspecialchars($child['full_name']); ?></option>
                                        <?php endwhile; ?>
                                    </select>
                                    <div class="invalid-feedback">Please choose an option.</div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="vaccine">Vaccine</label>

                                    <select class="form-select" id="vaccine" name="vaccine_id" required disabled>

                                        <option value="">Choose a hospital first...</option>

                                    </select>

                                    <div class="invalid-feedback">
                                        Please choose a vaccine.
                                    </div>
                                </div>

                                <div class="col-12"><label class="form-label" for="hospital">Hospital</label>
                                    <select class="form-select" id="hospital" name="hospital_id" required>
                                        <option value="">Choose...</option>
                                        <?php while ($hospital = mysqli_fetch_assoc($stmt)) : ?>
                                            <option value="<?php echo $hospital['hospital_id']; ?>"><?php echo htmlspecialchars($hospital['hospital_name']); ?></option>
                                        <?php endwhile; ?>
                                    </select>
                                    <div class="invalid-feedback">Please choose an option.</div>
                                </div>
                                <div class="col-md-6"><label class="form-label" for="date">Preferred date</label><input class="form-control" id="date" name="appointment_date" type="date" placeholder="" required>
                                    <div class="invalid-feedback">Please fill in this field.</div>
                                </div>
                                <div class="col-md-6"><label class="form-label" for="time">Preferred time</label><input class="form-control" id="time" name="appointment_time" type="time" placeholder="" required>
                                    <div class="invalid-feedback">Please fill in this field.</div>
                                </div>
                                <div class="col-12"><label class="form-label" for="note">Note for the hospital (optional)</label><textarea class="form-control" id="note" name="note" rows="3"></textarea></div>
                            </div><button class="btn btn-ls btn-forest mt-4" type="submit">Send request</button>
                        </form>
                    </div>
                </div>
                <div class="col-xl-5">
                    <div class="panel ">
                        <h2>Find a hospital</h2>
                        <div class="toolbar"><input class="form-control" type="search" placeholder="Search by name or area..." data-filter="#hosTbl" aria-label="Search"></div>
                        <div class="table-wrap">
                            <table class="ls-table" id="hosTbl">
                                <thead>
                                    <tr>
                                        <th>Hospital</th>
                                        <th>Area</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($hospital = mysqli_fetch_assoc($tableStmt)) : ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($hospital['hospital_name']); ?></td>
                                            <td><?php echo htmlspecialchars($hospital['location']); ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    <script>
        const hospitalSelect = document.getElementById("hospital");
        const vaccineSelect = document.getElementById("vaccine");

        hospitalSelect.addEventListener("change", function() {
            const hospitalId = this.value
            vaccineSelect.innerHTML = '<option value="">Loading vaccines...</option>';
            vaccineSelect.disabled = true;
            if (!hospitalId) {
                vaccineSelect.innerHTML = '<option value="">Choose a hospital first...</option>';
                vaccineSelect.disabled = true;
                return;

            }
            fetch(`book-hospital.php?get_vaccines=1&hospital_id=${hospitalId}`)
                .then(response => response.json())
                .then(vaccines => {
                    vaccineSelect.innerHTML =
                        '<option value="">Choose a vaccine...</option>';
                    if (vaccines.length === 0) {

                        vaccineSelect.innerHTML =
                            '<option value="">No vaccines available</option>';

                    } else {

                        // Add each vaccine to the dropdown
                        vaccines.forEach(vaccine => {

                            const option = document.createElement("option");

                            option.value = vaccine.vaccine_id;
                            option.textContent = vaccine.vaccine_name;

                            vaccineSelect.appendChild(option);

                        });

                        vaccineSelect.disabled = false;
                    }
                })
                .catch(error => {

                    console.error("Error fetching vaccines:", error);

                    vaccineSelect.innerHTML =
                        '<option value="">Could not load vaccines</option>';

                });

        })
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../../assets/js/main.js"></script>
</body>

</html>