<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login...</title>
    <style>

</head>
<body style="background: beige;">
    <x-master title="page d'accueil">
        <section class="container my-0 ">
            <div class="row justify-content-center">
                <div class="col-md-8 mx_auto">
                    <div class="card border border-primary shadow-sm">
                        <h3 class="card-header">Connexion</h3>
                       <div class="card-body">
                        <form action="{{route('users.auth')}}" method="post">
                            @csrf
                            <div class="form-group">
                                <label for="email">email</label>
                                <input type="email" name="email"class="form-control" placeholder="Email..." value="{{old('email')}}"/> 
                                @error('email')
                                    {{$message}}
                                @enderror    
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