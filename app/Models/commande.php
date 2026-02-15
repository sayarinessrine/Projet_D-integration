<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class commande extends Model
{
    use HasFactory;
    protected $fillable=['user_id','publication_id','dateL','dateR','prixTTc'];
    public function user(){
        return $this->belongsTo(User::class);
    }
    public function publication(){
        return $this->hasOne(publication::class);
    }
 }
