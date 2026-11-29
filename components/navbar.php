<!-- Floating public navbar (reusable) -->
<header class="ls-nav">
  <nav class="navbar navbar-expand-lg nav-pill">
    <a class="navbar-brand" href="{{root}}index.php"><img src="{{root}}assets/images/logo.png" alt="LittleShield"></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu" aria-label="Menu"><i class="bi bi-list fs-2"></i></button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav mx-auto">
        <li class="nav-item"><a class="nav-link" data-nav="home" href="{{root}}index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" data-nav="about" href="{{root}}about.php">About</a></li>
        <li class="nav-item"><a class="nav-link" data-nav="vaccines" href="{{root}}vaccines.php">Vaccines</a></li>
        <li class="nav-item"><a class="nav-link" data-nav="hospitals" href="{{root}}hospitals.php">Find Hospitals</a></li>
      </ul>
      <div class="d-flex flex-column flex-lg-row gap-2">
        <a href="{{root}}login.php" class="btn btn-ls btn-outline-forest">Login</a>
        <a href="{{root}}signup.php" class="btn btn-ls btn-forest">Sign Up</a>
      </div>
    </div>
  </nav>
</header>
