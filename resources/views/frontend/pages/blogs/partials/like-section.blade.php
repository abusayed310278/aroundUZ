<div class="bg-white rounded-xl shadow-sm p-6">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm text-gray-600" id="like-text">{{ $userLiked ? 'You and ' . ($post->likes_count - 1) . ' others' : $post->likes_count . ' people liked this' }}</p>
        </div>
        @auth
            <button onclick="toggleLike()"
                    id="like-btn"
                    class="flex items-center gap-2 px-6 py-3 rounded-lg font-medium transition-all {{ $userLiked ? 'bg-red-500 text-white' : 'bg-gray-100 text-gray-700 hover:bg-red-50 hover:text-red-500' }}">
                <i class="fa-{{ $userLiked ? 'solid' : 'regular' }} fa-heart" id="like-icon"></i>
                <span id="like-btn-text">{{ $userLiked ? 'Liked' : 'Like' }}</span>
            </button>
        @else
            <a href="{{ route('login') }}" class="flex items-center gap-2 px-6 py-3 bg-gray-100 text-gray-700 rounded-lg font-medium hover:bg-gray-200">
                <i class="fa-regular fa-heart"></i>
                Like
            </a>
        @endauth
    </div>
</div>

@auth
    @push('scripts')
        <script>
            async function toggleLike() {
                const btn = document.getElementById('like-btn');
                const icon = document.getElementById('like-icon');
                const text = document.getElementById('like-btn-text');
                const likeText = document.getElementById('like-text');

                btn.disabled = true;

                try {
                    const response = await fetch('{{ route("blogs.like", $post->slug) }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        }
                    });

                    const data = await response.json();

                    if (data.success) {
                        if (data.liked) {
                            icon.classList.remove('fa-regular');
                            icon.classList.add('fa-solid');
                            btn.classList.remove('bg-gray-100', 'text-gray-700');
                            btn.classList.add('bg-red-500', 'text-white');
                            text.textContent = 'Liked';
                        } else {
                            icon.classList.remove('fa-solid');
                            icon.classList.add('fa-regular');
                            btn.classList.remove('bg-red-500', 'text-white');
                            btn.classList.add('bg-gray-100', 'text-gray-700');
                            text.textContent = 'Like';
                        }
                        likeText.textContent = data.like_text;
                    }
                } catch (error) {
                    console.error('Error:', error);
                    alert('Failed to update like');
                }

                btn.disabled = false;
            }
        </script>
    @endpush
@endauth
