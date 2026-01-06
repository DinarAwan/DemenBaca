<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CobaController extends Controller
{
     private $people = [
        ["id" => 1, "name" => "Budi", "age" => 20, "gender" => "male", "emial" => "budi@gmail.com", "Phone" => "081234567890", "address" => "Jl. Merdeka No.1"],
        ["id" => 2, "name" => "Siti", "age" => 22, "gender" => "female", "emial" => "siti@gmail.com", "Phone" => "089876543210", "address" => "Jl. Sudirman No.2"],
        ["id" => 3, "name" => "Andi", "age" => 25, "gender" => "male", "emial" => "Andi@gmail.com", "Phone" => "081298765432", "address" => "Jl. Thamrin No.3"],
    ];

    public function updatePeople(Request $request)
    {
        $id       = $request->input('id');
        $newName  = $request->input('name');
        $newAge   = $request->input('age');

        $people   = $this->people;

        foreach ($people as $index => $person) {

            if ($person["id"] == $id) {

                $people[$index]["name"] = $newName ?? $person["name"];
                $people[$index]["age"]  = $newAge  ?? $person["age"];

                $updatedPerson = $people[$index];

                unset($people[$index]);

                array_unshift($people, $updatedPerson);

                return response()->json([
                    "message" => "Data Updated",
                    "data"    => array_values($people)
                ]);
            }
        }

        return response()->json([
            "message" => "ID tidak ditemukan"
        ], 404);
    }
}
