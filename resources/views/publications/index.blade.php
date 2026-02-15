<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page d'accueil</title>
</head>
<body style="background: beige;">
    <x-master title="page d'accueil">
        <div class="row my-2 justify-content-center">
            <div class="col-md-6">
                <div class="card bg-light border border-primary">
                    <h3 class="card-header text-center">
                        Recherche
                    </h3>
                    <div class="card-body">
                        <form action="{{route('publications.index')}}" method="post">
                            @csrf
                            <div class="mb-1">
                                <label for="search" class="form-label">Recherche</label>
                                <input type="text" name="search"class="form-control" placeholder="recherche"value="{{old('search')}}"/>     
                            </div>
                            <div class="form-group text-center">
                                <button type="submit" class="btn btn-primary">Valider</button>
                            </div>
                        </form>
 
                    </div>
                </div>
            </div>
        </div>
        <section class="container my-5 ">
            <div class="row">
                <!-- Deux tiers pour toutes les publications -->
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title my-3 text-primary text-center">Tous les publications</h5>
                            <!-- Boucle pour afficher les publications -->
                            <!-- Votre code PHP ici -->
                            @foreach ($publications->chunk(3) as $chunk)
                            <div class="row mb-2">
                                @foreach ($chunk as $publication)
                                <div class="col-md-4 ">
                                    <div class="card">
                                        <img src="{{ $publication->image }}" class="card-img-top img-fluid" alt="{{ $publication->name }}">
                                        <div class="card-body">
                                            <h6 class="text-dark">
                                            <a style="text-align:center;text-decoration:none;" href="{{route('publications.show',$publication->id)}}">plus...</a></h6>
                                            <hr>
                                            <p class="card-title">{{ $publication->name }}</p>
                                            <p class="text-primary">Prix Journée : {{ $publication->prixj }} dt</p>
                                            @if($publication->despo)
                                            <h6 class="text-success"> Disponible</h6>
                                            @else
                                            <h6 class="text-danger"> Réservé</h6>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            <hr>
                            @endforeach
                        </div>
                    </div>
                </div>
             
        </section>
    </x-master>

</body>
</html>