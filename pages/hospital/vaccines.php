<?php
require_once __DIR__ . "/../../config/db.php";
require_once __DIR__ . '/hospital_auth.php';

$sql = "SELECT vaccine_id, vaccine_name, recommended_age
        FROM vaccines
        WHERE availability = 'Available'";

$result = mysqli_query($con, $sql);

if (!$result) {
    die("Error fetching vaccines: " . mysqli_error($con));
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
            <div class="row g-3 mb-3">
                <div class="col-12 col-md-4">
                    <div class="stat-card">
                        <span class="ic ic-sky"><i class="bi bi-capsule"></i></span>
                        <div>
                            <div class="num" id="totalVaccines">8</div>
                            <small>Total vaccines</small>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="stat-card">
                        <span class="ic ic-sage"><i class="bi bi-check-circle"></i></span>
                        <div>
                            <div class="num" id="availableVaccines">7</div>
                            <small>Available</small>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="stat-card">
                        <span class="ic ic-peach"><i class="bi bi-x-circle"></i></span>
                        <div>
                            <div class="num" id="outOfStockVaccines">1</div>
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
                            <input class="form-control flex-sm-grow-1" type="search" placeholder="Search vaccines..."
                                data-filter="#vaccineTbl" aria-label="Search vaccines">
                            <select class="form-select flex-sm-grow-0" data-filter-status="#vaccineTbl"
                                aria-label="Filter by stock status">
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
                                    <tr data-vaccine="BCG">
                                        <td>BCG</td>
                                        <td>At birth</td>
                                        <td class="vaccine-quantity">50</td>
                                        <td><span class="st st-available vaccine-status">Available</span></td>
                                        <td>
                                            <button type="button" class="btn-sm-ls b-edit" data-action="edit">Edit</button>
                                            <button type="button" class="btn-sm-ls b-no ms-1" data-action="remove">Remove</button>
                                        </td>
                                    </tr>
                                    <tr data-vaccine="Hepatitis B">
                                        <td>Hepatitis B</td>
                                        <td>At birth</td>
                                        <td class="vaccine-quantity">35</td>
                                        <td><span class="st st-available vaccine-status">Available</span></td>
                                        <td>
                                            <button type="button" class="btn-sm-ls b-edit" data-action="edit">Edit</button>
                                            <button type="button" class="btn-sm-ls b-no ms-1" data-action="remove">Remove</button>
                                        </td>
                                    </tr>
                                    <tr data-vaccine="Polio (OPV)">
                                        <td>Polio (OPV)</td>
                                        <td>6 weeks</td>
                                        <td class="vaccine-quantity">60</td>
                                        <td><span class="st st-available vaccine-status">Available</span></td>
                                        <td>
                                            <button type="button" class="btn-sm-ls b-edit" data-action="edit">Edit</button>
                                            <button type="button" class="btn-sm-ls b-no ms-1" data-action="remove">Remove</button>
                                        </td>
                                    </tr>
                                    <tr data-vaccine="Pentavalent">
                                        <td>Pentavalent</td>
                                        <td>10 weeks</td>
                                        <td class="vaccine-quantity">28</td>
                                        <td><span class="st st-available vaccine-status">Available</span></td>
                                        <td>
                                            <button type="button" class="btn-sm-ls b-edit" data-action="edit">Edit</button>
                                            <button type="button" class="btn-sm-ls b-no ms-1" data-action="remove">Remove</button>
                                        </td>
                                    </tr>
                                    <tr data-vaccine="Pneumococcal (PCV)">
                                        <td>Pneumococcal (PCV)</td>
                                        <td>14 weeks</td>
                                        <td class="vaccine-quantity">20</td>
                                        <td><span class="st st-available vaccine-status">Available</span></td>
                                        <td>
                                            <button type="button" class="btn-sm-ls b-edit" data-action="edit">Edit</button>
                                            <button type="button" class="btn-sm-ls b-no ms-1" data-action="remove">Remove</button>
                                        </td>
                                    </tr>
                                    <tr data-vaccine="Rotavirus">
                                        <td>Rotavirus</td>
                                        <td>14 weeks</td>
                                        <td class="vaccine-quantity">0</td>
                                        <td><span class="st st-unavailable vaccine-status">Out of stock</span></td>
                                        <td>
                                            <button type="button" class="btn-sm-ls b-edit" data-action="edit">Edit</button>
                                            <button type="button" class="btn-sm-ls b-no ms-1" data-action="remove">Remove</button>
                                        </td>
                                    </tr>
                                    <tr data-vaccine="Measles">
                                        <td>Measles</td>
                                        <td>9 months</td>
                                        <td class="vaccine-quantity">40</td>
                                        <td><span class="st st-available vaccine-status">Available</span></td>
                                        <td>
                                            <button type="button" class="btn-sm-ls b-edit" data-action="edit">Edit</button>
                                            <button type="button" class="btn-sm-ls b-no ms-1" data-action="remove">Remove</button>
                                        </td>
                                    </tr>
                                    <tr data-vaccine="Typhoid">
                                        <td>Typhoid</td>
                                        <td>2 years</td>
                                        <td class="vaccine-quantity">24</td>
                                        <td><span class="st st-available vaccine-status">Available</span></td>
                                        <td>
                                            <button type="button" class="btn-sm-ls b-edit" data-action="edit">Edit</button>
                                            <button type="button" class="btn-sm-ls b-no ms-1" data-action="remove">Remove</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4">
                    <div class="panel">
                        <h2 id="formTitle">Add vaccine</h2>
                        <form id="vaccineForm" novalidate>
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label" for="vaccineName">Vaccine name</label>
                                    <select class="form-select" id="vaccineName" name="vaccine_name" required>
                                        <option value="">Select a vaccine</option>
                                        <option data-age="At birth">BCG</option>
                                        <option data-age="At birth">Hepatitis B</option>
                                        <option data-age="6 weeks">Polio (OPV)</option>
                                        <option data-age="10 weeks">Pentavalent</option>
                                        <option data-age="14 weeks">Pneumococcal (PCV)</option>
                                        <option data-age="14 weeks">Rotavirus</option>
                                        <option data-age="9 months">Measles</option>
                                        <option data-age="2 years">Typhoid</option>
                                    </select>
                                </div>

                                <div class="col-12">
                                    <label class="form-label" for="recommendedAge">Recommended age</label>
                                    <input class="form-control" id="recommendedAge" name="recommended_age" type="text"
                                        placeholder="Select a vaccine first" readonly>
                                </div>

                                <div class="col-12">
                                    <label class="form-label" for="vaccineQuantity">Quantity</label>
                                    <input class="form-control" id="vaccineQuantity" name="quantity" type="number"
                                        placeholder="0" min="0" step="1" required>
                                </div>
                            </div>

                            <button class="btn btn-ls btn-forest w-100 mt-4" id="saveVaccine" type="submit">
                                Add to inventory
                            </button>
                            <button class="btn btn-ls btn-outline-forest w-100 mt-2 d-none" id="cancelEdit"
                                type="button">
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

        // Fill the read-only age field using the selected vaccine's recommended schedule.
        vaccineName.addEventListener("change", () => {
            recommendedAge.value = vaccineName.selectedOptions[0].dataset.age || "";
        });

        // Update the three inventory summary panels from the current table rows.
        function updateSummary() {
            const rows = [...vaccineRows.querySelectorAll("tr")];
            let available = 0;
            let outOfStock = 0;

            rows.forEach(row => {
                const quantity = Number(row.querySelector(".vaccine-quantity").textContent);
                if (quantity > 0) {
                    available++;
                } else {
                    outOfStock++;
                }
            });

            document.getElementById("totalVaccines").textContent = rows.length;
            document.getElementById("availableVaccines").textContent = available;
            document.getElementById("outOfStockVaccines").textContent = outOfStock;
        }

        // Reset the form after adding or cancelling an edit.
        function resetForm() {
            vaccineForm.reset();
            editingRow = null;
            formTitle.textContent = "Add vaccine";
            saveVaccine.textContent = "Add to inventory";
            cancelEdit.classList.add("d-none");
        }

        // Add a new vaccine or update the currently edited row.
        vaccineForm.addEventListener("submit", event => {
            event.preventDefault();
            if (!vaccineForm.checkValidity()) {
                vaccineForm.classList.add("was-validated");
                return;
            }

            const name = vaccineName.value.trim();
            const age = recommendedAge.value.trim();
            const quantity = Math.max(0, Number(vaccineQuantity.value));

            if (editingRow) {
                editingRow.dataset.vaccine = name;
                editingRow.children[0].textContent = name;
                editingRow.children[1].textContent = age;
                editingRow.children[2].textContent = quantity;
            } else {
                const row = document.createElement("tr");
                row.dataset.vaccine = name;
                row.append(
                    Object.assign(document.createElement("td"), {
                        textContent: name
                    }),
                    Object.assign(document.createElement("td"), {
                        textContent: age
                    }),
                    Object.assign(document.createElement("td"), {
                        className: "vaccine-quantity",
                        textContent: quantity
                    })
                );

                const statusCell = document.createElement("td");
                statusCell.appendChild(document.createElement("span"));
                row.appendChild(statusCell);

                const actionsCell = document.createElement("td");
                const editButton = document.createElement("button");
                editButton.type = "button";
                editButton.className = "btn-sm-ls b-edit";
                editButton.dataset.action = "edit";
                editButton.textContent = "Edit";

                const removeButton = document.createElement("button");
                removeButton.type = "button";
                removeButton.className = "btn-sm-ls b-no ms-1";
                removeButton.dataset.action = "remove";
                removeButton.textContent = "Remove";

                actionsCell.append(editButton, removeButton);
                row.appendChild(actionsCell);
                vaccineRows.appendChild(row);
                editingRow = row;
            }

            const row = editingRow;
            const status = row.querySelector(".vaccine-status");
            status.textContent = quantity > 0 ? "Available" : "Out of stock";
            status.className = "st " + (quantity > 0 ? "st-available" : "st-unavailable") + " vaccine-status";

            updateSummary();
            resetForm();
        });

        // Fill the form for editing or remove a row from the inventory.
        vaccineRows.addEventListener("click", event => {
            const button = event.target.closest("[data-action]");
            if (!button) return;

            const row = button.closest("tr");
            if (button.dataset.action === "edit") {
                editingRow = row;
                vaccineName.value = row.children[0].textContent;
                recommendedAge.value = row.children[1].textContent;
                vaccineQuantity.value = row.querySelector(".vaccine-quantity").textContent;
                formTitle.textContent = "Update vaccine";
                saveVaccine.textContent = "Update inventory";
                cancelEdit.classList.remove("d-none");
                vaccineName.focus();
            }

            if (button.dataset.action === "remove") {
                row.remove();
                if (editingRow === row) resetForm();
                updateSummary();
            }
        });

        cancelEdit.addEventListener("click", resetForm);
        updateSummary();
    </script>
</body>

</html>