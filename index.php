<?php include('includes/header.php'); ?>

<section class="hero text-center py-5 bg-black text-light">
  <div class="container">
    <h1 class="display-4 fw-bold text-info">Hi, I’m Vishal Upadhyay</h1>
    <p class="lead">A Passionate Backend Developer</p>
    <p>I’ve built 50+ projects — from CMS to E-commerce platforms using PHP, Laravel, Node.js & WordPress.</p>
    
    <!-- Buttons -->
    <div class="mt-4">
      <a href="projects.php" class="btn btn-outline-info me-2">
        <i class="fa fa-code me-1"></i> View My Work
      </a>
      <a href="<?php echo CV_FILE; ?>" download="<?php echo CV_FILENAME; ?>" class="btn btn-info">
        <i class="fa fa-download me-1"></i> Download CV
      </a>
    </div>
  </div>
</section>

<section class="skills py-5">
  <div class="container text-center">
    <h2 class="text-info mb-4">Tech Stack</h2>
    <div class="row justify-content-center">
      <?php
      $skills = ['HTML', 'CSS', 'JavaScript', 'PHP', 'MySQL', 'Laravel', 'Node.js', 'WordPress (Custom)'];
      foreach ($skills as $skill) {
        echo "
          <div class='col-6 col-md-3 mb-3'>
            <div class='card bg-dark border-info text-light p-3 shadow-sm'>
              $skill
            </div>
          </div>
        ";
      }
      ?>
    </div>
  </div>
</section>

<?php include('includes/footer.php'); ?>
