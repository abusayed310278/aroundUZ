@extends('frontend.layouts.master_frontend')

@section('title', $post->title . ' - Blog - AroundUz')

@section('content')
    <div class="min-h-screen bg-gray-50">

        {{-- Breadcrumbs --}}
        @include('frontend.pages.blogs.partials.breadcrumbs')

        {{-- Hero Section --}}
        @include('frontend.pages.blogs.partials.hero')

        <div class="container mx-auto px-4 py-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                <!-- Main Content -->
                <div class="lg:col-span-2 space-y-6">

                    {{-- Blog Content --}}
                    @include('frontend.pages.blogs.partials.content')

                    {{-- Tags --}}
                    @include('frontend.pages.blogs.partials.tags')

                    {{-- Like Section --}}
                    @include('frontend.pages.blogs.partials.like-section')

                    {{-- Share --}}
                    @include('frontend.pages.blogs.partials.share')

                    {{-- Author Bio --}}
                    @include('frontend.pages.blogs.partials.author-bio')

                    {{-- Comments --}}
                    @include('frontend.pages.blogs.partials.comments')

                    {{-- Related Posts --}}
                    @include('frontend.pages.blogs.partials.related-posts')

                </div>

                <!-- Sidebar -->
                <div class="lg:col-span-1">
                    <div class="sticky top-24">
                        @include('frontend.pages.blogs.partials.sidebar')
                    </div>
                </div>

            </div>
        </div>

    </div>
@endsection
