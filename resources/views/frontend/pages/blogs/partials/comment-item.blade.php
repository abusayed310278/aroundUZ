@php
    use App\Helpers\ImageHelper;
    $isReply = $isReply ?? false;
@endphp

<div class="comment-item {{ $isReply ? 'ml-12' : '' }}" id="comment-{{ $comment->id }}">
    <div class="flex gap-3">
        <img src="{{ ImageHelper::getAvatarUrl($comment->user->avatar, $comment->user->name, $comment->user->role ?? 'user') }}"
             alt="{{ $comment->user->name }}"
             class="w-10 h-10 rounded-full flex-shrink-0">

        <div class="flex-1">
            <div class="bg-gray-50 rounded-lg p-4">
                <div class="flex items-center justify-between mb-2">
                    <h5 class="font-semibold text-gray-900">{{ $comment->user->name }}</h5>
                    <span class="text-xs text-gray-500">{{ $comment->created_at->diffForHumans() }}</span>
                </div>
                <p class="text-gray-700">{{ $comment->content }}</p>
            </div>

            <!-- Action Buttons - SHOW ON ALL COMMENTS -->
            <div class="flex items-center gap-4 mt-2 text-sm">
                @auth
                    <button onclick="likeComment({{ $comment->id }})"
                            class="flex items-center gap-1 text-gray-600 hover:text-red-500 transition-colors"
                            id="comment-like-{{ $comment->id }}">
                        <i class="fa-regular fa-heart"></i>
                        <span id="comment-likes-{{ $comment->id }}">{{ $comment->likes_count > 0 ? $comment->likes_count : '' }}</span>
                    </button>

                    <!-- SHOW REPLY BUTTON ON ALL COMMENTS (removed !$isReply check) -->
                    <button onclick="showReplyForm({{ $comment->id }})" class="text-gray-600 hover:text-skyblue transition-colors">
                        <i class="fa-regular fa-comment mr-1"></i>Reply
                    </button>
                @else
                    <span class="text-gray-500 text-xs">
                        <i class="fa-regular fa-heart mr-1"></i>{{ $comment->likes_count }}
                    </span>
                @endauth
            </div>

            <!-- Reply Form (FOR ALL COMMENTS) -->
            <div id="reply-form-{{ $comment->id }}" class="hidden mt-3">
                <div class="flex gap-2">
                    <img src="{{ ImageHelper::getAvatarUrl(auth()->user()->avatar ?? null, auth()->user()->name, auth()->user()->role ?? 'user') }}"
                         alt="{{ auth()->user()->name }}"
                         class="w-8 h-8 rounded-full flex-shrink-0">
                    <div class="flex-1">
                        <textarea id="reply-text-{{ $comment->id }}"
                                  rows="2"
                                  class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-skyblue focus:border-transparent"
                                  placeholder="Write a reply..."></textarea>
                        <div class="flex gap-2 mt-2">
                            <button onclick="submitReply({{ $comment->id }})"
                                    class="px-4 py-2 bg-skyblue text-white rounded-lg hover:bg-blue-500 transition-colors text-sm">
                                Post Reply
                            </button>
                            <button onclick="hideReplyForm({{ $comment->id }})"
                                    class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors text-sm">
                                Cancel
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Replies Container (FOR ALL COMMENTS) -->
            <div id="replies-{{ $comment->id }}" class="mt-4 space-y-3">
                @if(isset($comment->replies))
                    @foreach($comment->replies as $reply)
                        @include('frontend.pages.blogs.partials.comment-item', ['comment' => $reply, 'isReply' => true])
                    @endforeach
                @endif
            </div>
        </div>
    </div>
</div>
