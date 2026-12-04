<?php
require_once __DIR__ . "/../../config/db.php";
require_once __DIR__ . '/parent_auth.php';
$sql = "SELECT * FROM hospitals";
$stmt = mysqli_query($con, $sql);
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
                        <form class="needs-validation " method="post" action="" novalidate data-demo="Request sent. The admin will review it." data-go="pages/parent/my-requests.php">
                            <div class="row g-3">
                                <div class="col-md-6"><label class="form-label" for="child">Child</label><select class="form-select" id="child" name="child" required>
                                        <option value="">Choose...</option>
                                        <option>Zayan Khan</option>
                                        <option>Mariam Khan</option>
                                    </select>
                                    <div class="invalid-feedback">Please choose an option.</div>
                                </div>
                                <div class="col-md-6"><label class="form-label" for="vaccine">Vaccine</label><select class="form-select" id="vaccine" name="vaccine" required>
                                        <option value="">Choose...</option>
                                        <option>BCG</option>
                                        <option>Hepatitis B</option>
                                        <option>Polio (OPV)</option>
                                        <option>Pentavalent</option>
                                        <option>Pneumococcal (PCV)</option>
                                        <option>Rotavirus</option>
                                        <option>Measles</option>
                                        <option>Typhoid</option>
                                    </select>
                                    <div class="invalid-feedback">Please choose an option.</div>
                                </div>
                                <div class="col-12"><label class="form-label" for="hospital">Hospital</label><select class="form-select" id="hospital" name="hospital" required>
                                        <option value="">Choose...</option>
                                        <option>Sunshine Children's Hospital</option>
                                        <option>Little Hearts Clinic</option>
                                        <option>Green Valley Medical</option>
                                        <option>Rainbow Kids Hospital</option>
                                        <option>Happy Smiles Clinic</option>
                                        <option>Blue Sky Hospital</option>
                                    </select>
                                    <div class="invalid-feedback">Please choose an option.</div>
                                </div>
                                <div class="col-md-6"><label class="form-label" for="date">Preferred date</label><input class="form-control" id="date" name="date" type="date" placeholder="" required>
                                    <div class="invalid-feedback">Please fill in this field.</div>
                                </div>
                                <div class="col-md-6"><label class="form-label" for="time">Preferred time</label><input class="form-control" id="time" name="time" type="time" placeholder="" required>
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
                                    <?php while ($hospital = mysqli_fetch_assoc($stmt)) : ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($hospital['hospital_name']); ?></td>
                                            <td><?php echo htmlspecialchars($hospital['location']); ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                    <tr>
                                        <td>Sunshine Children's Hospital</td>
                                        <td>Karachi</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../../assets/js/main.js"></script>
</body>

</html>