<x-master title="page d'accueil">
      {{-- c'est une slot --}}
{{-- <h1>Home</h1>
<x-alert type="warning">
    <strong>salm</strong>
</x-alert>
<x-alert type="danger">
    <strong>salm</strong>
</x-alert>
<x-users :users="$users" /> --}}
 <!DOCTYPE html class="bg-primary">
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Conseils sur le sport</title>
  <link href="https://stackpath.bootstrapcdn.com/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
  <style>
    /* CSS pour l'image en plein écran */
    .full-screen-image {
      position: relative;
      height: 100vh; /* 100% de la hauteur de la fenêtre */
      margin-top: 0;
      background-image: url('image/m.jpg'); /* chemin de votre image */
      background-size: cover; /* couvrir l'intégralité de la fenêtre */
      background-position: center; /* centrer l'image */
      color: white; /* couleur du texte */
    }

    /* CSS pour le texte superposé */
    .overlay-text {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      text-align: center;
    }
  </style>
</head>

<body class="bg-light m-0">
  <!-- Image en plein écran -->
  <div class="full-screen-image">
    <!-- Texte superposé -->
    <div class="overlay-text">
      <h2>Bienvenue sur notre plateforme de réservation d'espaces</h2><br><br>
      {{-- <p>Voici quelques conseils pour rester en forme et en bonne santé :</p> --}}
      <ul>
       
        la réservation préalable des salles de sport, des salles de conférence et des terrains offre de nombreux avantages pratiques et organisationnels, tant pour les utilisateurs individuels que pour les gestionnaires d'installations. Cela permet une utilisation efficace des ressources, une meilleure planification des événements et une expérience utilisateur améliorée.
      </ul>
    </div>
  </div>
  {{-- <footer class="bg-dark text-light py-5">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <h4>Nos Services</h4>
                <ul class="list-unstyled">
                    <li><a href="#">Salles de Sports</a></li>
                    <li><a href="#">Salles de Conférence</a></li>
                    <li><a href="#">Terrains</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h4>Contactez-nous</h4>
                <p>Adresse : 123 Rue de la République</p>
                <p>Téléphone : +123456789</p>
                <p>Email : info@votresite.com</p>
            </div>
            <div class="col-md-4">
                <h4>Suivez-nous</h4>
                <ul class="list-unstyled">
                    <li><a href="#"><i class="bi bi-facebook"></i></a></li>
                    <li><a href="#"><i class="bi bi-twitter"></i></a></li>
                    <li><a href="#"><i class="bi bi-instagram"></i></a></li>
                </ul>
            </div>
        </div>
    </div>
</footer> --}}
<footer class="bg-dark text-light py-5">
  <div class="container">
      <div class="row">
          <div class="col-md-3">
              <h4>Nos Services</h4>
              <ul class="list-unstyled">
                  <li>Salles de Sports</li>
                  <li>Salles de Conférence</li>
                  <li>Terrains</li>
              </ul>
          </div>
          <div class="col-md-3">
              <h4>Contactez-nous</h4>
              <p>Adresse : 123 Rue de la République</p>
              <p>Téléphone : +123456789</p>
              <p>Email : Nessrine@gmail.com</p>
          </div>
          <div class="col-md-3">
              <h4>Suivez-nous</h4>
              <ul class="list-unstyled">
                  <li><a href="https://www.facebook.com/sayari.nessrine.90/"><i class="bi bi-facebook"></i> Facebook</a></li>
                  <li><a href="#"><i class="bi bi-twitter"></i> Twitter</a></li>
                  <li><a href="#"><i class="bi bi-instagram"></i> Instagram</a></li>
              </ul>
          </div>
          {{-- <div class="col-md-3">
              <h4>Newsletter</h4>
              <form action="#" method="post">
                  <div class="input-group mb-3">
                      <input type="email" class="form-control" placeholder="Votre email" aria-label="Votre email" aria-describedby="button-addon2">
                      <button class="btn btn-outline-light" type="submit" id="button-addon2">S'abonner</button>
                  </div>
              </form>
          </div> --}}
      </div>
      <hr class="my-4">
      <div class="row">
          <div class="col-md-6">
              <p>&copy; 2024 Votre Site. Tous droits réservés.</p>
          </div>
          {{-- <div class="col-md-6">
              <ul class="list-inline text-end">
                  <li class="list-inline-item"><a href="#">Politique de confidentialité</a></li>
                  <li class="list-inline-item"><a href="#">Conditions d'utilisation</a></li>
                  <li class="list-inline-item"><a href="#">Mentions légales</a></li>
              </ul>
          </div> --}}
      </div>
  </div>
</footer>

  <!-- Scripts Bootstrap -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
</body>
</html> 

</x-master>