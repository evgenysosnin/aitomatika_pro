<?php

namespace App\Http\Controllers;

use App\Models\ProcessedArticle;
use App\Models\PostAfterOpenai;
use App\Models\PostForProduction;
use Illuminate\Http\Request;

class ProcessedArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = ProcessedArticle::with([
            'launch', 
            'contentSource.targetTgChannel',
            'postsAfterOpenai' => function($query) {
                $query->orderBy('created_at', 'desc');
            }])
            ->withCount(['postsAfterOpenai', 'productionPosts'])
            ->orderBy('created_at', 'desc');
        
        // Search functionality
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhereHas('postsAfterOpenai', function($subQuery) use ($request) {
                      $subQuery->where('title', 'like', '%' . $request->search . '%');
                  });
            });
        }
        
        // Filter by launch
        if ($request->has('launch_id') && $request->launch_id) {
            $query->where('launch_id', $request->launch_id);
        }
        
        $articles = $query->paginate(15);
        
        return view('processed-articles.index', compact('articles'));
    }

    /**
     * Display the specified resource.
     */
    public function show(ProcessedArticle $processedArticle)
    {
        $processedArticle->load([
            'launch',
            'contentSource.targetTgChannel',
            'postsAfterOpenai.productionPosts.creator' => function($query) {
                $query->orderBy('created_at', 'desc');
            }
        ]);
        
        return view('processed-articles.show', compact('processedArticle'));
    }

    /**
     * Soft delete a processed article and its related AI posts.
     */
    public function deleteProcessedArticle(ProcessedArticle $processedArticle)
    {
        // Soft delete all related AI posts first
        $processedArticle->postsAfterOpenai()->delete();
        
        // Then soft delete the processed article
        $processedArticle->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Статья и связанные AI посты успешно удалены.'
        ]);
    }
}
