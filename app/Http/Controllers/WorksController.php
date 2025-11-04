<?php

namespace App\Http\Controllers;

use App\Models\works;
use Illuminate\Http\Request;

class WorksController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = works::with(['user', 'tags']);

        // Search by title, summary, or author
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('summary', 'like', "%{$search}%")
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by tags
        if ($request->has('tags') && !empty($request->tags)) {
            $tags = is_array($request->tags) ? $request->tags : [$request->tags];
            $query->whereHas('tags', function($tagQuery) use ($tags) {
                $tagQuery->whereIn('name', $tags);
            });
        }

        // Filter by status
        if ($request->has('status') && !empty($request->status)) {
            $query->where('status', $request->status);
        }

        // Filter by language
        if ($request->has('language') && !empty($request->language)) {
            $query->where('language', $request->language);
        }

        $works = $query->latest()->paginate(10)->withQueryString();

        // Get all available tags for filter dropdown
        $availableTags = \App\Models\Tags::select('name')->distinct()->get()->pluck('name');

        return view('works.index', compact('works', 'availableTags'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('works.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'summary' => 'nullable|string',
            'language' => 'nullable|string|max:50',
        ]);

        $work = works::create([
            'title' => $request->input('title'),
            'summary' => $request->input('summary'),
            'user_id' => auth()->id(),
            'language' => $request->input('language'),
            'status' => 'ongoing',
        ]);

        return redirect()->route('works.show', $work)->with('success', 'Work created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(works $work)
    {
        $work->load(['chapters', 'comments.user', 'tags', 'images']);
        return view('works.show', compact('work'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(works $work)
    {
        if ($work->user_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }
        return view('works.edit', compact('work'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, works $work)
    {
        if ($work->user_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'summary' => 'nullable|string',
            'language' => 'nullable|string|max:50',
            'status' => 'required|in:ongoing,completed,hiatus',
            'tags' => 'nullable|string',
        ]);

        $work->update([
            'title' => $request->input('title'),
            'summary' => $request->input('summary'),
            'language' => $request->input('language'),
            'status' => $request->input('status'),
        ]);

        // Handle tags
        if ($request->has('tags') && $request->tags !== null) {
            $tagNames = array_filter(array_map('trim', explode(',', $request->tags)));
            $tagIds = [];

            foreach ($tagNames as $tagName) {
                if (!empty($tagName)) {
                    $tag = \App\Models\Tags::firstOrCreate(['name' => $tagName], ['type' => 'user']);
                    $tagIds[] = $tag->id;
                }
            }

            $work->tags()->sync($tagIds);
        } else {
            $work->tags()->detach();
        }

        return redirect()->route('works.show', $work)->with('success', 'Work updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(works $work)
    {
        if ($work->user_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        // Delete associated images from storage
        foreach ($work->images as $image) {
            if (\Storage::disk('public')->exists($image->image_url)) {
                \Storage::disk('public')->delete($image->image_url);
            }
        }

        $work->delete();

        return redirect()->route('works.index')->with('success', 'Work deleted successfully!');
    }
}
