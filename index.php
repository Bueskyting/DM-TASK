<?php 

  require 'form.php';
  require 'movie.php';
  require 'movie_list.php';
  require 'movieRepository.php';
  require 'movieController.php';

  // Ignore anything that isn't plain text (e.g. ?title[]=x)
  $title = is_string($_GET['title'] ?? null) ? trim($_GET['title']) : '';
  $runtime = is_string($_GET['runtime'] ?? null) ? trim($_GET['runtime']) : '';

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dominari Task</title>
  <link rel="shortcut icon" href="assets/favico.png" type="image/png">
  <link 
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/normalize/8.0.1/normalize.min.css"
    integrity="sha512-NhSC1YmyruXifcj/KFRWoC561YpHpc5Jtzgvbuzx5VozKpWvQ+4nXhPdFgmx8xqexRcpAglTj9sIBWINXa8x5w=="
    crossorigin="anonymous"
    referrerpolicy="no-referrer"
  />
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header>
    <div class="form-container">
      <?php echo renderForm($title, $runtime); ?>
    </div>
  </header>

  <div class="content">

    <?php

      $movieRepository = new MovieRepository();
      $movieController = new MovieController($movieRepository);
      $movies = $movieController->handleRequest($title, $runtime);

      echo $movies === null
        ? '<p>Could not load the movies right now. Please try again later.</p>'
        : renderMovieList($movies);

    ?>
  
  </div>
  
</body>
</html>