<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Instructor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class InstructorController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'document_front_photo' => 'required|image|max:30720', // 30MB max
            'document_back_photo' => 'required|image|max:30720',
            'selfie_photo' => 'required|image|max:30720',
            'bio' => 'nullable|string',
            'whatsapp' => 'nullable|string',
            'cities' => 'nullable|json', // or array if casted
        ]);

        // Create User
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'instructor',
        ]);

        // Handle File Uploads
        $documentFrontPath = $request->file('document_front_photo')->store('documents', 'public');
        $documentBackPath = $request->file('document_back_photo')->store('documents', 'public');
        $selfiePath = $request->file('selfie_photo')->store('selfies', 'public');

        // Create Instructor Profile
        $instructor = Instructor::create([
            'user_id' => $user->id,
            'document_front_photo_path' => $documentFrontPath,
            'document_back_photo_path' => $documentBackPath,
            'selfie_photo_path' => $selfiePath,
            'is_verified' => false, // Pending approval
            'bio' => $request->bio,
            'whatsapp' => $request->whatsapp,
            'cities' => $request->cities,
        ]);

        return response()->json([
            'message' => 'Registration successful. Your profile is pending approval.',
            'user' => $user
        ], 201);
    }

    public function index(Request $request)
    {
        $query = Instructor::with('user')->where('is_verified', true);

        if ($request->has('city')) {
            // JSON search for city
            $query->whereJsonContains('cities', $request->city);
        }

        return $query->paginate(20);
    }

    public function show($id)
    {
        return Instructor::with('user')->findOrFail($id);
    }

    public function me(Request $request)
    {
        return $request->user()->instructor;
    }

    public function update(Request $request)
    {
        $instructor = $request->user()->instructor;
        
        $request->validate([
            'bio' => 'nullable|string',
            'whatsapp' => 'nullable|string',
            'cities' => 'nullable|array',
            'plans' => 'nullable|array',
        ]);

        $instructor->update($request->only(['bio', 'whatsapp', 'cities', 'plans']));

        return response()->json($instructor);
    }
}

