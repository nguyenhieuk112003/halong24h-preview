<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $reviews = Review::with(['room', 'user', 'booking'])
            ->when($request->search, function ($q, $s) {
                $q->whereHas('user', fn($uq) => $uq->where('name', 'like', "%{$s}%"));
            })
            ->when($request->status === 'unseen', fn($q) => $q->where('seen', false))
            ->when($request->status === 'seen', fn($q) => $q->where('seen', true))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Admin/Reviews', [
            'reviews' => $reviews,
            'filters' => $request->only(['search', 'status']),
        ]);
    }

    public function approve(Review $review)
    {
        $review->update(['seen' => true]);

        return back()->with('success', 'Đã duyệt đánh giá!');
    }

    public function destroy(Review $review)
    {
        $review->delete();

        return back()->with('success', 'Đã xoá đánh giá!');
    }
}
