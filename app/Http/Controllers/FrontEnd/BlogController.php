<?php

namespace App\Http\Controllers\FrontEnd;

use App\Models\BlogCategory;
use App\Models\BlogComment;
use App\Models\BlogPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class BlogController extends Controller
{
    /**
     * Get blog posts for homepage (6 latest)
     */
    public function getLatestForHome()
    {
        return BlogPost::with(['author', 'category', 'tags'])
            ->published()
            ->latest('published_at')
            ->take(6)
            ->get();
    }

    /**
     * Load more blogs via AJAX (6 more)
     */
    public function loadMore(Request $request)
    {
        $offset = $request->get('offset', 6);

        $posts = BlogPost::with(['author', 'category', 'tags'])
            ->published()
            ->latest('published_at')
            ->skip($offset)
            ->take(6)
            ->get();

        // Add image existence flags for ImageHelper fallback in JavaScript
        $posts->each(function($post) {
            $post->cover_image_exists = $post->cover_image && Storage::disk('public')->exists($post->cover_image);
            $post->author->avatar_exists = $post->author->avatar && Storage::disk('public')->exists($post->author->avatar);
        });

        return response()->json([
            'posts' => $posts,
            'has_more' => BlogPost::published()->count() > ($offset + 6)
        ]);
    }

    /**
     * Show all blogs (paginated - 10 per page)
     */
    public function index(Request $request)
    {
        $query = BlogPost::with(['author', 'category', 'tags'])
            ->published()
            ->latest('published_at');

        // Filter by category
        if ($request->filled('category')) {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        // Filter by tag
        if ($request->filled('tag')) {
            $query->whereHas('tags', function($q) use ($request) {
                $q->where('slug', $request->tag);
            });
        }

        // Search
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                    ->orWhere('excerpt', 'like', '%' . $request->search . '%')
                    ->orWhere('content', 'like', '%' . $request->search . '%');
            });
        }

        $posts = $query->paginate(10)->withQueryString();
        $categories = BlogCategory::active()->withCount('posts')->get();
        $popularPosts = BlogPost::published()->orderBy('views_count', 'desc')->take(5)->get();

        return view('frontend.pages.blogs.list', compact('posts', 'categories', 'popularPosts'));
    }

    /**
     * Show single blog post
     */
    public function show($slug)
    {
        $post = BlogPost::with([
            'author',
            'category',
            'tags',
            'images',
            'comments' => function($q) {
                $q->whereNull('parent_id')->with(['user', 'replies.user'])->latest();
            },
            'likes.user'
        ])
            ->where('slug', $slug)
            ->published()
            ->firstOrFail();

        // Increment views
        $post->incrementViews();

        // Check if current user liked this post
        $userLiked = false;
        if (Auth::check()) {
            $userLiked = $post->likes()->where('user_id', Auth::id())->exists();
        }

        // Related posts
        $relatedPosts = BlogPost::published()
            ->where('id', '!=', $post->id)
            ->where('category_id', $post->category_id)
            ->latest('published_at')
            ->take(3)
            ->get();

        // Popular posts for sidebar
        $popularPosts = BlogPost::published()->orderBy('views_count', 'desc')->take(5)->get();

        // Categories for sidebar
        $categories = BlogCategory::active()->withCount('posts')->get();

        return view('frontend.pages.blogs.index', compact('post', 'relatedPosts', 'popularPosts', 'categories', 'userLiked'));
    }

    /**
     * Like a blog post
     */
    public function like(Request $request, $slug)
    {
        try {
            if (!Auth::check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please login to like posts'
                ], 401);
            }

            $post = BlogPost::where('slug', $slug)->firstOrFail();
            $user = Auth::user();

            // Check if already liked
            $existingLike = $post->likes()->where('user_id', $user->id)->first();

            if ($existingLike) {
                // Unlike
                $existingLike->delete();
                $post->decrement('likes_count');
                $liked = false;
            } else {
                // Like
                $post->likes()->create(['user_id' => $user->id]);
                $post->increment('likes_count');
                $liked = true;
            }

            // Get updated likes with users
            $likes = $post->fresh(['likes.user'])->likes;
            $likesCount = $likes->count();
            $likeText = $this->getLikeText($likes, $user);

            return response()->json([
                'success' => true,
                'liked' => $liked,
                'likes_count' => $likesCount,
                'like_text' => $likeText
            ]);
        } catch (\Exception $e) {
            Log::error('Blog like error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to update like'
            ], 500);
        }
    }

    /**
     * Comment on a blog post
     */
    public function comment(Request $request, $slug)
    {
        try {
            if (!Auth::check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please login to comment'
                ], 401);
            }

            $request->validate([
                'content' => 'required|string|min:3|max:1000'
            ]);

            $post = BlogPost::where('slug', $slug)->firstOrFail();

            $comment = $post->comments()->create([
                'user_id' => Auth::id(),
                'content' => $request->content,
                'status' => 'approved'
            ]);

            $post->increment('comments_count');

            // Load relationships
            $comment->load('user');

            // Generate HTML
            $html = view('frontend.pages.blogs.partials.comment-item', ['comment' => $comment, 'isReply' => false])->render();

            return response()->json([
                'success' => true,
                'comment' => $comment,
                'html' => $html
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->validator->errors()->first()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Blog comment error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to post comment'
            ], 500);
        }
    }

    /**
     * Reply to a comment
     */
    public function replyComment(Request $request, $id)
    {
        try {
            if (!Auth::check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please login to reply'
                ], 401);
            }

            $request->validate([
                'content' => 'required|string|min:3|max:1000'
            ]);

            $parentComment = BlogComment::findOrFail($id);

            $reply = BlogComment::create([
                'blog_post_id' => $parentComment->blog_post_id,
                'user_id' => Auth::id(),
                'parent_id' => $parentComment->id,
                'content' => $request->content,
                'status' => 'approved'
            ]);

            $post = $parentComment->post;
            $post->increment('comments_count');

            $reply->load('user');

            // Generate HTML
            $html = view('frontend.pages.blogs.partials.comment-item', ['comment' => $reply, 'isReply' => true])->render();

            return response()->json([
                'success' => true,
                'reply' => $reply,
                'html' => $html
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->validator->errors()->first()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Blog reply error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to post reply'
            ], 500);
        }
    }

    /**
     * Like a comment
     */
    public function likeComment(Request $request, $id)
    {
        try {
            if (!Auth::check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please login to like comments'
                ], 401);
            }

            $comment = BlogComment::findOrFail($id);
            $user = Auth::user();

            $existingLike = $comment->likes()->where('user_id', $user->id)->first();

            if ($existingLike) {
                $existingLike->delete();
                $comment->decrement('likes_count');
                $liked = false;
            } else {
                $comment->likes()->create(['user_id' => $user->id]);
                $comment->increment('likes_count');
                $liked = true;
            }

            return response()->json([
                'success' => true,
                'liked' => $liked,
                'likes_count' => $comment->fresh()->likes_count
            ]);
        } catch (\Exception $e) {
            Log::error('Comment like error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to update like'
            ], 500);
        }
    }

    /**
     * Get like text
     */
    private function getLikeText($likes, $currentUser)
    {
        $count = $likes->count();

        if ($count == 0) {
            return 'Be the first to like this';
        }

        $userLiked = $likes->where('user_id', $currentUser->id)->first();

        if ($count == 1) {
            return $userLiked ? 'You liked this' : '1 person liked this';
        }

        if ($userLiked) {
            return $count == 2 ? 'You and 1 other' : "You and " . ($count - 1) . " others";
        }

        return $count . ' people liked this';
    }
}
