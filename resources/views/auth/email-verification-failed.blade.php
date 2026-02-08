@extends('frontend.layouts.master_frontend')

@section('title', 'Verification Failed - AroundUz')

@section('content')
    <section class="py-12 md:py-20 bg-gradient-to-br from-red-50 via-orange-50 to-yellow-50">
        <div class="container mx-auto px-4">
            <div class="max-w-xl mx-auto">

                <!-- Error Card -->
                <div class="bg-white rounded-2xl shadow-2xl border border-gray-100 overflow-hidden">
                    <!-- Header -->
                    <div class="bg-gradient-to-r from-red-500 to-orange-500 px-6 py-12 text-center">
                        <div class="w-24 h-24 bg-white rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fa-solid fa-triangle-exclamation text-5xl text-red-500"></i>
                        </div>
                        <h2 class="text-3xl font-bold text-white mb-2">Verification Failed</h2>
                        <p class="text-red-100">We couldn't verify your email</p>
                    </div>

                    <!-- Content -->
                    <div class="p-8 text-center">
                        <div class="mb-8">
                            <p class="text-gray-700 text-lg mb-4">
                                {{ $message ?? 'The verification link is invalid or has expired.' }}
                            </p>
                            <p class="text-gray-600">
                                Please return to the registration page and request a new verification link.
                            </p>
                        </div>

                        <!-- Action Button -->
                        <a href="{{ route('register') }}"
                           class="inline-block w-full bg-gradient-to-r from-skyblue to-blue-500 text-white py-4 rounded-lg font-semibold hover:shadow-lg transition-all duration-300">
                            <i class="fa-solid fa-arrow-left mr-2"></i>Back to Registration
                        </a>

                        <!-- Help Link -->
                        <div class="mt-6 pt-6 border-t border-gray-200">
                            <p class="text-sm text-gray-600 mb-3">
                                Need help?
                            </p>
                            <a href="mailto:support@arounduz.com" class="text-skyblue font-semibold hover:underline">
                                <i class="fa-solid fa-envelope mr-1"></i>Contact Support
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection
