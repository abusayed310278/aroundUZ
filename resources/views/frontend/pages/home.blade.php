@extends('frontend.layouts.master_frontend')

@section('title', 'Home - AroundUz Travel Portal')



@section('content')
    @include('frontend.sections.hero')
    @include('frontend.sections.hero-alternative')
    @include('frontend.sections.navigation-tabs')
    @include('frontend.sections.guides-section')
    @include('frontend.sections.agencies-section')
    @include('frontend.sections.top-agencies-section')
    @include('frontend.sections.trip-planner-banner')
    @include('frontend.sections.featured-destinations')
    @include('frontend.sections.blog-section')
    @include('frontend.sections.testimonials')
    @include('frontend.sections.how-it-works')
    @include('frontend.sections.cta-section')
@endsection
