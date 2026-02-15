<?php

use App\Http\Controllers\CommandeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProduitController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentRController;
use App\Http\Controllers\StudenttRController;
Use App\Http\Controllers\ProductsController;
use App\Http\Controllers\PublicationController;
use App\Http\Controllers\PersonneController;
use App\Http\Controllers\UsersController;
use Illuminate\Auth\Events\Login;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/l', function () {
    return view('welcome');
});
/*
Route::get('/users/{name}',function($name){
    if($name=='admin'){
return 'admin';
    }else{
        return 'user';
    }
});
Route::get('/home', function () {
    return view('home');});


    Route::get('/service', function () {
        return view('service');});



        Route::get('/users', function () {
            $username='ali';
            return view('users',compact('username'));
        });
        Route::get('/users',function(){
$name='nessrin';
$age=22;
return view('users',compact('name','age'));
        });
        Route::get('/expme1',function(){    
        return view('expme1', [
     'nom'=>'nesrin',
'prenom'=>'sayari',
'specialite'=>['tech','info','math']

]
        );
        });
        Route::get('/produis', function () {
            return view('produis');});*/

          
// Route::get('/',['App\Http\Controllers\ProductsController','createController']);
// Route::get('/{nom}/s', [ProductsController::class,'expme']);
// Route::get('/show', [ProductsController::class,'showProducts']);
// Route::get('/create', [ProductsController::class,'createController']);

/*Route::get('/student/create', [StudentController::class,'create']);
Route::get('/student', [StudentController::class,'student']);
Route::get('/student/update', [StudentController::class,'update']);
Route::get('/profile', function () {
    return view('profile');
    });
    Route::get('/settings', function () {
        return view('settings');
        });
Route::resource('/s', StudentRController::class);*/
// Route::get('/create', function () {
//     return view('create');});
    // Route::get('/student', function () {
    //     return view('student');});
    //     Route::get('/student/create', function () {
    //         return view('create');});
    //         Route::get('/student/update', function () {
    //             return view('update');});
    //             Route::get('/student', [StudentController::class,'student']);
    //             Route::get('/student/create', [StudentController::class,'create']);
    //             Route::get('/student/update', [StudentController::class,'update']);
// Route::resource('/student', StudenttRController::class);
// Route::resource('/profiles', StudentRController::class);
Route::resource('/publications',PublicationController::class);
Route::get('/', [PublicationController::class, 'index'])->name('publications');
Route::post('/', [PublicationController::class, 'index'])->name('publications.index');
Route::resource('/logi',UsersController::class);
// Route::get('/login/l','PersonneController@login')->name('users.login');
// Route::post('/login/auth','PersonneController@auth')->name('users.auth');
// Route::post('/logout','PersonneController@logout')->name('users.logout');
// Route::post('/register','PersonneController@register')->name('users.register');
// Route pour afficher le formulaire de connexion
Route::get('/login', [LoginController::class, 'show'])->name('login.show');
Route::post('/login', [LoginController::class, 'login'])->name('login');
Route::get('/logout', [LoginController::class, 'logout'])->name('login.logout');
// Route pour authentifier l'utilisateur
// Route::post('/auth', [UsersController::class, 'auth'])->name('users.auth');

// Route pour déconnecter l'utilisateur

// Route::get('/login', [UsersController::class, 'login'])->name('users.login');
// Route pour afficher la liste des utilisateurs (à remplacer par votre logique métier)
Route::get('/users', [UsersController::class, 'index'])->name('users.index');

// Route pour créer un nouvel utilisateur
Route::get('/register', [UsersController::class, 'create'])->name('users.register');

// Autres routes pour les actions
Route::post('/register', [UsersController::class, 'register'])->name('users.register');
Route::resource('/commandes',CommandeController::class);
// Route::post('/commandes', [CommandeController::class, 'store'])->name('commandes.store');
// Route pour créer un nouvel command
Route::get('/commandes/{id}/create', [CommandeController::class, 'create'])->name('commande.create');
// Route::resource('/produits',ProduitController::class);



