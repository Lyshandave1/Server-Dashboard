<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= APP_NAME ?> Ultra | Enterprise Dashboard</title>
  
  <!-- Preconnect and External Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
  
  <!-- Icons and Styles -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <!-- Preloader -->
  <div id="loader" class="loader-wrapper">
    <div class="loader-content">
      <div class="loader-spinner"></div>
      <p>Securing Connection...</p>
    </div>
  </div>

  <div class="app-container">
    <?php include 'includes/sidebar.php'; ?>

    <div class="main-content">
      <?php include 'includes/header.php'; ?>

      <main class="dashboard-area">
        <?php 
        $views = ['dashboard', 'servers', 'analytics', 'security', 'settings'];
        foreach ($views as $view) {
            include "views/{$view}.php";
        }
        ?>
      </main>
      
      <footer class="footer">
        <p>&copy; <?= date('Y') ?> <?= APP_NAME ?> Ultra | Enterprise-Grade Real-time Monitoring</p>
      </footer>
    </div>
  </div>

  <!-- Scripts -->
  <script src="main.js"></script>
</body>
</html>
