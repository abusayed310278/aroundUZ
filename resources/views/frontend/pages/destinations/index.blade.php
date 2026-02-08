@extends('frontend.layouts.master_frontend')

@section('title', $destination->name . ' - Destinations - AroundUz')

@section('content')
    <div class="min-h-screen bg-gray-50">

        {{-- Breadcrumbs --}}
        @include('frontend.pages.destinations.partials.breadcrumbs')

        {{-- Hero Section --}}
        @include('frontend.pages.destinations.partials.hero')

        <div class="container mx-auto px-4 py-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                <!-- Main Content -->
                <div class="lg:col-span-2 space-y-8">
                    @php
                        use App\Helpers\ImageHelper;
                        use Illuminate\Support\Str;
                    @endphp

                    {{-- About Section --}}
                    @include('frontend.pages.destinations.partials.about')

                    {{-- Highlights Section --}}
                    @include('frontend.pages.destinations.partials.highlights')

                    {{-- Local Guides Section --}}
                    @include('frontend.pages.destinations.partials.guides')

                    {{-- Travel Agencies Section --}}
                    @include('frontend.pages.destinations.partials.agencies')

                </div>

                {{-- Sidebar --}}
                @include('frontend.pages.destinations.partials.sidebar')

            </div>
        </div>

    </div>
@endsection
