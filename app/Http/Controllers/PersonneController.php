<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
class PersonneController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('users.login');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('users.register');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
    public function login()
    {
        return view('users.login');
    }
    public function auth(Request $request)
    {
        $this->validate($request, [ 'email' => 'required|email', 'password' => 'required', ]); 
        $user = User::where('email', $request->email)->first(); 
        if ($user && Hash::check($request->password, $user->password)) { 
            return redirect()->route('publications.index'); 
        } else { return redirect()->route('users.login')->with('error', 'Email ou mot de passe incorrect'); } }

        public function register(Request $request)
        {
            $this->validate($request, [
                'email' => 'required|email',
                'password' => 'required',
                'name' => 'required',
                'tel' => 'required',
                'ville' => 'required',
            ]);
        
            User::create([
                'email' => $request->email,
                'name' => $request->name,
                'password' => Hash::make($request->password),
                'tel' => $request->tel,
                'ville' => $request->ville,
            ]);
        
            return redirect()->route('users.login')->with('success', 'Compte créé');
        }
        
    public function logout(){
        auth()->logout();
        return redirect()->route('publications.index');
    }
}
