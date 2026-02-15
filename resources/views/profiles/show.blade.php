<x-master title="page d'accueil">
    {{-- <h2>profiles</h2>
    {{$profile->id}}
    {{$profile->name}}
    {{$profile->email}} --}}
    {{-- <!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  
  <title>Réservation de Salle de Sport</title>
  <link href="https://stackpath.bootstrapcdn.com/bootstrap/5.3.3/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <header>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
      <div class="container">
        <a class="navbar-brand" href="#">Nom de votre Salle de Sport</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <a class="nav-link" href="#">Accueil</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#">Réservation</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#">Contact</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
  </header>

  <div class="container mt-5">
    <div class="row">
      <div class="col-md-6">
        <h1>Réservez votre séance dès maintenant!</h1>
        <p>Profitez de nos installations modernes pour atteindre vos objectifs de remise en forme.</p>
        <a href="#" class="btn btn-primary">Réserver maintenant</a>
      </div>
      <div class="col-md-6">
        <img src="{{ asset('image/a.jpg') }}" alt="Salle de sport" class="img-fluid">
      </div>
    </div>
  </div>

  <footer class="bg-dark text-light text-center py-4 mt-5">
    <p>&copy; 2024 Nom de votre Salle de Sport. Tous droits réservés.</p>
  </footer>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
</body>
</html> --}}
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Réservation de Salle de Sport</title>
  <link href="https://stackpath.bootstrapcdn.com/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
  <style>
    /* Ajoutez ici votre CSS personnalisé pour les différents designs */
  </style>
</head>
<body>
  <!-- Header -->
  <header>
    <!-- Navbar pour la navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
      <div class="container">
        <a class="navbar-brand" href="#">Nom de votre Établissement</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <a class="nav-link" href="#">Accueil</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#">Réservation</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#">Contact</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
  </header>

  <!-- Section principale avec différentes offres -->
  <section class="container my-5">
    <!-- Salle de sport -->
    <div class="row mb-4">
      <div class="col-md-6">
        <div class="card">
          <img src="{{ asset('image/a.jpg') }}" class="card-img-top" alt="Salle de sport">
          <div class="card-body">
            <h5 class="card-title">Salle de Sport</h5>
            <p class="card-text">Réservez notre salle de sport pour des séances d'entraînement intenses.</p>
            <a href="#" class="btn btn-primary">Réserver maintenant</a>
          </div>
        </div>
      </div>
      <!-- Terrain -->
      <div class="col-md-6">
        <div class="card">
          <img src="{{ asset('image/a.jpg') }}" class="card-img-top" alt="Terrain">
          <div class="card-body">
            <h5 class="card-title">Terrain</h5>
            <p class="card-text">Réservez notre terrain pour des matchs de football ou de basket-ball.</p>
            <a href="#" class="btn btn-primary">Réserver maintenant</a>
          </div>
        </div>
      </div>
    </div>
    <!-- Salle de conférence -->
    <div class="row">
      <div class="col-md-6">
        <div class="card">
          <img src="{{ asset('image/a.jpg') }}" class="card-img-top" alt="Salle de conférence">
          <div class="card-body">
            <h5 class="card-title">Salle de Conférence</h5>
            <p class="card-text">Réservez notre salle de conférence pour vos réunions et événements professionnels.</p>
            <a href="#" class="btn btn-primary">Réserver maintenant</a>
          </div>
        </div>
      </div>
      <!-- Autres offres -->
      <div class="col-md-6">
        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Autres offres</h5>
            <p class="card-text">Découvrez nos autres installations et services disponibles à la réservation.</p>
            <a href="#" class="btn btn-primary">En savoir plus</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="bg-dark text-light text-center py-4">
    <p>&copy; 2024 Nom de votre Établissement. Tous droits réservés.</p>
  </footer>

  <!-- Scripts Bootstrap -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
</body>
</html>
</x-master>