<?php include('includes/header.php'); ?>
<section class="py-5 container text-center">
  <h2 class="text-info mb-4">My Projects</h2>
  <div class="row">
    <?php
    $projects = [
      ['name' => 'E-commerce CMS', 'desc' => 'Custom CMS with Laravel & MySQL'],
      ['name' => 'Portfolio Builder', 'desc' => 'Dynamic PHP-based personal site manager'],
      ['name' => 'WordPress Custom Theme', 'desc' => 'Fully custom WP theme from scratch'],
    ];
    foreach ($projects as $p) {
      echo "
      <div class='col-md-4 mb-4'>
        <div class='card bg-dark border-info h-100'>
          <div class='card-body'>
            <h5 class='text-info'>{$p['name']}</h5>
            <p>{$p['desc']}</p>
          </div>
        </div>
      </div>";
    }
    ?>
  </div>
</section>
<?php include('includes/footer.php'); ?>
