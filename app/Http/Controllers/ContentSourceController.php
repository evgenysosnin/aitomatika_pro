<?php

namespace App\Http\Controllers;

use App\Models\ContentSource;
use App\Models\TargetTgChannel;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ContentSourceController extends Controller
{
    /**
     * Display a listing of content sources for a specific channel.
     */
    public function index(Request $request, TargetTgChannel $target_channel)
    {
        $query = $target_channel->contentSources()->orderBy('created_at', 'desc');
        
        // Search functionality
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('link', 'like', '%' . $request->search . '%');
            });
        }
        
        // Filter by type
        if ($request->has('type') && $request->type) {
            $query->where('type', $request->type);
        }
        
        // Filter by status
        if ($request->has('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }
        
        $sources = $query->paginate(10);
        
        if ($request->ajax()) {
            return response()->json([
                'html' => view('target-channels.partials.content-sources-list', compact('sources', 'target_channel'))->render(),
                'pagination' => $sources->links()->render()
            ]);
        }
        
        return view('target-channels.partials.content-sources-list', compact('sources', 'target_channel'));
    }

    /**
     * Store a newly created content source.
     */
    public function store(Request $request, TargetTgChannel $target_channel): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'link' => 'required|string|max:255',
            'type' => 'required|string|in:' . implode(',', array_keys(config('content_sources.types'))),
            'is_active' => 'boolean',
        ]);

        $source = $target_channel->contentSources()->create([
            'name' => $request->name,
            'link' => $request->link,
            'type' => $request->type,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Источник контента успешно создан.',
            'source' => $source
        ]);
    }

    /**
     * Show the form for editing the specified content source.
     */
    public function edit(ContentSource $content_source)
    {
        return response()->json([
            'source' => $content_source,
            'types' => config('content_sources.types')
        ]);
    }

    /**
     * Update the specified content source.
     */
    public function update(Request $request, ContentSource $content_source): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'link' => 'required|string|max:255',
            'type' => 'required|string|in:' . implode(',', array_keys(config('content_sources.types'))),
            'is_active' => 'boolean',
        ]);

        $content_source->update([
            'name' => $request->name,
            'link' => $request->link,
            'type' => $request->type,
            'is_active' => $request->boolean('is_active'),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Источник контента успешно обновлен.',
            'source' => $content_source
        ]);
    }

    /**
     * Remove the specified content source from storage.
     */
    public function destroy(ContentSource $content_source): JsonResponse
    {
        $content_source->delete();

        return response()->json([
            'success' => true,
            'message' => 'Источник контента успешно удален.'
        ]);
    }
}
