<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreBlogPostRequest;
use App\Http\Requests\Admin\UpdateBlogPostRequest;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\BlogPostTag;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $posts = BlogPost::with('category', 'tags')
            ->when($request->search, fn($q, $s) => $q->where('title', 'like', "%{$s}%"))
            ->when($request->category, fn($q, $v) => $q->where('blog_category_id', $v))
            ->when($request->status !== null && $request->status !== '', function ($q) use ($request) {
                if ($request->status === 'published') {
                    $q->where('is_published', true);
                } elseif ($request->status === 'draft') {
                    $q->where('is_published', false);
                } elseif ($request->status === 'featured') {
                    $q->where('is_featured', true);
                }
            })
            ->orderByDesc('created_at')
            ->paginate(5)
            ->withQueryString();

        return Inertia::render('Admin/Blog/Index', [
            'posts' => $posts,
            'categories' => BlogCategory::orderBy('sort_order')->get(),
            'filters' => $request->only(['search', 'category', 'status']),
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Blog/Form', [
            'post' => null,
            'categories' => BlogCategory::where('is_active', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function store(StoreBlogPostRequest $request)
    {
        $data = $request->validated();
        $tags = $data['tags'] ?? [];
        unset($data['tags']);

        $post = BlogPost::create($data);

        $this->syncTags($post, $tags);

        return redirect()->route('admin.blog.index')->with('success', 'Tạo bài viết thành công!');
    }

    public function edit(BlogPost $blog)
    {
        $blog->load('category', 'tags');

        return Inertia::render('Admin/Blog/Form', [
            'post' => $blog,
            'categories' => BlogCategory::where('is_active', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function update(UpdateBlogPostRequest $request, BlogPost $blog)
    {
        $data = $request->validated();
        $tags = $data['tags'] ?? [];
        unset($data['tags']);

        $blog->update($data);

        $this->syncTags($blog, $tags);

        return redirect()->route('admin.blog.edit', $blog)->with('success', 'Cập nhật bài viết thành công!');
    }

    public function destroy(BlogPost $blog)
    {
        $blog->delete();

        return redirect()->route('admin.blog.index')->with('success', 'Đã xoá bài viết!');
    }

    public function togglePublish(BlogPost $blog)
    {
        $blog->update([
            'is_published' => !$blog->is_published,
            'published_at' => !$blog->is_published ? now() : null,
        ]);

        return back()->with('success', $blog->is_published ? 'Đã xuất bản!' : 'Đã chuyển về bản nháp!');
    }

    private function syncTags(BlogPost $post, array $tagNames): void
    {
        $tagIds = [];
        foreach ($tagNames as $name) {
            $name = trim($name);
            if (!$name) continue;
            $tag = BlogPostTag::firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => ['vi' => $name, 'en' => $name]]
            );
            $tagIds[] = $tag->id;
        }
        $post->tags()->sync($tagIds);
    }
}
