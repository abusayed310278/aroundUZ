@extends('frontend.layouts.master_frontend')

@section('title', 'Awaiting Approval - AroundUz')

@section('content')
    <section class="py-12 md:py-20 bg-gradient-to-br from-blue-50 via-cyan-50 to-indigo-100">
        <div class="container mx-auto px-4">
            <div class="max-w-2xl mx-auto">

                <!-- Success Card -->
                <div class="bg-white rounded-2xl shadow-2xl border border-gray-100 overflow-hidden">
                    <!-- Header -->
                    <div class="bg-gradient-to-r from-green-500 to-green-600 px-6 py-12 text-center">
                        <div
                            class="w-24 h-24 bg-white rounded-full flex items-center justify-center mx-auto mb-4 animate-bounce">
                            <i class="fa-solid fa-check text-5xl text-green-500"></i>
                        </div>
                        <h2 class="text-3xl font-bold text-white mb-2">Profile Submitted!</h2>
                        <p class="text-green-100">Thank you for completing your profile</p>
                    </div>

                    <!-- Content -->
                    <div class="p-8 text-center">
                        <div class="mb-8">
                            <i class="fa-solid fa-hourglass-half text-6xl text-yellow-500 mb-4"></i>
                            <h3 class="text-2xl font-bold text-gray-900 mb-3">Your Profile is Under Review</h3>
                            <p class="text-gray-600 leading-relaxed">
                                Our admin team is reviewing your {{ $user->hasRole('guide') ? 'guide' : 'agency' }}
                                profile.
                                This typically takes <strong>24-48 hours</strong>.
                            </p>
                        </div>

                        <!-- Timeline -->
                        <div class="bg-blue-50 rounded-lg p-6 mb-8">
                            <h4 class="font-semibold text-gray-900 mb-4 flex items-center justify-center">
                                <i class="fa-solid fa-clock text-skyblue mr-2"></i>
                                What Happens Next?
                            </h4>
                            <div class="space-y-4 text-left">
                                <div class="flex items-start">
                                    <div
                                        class="w-8 h-8 bg-skyblue rounded-full flex items-center justify-center flex-shrink-0 mr-3">
                                        <span class="text-white font-bold text-sm">1</span>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-900">Admin Reviews Your Profile</p>
                                        <p class="text-sm text-gray-600">We verify your information and documents</p>
                                    </div>
                                </div>
                                <div class="flex items-start">
                                    <div
                                        class="w-8 h-8 bg-skyblue rounded-full flex items-center justify-center flex-shrink-0 mr-3">
                                        <span class="text-white font-bold text-sm">2</span>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-900">Email Notification</p>
                                        <p class="text-sm text-gray-600">You'll receive approval confirmation via email
                                            at <strong>{{ $user->email }}</strong></p>
                                    </div>
                                </div>
                                <div class="flex items-start">
                                    <div
                                        class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center flex-shrink-0 mr-3">
                                        <i class="fa-solid fa-check text-white text-sm"></i>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-900">Start Receiving Bookings</p>
                                        <p class="text-sm text-gray-600">Your profile goes live and visible to
                                            travelers</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="space-y-3">
                            <button disabled
                                    class="w-full bg-gray-300 text-gray-500 py-4 rounded-lg font-semibold cursor-not-allowed">
                                <i class="fa-solid fa-lock mr-2"></i>Dashboard (Available After Approval)
                            </button>
                            <a href="{{ route('home') }}"
                               class="block w-full bg-gradient-to-r from-skyblue to-blue-500 text-white py-4 rounded-lg font-semibold hover:shadow-lg transition-all duration-300">
                                <i class="fa-solid fa-home mr-2"></i>Go to Homepage
                            </a>
                        </div>

                        <!-- Contact Support -->
                        <div class="mt-8 pt-8 border-t border-gray-200">
                            <p class="text-sm text-gray-600 mb-3">
                                Have questions about the approval process?
                            </p>
                            <a href="mailto:support@arounduz.com" class="text-skyblue font-semibold hover:underline">
                                <i class="fa-solid fa-envelope mr-1"></i>Contact Support
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Trust Indicators -->
                <div class="mt-8 grid grid-cols-3 gap-4 text-center text-sm">
                    <div class="bg-white rounded-lg p-4 shadow-sm">
                        <i class="fa-solid fa-shield-check text-green-500 text-2xl mb-2"></i>
                        <p class="font-semibold text-gray-900">Verified</p>
                        <p class="text-xs text-gray-600">Secure Process</p>
                    </div>
                    <div class="bg-white rounded-lg p-4 shadow-sm">
                        <i class="fa-solid fa-clock text-yellow-500 text-2xl mb-2"></i>
                        <p class="font-semibold text-gray-900">24-48 Hours</p>
                        <p class="text-xs text-gray-600">Review Time</p>
                    </div>
                    <div class="bg-white rounded-lg p-4 shadow-sm">
                        <i class="fa-solid fa-bell text-skyblue text-2xl mb-2"></i>
                        <p class="font-semibold text-gray-900">Email Alert</p>
                        <p class="text-xs text-gray-600">Instant Notification</p>
                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection
