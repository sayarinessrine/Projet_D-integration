<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription...</title>
    <style>
 .card .card-img-top{
    max-height: 400px;
    max-width: 700px;
 }
    </style>
</head>
<body style="background: beige;">
    <x-master title="page d'accueil">
        <section class="container my-0 ">
            <div class="row justify-content-center">
                <div class="col-md-8 mx_auto">
                    <div class="card border border-primary shadow-sm">
                        <h3 class="card-header">Inscription</h3>
                       <div class="card-body">
                        <form action="{{route('users.register')}}" method="post">
                            @csrf
                            <div class="form-group">
                                <label for="name">Nom</label>
                                <input type="text" name="name"class="form-control" placeholder="Nom..."/>     
                            </div>
                            <div class="form-group">
                                <label for="tel">Téléphone</label>
                                <input type="tel" name="tel"class="form-control" placeholder="Téléphone..."/>     
                            </div>
                            <div class="form-group">
                                <label for="ville">Ville</label>
                                <input type="text" name="ville"class="form-control" placeholder="Ville..."/>     
                            </div>
                            <div class="form-group">
                                <label for="email">email</label>
                                <input type="email" name="email"class="form-control" placeholder="Email..."/>     
                            </div>
                            <div class="form-group">
                                <label for="password">Mot de passe</label>
                                <input type="password" name="password"class="form-control" placeholder="Password..."/>     
                            </div>
                            <div class="form-group text-center">
                                <button type="submit" class="btn btn-primary my-3">Valider</button>
                            </div>
                        </form>
                       </div>
                    </div>
                  
             
                    </div>
                </div>
         
        </section>
    </x-master>

</body>
</html>