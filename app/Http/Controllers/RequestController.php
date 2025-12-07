<?php

namespace App\Http\Controllers;

use App\Models\InstructorRequest;
use App\Models\Instructor;
use Illuminate\Http\Request;

class RequestController extends Controller
{
    public function store(Request $request, $instructorId)
    {
        $instructor = Instructor::findOrFail($instructorId);
        
        $instructorRequest = InstructorRequest::create([
            'user_id' => $request->user()->id,
            'instructor_id' => $instructor->id,
            'status' => 'PENDING',
            'contact_data' => [
                'name' => $request->user()->name,
                'email' => $request->user()->email,
                // Add phone if available in address_data or user table
            ]
        ]);

        // Notify instructor (email/notification)
        
        return response()->json($instructorRequest, 201);
    }

    public function index(Request $request)
    {
        $user = $request->user();
        if ($user->role === 'instructor') {
            return InstructorRequest::where('instructor_id', $user->instructor->id)
                ->with('user')
                ->latest()
                ->get();
        } else {
            return InstructorRequest::where('user_id', $user->id)
                ->with('instructor.user')
                ->latest()
                ->get();
        }
    }

    public function update(Request $request, $id)
    {
        $instructorRequest = InstructorRequest::findOrFail($id);
        
        // Authorization check
        $user = $request->user();
        if ($user->role === 'instructor' && $user->instructor->id !== $instructorRequest->instructor_id) {
            abort(403);
        }
        if ($user->role === 'student' && $user->id !== $instructorRequest->user_id) {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:PENDING,CONTACT_MADE,CONTACT_CONFIRMED,CANCELLED,AGENDADO,FINALIZADO'
        ]);

        // State machine logic
        // ... (Implement strict transitions if needed)

        $instructorRequest->update(['status' => $request->status]);

        return response()->json($instructorRequest);
    }
}
