<?php
require_once 'config/db.php';

// Get only 4 vaccines
$sql = "SELECT * FROM vaccines ORDER BY vaccine_id ASC LIMIT 4";
$stmt = mysqli_query($con, $sql);

if (!$stmt) {
    die("Vaccine query failed: " . mysqli_error($con));
}

// Get only 3 hospitals
$hospitalSql = "SELECT * FROM hospitals ORDER BY hospital_id ASC LIMIT 3";
$hospitalResult = mysqli_query($con, $hospitalSql);

if (!$hospitalResult) {
    die("Hospital query failed: " . mysqli_error($con));
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>LittleShield — Keep your child's vaccines on track</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DynaPuff:wght@400;500;600&family=Fredoka:wght@500;600;700&family=Nunito:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>

<body data-root="" data-page="home">

  <div data-include="navbar"></div>

  <main>
    <!-- 2. HERO -->
    <section class="hero" id="home">
      <span class="blob" style="width:220px;height:220px;background:var(--forest);top:-70px;left:-60px"></span>
      <span class="blob" style="width:70px;height:70px;background:var(--butter);top:30%;left:46%;opacity:.9"></span>
      <span class="blob" style="width:40px;height:40px;background:var(--peach);bottom:18%;left:6%"></span>
      <div class="container">
        <div class="row align-items-center g-5">
          <div class="col-lg-6">
            <h1>Happy kids, <span class="hl">protected</span> every step.</h1>
            <p class="lead mb-4">LittleShield helps parents keep vaccinations organised, find a nearby hospital and book appointments, all in one friendly place.</p>
            <div class="d-flex flex-wrap gap-3">
              <a href="signup.php" class="btn btn-ls btn-sage">Get Started</a>
              <a href="#vaccines" class="btn btn-ls btn-outline-light-ls">Explore Vaccines</a>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="hero-art"><img src="assets/images/hero-team.png" alt="A doctor, two children and the LittleShield mascot waving hello"></div>
          </div>
        </div>
      </div>
      <svg class="wave" viewBox="0 0 1440 50" preserveAspectRatio="none" aria-hidden="true">
        <path d="M0 50V25C180 0 360 0 540 20s360 25 540 5 270-15 360 0v20z" fill="#F1EBDD" />
      </svg>
    </section>

    <!-- 3. TRUST HIGHLIGHTS -->
    <section class="bg-card" style="padding:3.5rem 0">
      <div class="container">
        <div class="row g-4">
          <div class="col-sm-6 col-lg-3">
            <div class="trust-item"><span class="ic ic-sage"><i class="bi bi-folder2-open"></i></span>
              <div>
                <h3>Organised info</h3>
                <p>Every child's vaccine details in one place.</p>
              </div>
            </div>
          </div>
          <div class="col-sm-6 col-lg-3">
            <div class="trust-item"><span class="ic ic-sky"><i class="bi bi-hospital"></i></span>
              <div>
                <h3>Partner hospitals</h3>
                <p>Find hospitals registered with us.</p>
              </div>
            </div>
          </div>
          <div class="col-sm-6 col-lg-3">
            <div class="trust-item"><span class="ic ic-peach"><i class="bi bi-calendar-heart"></i></span>
              <div>
                <h3>Easy requests</h3>
                <p>Ask for an appointment in a few taps.</p>
              </div>
            </div>
          </div>
          <div class="col-sm-6 col-lg-3">
            <div class="trust-item"><span class="ic ic-butter"><i class="bi bi-patch-check"></i></span>
              <div>
                <h3>Saved records</h3>
                <p>Completed vaccines stay on file.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 4. ABOUT -->
    <section class="bg-soft" id="about">
      <span class="blob" style="width:90px;height:90px;background:var(--butter);top:8%;right:6%;opacity:.8"></span>
      <div class="container">
        <div class="row align-items-center g-5">
          <div class="col-lg-5">
            <div class="about-art"><img src="assets/images/girl-teddy.png" alt="Smiling girl hugging her teddy bear"></div>
          </div>
          <div class="col-lg-7">
            <h2 class="sec-title">Little shields for little ones</h2>
            <p class="sec-lead">LittleShield is a vaccination management platform made for parents. Add your child, see which vaccines are recommended, choose a hospital and keep every completed shot on record, so nothing gets missed.</p>
            <a href="#features" class="ls-link">Learn more about our features</a>
          </div>
        </div>
      </div>
    </section>

    <!-- 5. FEATURES -->
    <section class="bg-forest" id="features">
      <div class="container">
        <div class="text-center mb-5">
          <h2 class="sec-title">Everything parents need</h2>
          <p class="sec-lead mx-auto">Four simple tools to keep vaccinations stress-free.</p>
        </div>
        <div class="row g-4">
          <div class="col-md-6 col-lg-3">
            <div class="ls-card">
              <div class="thumb" style="background:var(--sky)"><img src="assets/images/vaccine-character.png" alt=""></div>
              <h3>Vaccine Information</h3>
              <p>Learn what each vaccine is for and when it is recommended.</p><a href="#vaccines" class="ls-link">Browse vaccines</a>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="ls-card">
              <div class="thumb" style="background:var(--sage)"><img src="assets/images/hospital.png" alt=""></div>
              <h3>Hospital Finder</h3>
              <p>Search hospitals registered on LittleShield.</p><a href="#hospitals" class="ls-link">Find a hospital</a>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="ls-card">
              <div class="thumb" style="background:var(--peach)"><i class="bi bi-calendar2-check-fill" style="font-size:3.4rem;color:var(--forest)"></i></div>
              <h3>Appointment Booking</h3>
              <p>Request a vaccination slot at the hospital you choose.</p><a href="signup.php" class="ls-link">Sign up to book</a>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="ls-card">
              <div class="thumb" style="background:var(--butter)"><img src="assets/images/record-booklet.png" alt=""></div>
              <h3>Vaccination Records</h3>
              <p>Keep a clear history of every completed vaccine.</p><a href="login.php" class="ls-link">Open records</a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 6. EXPLORE VACCINES (sample content — your backend will supply real vaccines) -->
    <section class="bg-card" id="vaccines">
      <div class="container">
        <div class="row align-items-center g-5">
          <div class="col-lg-4 text-center"><img src="assets/images/vaccine-character.png" alt="Friendly vaccine bottle character holding a syringe and shield" style="max-height:380px;max-width:100%"></div>
          <div class="col-lg-8">
            <h2 class="sec-title">Explore vaccines</h2>
            <p class="sec-lead mb-4">A few of the vaccines you can find on LittleShield.</p>
            <div class="row g-3">
              <!-- BACKEND: loop vaccines here -->
               <?php while ($row = mysqli_fetch_assoc($stmt)) : ?>
              <div class="col-md-6">
                <div class="ls-card" style="background:var(--soft-beige);border-top:6px solid var(--sky)"><span class="badge-age"><?php echo htmlspecialchars($row['recommended_age']); ?></span>
                  <h3 class="mt-3"><?php echo htmlspecialchars($row['vaccine_name']); ?></h3>
                  <p><?php echo htmlspecialchars($row['description']); ?></p><a href="vaccines.php" class="ls-link">View details</a>
                </div>
              </div>
              <?php endwhile; ?>
              <!-- BACKEND: loop vaccines here -->
              <!-- till here -->
            </div>
            <a href="vaccines.php" class="btn btn-ls btn-forest mt-4">See all vaccines</a>
          </div>
        </div>
      </div>
    </section>

    <!-- 7. FIND HOSPITALS (sample content) -->
    <section class="bg-soft" id="hospitals">
      <div class="container">
        <div class="row align-items-center g-5">
          <div class="col-lg-7">
            <h2 class="sec-title">Find a hospital near you</h2>
            <p class="sec-lead mb-4">Search hospitals that offer vaccinations through LittleShield.</p>
            <form id="hospitalSearch" class="search-box mb-4">
              <input type="search" placeholder="Hospital name" aria-label="Hospital name">
              <select aria-label="Area">
                <option value="">All areas</option>
                <option>Karachi</option>
                <option>Lahore</option>
                <option>Islamabad</option>
              </select>
              <button class="btn btn-ls btn-forest py-2" type="submit" style="box-shadow:none"><i class="bi bi-search"></i></button>
            </form>
            <div class="row g-3">
              <!-- BACKEND: loop hospitals here -->
               <?php while ($hospital = mysqli_fetch_assoc($hospitalResult)) : ?>
              <div class="col-md-6">
                <div class="ls-card hospital-card">
                  <h3><?php echo htmlspecialchars($hospital['hospital_name']); ?></h3>
                  <p class="mb-2"><i class="bi bi-geo-alt-fill"></i> <?php echo htmlspecialchars($hospital['location']); ?></p><a href="#" class="ls-link">View hospital</a>
                </div>
              </div>
              <?php endwhile; ?>
              <!-- BACKEND: loop hospitals here -->
            </div>
            <p id="noHospitals" class="mt-3 fw-semibold" hidden>No hospitals match your search. Try a different name or area.</p>
            <a href="hospitals.php" class="btn btn-ls btn-forest mt-4">Find a Hospital</a>
          </div>
          <div class="col-lg-5 text-center"><img src="assets/images/hospital.png" alt="Cheerful children's hospital" class="img-fluid"></div>
        </div>
      </div>
    </section>

    <!-- 8. HOW IT WORKS -->
    <section class="bg-deep" id="how">
      <div class="container">
        <div class="text-center mb-5">
          <h2 class="sec-title">How it works</h2>
          <p class="sec-lead mx-auto">Three steps from sign-up to a saved record.</p>
        </div>
        <div class="row g-4">
          <div class="col-md-4 step">
            <div class="num">1</div>
            <h3>Create an account</h3>
            <p>Sign up as a parent and add your child's details.</p>
          </div>
          <div class="col-md-4 step">
            <div class="num">2</div>
            <h3>Pick a hospital and vaccine</h3>
            <p>Find a hospital and choose an available vaccine.</p>
          </div>
          <div class="col-md-4 step">
            <div class="num">3</div><img src="assets/images/record-booklet.png" alt="" style="height:70px;display:block;margin:0 auto .5rem">
            <h3>Request and record</h3>
            <p>Request an appointment, then view the vaccination record later.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- 9. WHY CHOOSE -->
    <section class="bg-card" id="why">
      <div class="container">
        <div class="row align-items-center g-5">
          <div class="col-lg-5">
            <h2 class="sec-title">Why parents choose LittleShield</h2>
            <p class="sec-lead">Made to be calm, clear and easy, even on a busy day.</p>
          </div>
          <div class="col-lg-7">
            <div class="row g-4">
              <div class="col-sm-6">
                <div class="trust-item"><span class="ic ic-peach"><i class="bi bi-emoji-smile"></i></span>
                  <div>
                    <h3>Simple to use</h3>
                    <p>Plain wording and big, friendly buttons.</p>
                  </div>
                </div>
              </div>
              <div class="col-sm-6">
                <div class="trust-item"><span class="ic ic-sky"><i class="bi bi-people"></i></span>
                  <div>
                    <h3>Many children, one account</h3>
                    <p>Manage every child from one login.</p>
                  </div>
                </div>
              </div>
              <div class="col-sm-6">
                <div class="trust-item"><span class="ic ic-butter"><i class="bi bi-bell"></i></span>
                  <div>
                    <h3>Never miss a date</h3>
                    <p>See what is due and what is done.</p>
                  </div>
                </div>
              </div>
              <div class="col-sm-6">
                <div class="trust-item"><span class="ic ic-sage"><i class="bi bi-lock"></i></span>
                  <div>
                    <h3>Private by design</h3>
                    <p>Only you see your child's records.</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 10. FINAL CTA -->
    <section class="bg-soft" style="padding:4rem 0 5rem">
      <div class="container">
        <div class="cta-box">
          <div class="row align-items-center g-4">
            <div class="col-md-8">
              <h2 class="mb-3">Ready to shield your little one?</h2>
              <p>Create a free account and start tracking vaccinations today.</p><a href="signup.php" class="btn btn-ls btn-sage mt-2">Create an Account</a>
            </div>
            <div class="col-md-4 text-center"><img src="assets/images/mascot.png" alt="LittleShield mascot giving a thumbs up" class="img-fluid"></div>
          </div>
        </div>
      </div>
    </section>
  </main>

  <div data-include="footer"></div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/main.js"></script>
</body>

</html>