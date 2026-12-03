<?php
require_once 'config/db.php';
$sql = "SELECT * FROM hospitals";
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
    <title>Find a Hospital | LittleShield</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DynaPuff:wght@400;500;600&family=Fredoka:wght@500;600;700&family=Nunito:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>

<body data-root="" data-page="hospitals">
    <div data-include="navbar"></div>
    <header class="page-hero">
        <div class="container">
            <h1>Find a Hospital</h1>
            <p>Search hospitals that offer vaccinations through LittleShield.</p>
        </div>
    </header>
    <section class="bg-soft">
        <div class="container">
            <div class="row align-items-center g-4 mb-4">
                <div class="col-lg-8">
                    <form id="hospitalSearch" class="search-box"><input type="search" placeholder="Hospital name" aria-label="Hospital name"><select aria-label="Area">
                            <option value="">All areas</option>
                            <option>Karachi</option>
                            <option>Lahore</option>
                            <option>Islamabad</option>
                        </select><button class="btn btn-ls btn-forest py-2" style="box-shadow:none" type="submit"><i class="bi bi-search"></i></button></form>
                </div>
                <div class="col-lg-4 text-center d-none d-lg-block"><img src="assets/images/hospital.png" alt="" style="height:130px"></div>
            </div>
            <div class="row g-4">
                <?php while ($hospital = mysqli_fetch_assoc($stmt)) : ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="ls-card hospital-card"><span class="ic ic-sage mb-3"><i class="bi bi-hospital"></i></span>
                            <h3><?php echo htmlspecialchars($hospital['hospital_name']); ?></h3>
                            <p class="mb-1"><i class="bi bi-geo-alt-fill"></i> <?php echo htmlspecialchars($hospital['address']); ?>, <?php echo htmlspecialchars($hospital['location']); ?></p>
                            <p class="mb-2"><i class="bi bi-telephone-fill"></i> <?php echo htmlspecialchars($hospital['phone']); ?></p><a href="login.php" class="ls-link">Login to book</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
            <p id="noHospitals" class="mt-4 fw-semibold" hidden>No hospitals match your search. Try a different name or area.</p>
        </div>
    </section>
    <div data-include="footer"></div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>

</html>