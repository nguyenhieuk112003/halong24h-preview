<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\Cruise;
use App\Models\Room;
use App\Models\TouristService;
use Inertia\Inertia;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $posts = BlogPost::with('category', 'tags')
            ->published()
            ->when($request->category, fn($q, $slug) => $q->whereHas('category', fn($q2) => $q2->where('slug', $slug)))
            ->when($request->tag, fn($q, $slug) => $q->whereHas('tags', fn($q2) => $q2->where('slug', $slug)))
            ->when($request->search, fn($q, $s) => $q->where('title', 'like', "%{$s}%"))
            ->orderByDesc('published_at')
            ->paginate(9)
            ->withQueryString();

        $featuredPosts = BlogPost::with('category')
            ->published()
            ->featured()
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        $categories = BlogCategory::withCount(['posts' => fn($q) => $q->published()])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return Inertia::render('Blog/Index', [
            'posts' => $posts,
            'featuredPosts' => $featuredPosts,
            'categories' => $categories,
            'filters' => $request->only(['search', 'category', 'tag']),
        ]);
    }

    public function show(BlogPost $blog)
    {
        if (!$blog->is_published) {
            abort(404);
        }

        $blog->load('category', 'tags');
        $blog->increment('views');

        // Related posts (same category)
        $relatedPosts = BlogPost::with('category')
            ->published()
            ->where('id', '!=', $blog->id)
            ->when($blog->blog_category_id, fn($q) => $q->where('blog_category_id', $blog->blog_category_id))
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        // Suggestions
        $suggestedRooms = $this->getSuggestedRooms();
        $suggestedCruises = $this->getSuggestedCruises();
        $suggestedServices = $this->getSuggestedServices();

        return Inertia::render('Blog/Show', [
            'post' => $blog,
            'relatedPosts' => $relatedPosts,
            'suggestedRooms' => $suggestedRooms,
            'suggestedCruises' => $suggestedCruises,
            'suggestedServices' => $suggestedServices,
        ]);
    }

    private function getSuggestedRooms(): array
    {
        try {
            return Room::with('images')
                ->where('status', true)
                ->inRandomOrder()
                ->limit(3)
                ->get()
                ->toArray();
        } catch (\Throwable $e) {
            return [];
        }
    }

    private function getSuggestedCruises(): array
    {
        try {
            return Cruise::where('is_active', true)
                ->inRandomOrder()
                ->limit(3)
                ->get()
                ->toArray();
        } catch (\Throwable $e) {
            return [];
        }
    }

    private function getSuggestedServices(): array
    {
        try {
            return TouristService::where('is_active', true)
                ->where('is_combo', true)
                ->inRandomOrder()
                ->limit(3)
                ->get()
                ->toArray();
        } catch (\Throwable $e) {
            return [];
        }
    }
}
