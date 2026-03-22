<?php
include 'koneksi.php';

$profile = mysqli_query($conn, "SELECT * FROM profile LIMIT 1");
$p = mysqli_fetch_assoc($profile);

$skills = mysqli_query($conn, "SELECT * FROM skills");
$works = mysqli_query($conn, "SELECT * FROM works");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?= $p['name']; ?> | Portfolio</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top custom-nav">
  <div class="container">

    <a class="navbar-brand logo-text" href="#home">
      <?= $p['name']; ?>
    </a>

    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="#about">Skills</a></li>
        <li class="nav-item"><a class="nav-link" href="#works">Projects</a></li>
      </ul>
    </div>

  </div>
</nav>

<!-- HERO -->
<section id="home" class="hero">
  <div class="container">
    <div class="row align-items-center">

      <div class="col-md-6" data-aos="fade-right">
        <h5 class="small-text">Hello, I'm</h5>

        <h1 class="main-name"><?= $p['name']; ?></h1>

        <h4 class="role-text"><?= $p['role']; ?></h4>

        <p class="hero-desc mt-4 mb-4">
          <?= $p['about']; ?>
        </p>

        <a href="#works" class="btn btn-custom">
          View Portofolio
        </a>
      </div>

      <div class="col-md-6 text-center" data-aos="fade-left">
        <img src="images/Deny Candra Kasuma.jpg" class="hero-img">
      </div>

    </div>
  </div>
</section>

<!-- SKILLS -->
<section id="about" class="section">
  <div class="container">

    <h2 class="section-title">Professional Skills</h2>

    <?php while($s = mysqli_fetch_assoc($skills)) : ?>
      <div class="mb-4" data-aos="fade-up">

        <div class="d-flex justify-content-between mb-1">
          <span><?= $s['name']; ?></span>
          <span><?= $s['level']; ?>%</span>
        </div>

        <div class="progress">
          <div class="progress-bar" style="width: <?= $s['level']; ?>%"></div>
        </div>

      </div>
    <?php endwhile; ?>

  </div>
</section>

<!-- WORKS -->
<section id="works" class="section-dark">
  <div class="container">

    <h2 class="section-title text-center">Selected Projects</h2>

    <div class="row mt-5">

      <?php while($w = mysqli_fetch_assoc($works)) : ?>
        <div class="col-md-4 mb-4" data-aos="zoom-in">

          <div class="work-card">
            <h5><?= $w['title']; ?></h5>
            <small><?= $w['category']; ?></small>
          </div>

        </div>
      <?php endwhile; ?>

    </div>

  </div>
</section>

<!-- FOOTER -->
<footer class="text-center py-4 footer">
  © 2026 <?= $p['name']; ?> | Portofolio Website
</footer>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

<script>
AOS.init({
  duration: 1000,
  once: true,
  easing: 'ease-in-out'
});

/* NAVBAR SCROLL EFFECT */
window.addEventListener("scroll", function() {
  const nav = document.querySelector(".custom-nav");

  if (window.scrollY > 50) {
    nav.style.background = "rgba(2, 6, 23, 0.95)";
    nav.style.boxShadow = "0 5px 20px rgba(0,0,0,0.3)";
  } else {
    nav.style.background = "rgba(15, 23, 42, 0.75)";
    nav.style.boxShadow = "none";
  }
});
</script>

</body>
</html>