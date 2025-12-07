<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Question;
use App\Models\TestAttempt;
use Illuminate\Http\Request;

class TestController extends Controller
{
    public function categories()
    {
        return Category::where('type', 'theoretical')->get();
    }

    public function questions(Category $category)
    {
        return $category->questions()->with('answers')->inRandomOrder()->take(30)->get();
    }

    public function submit(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'score' => 'required|integer',
            'details' => 'nullable|array',
        ]);

        $attempt = TestAttempt::create([
            'user_id' => $request->user()->id,
            'category_id' => $request->category_id,
            'score' => $request->score,
            'details' => $request->details,
        ]);

        return response()->json($attempt, 201);
    }

    public function history(Request $request)
    {
        return $request->user()->testAttempts()->with('category')->latest()->get();
    }
}
