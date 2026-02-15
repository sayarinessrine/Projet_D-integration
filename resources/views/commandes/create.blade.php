<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription...</title>
</head>
<body style="background: beige;">
    <x-master title="page d'accueil">
        <section class="container my-0 ">
            <div class="row justify-content-center">
                <div class="col-md-8 mx_auto">
                    <div class="card border border-primary shadow-sm">
                        <h3 class="card-header">Reserver</h3>
                       <div class="card-body">
                        <form action="{{route('commandes.store')}}" method="post">
                            @csrf
                            <div class="form-group">
                                <label>Date Début</label>
                                <input type="date" name="dateL"class="form-control" placeholder="Date Début..."/>     
                            </div>
                            <div class="form-group">
                                <label>Date Fin</label>
                                <input type="date" name="dateR"class="form-control" placeholder="Date Fin..."/>
                                <input type="hidden" name="publication_id" value="{{$publication->id}}">     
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