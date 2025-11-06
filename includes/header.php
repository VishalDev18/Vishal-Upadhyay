<?php
include_once(__DIR__ . '/../config.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title><?php echo APP_NAME; ?></title>
  <?php load_meta('home'); ?>
  <?php load_css(); ?>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold text-info" href="<?php echo APP_URL; ?>">Vishal Upadhyay</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="<?php echo APP_URL; ?>/">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="<?php echo APP_URL; ?>/about.php">About</a></li>
        <li class="nav-item"><a class="nav-link" href="<?php echo APP_URL; ?>/projects.php">Projects</a></li>
        <li class="nav-item"><a class="nav-link" href="<?php echo APP_URL; ?>/contact.php">Contact</a></li>
      </ul>
    </div>
  </div>
</nav>
