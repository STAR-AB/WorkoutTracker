<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Les utilisateurs, du plus récent au plus ancien, 10 par page
        $users = User::latest()->paginate(7);

        return view('clients', ['users' => $users]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // show the form to create a new user
        return view('users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'name'       => 'required|string|max:50',
            'email'      => 'required|email|unique:users',
            'password'   => 'required|min:8',
            'birth_date' => 'nullable|date',
            'role'       => 'required|in:user,admin',
        ]);

        // Le mot de passe est haché automatiquement grâce au cast 'hashed' dans User
        User::create($validate);

        return redirect()->route('clients')->with('success', 'Client ajouté avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = User::findOrFail($id);
        return view('users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // show the form to edit a user and pass the user data to update action with the given ID
        $user = User::findOrFail($id);
        return view('users.edit', ['user' => $user]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Update the user with the given ID coming from the edit form
        $user = User::findOrFail($id);
        $user->name = $request->input('name');
        $user->email = $request->input('email');
        if ($request->filled('password')) {
            $user->password = bcrypt($request->input('password'));
        }
        $user->save();

        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        // On ne peut pas supprimer son propre compte
        if ($user->id == auth()->id()) { // the id show an error but the id() is a method to get the user id to compare it 
            return back()->withErrors(['delete' => 'Tu ne peux pas supprimer ton propre compte.']);
        }

        $user->delete();

        return redirect()->route('clients')->with('success', 'Client supprimé.');
    }
}
