<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\InstructorRequest;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'request_id' => 'required|exists:instructor_requests,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string',
        ]);

        $instructorRequest = InstructorRequest::findOrFail($request->request_id);

        if ($instructorRequest->user_id !== $request->user()->id) {
            abort(403);
        }

        if (!in_array($instructorRequest->status, ['FINALIZADO', 'CANCELLED'])) {
            return response()->json(['message' => 'Cannot review incomplete request'], 400);
        }

        $review = Review::create([
            'request_id' => $request->request_id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        // Update instructor average rating
        $instructor = $instructorRequest->instructor;
        $avg = $instructor->requests()
            ->join('reviews', 'instructor_requests.id', '=', 'reviews.request_id')
            ->avg('reviews.rating');
        
        $instructor->update(['rating_avg' => $avg]);

        return response()->json($review, 201);
    }
}
