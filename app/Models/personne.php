<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
class personne extends Model
{
    use HasFactory,Notifiable;
    protected $fillable = [
        'name',
        'email',
        'password',
        'tel',
        'ville',
    ];
    protected $guarded = ['password','remember_token'] ;
    public function commands(){
        return $this->hasMany(commande::class)->orderBy("created_at","desc");
    }
    public static function p(){
        return auth()->user();
    }
    public function personne(){
        return $this->belongsTo(personne::class);
    }
}
