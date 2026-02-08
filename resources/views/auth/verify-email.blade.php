@extends('frontend.layouts.master_frontend')

@section('title', 'Verify Email - AroundUz')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-blue-50 via-cyan-50 to-indigo-100 flex items-center justify-center py-12 px-4">
        <div class="max-w-md w-full bg-white rounded-2xl shadow-xl p-8 text-center">
            <div class="mb-6">
                <div class="w-16 h-16 bg-skyblue/10 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fa-solid fa-envelope-circle-check text-skyblue text-3xl"></i>
                </div>
                <h2 class="text-2xl font-bold text-gray-900 mb-2">Verify Your Email</h2>
                <p class="text-gray-600">
                    Thanks for signing up! Before getting started, please verify your email address by clicking on the link we just emailed to you.
                </p>
            </div>

            @if (session('status') == 'verification-link-sent')
                <div class="mb-4 p-3 bg-green-50 border border-green-200 rounded-lg">
                    <p class="text-sm text-green-700">
                        <i class="fa-solid fa-check-circle mr-1"></i>
                        A new verification link has been sent to your email address.
                    </p>
                </div>
            @endif

            <div class="space-y-3">
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <button type="submit" class="w-full bg-skyblue text-white px-6 py-3 rounded-lg hover:bg-blue-500 transition-colors font-medium">
                        <i class="fa-solid fa-paper-plane mr-2"></i>
                        Resend Verification Email
                    </button>
                </form>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-gray-500 hover:text-gray-700 text-sm font-medium py-2">
                        Log Out
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
