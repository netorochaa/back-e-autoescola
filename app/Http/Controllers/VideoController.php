<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Video;
use App\Models\VideoView;
use Illuminate\Http\Request;

class VideoController extends Controller
{
    public function categories()
    {
        return Category::where('type', 'practical_video')->get();
    }

    public function index(Category $category)
    {
        return $category->videos()->get();
    }

    public function markWatched(Request $request, Video $video)
    {
        VideoView::firstOrCreate([
            'user_id' => $request->user()->id,
            'video_id' => $video->id,
        ], [
            'watched_at' => now(),
        ]);

        return response()->json(['message' => 'Marked as watched']);
    }

    public function history(Request $request)
    {
        return $request->user()->videoViews()->with('video')->get();
    }
}
