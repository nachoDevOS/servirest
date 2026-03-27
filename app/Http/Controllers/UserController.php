<?php

namespace App\Http\Controllers;

use App\Models\Person;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    public function index(): Response
    {
        $users = User::with('person')
            ->latest()
            ->paginate(20);

        return Inertia::render('Users/Index', [
            'users' => $users,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'              => 'required|string|max:255',
            'email'             => 'required|email|unique:users,email',
            'password'          => 'required|string|min:8|confirmed',
            'role'              => 'required|in:admin,administrador,cashier',
            // Person fields
            'first_name'        => 'required|string|max:100',
            'paternal_surname'  => 'nullable|string|max:100',
            'ci'                => 'nullable|string|max:20',
            'phone'             => 'nullable|string|max:20',
        ]);

        DB::transaction(function () use ($request) {
            $person = Person::create([
                'ci'               => $request->ci,
                'first_name'       => $request->first_name,
                'middle_name'      => $request->middle_name,
                'paternal_surname' => $request->paternal_surname,
                'maternal_surname' => $request->maternal_surname,
                'phone'            => $request->phone,
                'email'            => $request->email,
                'status'           => 1,
            ]);

            User::create([
                'name'      => $request->name,
                'email'     => $request->email,
                'password'  => Hash::make($request->password),
                'role'      => $request->role,
                'person_id' => $person->id,
                'status'    => 1,
            ]);
        });

        return redirect()->route('users.index')->with('success', 'Usuario creado correctamente.');
    }

    public function update(Request $request, int $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => "required|email|unique:users,email,{$id}",
            'role'     => 'required|in:admin,administrador,cashier',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $data = [
            'name'  => $request->name,
            'email' => $request->email,
            'role'  => $request->role,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        if ($user->person && $request->filled('first_name')) {
            $user->person->update([
                'ci'               => $request->ci,
                'first_name'       => $request->first_name,
                'middle_name'      => $request->middle_name,
                'paternal_surname' => $request->paternal_surname,
                'maternal_surname' => $request->maternal_surname,
                'phone'            => $request->phone,
            ]);
        }

        return redirect()->route('users.index')->with('success', 'Usuario actualizado correctamente.');
    }

    public function destroy(int $id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('users.index')->with('success', 'Usuario eliminado correctamente.');
    }
}
