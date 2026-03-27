<?php

namespace App\Http\Controllers;

use App\Models\Person;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PersonController extends Controller
{
    public function index(): Response
    {
        $people = Person::latest()->paginate(20);

        return Inertia::render('People/Index', [
            'people' => $people,
        ]);
    }

    public function list(Request $request)
    {
        $search = $request->get('q', '');

        $people = Person::where(function ($query) use ($search) {
            $query->where('ci', 'like', "%{$search}%")
                  ->orWhere('first_name', 'like', "%{$search}%")
                  ->orWhere('paternal_surname', 'like', "%{$search}%")
                  ->orWhere('maternal_surname', 'like', "%{$search}%");
        })
        ->whereNull('deleted_at')
        ->select('id', 'ci', 'first_name', 'middle_name', 'paternal_surname', 'maternal_surname', 'phone')
        ->limit(15)
        ->get();

        return response()->json($people);
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name'        => 'required|string|max:100',
            'paternal_surname'  => 'nullable|string|max:100',
            'maternal_surname'  => 'nullable|string|max:100',
            'ci'                => 'nullable|string|max:20|unique:people,ci',
            'birth_date'        => 'nullable|date',
            'phone'             => 'nullable|string|max:20',
            'email'             => 'nullable|email|max:100',
            'gender'            => 'nullable|string',
            'address'           => 'nullable|string',
        ]);

        Person::create([
            'ci'               => $request->ci,
            'first_name'       => $request->first_name,
            'middle_name'      => $request->middle_name,
            'paternal_surname' => $request->paternal_surname,
            'maternal_surname' => $request->maternal_surname,
            'birth_date'       => $request->birth_date,
            'email'            => $request->email,
            'phone'            => $request->phone,
            'address'          => $request->address,
            'gender'           => $request->gender,
            'status'           => 1,
        ]);

        return redirect()->route('people.index')->with('success', 'Persona registrada correctamente.');
    }

    public function update(Request $request, int $id)
    {
        $person = Person::findOrFail($id);

        $request->validate([
            'first_name'       => 'required|string|max:100',
            'paternal_surname' => 'nullable|string|max:100',
            'maternal_surname' => 'nullable|string|max:100',
            'ci'               => "nullable|string|max:20|unique:people,ci,{$id}",
            'birth_date'       => 'nullable|date',
            'phone'            => 'nullable|string|max:20',
            'email'            => 'nullable|email|max:100',
            'gender'           => 'nullable|string',
            'address'          => 'nullable|string',
        ]);

        $person->update([
            'ci'               => $request->ci,
            'first_name'       => $request->first_name,
            'middle_name'      => $request->middle_name,
            'paternal_surname' => $request->paternal_surname,
            'maternal_surname' => $request->maternal_surname,
            'birth_date'       => $request->birth_date,
            'email'            => $request->email,
            'phone'            => $request->phone,
            'address'          => $request->address,
            'gender'           => $request->gender,
        ]);

        return redirect()->route('people.index')->with('success', 'Persona actualizada correctamente.');
    }
}
