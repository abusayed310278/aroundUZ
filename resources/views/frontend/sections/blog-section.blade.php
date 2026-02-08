<!-- Blog Section -->
<section id="blog-section" class="py-12 md:py-20 bg-white">
    <div class="container mx-auto px-4 lg:px-6">
        <div class="text-center mb-12 md:mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Travel Stories & Insights</h2>
            <p class="text-lg md:text-xl text-gray-600 max-w-3xl mx-auto">
                Discover the hidden gems of Uzbekistan through our curated travel blog posts from local experts and seasoned travelers.
            </p>
        </div>

        <!-- Blog Posts Grid -->
        <div id="blog-posts-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
            @forelse($latestBlogs as $post)
                @include('frontend.sections.blog-card', ['post' => $post])
            @empty
                <div class="col-span-full text-center py-12">
                    <i class="fa-solid fa-newspaper text-gray-300 text-6xl mb-4"></i>
                    <p class="text-gray-500 text-lg">No blog posts available yet</p>
                    <p class="text-gray-400 text-sm mt-2">Check back soon for travel stories!</p>
                </div>
            @endforelse
        </div>

        <!-- Action Buttons -->
        @if($latestBlogs->count() > 0)
            <div class="text-center mt-8 md:mt-12 space-y-4">
                <button id="load-more-btn" onclick="loadMoreBlogs()" class="bg-gray-100 text-gray-700 px-6 md:px-8 py-3 rounded-lg font-medium hover:bg-gray-200 transition-colors">
                    <i class="fa-solid fa-plus mr-2"></i>Load More Posts
                </button>

                <div>
                    <a href="{{ route('blogs.index') }}" class="text-skyblue hover:underline font-medium inline-flex items-center gap-2">
                        View All Blog Posts
                        <i class="fa-solid fa-arrow-right text-sm"></i>
                    </a>
                </div>
            </div>
        @endif
    </div>
</section>

@push('scripts')
    <script>
        let blogOffset = 6;
        let hasMoreBlogs = true;

        async function loadMoreBlogs() {
            if (!hasMoreBlogs) return;

            const btn = document.getElementById('load-more-btn');
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-2"></i>Loading...';

            try {
                const response = await fetch(`{{ route('blogs.loadMore') }}?offset=${blogOffset}`);
                const data = await response.json();

                const grid = document.getElementById('blog-posts-grid');

                data.posts.forEach(post => {
                    const card = createBlogCard(post);
                    grid.insertAdjacentHTML('beforeend', card);
                });

                blogOffset += 6;
                hasMoreBlogs = data.has_more;

                if (!hasMoreBlogs) {
                    btn.innerHTML = '<i class="fa-solid fa-check mr-2"></i>All Posts Loaded';
                    btn.disabled = true;
                    btn.classList.add('opacity-50', 'cursor-not-allowed');
                } else {
                    btn.innerHTML = '<i class="fa-solid fa-plus mr-2"></i>Load More Posts';
                    btn.disabled = false;
                }
            } catch (error) {
                console.error('Error loading blogs:', error);
                btn.innerHTML = '<i class="fa-solid fa-exclamation mr-2"></i>Error Loading';
                btn.classList.add('bg-red-100', 'text-red-700');

                setTimeout(() => {
                    btn.innerHTML = '<i class="fa-solid fa-plus mr-2"></i>Load More Posts';
                    btn.classList.remove('bg-red-100', 'text-red-700');
                    btn.disabled = false;
                }, 3000);
            }
        }

        function createBlogCard(post) {
            const authorRole = post.author.role == 'guide' ? 'Local Guide' :
                post.author.role == 'agency' ? 'Travel Agency' :
                    post.author.role == 'admin' ? 'AroundUz Team' : 'Traveler';

            // Use ImageHelper logic for cover image
            const coverImage = post.cover_image && post.cover_image_exists ?
                `/storage/${post.cover_image}` :
                'https://images.unsplash.com/photo-1604329760661-e71dc83f8f26?w=800';

            // Use ImageHelper logic for avatar with role-based color
            const roleColors = {
                'guide': '0ea5e9',
                'agency': '0ea5e9',
                'admin': 'FF6B6B',
                'user': '87CEEB'
            };
            const avatarColor = roleColors[post.author.role] || '87CEEB';

            const authorAvatar = post.author.avatar && post.author.avatar_exists ?
                `/storage/${post.author.avatar}` :
                `https://ui-avatars.com/api/?name=${encodeURIComponent(post.author.name)}&background=${avatarColor}&color=fff&size=400`;

            return `
        <article class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-xl transition-all duration-300 group">
            <div class="relative overflow-hidden">
                <img class="w-full h-56 md:h-64 object-cover group-hover:scale-110 transition-transform duration-500"
                     src="${coverImage}"
                     alt="${post.title}"
                     loading="lazy" />
                <div class="absolute top-4 left-4 ${post.category.color || 'bg-skyblue'} text-white px-3 py-1 rounded-full text-sm font-medium">
                    ${post.category.name}
                </div>
            </div>

            <div class="p-6">
                <div class="flex items-center space-x-3 md:space-x-4 mb-3">
                    <img src="${authorAvatar}"
                         alt="${post.author.name}"
                         class="w-10 h-10 rounded-full"
                         loading="lazy">
                    <div>
                        <p class="font-medium text-gray-900 text-sm">${post.author.name}</p>
                        <p class="text-xs text-gray-500">${authorRole}</p>
                    </div>
                </div>

                <h3 class="text-lg md:text-xl font-bold text-gray-900 mb-3 hover:text-skyblue transition-colors line-clamp-2">
                    <a href="/blog/${post.slug}">${post.title}</a>
                </h3>

                <p class="text-sm md:text-base text-gray-600 mb-4 line-clamp-3">
                    ${post.excerpt}
                </p>

                <div class="flex items-center justify-between">
                    <span class="text-xs md:text-sm text-gray-500">
                        <i class="fa-regular fa-calendar mr-1"></i>
                        ${formatDate(post.published_at)}
                    </span>
                    <a href="/blog/${post.slug}" class="text-skyblue font-medium hover:underline cursor-pointer text-sm md:text-base flex items-center gap-1">
                        Read More
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>
                </div>
            </div>
        </article>
    `;
        }

        function formatDate(dateString) {
            const date = new Date(dateString);
            return date.toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' });
        }
    </script>
@endpush

@push('styles')
    <style>
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .line-clamp-3 {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
@endpush
