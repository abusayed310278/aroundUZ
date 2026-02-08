<div class="bg-white rounded-xl shadow-sm p-6 md:p-8">
    <h3 class="text-2xl font-bold text-gray-900 mb-6">
        Comments (<span id="comments-count">{{ $post->comments_count }}</span>)
    </h3>

    @auth
        <div class="mb-8">
            <textarea id="comment-text"
                      rows="4"
                      class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-skyblue focus:border-transparent"
                      placeholder="Share your thoughts..."></textarea>
            <button onclick="submitComment()"
                    id="submit-comment-btn"
                    class="mt-3 px-6 py-3 bg-skyblue text-white rounded-lg font-medium hover:bg-blue-500 transition-colors">
                <i class="fa-regular fa-comment mr-2"></i>
                Post Comment
            </button>
        </div>
    @else
        <div class="mb-8 p-6 bg-gray-50 rounded-lg text-center">
            <p class="text-gray-600 mb-3">Please login to leave a comment</p>
            <a href="{{ route('login') }}"
               class="inline-block px-6 py-3 bg-skyblue text-white rounded-lg font-medium hover:bg-blue-500 transition-colors">
                Login to Comment
            </a>
        </div>
    @endauth

    <div id="comments-list" class="space-y-6">
        @forelse($post->comments as $comment)
            @include('frontend.pages.blogs.partials.comment-item', ['comment' => $comment])
        @empty
            <div class="text-center py-8" id="no-comments-msg">
                <i class="fa-regular fa-comments text-gray-300 text-5xl mb-3"></i>
                <p class="text-gray-500">No comments yet. Be the first to comment!</p>
            </div>
        @endforelse
    </div>
</div>

@auth
    @push('scripts')
        <script>
            async function submitComment() {
                const textarea = document.getElementById('comment-text');
                const btn = document.getElementById('submit-comment-btn');
                const content = textarea.value.trim();

                if (!content) {
                    alert('Please write a comment');
                    return;
                }

                if (content.length < 3) {
                    alert('Comment must be at least 3 characters');
                    return;
                }

                btn.disabled = true;
                btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-2"></i>Posting...';

                try {
                    const response = await fetch('{{ route("blogs.comment", $post->slug) }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({content})
                    });

                    if (!response.ok) {
                        throw new Error('Server error: ' + response.status);
                    }

                    const data = await response.json();

                    if (data.success) {
                        // Remove no comments message if exists
                        const noCommentsMsg = document.getElementById('no-comments-msg');
                        if (noCommentsMsg) {
                            noCommentsMsg.remove();
                        }

                        // Add new comment to top
                        const commentsList = document.getElementById('comments-list');
                        commentsList.insertAdjacentHTML('afterbegin', data.html);

                        // Clear textarea
                        textarea.value = '';

                        // Update count
                        const countSpan = document.getElementById('comments-count');
                        countSpan.textContent = parseInt(countSpan.textContent) + 1;

                        // Success message
                        showSuccessMessage('Comment posted successfully!');
                    } else {
                        alert(data.message || 'Failed to post comment');
                    }
                } catch (error) {
                    console.error('Error:', error);
                    alert('Failed to post comment. Please try again.');
                }

                btn.disabled = false;
                btn.innerHTML = '<i class="fa-regular fa-comment mr-2"></i>Post Comment';
            }

            function showReplyForm(commentId) {
                // Hide all other reply forms first
                document.querySelectorAll('[id^="reply-form-"]').forEach(form => {
                    form.classList.add('hidden');
                });

                const form = document.getElementById(`reply-form-${commentId}`);
                form.classList.remove('hidden');
                document.getElementById(`reply-text-${commentId}`).focus();
            }

            function hideReplyForm(commentId) {
                document.getElementById(`reply-form-${commentId}`).classList.add('hidden');
            }

            async function submitReply(commentId) {
                const textarea = document.getElementById(`reply-text-${commentId}`);
                const content = textarea.value.trim();

                if (!content) {
                    alert('Please write a reply');
                    return;
                }

                if (content.length < 3) {
                    alert('Reply must be at least 3 characters');
                    return;
                }

                try {
                    const response = await fetch(`/blog/comment/${commentId}/reply`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({content})
                    });

                    if (!response.ok) {
                        throw new Error('Server error: ' + response.status);
                    }

                    const data = await response.json();

                    if (data.success) {
                        const repliesContainer = document.getElementById(`replies-${commentId}`);
                        repliesContainer.insertAdjacentHTML('beforeend', data.html);
                        textarea.value = '';
                        hideReplyForm(commentId);

                        // Update count
                        const countSpan = document.getElementById('comments-count');
                        countSpan.textContent = parseInt(countSpan.textContent) + 1;

                        showSuccessMessage('Reply posted successfully!');
                    } else {
                        alert(data.message || 'Failed to post reply');
                    }
                } catch (error) {
                    console.error('Error:', error);
                    alert('Failed to post reply. Please try again.');
                }
            }

            async function likeComment(commentId) {
                try {
                    const response = await fetch(`/blog/comment/${commentId}/like`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        }
                    });

                    if (!response.ok) {
                        throw new Error('Server error: ' + response.status);
                    }

                    const data = await response.json();

                    if (data.success) {
                        const likesSpan = document.getElementById(`comment-likes-${commentId}`);
                        likesSpan.textContent = data.likes_count > 0 ? data.likes_count : '';

                        const btn = document.getElementById(`comment-like-${commentId}`);
                        const icon = btn.querySelector('i');

                        if (data.liked) {
                            icon.classList.remove('fa-regular');
                            icon.classList.add('fa-solid');
                            btn.classList.add('text-red-500');
                        } else {
                            icon.classList.remove('fa-solid');
                            icon.classList.add('fa-regular');
                            btn.classList.remove('text-red-500');
                        }
                    }
                } catch (error) {
                    console.error('Error:', error);
                }
            }

            function showSuccessMessage(message) {
                const div = document.createElement('div');
                div.className = 'fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50';
                div.textContent = message;
                document.body.appendChild(div);

                setTimeout(() => {
                    div.remove();
                }, 3000);
            }
        </script>
    @endpush
@endauth
