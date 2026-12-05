
<?php

require_once __DIR__ . "/../../config/db.php";
require_once __DIR__ . "/hospital_auth.php";

$hospitalId = (int) $_SESSION['hospital_id'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $vaccineId = filter_var($_POST['vaccine_id'] ?? '', FILTER_VALIDATE_INT);
    $quantity = filter_var($_POST['quantity'] ?? '', FILTER_VALIDATE_INT);

    if (
        $vaccineId === false ||
        $vaccineId <= 0 ||
        $quantity === false ||
        $quantity < 0
    ) {
        $error = "Please select a valid vaccine and enter a valid quantity.";

    } else {
        $checkSql = "SELECT vaccine_id
                     FROM vaccines
                     WHERE vaccine_id = ?
                     AND availability = 'Available'";

        $checkStmt = mysqli_prepare($con, $checkSql);

        if (!$checkStmt) {
            die("Database error: " . mysqli_error($con));
        }

        mysqli_stmt_bind_param($checkStmt, "i", $vaccineId);
        mysqli_stmt_execute($checkStmt);

        $checkResult = mysqli_stmt_get_result($checkStmt);

        if (mysqli_num_rows($checkResult) === 0) {

            $error = "The selected vaccine is not available.";

        } else {
            $insertSql = "INSERT INTO hospital_vaccines
                            (hospital_id, vaccine_id, available_quantity)
                          VALUES (?, ?, ?)
                          ON DUPLICATE KEY UPDATE
                            available_quantity = ?";

            $insertStmt = mysqli_prepare($con, $insertSql);

            if (!$insertStmt) {
                die("Database error: " . mysqli_error($con));
            }

            mysqli_stmt_bind_param(
                $insertStmt,
                "iiii",
                $hospitalId,
                $vaccineId,
                $quantity,
                $quantity
            );

            if (mysqli_stmt_execute($insertStmt)) {

                mysqli_stmt_close($insertStmt);
                mysqli_stmt_close($checkStmt);

                header("Location: vaccines.php?success=1");
                exit;

            } else {

                $error = "Error saving vaccine: " . mysqli_stmt_error($insertStmt);

                mysqli_stmt_close($insertStmt);
            }
        }

        mysqli_stmt_close($checkStmt);
    }
}
$dropdownSql = "SELECT vaccine_id, vaccine_name, recommended_age
                FROM vaccines
                WHERE availability = 'Available'
                ORDER BY vaccine_name";

$dropdownResult = mysqli_query($con, $dropdownSql);

if (!$dropdownResult) {
    die("Error fetching vaccines: " . mysqli_error($con));
}
$inventorySql = "SELECT
                    hv.id,
                    hv.vaccine_id,
                    v.vaccine_name,
                    v.recommended_age,
                    hv.available_quantity
                 FROM hospital_vaccines AS hv
                 INNER JOIN vaccines AS v
                    ON hv.vaccine_id = v.vaccine_id
                 WHERE hv.hospital_id = ?
                 ORDER BY v.vaccine_name";

$inventoryStmt = mysqli_prepare($con, $inventorySql);

if (!$inventoryStmt) {
    die("Database error: " . mysqli_error($con));
}

mysqli_stmt_bind_param($inventoryStmt, "i", $hospitalId);
mysqli_stmt_execute($inventoryStmt);

$inventoryResult = mysqli_stmt_get_result($inventoryStmt);
$inventory = [];

while ($row = mysqli_fetch_assoc($inventoryResult)) {
    $inventory[] = $row;
}

mysqli_stmt_close($inventoryStmt);
$totalVaccines = count($inventory);

$availableVaccines = 0;
$outOfStockVaccines = 0;

