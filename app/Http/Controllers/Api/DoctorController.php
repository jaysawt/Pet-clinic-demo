<?php
namespace App\Http\Controllers\Api;


use App\Models\Clinic;
use App\Models\Doctor;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;


class DoctorController extends Controller
{
    public function index()
    {
        return response()->json(Doctor::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'=> 'required|string|max:100',
            'speciality'=>'required|string|max:100',
            'experience'=>'required|string|max:100',
            'education'=>'required|string|max:100',
            'phone_number'=>'nullable|string|max:40',
            'image' => 'nullable|image|max:5120', //5MB
        ]);

        $doctor = Doctor::create($data);

        return response()->json($doctor);
    }

    public function show(string $id)
    {
        $doctor = Doctor::findOrFail($id);
        return response()->json($doctor);
    }

    public function update(Request $request, string $id)
    {
        $doctor = Doctor::findOrFail($id);
        $data = $request->validate([
            'name'=> 'required|string|max:100',
            'speciality'=>'required|string|max:100',
            'experience'=>'required|string|max:100',
            'education'=>'required|string|max:100',
            'phone_number'=>'nullable|string|max:40',
            'image' => 'nullable|image|max:5120', //5MB
        ]);
        
        $doctor->update($data);

        return response()->json($doctor);
    }

    public function destroy(string $id)
    {
        $doctor = Doctor::findOrFail($id);

        $doctor->delete();

        return response()->json($doctor);
    }
}
