<?php

namespace App\Http\Controllers;
use App\Models\publication;
use App\Models\commande;
use App\Http\Requests\CommandeStoreRequest;
use App\Http\Requests\UpdatecommandeRequest;

use DateTime;
use GuzzleHttp\Psr7\Request;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Auth;

class CommandeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {   
        return view('commandes.index')->with(['commandes'=>commande::all()]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($id)
{  
    $publication = Publication::findOrFail($id);
    return view('commandes.create')->with('publication', $publication);
}

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StorecommandeRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(CommandeStoreRequest $request)
    {   $this->validate($request,[
        // 'user_id'=>'required',
        'publication_id'=>'required',
        'dateL' =>'required',
        'dateR' =>'required',
    ]);
        $publication = Publication::findOrFail($request->publication_id);
        $dateReservation = new DateTime($request->dateL);
        $dateRetour = new DateTime($request->dateR);
        $jours = date_diff($dateReservation, $dateRetour);
        $prixTtc = $publication->prixj * $jours->format('%d');
        
        commande::create([
            'user_id' => Auth()->user()->getAuthIdentifier(),
            'publication_id' => $request->publication_id,
            'dateL' => $request->dateL,
            'dateR' => $request->dateR,
            'prixTTc' => $prixTtc, // Champ et valeur corrects
        ]);
        
        $publication->update(['despo' => 0]);
        
        return redirect()->route('publications')->with([
            'success' => 'Réservation ajoutée'
        ]);
    }
    /**
     * Display the specified resource.
     *
     * @param  \App\Models\commande  $commande
     * @return \Illuminate\Http\Response
     */
    public function show(commande $commande)
    {
        return view('commandes.index')->with('commande',$commande);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\commande  $commande
     * @return \Illuminate\Http\Response
     */
    public function edit(commande $commande)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdatecommandeRequest  $request
     * @param  \App\Models\commande  $commande
     * @return \Illuminate\Http\Response
     */
    public function update(UpdatecommandeRequest $request, commande $commande)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\commande  $commande
     * @return \Illuminate\Http\Response
     */
    public function destroy(commande $commande)
    {
        //
    }
}
