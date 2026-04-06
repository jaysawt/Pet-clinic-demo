<?php

namespace App\Http\Controllers\Api;

use App\Models\Clinic;
use App\Models\Doctor;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ClinicDoctorController extends Controller
{
    public function getDoctors(Clinic $clinic){
        $doctors = $clinic->doctors()->get();
        return response()->json($doctors);
    }

    public function assignDoctor(Request $request, Clinic $clinic){

        $data = $request->validate([
            'doctor_id'   => 'required|integer|exists:doctors,id',
            'availability'=> 'required|string|max:255',
            'status'      => 'required|in:Available,Unavailable',
            'charges'     => 'nullable|integer',
        ]);

        if ($clinic->doctors()->where('doctor_id', $data['doctor_id'])->exists()) {
            return response()->json([
                'message' => 'Doctor already assigned to this clinic'
            ], 409);
        }

        $clinic->doctors()->syncWithoutDetaching([$data['doctor_id'] => [
            'availability' => $data['availability'],
            'status'       => $data['status'],
            'charges'      => $data['charges'],
            ]
        ]);

        $doctor = $clinic->doctors()
        ->where('doctors.id', $data['doctor_id'])
        ->first();

        return response()->json($doctor);
    }

    public function getDoctor(Clinic $clinic, Doctor $doctor) {
        $doctor = $clinic->doctors()
                     ->where('doctors.id', $doctor->id)
                     ->withPivot('availability', 'status', 'charges')
                     ->firstOrFail();
        return response()->json($doctor);
    }

    public function updateDoctor(Request $request, Clinic $clinic, Doctor $doctor) {
        $data = $request->validate([
            'availability'=> 'required|string|max:255',
            'status'      => 'required|in:Available,Unavailable',
            'charges'     => 'nullable|integer',
        ]);

        $clinic->doctors()->updateExistingPivot($doctor->id, [
            'availability' => $data['availability'],
            'status'       => $data['status'],
            'charges'      => $data['charges'],
        ]);

        $doctor = $clinic->doctors()->where('doctor_id', $doctor->id)->firstOrFail();

        return response()->json($doctor);
    }

    public function removeDoctor(Clinic $clinic, Doctor $doctor) {
        $clinic->doctors()->detach($doctor->id);

        return response()->json([
            'message' => 'Success',
            'name' => $doctor->name
        ]);
    }
}