foreach ($inventory as $item) {

    if ((int) $item['available_quantity'] > 0) {
        $availableVaccines++;
    } else {
        $outOfStockVaccines++;
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Vaccine Inventory | LittleShield</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DynaPuff:wght@400;500;600&family=Fredoka:wght@500;600;700&family=Nunito:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link href="../../assets/css/style.css" rel="stylesheet">
</head>


<body data-root="../../" data-role="hospital" data-page="vaccines" data-title="Vaccine Inventory">

    <div data-include="sidebar-hospital"></div>

    <div class="dash-main">

        <div data-include="dash-topbar"></div>

        <main class="dash-content">

            <?php if (isset($_GET['success'])) { ?>

                <div class="alert alert-success">
                    Vaccine inventory saved successfully!
                </div>

            <?php } ?>


            <?php if (isset($error)) { ?>

                <div class="alert alert-danger">
                    <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
                </div>

            <?php } ?>


            <div class="row g-3 mb-3">

                <div class="col-12 col-md-4">
                    <div class="stat-card">
                        <span class="ic ic-sky">
                            <i class="bi bi-capsule"></i>
                        </span>

                        <div>
                            <div class="num" id="totalVaccines">
                                <?php echo $totalVaccines; ?>
                            </div>

                            <small>Total vaccines</small>
                        </div>
                    </div>
                </div>


                <div class="col-12 col-md-4">
                    <div class="stat-card">
                        <span class="ic ic-sage">
                            <i class="bi bi-check-circle"></i>
                        </span>

                        <div>
                            <div class="num" id="availableVaccines">
                                <?php echo $availableVaccines; ?>
                            </div>

                            <small>Available</small>
                        </div>
                    </div>
                </div>


                <div class="col-12 col-md-4">
                    <div class="stat-card">
                        <span class="ic ic-peach">
                            <i class="bi bi-x-circle"></i>
                        </span>

                        <div>
                            <div class="num" id="outOfStockVaccines">
                                <?php echo $outOfStockVaccines; ?>
                            </div>

                            <small>Out of stock</small>
                        </div>
                    </div>
                </div>

            </div>


            <div class="row g-3">
                <div class="col-xl-8">

                    <div class="panel">

                        <h2>Vaccine inventory</h2>


                        <div class="inventory-controls d-flex flex-column flex-sm-row gap-2 mb-3">

                            <input
                                class="form-control flex-sm-grow-1"
                                type="search"
                                placeholder="Search vaccines..."
                                data-filter="#vaccineTbl"
                                aria-label="Search vaccines"
                            >

                            <select
                                class="form-select flex-sm-grow-0"
                                data-filter-status="#vaccineTbl"
                                aria-label="Filter by stock status"
                            >
                                <option value="">All statuses</option>
                                <option>available</option>
                                <option>out of stock</option>
                            </select>

                        </div>


                        <div class="table-wrap">

                            <table class="ls-table" id="vaccineTbl">

                                <thead>
                                    <tr>
                                        <th>Vaccine</th>
                                        <th>Recommended age</th>
                                        <th>Quantity</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>


                                <tbody id="vaccineRows">

                                    <?php if (count($inventory) > 0) { ?>

                                        <?php foreach ($inventory as $item) { ?>

                                            <?php
                                            $quantity = (int) $item['available_quantity'];
                                            if ($quantity > 0) {
                                                $status = "Available";
                                                $statusClass = "st-available";
                                            } else {
                                                $status = "Out of stock";
                                                $statusClass = "st-unavailable";
                                            }
                                            ?>

                                            <tr
                                                data-vaccine="<?php echo htmlspecialchars($item['vaccine_name'], ENT_QUOTES, 'UTF-8'); ?>"
                                                data-vaccine-id="<?php echo (int) $item['vaccine_id']; ?>"
                                            >

                                                <td>
                                                    <?php echo htmlspecialchars($item['vaccine_name'], ENT_QUOTES, 'UTF-8'); ?>
                                                </td>

                                                <td>
                                                    <?php echo htmlspecialchars($item['recommended_age'], ENT_QUOTES, 'UTF-8'); ?>
                                                </td>

                                                <td class="vaccine-quantity">
                                                    <?php echo $quantity; ?>
                                                </td>

                                                <td>
                                                    <span class="st <?php echo $statusClass; ?> vaccine-status">
                                                        <?php echo $status; ?>
                                                    </span>
                                                </td>

                                                <td>
                                                    <button
                                                        type="button"
                                                        class="btn-sm-ls b-edit"
                                                        data-action="edit"
                                                    >
                                                        Edit
                                                    </button>
                                                </td>

                                            </tr>

                                        <?php } ?>

                                    <?php } else { ?>

                                        <tr>
                                            <td colspan="5" class="text-center">
                                                No vaccines have been added to your inventory yet.
                                            </td>
                                        </tr>

                                    <?php } ?>

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>

                <div class="col-xl-4">

                    <div class="panel">

                        <h2 id="formTitle">Add vaccine</h2>
                        <form id="vaccineForm" method="POST" novalidate>

                            <div class="row g-3">
                                <div class="col-12">

                                    <label class="form-label" for="vaccineName">
                                        Vaccine name
                                    </label>

                                    <select
                                        class="form-select"
                                        id="vaccineName"
                                        name="vaccine_id"
                                        required
                                    >

                                        <option value="">
                                            Select a vaccine
                                        </option>

                                        <?php while ($vaccine = mysqli_fetch_assoc($dropdownResult)) { ?>

                                            <option
                                                value="<?php echo (int) $vaccine['vaccine_id']; ?>"
                                                data-age="<?php echo htmlspecialchars($vaccine['recommended_age'], ENT_QUOTES, 'UTF-8'); ?>"
                                            >
                                                <?php echo htmlspecialchars($vaccine['vaccine_name'], ENT_QUOTES, 'UTF-8'); ?>
                                            </option>

                                        <?php } ?>

                                    </select>

                                </div>
                                <div class="col-12">

                                    <label class="form-label" for="recommendedAge">
                                        Recommended age
                                    </label>

                                    <input
                                        class="form-control"
                                        id="recommendedAge"
                                        type="text"
                                        placeholder="Select a vaccine first"
                                        readonly
                                    >

                                </div>
                                <div class="col-12">

                                    <label class="form-label" for="vaccineQuantity">
                                        Quantity
                                    </label>

                                    <input
                                        class="form-control"
                                        id="vaccineQuantity"
                                        name="quantity"
                                        type="number"
                                        placeholder="0"
                                        min="0"
                                        step="1"
                                        required
                                    >

                                </div>

                            </div>
                            <button
                                class="btn btn-ls btn-forest w-100 mt-4"
                                id="saveVaccine"
                                type="submit"
                            >
                                Add to inventory
                            </button>
                            <button
                                class="btn btn-ls btn-outline-forest w-100 mt-2 d-none"
                                id="cancelEdit"
                                type="button"
                            >
                                Cancel edit
                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </main>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="../../assets/js/main.js"></script>


    <script>
        const vaccineForm = document.getElementById("vaccineForm");

        const vaccineRows = document.getElementById("vaccineRows");

        const vaccineName = document.getElementById("vaccineName");

        const recommendedAge = document.getElementById("recommendedAge");

        const vaccineQuantity = document.getElementById("vaccineQuantity");

        const saveVaccine = document.getElementById("saveVaccine");

        const cancelEdit = document.getElementById("cancelEdit");

        const formTitle = document.getElementById("formTitle");
        let editingRow = null;
        vaccineName.addEventListener("change", () => {

            recommendedAge.value =
                vaccineName.selectedOptions[0].dataset.age || "";

        });
        function resetForm() {

            vaccineForm.reset();

            editingRow = null;

            formTitle.textContent = "Add vaccine";

            saveVaccine.textContent = "Add to inventory";

            cancelEdit.classList.add("d-none");

        }
        vaccineForm.addEventListener("submit", event => {

            if (!vaccineForm.checkValidity()) {

                event.preventDefault();

                vaccineForm.classList.add("was-validated");

            }

        });
        vaccineRows.addEventListener("click", event => {

            const button = event.target.closest("[data-action]");

            if (!button) {
                return;
            }

            if (button.dataset.action === "edit") {

                const row = button.closest("tr");

                editingRow = row;

                const vaccineId = row.dataset.vaccineId;
                vaccineName.value = vaccineId;
                recommendedAge.value =
                    vaccineName.selectedOptions[0].dataset.age || "";
                vaccineQuantity.value =
                    row.querySelector(".vaccine-quantity").textContent.trim();
                formTitle.textContent = "Update vaccine";

                saveVaccine.textContent = "Update inventory";

                cancelEdit.classList.remove("d-none");

                vaccineName.focus();

            }

        });
        cancelEdit.addEventListener("click", () => {

            resetForm();

            vaccineForm.classList.remove("was-validated");

        });

    </script>

</body>

</html>
