<?php

  // Controller that handles the request

  class MovieController {
    private $movieRepository;

    public function __construct($movieRepository) {
      $this->movieRepository = $movieRepository;
    }

    // Returns the filtered movies, or null if they could not be loaded
    public function handleRequest($title, $runtime) {
      $movies = $this->movieRepository->fetchMovies();
      if ($movies === null) {
        return null;
      }

      $movies = $this->movieRepository->filterMoviesByTitle($movies, $title);
      $movies = $this->movieRepository->filterMoviesByRuntime($movies, $runtime);

      return $movies;
    }
  }

?>