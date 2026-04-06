<?php

namespace App\Http\Controllers\Api;

use App\Models\Clinic;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ClinicController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'status' => 'required|in:Open,Closed,Busy',
            'clinic_name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'website' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:40',
            'email'=>'nullable|email|unique:clinics,email',
            'working_hours'=> 'required|string|max:255',
        ]);

        $clinic = Clinic::create($validated);

        return response()->json($clinic);
        
    }

    public function show(string $id)
    {
        $clinic = Clinic::with(['clinicUsers','images'])->findOrFail($id);

        $user_ids = $clinic->clinicUsers->pluck('id');

        $images = $clinic->images->map(function ($image) {
            return [
                'id' => $image->id,
                'preview' => $image->path,
            ];
        });

        return response()->json([
            'formData' => [
                'status' => $clinic->status,
                'clinic_name' => $clinic->clinic_name,
                'link' => $clinic->location,
                'address' => $clinic->address,
                'phone' => $clinic->phone,
                'email' => $clinic->email,
                'website' => $clinic->website,
                'working_hours' => $clinic->working_hours,
            ],
            'selectedUserIds' => $user_ids,
            'images' => $images,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $clinic = Clinic::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:Open,Closed,Busy',
            'clinic_name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'website' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:40',
            'email' => 'nullable|email|unique:clinics,email,' . $clinic->id,
            'working_hours' => 'required|string|max:255',
        ]);
        
        $clinic->update($validated);

        return response()->json($clinic);
    }

    public function destroy(string $id)
    {
        $clinic = Clinic::findOrFail($id);

        $clinic->delete();

        return response()->json([
            'id' => $clinic->id,
        ]);
    }
}
