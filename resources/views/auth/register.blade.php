@extends('frontend.layouts.master_frontend')

@section('title', 'Sign Up - AroundUz')

@section('content')
    <section class="py-12 md:py-20 bg-gradient-to-br from-blue-50 via-cyan-50 to-indigo-100">
        <div class="container mx-auto px-4">
            <div class="max-w-2xl mx-auto">

                <!-- Register Card -->
                <div class="bg-white rounded-2xl shadow-2xl border border-gray-100 overflow-hidden">
                    <!-- Header -->
                    <div class="bg-gradient-to-r from-skyblue to-blue-500 px-6 py-8 text-center">
                        <div
                            class="w-16 h-16 bg-white bg-opacity-20 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fa-solid fa-user-plus text-3xl text-white"></i>
                        </div>
                        <h2 class="text-2xl font-bold text-white">Create Your Account</h2>
                        <p class="text-blue-100 mt-2">Join AroundUz and start your journey!</p>
                    </div>

                    <!-- Form -->
                    <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data"
                          class="p-6 space-y-6" id="registerForm">
                        @csrf

                        <!-- Hidden Firebase UID (will be filled after phone verification) -->
                        <input type="hidden" name="firebase_uid" id="firebase_uid" value="">

                        <!-- Role Selection -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-3">
                                <i class="fa-solid fa-user-tag text-skyblue mr-2"></i>I want to register as: <span
                                    class="text-red-500">*</span>
                            </label>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <!-- Tourist -->
                                <label class="role-card cursor-pointer">
                                    <input type="radio" name="role" value="tourist" class="hidden role-input" checked>
                                    <div
                                        class="role-content border-2 border-gray-200 rounded-xl p-4 text-center hover:border-skyblue transition-all">
                                        <div
                                            class="w-16 h-16 bg-skyblue bg-opacity-20 rounded-full flex items-center justify-center mx-auto mb-3">
                                            <i class="fa-solid fa-user text-skyblue text-2xl"></i>
                                        </div>
                                        <h3 class="font-semibold text-gray-900">Tourist</h3>
                                        <p class="text-xs text-gray-600 mt-1">Explore & Book Tours</p>
                                    </div>
                                </label>

                                <!-- Guide -->
                                <label class="role-card cursor-pointer">
                                    <input type="radio" name="role" value="guide" class="hidden role-input">
                                    <div
                                        class="role-content border-2 border-gray-200 rounded-xl p-4 text-center hover:border-coral transition-all">
                                        <div
                                            class="w-16 h-16 bg-coral bg-opacity-20 rounded-full flex items-center justify-center mx-auto mb-3">
                                            <i class="fa-solid fa-user-tie text-coral text-2xl"></i>
                                        </div>
                                        <h3 class="font-semibold text-gray-900">Tour Guide</h3>
                                        <p class="text-xs text-gray-600 mt-1">Offer Guide Services</p>
                                    </div>
                                </label>

                                <!-- Agency -->
                                <label class="role-card cursor-pointer">
                                    <input type="radio" name="role" value="agency" class="hidden role-input">
                                    <div
                                        class="role-content border-2 border-gray-200 rounded-xl p-4 text-center hover:border-green-500 transition-all">
                                        <div
                                            class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                                            <i class="fa-solid fa-building text-green-600 text-2xl"></i>
                                        </div>
                                        <h3 class="font-semibold text-gray-900">Travel Agency</h3>
                                        <p class="text-xs text-gray-600 mt-1">Manage Travel Business</p>
                                    </div>
                                </label>
                            </div>
                            @error('role')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Name -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fa-solid fa-user text-skyblue mr-2"></i>Full Name <span
                                    class="text-red-500">*</span>
                            </label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue @error('name') border-red-500 @enderror">
                            @error('name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Email with Verification -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fa-solid fa-envelope text-skyblue mr-2"></i>Email Address <span
                                    class="text-red-500">*</span>
                            </label>
                            <div class="flex gap-2">
                                <div class="flex-1 relative">
                                    <input type="email" name="email" id="email" value="{{ old('email') }}" required
                                           class="w-full px-4 py-3 pr-10 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue @error('email') border-red-500 @enderror">
                                    <span id="emailCheckIcon"
                                          class="absolute right-3 top-1/2 transform -translate-y-1/2"></span>
                                </div>
                                <button type="button" id="verifyEmailBtn"
                                        class="px-6 py-3 bg-skyblue text-white rounded-lg font-semibold hover:bg-blue-600 transition-colors whitespace-nowrap">
                                    <i class="fa-solid fa-envelope-circle-check mr-2"></i>Verify Email
                                </button>
                            </div>
                            <p id="emailCheckMessage" class="text-xs mt-1"></p>
                            @error('email')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror

                            <!-- Email Verified Badge -->
                            <div id="emailVerifiedBadge" class="mt-3 hidden">
                                <div class="flex items-center p-3 bg-green-50 border border-green-200 rounded-lg">
                                    <i class="fa-solid fa-check-circle text-green-500 text-xl mr-2"></i>
                                    <span
                                        class="text-sm font-semibold text-green-700">Email verified successfully!</span>
                                </div>
                            </div>
                        </div>

                        <!-- Phone Number with Firebase Verification -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fa-solid fa-phone text-skyblue mr-2"></i>Phone Number <span
                                    class="text-red-500">*</span>
                            </label>
                            <div class="flex gap-2">
                                <input type="tel" name="phone" id="phone" value="{{ old('phone') }}" required
                                       placeholder="+998901234567"
                                       class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue @error('phone') border-red-500 @enderror">
                                <button type="button" id="sendOtpBtn"
                                        class="px-6 py-3 bg-skyblue text-white rounded-lg font-semibold hover:bg-blue-600 transition-colors whitespace-nowrap">
                                    <i class="fa-solid fa-paper-plane mr-2"></i>Send OTP
                                </button>
                            </div>
                            <p id="phoneCheckMessage" class="text-xs mt-1"></p>
                            @error('phone')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror

                            <!-- OTP Input (hidden initially) -->
                            <div id="otpSection" class="mt-3 hidden">
                                <div class="flex gap-2">
                                    <input type="text" id="otpCode" maxlength="6" placeholder="Enter 6-digit OTP"
                                           class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue text-center text-2xl tracking-widest">
                                    <button type="button" id="verifyOtpBtn"
                                            class="px-6 py-3 bg-green-500 text-white rounded-lg font-semibold hover:bg-green-600 transition-colors">
                                        <i class="fa-solid fa-check mr-2"></i>Verify
                                    </button>
                                </div>
                                <p id="otpMessage" class="text-xs mt-1"></p>
                            </div>

                            <!-- Phone Verified Badge -->
                            <div id="phoneVerifiedBadge" class="mt-3 hidden">
                                <div class="flex items-center p-3 bg-green-50 border border-green-200 rounded-lg">
                                    <i class="fa-solid fa-check-circle text-green-500 text-xl mr-2"></i>
                                    <span
                                        class="text-sm font-semibold text-green-700">Phone verified successfully!</span>
                                </div>
                            </div>
                        </div>

                        <!-- Password -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fa-solid fa-lock text-skyblue mr-2"></i>Password <span
                                        class="text-red-500">*</span>
                                </label>
                                <input type="password" name="password" id="password" required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue @error('password') border-red-500 @enderror">
                                <p class="text-xs text-gray-500 mt-1">Min 8 characters, uppercase, lowercase, number &
                                    symbol</p>
                                @error('password')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fa-solid fa-lock text-skyblue mr-2"></i>Confirm Password <span
                                        class="text-red-500">*</span>
                                </label>
                                <input type="password" name="password_confirmation" id="password_confirmation" required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue">
                            </div>
                        </div>

                        <!-- Tourist Photo Upload (shown only for tourists) -->
                        <div id="touristPhotoSection" class="hidden">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fa-solid fa-camera text-skyblue mr-2"></i>Profile Photo (Optional)
                            </label>
                            <input type="file" name="avatar" id="avatar" accept="image/*"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-skyblue">
                            <p class="text-xs text-gray-500 mt-1">Square image recommended. Max 2MB.</p>
                        </div>

                        <!-- Terms -->
                        <div>
                            <label class="flex items-start">
                                <input type="checkbox" name="terms" required
                                       class="w-4 h-4 text-skyblue border-gray-300 rounded focus:ring-skyblue mt-1">
                                <span class="ml-2 text-sm text-gray-700">
                                I agree to the <a href="#" class="text-skyblue hover:underline">Terms of Service</a> and <a
                                        href="#" class="text-skyblue hover:underline">Privacy Policy</a> <span
                                        class="text-red-500">*</span>
                            </span>
                            </label>
                            @error('terms')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Submit Button (disabled until both verifications complete) -->
                        <button type="submit" id="submitBtn" disabled
                                class="w-full bg-gray-300 text-gray-500 py-3 rounded-lg font-semibold cursor-not-allowed transition-all duration-300">
                            <i class="fa-solid fa-lock mr-2"></i>Verify Email & Phone to Continue
                        </button>

                        <!-- Recaptcha Container -->
                        <div id="recaptcha-container"></div>

                    </form>

                    <!-- Login Link -->
                    <div class="bg-gray-50 px-6 py-4 border-t border-gray-200 text-center">
                        <p class="text-sm text-gray-600">
                            Already have an account?
                            <a href="{{ route('login') }}" class="text-skyblue font-semibold hover:underline">Sign
                                in</a>
                        </p>
                    </div>
                </div>

                <!-- Trust Badges -->
                <div class="mt-8 flex justify-center space-x-8 text-xs text-gray-500">
                    <div class="flex items-center">
                        <i class="fa-solid fa-shield-check text-green-500 mr-2"></i>
                        <span>Secure Registration</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fa-solid fa-envelope-circle-check text-green-500 mr-2"></i>
                        <span>Email Verification</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fa-solid fa-mobile-screen-button text-green-500 mr-2"></i>
                        <span>Phone Verification</span>
                    </div>
                </div>

            </div>
        </div>
    </section>

    @push('scripts')
        <!-- Firebase SDK -->
        <script src="https://www.gstatic.com/firebasejs/9.17.1/firebase-app-compat.js"></script>
        <script src="https://www.gstatic.com/firebasejs/9.17.1/firebase-auth-compat.js"></script>

        <script>
            // ========================================
            // FIREBASE CONFIGURATION
            // ========================================
            const firebaseConfig = {
                apiKey: "AIzaSyD_xYaj7vguSdgrY0ppT1hIY3dbko_PNw8",
                authDomain: "daleel-74ad3.firebaseapp.com",
                projectId: "daleel-74ad3",
                storageBucket: "daleel-74ad3.firebasestorage.app",
                messagingSenderId: "970590212414",
                appId: "1:970590212414:web:9bdf29d8aafc68a8e85c6f",
                measurementId: "G-BGMPNRBDXY"
            };

            // Initialize Firebase
            firebase.initializeApp(firebaseConfig);

            // ========================================
            // VARIABLES
            // ========================================
            let phoneVerified = false;
            let emailVerified = false;
            let confirmationResult;

            // ========================================
            // CHECK IF EMAIL ALREADY VERIFIED (on page load)
            // ========================================
            window.addEventListener('DOMContentLoaded', function () {
                const urlParams = new URLSearchParams(window.location.search);
                const emailVerifiedParam = urlParams.get('email_verified');
                const verifiedEmail = urlParams.get('email');

                if (emailVerifiedParam === 'true' && verifiedEmail) {
                    // Email was just verified
                    document.getElementById('email').value = verifiedEmail;
                    document.getElementById('email').readOnly = true;
                    document.getElementById('verifyEmailBtn').disabled = true;
                    document.getElementById('verifyEmailBtn').innerHTML = '<i class="fa-solid fa-check mr-2"></i>Verified';
                    document.getElementById('verifyEmailBtn').classList.remove('bg-skyblue');
                    document.getElementById('verifyEmailBtn').classList.add('bg-green-500');
                    document.getElementById('emailVerifiedBadge').classList.remove('hidden');
                    emailVerified = true;
                    checkBothVerifications();

                    // Clean URL
                    window.history.replaceState({}, document.title, '/register');
                }
            });

            // ========================================
            // ROLE SELECTION
            // ========================================
            document.querySelectorAll('.role-card').forEach(card => {
                card.addEventListener('click', function () {
                    document.querySelectorAll('.role-content').forEach(content => {
                        content.classList.remove('border-skyblue', 'border-coral', 'border-green-500', 'bg-blue-50', 'bg-orange-50', 'bg-green-50');
                        content.classList.add('border-gray-200');
                    });

                    const content = this.querySelector('.role-content');
                    const role = this.querySelector('input').value;

                    if (role === 'tourist') {
                        content.classList.add('border-skyblue', 'bg-blue-50');
                        document.getElementById('touristPhotoSection').classList.remove('hidden');
                    } else {
                        document.getElementById('touristPhotoSection').classList.add('hidden');
                        if (role === 'guide') {
                            content.classList.add('border-coral', 'bg-orange-50');
                        } else if (role === 'agency') {
                            content.classList.add('border-green-500', 'bg-green-50');
                        }
                    }
                });
            });

            document.querySelector('input[name="role"]:checked').closest('.role-card').click();

            // ========================================
            // EMAIL AVAILABILITY CHECK (AJAX)
            // ========================================
            let emailCheckTimeout;
            document.getElementById('email').addEventListener('input', function () {
                clearTimeout(emailCheckTimeout);
                const email = this.value;
                const icon = document.getElementById('emailCheckIcon');
                const message = document.getElementById('emailCheckMessage');

                if (email.length > 3 && email.includes('@')) {
                    icon.innerHTML = '<i class="fa-solid fa-spinner fa-spin text-gray-400"></i>';
                    message.textContent = 'Checking...';
                    message.className = 'text-xs mt-1 text-gray-500';

                    emailCheckTimeout = setTimeout(() => {
                        fetch('{{ route("api.check.email") }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({email: email})
                        })
                            .then(response => response.json())
                            .then(data => {
                                if (data.available) {
                                    icon.innerHTML = '<i class="fa-solid fa-check-circle text-green-500"></i>';
                                    message.textContent = 'Email available!';
                                    message.className = 'text-xs mt-1 text-green-600';
                                } else {
                                    icon.innerHTML = '<i class="fa-solid fa-times-circle text-red-500"></i>';
                                    message.textContent = 'Email already registered';
                                    message.className = 'text-xs mt-1 text-red-600';
                                }
                            });
                    }, 500);
                } else {
                    icon.innerHTML = '';
                    message.textContent = '';
                }
            });

            // ========================================
            // EMAIL VERIFICATION (Send Link)
            // ========================================
            document.getElementById('verifyEmailBtn').addEventListener('click', function () {
                const email = document.getElementById('email').value;
                const btn = this;

                if (!email || !email.includes('@')) {
                    alert('Please enter a valid email address');
                    return;
                }

                btn.disabled = true;
                btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-2"></i>Sending...';

                fetch('{{ route("api.send.email.verification") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({email: email})
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            document.getElementById('emailCheckMessage').textContent = data.message;
                            document.getElementById('emailCheckMessage').className = 'text-xs mt-1 text-green-600';
                            btn.innerHTML = '<i class="fa-solid fa-check mr-2"></i>Email Sent';
                            btn.classList.remove('bg-skyblue');
                            btn.classList.add('bg-green-500');

                            // Show info message
                            alert('Verification link sent! Please check your email and click the link to verify.');
                        } else {
                            document.getElementById('emailCheckMessage').textContent = data.message;
                            document.getElementById('emailCheckMessage').className = 'text-xs mt-1 text-red-600';
                            btn.disabled = false;
                            btn.innerHTML = '<i class="fa-solid fa-envelope-circle-check mr-2"></i>Verify Email';
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        document.getElementById('emailCheckMessage').textContent = 'Failed to send verification email. Please try again.';
                        document.getElementById('emailCheckMessage').className = 'text-xs mt-1 text-red-600';
                        btn.disabled = false;
                        btn.innerHTML = '<i class="fa-solid fa-envelope-circle-check mr-2"></i>Verify Email';
                    });
            });

            // ========================================
            // FIREBASE PHONE VERIFICATION
            // ========================================
            window.recaptchaVerifier = new firebase.auth.RecaptchaVerifier('recaptcha-container', {
                'size': 'invisible',
                'callback': (response) => {
                    console.log('Recaptcha verified');
                }
            });

            document.getElementById('sendOtpBtn').addEventListener('click', function () {
                const phone = document.getElementById('phone').value;
                const btn = this;

                if (!phone || phone.length < 10) {
                    alert('Please enter a valid phone number');
                    return;
                }

                btn.disabled = true;
                btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-2"></i>Sending...';

                const appVerifier = window.recaptchaVerifier;

                firebase.auth().signInWithPhoneNumber(phone, appVerifier)
                    .then((result) => {
                        confirmationResult = result;
                        document.getElementById('otpSection').classList.remove('hidden');
                        document.getElementById('phoneCheckMessage').textContent = 'OTP sent to your phone!';
                        document.getElementById('phoneCheckMessage').className = 'text-xs mt-1 text-green-600';
                        btn.innerHTML = '<i class="fa-solid fa-check mr-2"></i>OTP Sent';
                        btn.classList.remove('bg-skyblue');
                        btn.classList.add('bg-green-500');
                    })
                    .catch((error) => {
                        console.error('Error sending OTP:', error);
                        document.getElementById('phoneCheckMessage').textContent = 'Failed to send OTP. Please try again.';
                        document.getElementById('phoneCheckMessage').className = 'text-xs mt-1 text-red-600';
                        btn.disabled = false;
                        btn.innerHTML = '<i class="fa-solid fa-paper-plane mr-2"></i>Send OTP';
                    });
            });

            document.getElementById('verifyOtpBtn').addEventListener('click', function () {
                const code = document.getElementById('otpCode').value;
                const btn = this;

                if (!code || code.length !== 6) {
                    alert('Please enter the 6-digit OTP code');
                    return;
                }

                btn.disabled = true;
                btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-2"></i>Verifying...';

                confirmationResult.confirm(code)
                    .then((result) => {
                        const user = result.user;
                        document.getElementById('firebase_uid').value = user.uid;

                        document.getElementById('otpSection').classList.add('hidden');
                        document.getElementById('phoneVerifiedBadge').classList.remove('hidden');
                        document.getElementById('phoneCheckMessage').textContent = '';

                        phoneVerified = true;
                        checkBothVerifications();
                    })
                    .catch((error) => {
                        console.error('Error verifying OTP:', error);
                        document.getElementById('otpMessage').textContent = 'Invalid OTP. Please try again.';
                        document.getElementById('otpMessage').className = 'text-xs mt-1 text-red-600';
                        btn.disabled = false;
                        btn.innerHTML = '<i class="fa-solid fa-check mr-2"></i>Verify';
                    });
            });

            // ========================================
            // CHECK BOTH VERIFICATIONS & ENABLE SUBMIT
            // ========================================
            function checkBothVerifications() {
                if (emailVerified && phoneVerified) {
                    const submitBtn = document.getElementById('submitBtn');
                    submitBtn.disabled = false;
                    submitBtn.classList.remove('bg-gray-300', 'text-gray-500', 'cursor-not-allowed');
                    submitBtn.classList.add('bg-gradient-to-r', 'from-skyblue', 'to-blue-500', 'text-white', 'hover:shadow-lg');
                    submitBtn.innerHTML = '<i class="fa-solid fa-user-plus mr-2"></i>Create Account';
                }
            }

            // ========================================
            // FORM VALIDATION BEFORE SUBMIT
            // ========================================
            document.getElementById('registerForm').addEventListener('submit', function (e) {
                if (!phoneVerified) {
                    e.preventDefault();
                    alert('Please verify your phone number first!');
                    return false;
                }

                if (!emailVerified) {
                    e.preventDefault();
                    alert('Please verify your email address first!');
                    return false;
                }

                if (!document.getElementById('firebase_uid').value) {
                    e.preventDefault();
                    alert('Phone verification incomplete. Please try again.');
                    return false;
                }
            });
        </script>
    @endpush
@endsection
