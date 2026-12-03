<?php
require_once 'config/db.php';
$sql = "SELECT * FROM vaccines";
$stmt = mysqli_query($con, $sql);
if (!$stmt) {
    die("Database query failed: " . mysqli_error($con));
}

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
    <link href="assets/css/style.css" rel="stylesheet">
</head>

<body data-root="" data-page="vaccines">
    <div data-include="navbar"></div>
    <header class="page-hero">
        <div class="container">
            <h1>Vaccines</h1>
            <p>Learn what each vaccine does and when your child needs it.</p>
        </div>
    </header>
    <section class="bg-card">
        <div class="container">
            <div class="row align-items-center g-4 mb-4">
                <div class="col-md-8">
                    <div class="toolbar" style="max-width:32rem"><input class="form-control" type="search" placeholder="Search vaccines..." data-filter="#vacGrid" aria-label="Search"></div>
                </div>
                <div class="col-md-4 text-center d-none d-md-block"><img src="assets/images/vaccine-character.png" alt="" style="height:150px"></div>
            </div>
            <div class="row g-4" id="vacGrid">
                <?php while ($row = mysqli_fetch_assoc($stmt)) : ?>
                    <div class="col-md-6 col-lg-3">
                        <div class="ls-card" style="border-top:6px solid var(--sky)">
                            <span class="badge-age"><?php echo htmlspecialchars($row['recommended_age']); ?></span>
                            <h3 class="mt-3"><?php echo htmlspecialchars($row['vaccine_name']); ?></h3>
                            <p><?php echo htmlspecialchars($row['description']); ?></p>
                            <button class="btn-sm-ls b-view" data-bs-toggle="modal" data-bs-target="#vacModal" data-name="<?php echo htmlspecialchars($row['vaccine_name']); ?>" data-age="<?php echo htmlspecialchars($row['recommended_age']); ?>" data-desc="<?php echo htmlspecialchars($row['description']); ?>">View details</button>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>
    <div class="modal fade" id="vacModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content p-3">
                <div class="modal-body text-center"><img src="assets/images/vaccine-character.png" alt="" style="height:120px">
                    <h3 class="mt-2" id="vmName"></h3><span class="badge-age" id="vmAge"></span>
                    <p class="mt-3" id="vmDesc"></p><a href="signup.php" class="btn btn-ls btn-forest">Sign up to book</a>
                </div>
            </div>
        </div>
    </div>
    <div data-include="footer"></div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
    <script>
        document.getElementById("vacModal").addEventListener("show.bs.modal", function(e) {
            var d = e.relatedTarget.dataset;
            vmName.textContent = d.name;
            vmAge.textContent = "Recommended: " + d.age;
            vmDesc.textContent = d.desc;
        });
        document.querySelector('[data-filter="#vacGrid"]').addEventListener('input', function(e) {
            document.querySelectorAll('#vacGrid > div').forEach(function(c) {
                c.hidden = !c.textContent.toLowerCase().includes(e.target.value.toLowerCase())
            })
        });
    </script>
</body>

</html>