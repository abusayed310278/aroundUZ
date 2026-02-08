@extends('backend.layouts.master')

@section('title', 'Site Settings')

@section('content')
<div class="space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-gray-900">Site Settings</h1>
        <p class="text-gray-600 text-sm">Configure your website settings</p>
    </div>

    <form action="{{ route('admin.settings.update') }}" method="POST">
        @csrf

        <!-- General Settings -->
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 pb-3 border-b">
                <i class="fa-solid fa-gear text-gray-400 mr-2"></i>General Settings
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Site Name</label>
                    <input type="text" name="site_name" value="{{ old('site_name', $settings['site_name'] ?? '') }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-skyblue"
                        placeholder="AroundUz">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tagline</label>
                    <input type="text" name="site_tagline" value="{{ old('site_tagline', $settings['site_tagline'] ?? '') }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-skyblue"
                        placeholder="Explore Uzbekistan">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Contact Email</label>
                    <input type="email" name="site_email" value="{{ old('site_email', $settings['site_email'] ?? '') }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-skyblue"
                        placeholder="info@arounduz.com">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                    <input type="text" name="site_phone" value="{{ old('site_phone', $settings['site_phone'] ?? '') }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-skyblue"
                        placeholder="+998 xx xxx xxxx">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                    <input type="text" name="site_address" value="{{ old('site_address', $settings['site_address'] ?? '') }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-skyblue"
                        placeholder="Tashkent, Uzbekistan">
                </div>
            </div>
        </div>

        <!-- Social Media -->
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 pb-3 border-b">
                <i class="fa-solid fa-share-nodes text-gray-400 mr-2"></i>Social Media
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1"><i class="fa-brands fa-facebook text-blue-600 mr-1"></i> Facebook</label>
                    <input type="url" name="facebook_url" value="{{ old('facebook_url', $settings['facebook_url'] ?? '') }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-skyblue"
                        placeholder="https://facebook.com/arounduz">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1"><i class="fa-brands fa-instagram text-pink-500 mr-1"></i> Instagram</label>
                    <input type="url" name="instagram_url" value="{{ old('instagram_url', $settings['instagram_url'] ?? '') }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-skyblue"
                        placeholder="https://instagram.com/arounduz">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1"><i class="fa-brands fa-twitter text-blue-400 mr-1"></i> Twitter</label>
                    <input type="url" name="twitter_url" value="{{ old('twitter_url', $settings['twitter_url'] ?? '') }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-skyblue"
                        placeholder="https://twitter.com/arounduz">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1"><i class="fa-brands fa-youtube text-red-600 mr-1"></i> YouTube</label>
                    <input type="url" name="youtube_url" value="{{ old('youtube_url', $settings['youtube_url'] ?? '') }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-skyblue"
                        placeholder="https://youtube.com/@arounduz">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1"><i class="fa-brands fa-telegram text-blue-500 mr-1"></i> Telegram</label>
                    <input type="url" name="telegram_url" value="{{ old('telegram_url', $settings['telegram_url'] ?? '') }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-skyblue"
                        placeholder="https://t.me/arounduz">
                </div>
            </div>
        </div>

        <!-- SEO -->
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 pb-3 border-b">
                <i class="fa-solid fa-magnifying-glass text-gray-400 mr-2"></i>SEO Settings
            </h3>
            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Meta Description</label>
                    <textarea name="meta_description" rows="3"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-skyblue"
                        placeholder="Brief description for search engines...">{{ old('meta_description', $settings['meta_description'] ?? '') }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Meta Keywords</label>
                    <textarea name="meta_keywords" rows="2"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-skyblue"
                        placeholder="uzbekistan, travel, tourism, guides...">{{ old('meta_keywords', $settings['meta_keywords'] ?? '') }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Google Analytics ID</label>
                    <input type="text" name="google_analytics_id" value="{{ old('google_analytics_id', $settings['google_analytics_id'] ?? '') }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-skyblue"
                        placeholder="G-XXXXXXXXXX">
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 pb-3 border-b">
                <i class="fa-solid fa-copyright text-gray-400 mr-2"></i>Footer Settings
            </h3>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Footer Text</label>
                <textarea name="footer_text" rows="3"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-skyblue"
                    placeholder="Copyright text for the footer...">{{ old('footer_text', $settings['footer_text'] ?? '') }}</textarea>
            </div>
        </div>

        <!-- Submit -->
        <div class="flex justify-end">
            <button type="submit" class="bg-skyblue text-white px-8 py-3 rounded-lg hover:bg-blue-400 transition font-medium">
                <i class="fa-solid fa-floppy-disk mr-1"></i> Save Settings
            </button>
        </div>
    </form>
</div>
@endsection
