<?php

namespace App\Http\Controllers;

use App\Models\Images;
use Illuminate\Http\Request;

class ImagesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $workId = $request->query('work_id');
        $chapterId = $request->query('chapter_id');

        if ($workId) {
            $work = \App\Models\works::findOrFail($workId);
            if ($work->user_id !== auth()->id()) {
                abort(403, 'Unauthorized');
            }
            return view('images.create', compact('work', 'chapterId'));
        }

        abort(404);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'work_id' => 'required|exists:works,id',
            'chapter_id' => 'nullable|exists:chapters,id',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'caption' => 'nullable|string|max:255',
        ]);

        $work = \App\Models\works::findOrFail($request->work_id);
        if ($work->user_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        $imagePath = $request->file('image')->store('images', 'public');

        Images::create([
            'work_id' => $request->work_id,
            'chapter_id' => $request->chapter_id,
            'user_id' => auth()->id(),
            'image_url' => $imagePath,
            'caption' => $request->caption,
        ]);

        $redirectRoute = $request->chapter_id
            ? route('chapters.show', $request->chapter_id)
            : route('works.show', $request->work_id);

        return redirect($redirectRoute)->with('success', 'Image uploaded successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Images $images)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Images $images)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Images $images)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Images $image)
    {
        if ($image->user_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        // Delete image file from storage
        if (\Storage::disk('public')->exists($image->image_url)) {
            \Storage::disk('public')->delete($image->image_url);
        }

        $image->delete();

        $redirectRoute = $image->chapter_id
            ? route('chapters.show', $image->chapter_id)
            : route('works.show', $image->work_id);

        return redirect($redirectRoute)->with('success', 'Image deleted successfully!');
    }
}
