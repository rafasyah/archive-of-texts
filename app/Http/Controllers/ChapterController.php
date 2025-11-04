<?php

namespace App\Http\Controllers;

use App\Models\Chapter;
use Illuminate\Http\Request;

class ChapterController extends Controller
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
        $work = \App\Models\works::findOrFail($workId);
        return view('chapters.create', compact('work'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'work_id' => 'required|exists:works,id',
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'chapter_number' => 'nullable|integer|min:1',
        ]);

        $chapter = Chapter::create([
            'work_id' => $request->input('work_id'),
            'title' => $request->input('title'),
            'content' => $request->input('content'),
            'chapter_number' => $request->input('chapter_number'),
        ]);

        return redirect()->route('works.show', $chapter->work_id)->with('success', 'Chapter created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Chapter $chapter)
    {
        $chapter->load(['work', 'images']);
        return view('chapters.show', compact('chapter'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Chapter $chapter)
    {
        if ($chapter->work->user_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }
        return view('chapters.edit', compact('chapter'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Chapter $chapter)
    {
        if ($chapter->work->user_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'chapter_number' => 'nullable|integer|min:1',
        ]);

        $chapter->update([
            'title' => $request->input('title'),
            'content' => $request->input('content'),
            'chapter_number' => $request->input('chapter_number'),
        ]);

        return redirect()->route('chapters.show', $chapter)->with('success', 'Chapter updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Chapter $chapter)
    {
        if ($chapter->work->user_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        // Delete associated images from storage
        foreach ($chapter->images as $image) {
            if (\Storage::disk('public')->exists($image->image_url)) {
                \Storage::disk('public')->delete($image->image_url);
            }
        }

        $chapter->delete();

        return redirect()->route('works.show', $chapter->work)->with('success', 'Chapter deleted successfully!');
    }
}
