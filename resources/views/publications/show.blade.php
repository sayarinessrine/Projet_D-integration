<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plus...</title>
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
                <!-- Deux tiers pour toutes les publications -->
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title my-3 text-primary text-center">publication</h5>
                                    <div class="card">
                                        <img src="{{ $publication->image }}"class="card-img-top img-fluid" alt="">
                                        <div class="card-body">
                                           
                                            <p class="card-title">{{ $publication->name }}</p>
                                            <p class="text-primary">Prix Journée : {{ $publication->prixj }} dt</p>
                                            @if($publication->despo)
                                            @auth
                                                <p><a href="{{route('commande.create',$publication->id)}}" class="btn btn-primary">Résérver</a><p>
                                            @else
                                                <p><a href="{{route('login')}}" class="btn btn-primary">Résérver</a><p>

                                            @endauth
                                            @else
                                            <h6 class="text-danger"> Réservé</h6>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                               
                            </div>
                            <hr>
                           
                        </div>
                    </div>
                </div>
         
        </section>
    </x-master>

</body>
</html>