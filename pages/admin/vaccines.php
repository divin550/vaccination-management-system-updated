<?php
require_once __DIR__ . '/admin-auth.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Vaccines | LittleShield</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DynaPuff:wght@400;500;600&family=Fredoka:wght@500;600;700&family=Nunito:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="../../assets/css/style.css" rel="stylesheet">
</head>

<body data-root="../../" data-role="admin" data-page="vaccines" data-title="Vaccines">
    <div data-include="sidebar-admin"></div>
    <div class="dash-main">
        <div data-include="dash-topbar"></div>
        <main class="dash-content">
            <div class="row g-3">
                <div class="col-xl-8">
                    <div class="panel ">
                        <h2>Vaccine list</h2>
                        <div class="table-wrap">
                            <table class="ls-table" id="vcTbl">
                                <thead>
                                    <tr>
                                        <th>Vaccine</th>
                                        <th>Recommended age</th>
                                        <th>Availability</th>
                                        <th>Change</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>BCG</td>
                                        <td>At birth</td>
                                        <td><span class="st st-available">Available</span></td>
                                        <td><button class="btn-sm-ls b-edit" data-act="toggle">Toggle</button></td>
                                    </tr>
                                    <tr>
                                        <td>Hepatitis B</td>
                                        <td>At birth</td>
                                        <td><span class="st st-available">Available</span></td>
                                        <td><button class="btn-sm-ls b-edit" data-act="toggle">Toggle</button></td>
                                    </tr>
                                    <tr>
                                        <td>Polio (OPV)</td>
                                        <td>6 weeks</td>
                                        <td><span class="st st-available">Available</span></td>
                                        <td><button class="btn-sm-ls b-edit" data-act="toggle">Toggle</button></td>
                                    </tr>
                                    <tr>
                                        <td>Pentavalent</td>
                                        <td>10 weeks</td>
                                        <td><span class="st st-available">Available</span></td>
                                        <td><button class="btn-sm-ls b-edit" data-act="toggle">Toggle</button></td>
                                    </tr>
                                    <tr>
                                        <td>Pneumococcal (PCV)</td>
                                        <td>14 weeks</td>
                                        <td><span class="st st-available">Available</span></td>
                                        <td><button class="btn-sm-ls b-edit" data-act="toggle">Toggle</button></td>
                                    </tr>
                                    <tr>
                                        <td>Rotavirus</td>
                                        <td>14 weeks</td>
                                        <td><span class="st st-unavailable">Unavailable</span></td>
                                        <td><button class="btn-sm-ls b-edit" data-act="toggle">Toggle</button></td>
                                    </tr>
                                    <tr>
                                        <td>Measles</td>
                                        <td>9 months</td>
                                        <td><span class="st st-available">Available</span></td>
                                        <td><button class="btn-sm-ls b-edit" data-act="toggle">Toggle</button></td>
                                    </tr>
                                    <tr>
                                        <td>Typhoid</td>
                                        <td>2 years</td>
                                        <td><span class="st st-available">Available</span></td>
                                        <td><button class="btn-sm-ls b-edit" data-act="toggle">Toggle</button></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4">
                    <div class="panel ">
                        <h2>Add a vaccine</h2>
                        <form class="needs-validation " method="post" action="vaccine_add.php" novalidate>
                            <div class="row g-3">
                                <div class="col-12"><label class="form-label" for="vname">Vaccine name</label><input class="form-control" id="vname" name="vname" type="text" placeholder="" required>
                                    <div class="invalid-feedback">Please fill in this field.</div>
                                </div>
                                <div class="col-12"><label class="form-label" for="vage">Recommended age</label><input class="form-control" id="vage" name="vage" type="text" placeholder="e.g. 6 weeks" required>
                                    <div class="invalid-feedback">Please fill in this field.</div>
                                </div>
                                <div class="col-12"><label class="form-label" for="vdesc">Description</label><textarea class="form-control" id="vdesc" name="vdesc" rows="3" required></textarea></div>
                                <div class="col-12"><label class="form-label" for="vav">Availability</label><select class="form-select" id="vav" name="vav" required>
                                        <option value="">Choose...</option>
                                        <option>Available</option>
                                        <option>Unavailable</option>
                                    </select>
                                    <div class="invalid-feedback">Please choose an option.</div>
                                </div>
                            </div><button class="btn btn-ls btn-forest mt-4" type="submit">Add vaccine</button>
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