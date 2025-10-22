<?php

namespace App\Http\Controllers;

use App\Models\TargetTgChannel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TargetTgChannelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = TargetTgChannel::orderBy('created_at', 'desc');
        
        // Search functionality
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%')
                  ->orWhere('link', 'like', '%' . $request->search . '%')
                  ->orWhere('channel_id', 'like', '%' . $request->search . '%')
                  ->orWhere('preview_name', 'like', '%' . $request->search . '%')
                  ->orWhere('preview_description', 'like', '%' . $request->search . '%')
                  ->orWhere('preview_link', 'like', '%' . $request->search . '%')
                  ->orWhere('preview_channel_id', 'like', '%' . $request->search . '%');
            });
        }
        
        // Filter by status
        if ($request->has('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }
        
        $channels = $query->withCount('contentSources')->paginate(15);
        
        return view('target-channels.index', compact('channels'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('target-channels.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'link' => 'nullable|string|max:255',
            'channel_id' => 'nullable|string|max:255',
            'is_active' => 'boolean',
            'preview_name' => 'nullable|string|max:255',
            'preview_description' => 'nullable|string',
            'preview_link' => 'nullable|string|max:255',
            'preview_channel_id' => 'nullable|string|max:255',
            'preview_is_active' => 'boolean',
        ]);

        TargetTgChannel::create([
            'name' => $request->name,
            'description' => $request->description,
            'link' => $request->link,
            'channel_id' => $request->channel_id,
            'is_active' => $request->boolean('is_active', true),
            'preview_name' => $request->preview_name,
            'preview_description' => $request->preview_description,
            'preview_link' => $request->preview_link,
            'preview_channel_id' => $request->preview_channel_id,
            'preview_is_active' => $request->boolean('preview_is_active', true),
        ]);

        return redirect()->route('target-channels.index')
            ->with('success', 'Канал успешно создан.');
    }

    /**
     * Display the specified resource.
     */
    public function show(TargetTgChannel $target_channel)
    {
        return view('target-channels.show', compact('target_channel'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TargetTgChannel $target_channel)
    {
        return view('target-channels.edit', compact('target_channel'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, TargetTgChannel $target_channel)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'link' => 'nullable|string|max:255',
            'channel_id' => 'nullable|string|max:255',
            'is_active' => 'boolean',
            'preview_name' => 'nullable|string|max:255',
            'preview_description' => 'nullable|string',
            'preview_link' => 'nullable|string|max:255',
            'preview_channel_id' => 'nullable|string|max:255',
            'preview_is_active' => 'boolean',
        ]);

        $target_channel->update([
            'name' => $request->name,
            'description' => $request->description,
            'link' => $request->link,
            'channel_id' => $request->channel_id,
            'is_active' => $request->boolean('is_active'),
            'preview_name' => $request->preview_name,
            'preview_description' => $request->preview_description,
            'preview_link' => $request->preview_link,
            'preview_channel_id' => $request->preview_channel_id,
            'preview_is_active' => $request->boolean('preview_is_active'),
        ]);

        return redirect()->route('target-channels.index')
            ->with('success', 'Канал успешно обновлен.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TargetTgChannel $target_channel)
    {
        $target_channel->delete();

        return redirect()->route('target-channels.index')
            ->with('success', 'Канал успешно удален.');
    }
}
