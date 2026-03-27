<?php

namespace App\Http\Controllers;

use App\Models\Person;
use Illuminate\Http\Request;

class AjaxController extends Controller
{
    public function personList(Request $request)
    {
        $search = $request->get('q', '');

        $people = Person::where(function ($query) use ($search) {
            $query->where('ci', 'like', "%{$search}%")
                  ->orWhere('first_name', 'like', "%{$search}%")
                  ->orWhere('paternal_surname', 'like', "%{$search}%")
                  ->orWhere('maternal_surname', 'like', "%{$search}%")
                  ->orWhereRaw("CONCAT(first_name, ' ', paternal_surname) LIKE ?", ["%{$search}%"]);
        })
        ->whereNull('deleted_at')
        ->select('id', 'ci', 'first_name', 'middle_name', 'paternal_surname', 'maternal_surname', 'phone', 'email')
        ->limit(20)
        ->get()
        ->map(function ($person) {
            $person->full_name = trim("{$person->first_name} {$person->paternal_surname} {$person->maternal_surname}");
            return $person;
        });

        return response()->json($people);
    }

    public function personStore(Request $request)
    {
        $request->validate([
            'first_name'       => 'required|string|max:100',
            'paternal_surname' => 'nullable|string|max:100',
            'ci'               => 'nullable|string|max:20|unique:people,ci',
            'phone'            => 'nullable|string|max:20',
        ]);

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

        $person->full_name = trim("{$person->first_name} {$person->paternal_surname} {$person->maternal_surname}");

        return response()->json([
            'success' => true,
            'person'  => $person,
        ]);
    }
}
