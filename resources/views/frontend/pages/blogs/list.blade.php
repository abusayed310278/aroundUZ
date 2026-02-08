@extends('frontend.layouts.master_frontend')

@section('title', 'Travel Blog - AroundUz')

@section('content')
    <div class="min-h-screen bg-gray-50">

        <!-- Header Section -->
        <section class="bg-gradient-to-br from-skyblue via-blue-400 to-cyan-500 text-white py-12 md:py-16">
            <div class="container mx-auto px-4">
                <div class="max-w-3xl">
                    <h1 class="text-3xl md:text-5xl font-bold mb-4">
                        <i class="fa-solid fa-newspaper mr-3"></i>
                        Travel Blog
                    </h1>
                    <p class="text-lg md:text-xl text-white/90">
                        Discover travel stories, tips, and insights from local experts and travelers
                    </p>
                </div>
            </div>
        </section>

        <!-- Filters & Search Section -->
        <section class="bg-white shadow-sm border-b sticky top-0 z-10">
            <div class="container mx-auto px-4 py-4">
                <form method="GET" action="{{ route('blogs.index') }}" class="flex flex-col md:flex-row gap-3">

                    <!-- Search -->
                    <div class="flex-1">
                        <div class="relative">
                            <i class="fa-solid fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                            <input
                                type="text"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Search blog posts..."
                                class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-skyblue focus:border-transparent">
                        </div>
                    </div>

                    <!-- Category Filter -->
                    <div class="w-full md:w-48">
                        <select name="category"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-skyblue focus:border-transparent">
                            <option value="">All Categories</option>
                            @foreach($categories as $cat)
                                <option
                                    value="{{ $cat->slug }}" {{ request('category') == $cat->slug ? 'selected' : '' }}>
                                    {{ $cat->name }} ({{ $cat->posts_count }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Apply Button -->
                    <button type="submit"
                            class="px-6 py-2 bg-skyblue text-white rounded-lg hover:bg-blue-500 transition-colors font-medium">
                        <i class="fa-solid fa-filter mr-2"></i>
                        Apply
                    </button>

                    <!-- Clear Filters -->
                    @if(request()->hasAny(['search', 'category', 'tag']))
                        <a href="{{ route('blogs.index') }}"
                           class="px-6 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors font-medium">
                            <i class="fa-solid fa-times mr-2"></i>
                            Clear
                        </a>
                    @endif
                </form>
            </div>
        </section>

        <!-- Results Section -->
        <section class="py-8 md:py-12">
            <div class="container mx-auto px-4">

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                    <!-- Main Content -->
                    <div class="lg:col-span-2">

                        <!-- Results Count -->
                        <div class="mb-6">
                            <p class="text-gray-600">
                                <span class="font-semibold text-gray-900">{{ $posts->total() }}</span> blog posts found
                                @if($posts->total() > 0)
                                    <span
                                        class="text-sm">(Showing {{ $posts->firstItem() }}-{{ $posts->lastItem() }})</span>
                                @endif
                            </p>
                        </div>

                        <!-- Blog Posts Grid -->
                        @if($posts->count() > 0)
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                                @foreach($posts as $post)
                                    @include('frontend.sections.blog-card', ['post' => $post])
                                @endforeach
                            </div>

                            <!-- Pagination -->
                            <div class="mt-8">
                                {{ $posts->links() }}
                            </div>
                        @else
                            <!-- Empty State -->
                            <div class="text-center py-16">
                                <i class="fa-solid fa-newspaper text-gray-300 text-6xl mb-4"></i>
                                <h3 class="text-xl font-semibold text-gray-700 mb-2">No Blog Posts Found</h3>
                                <p class="text-gray-500 mb-6">Try adjusting your filters or search terms</p>
                                <a href="{{ route('blogs.index') }}"
                                   class="inline-block px-6 py-3 bg-skyblue text-white rounded-lg hover:bg-blue-500 transition-colors">
                                    <i class="fa-solid fa-refresh mr-2"></i>
                                    View All Posts
                                </a>
                            </div>
                        @endif

                    </div>

                    <!-- Sidebar -->
                    <div class="lg:col-span-1">
                        <div class="sticky top-24">
                            @include('frontend.pages.blogs.partials.sidebar')
                        </div>
                    </div>

                </div>

            </div>
        </section>

    </div>
@endsection
