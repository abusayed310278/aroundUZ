@php
    use App\Helpers\ImageHelper;
    $destinationImage = ImageHelper::getCoverImageUrl($destination->image, 'https://images.unsplash.com/photo-1596422846543-75c6fc197f07?w=1200');
@endphp

    <!-- Hero Section -->
<section class="relative h-96 md:h-[500px]">
    <img src="{{ $destinationImage }}"
         alt="{{ $destination->name }}"
         class="w-full h-full object-cover">
    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent"></div>

    <div class="absolute bottom-0 left-0 right-0 p-6 md:p-12">
        <div class="container mx-auto">
            <div class="max-w-3xl">
                @if($destination->featured)
                    <span class="inline-block bg-yellow-400 text-gray-900 px-3 py-1 rounded-full text-xs font-bold mb-3">
                        <i class="fa-solid fa-star"></i> Featured Destination
                    </span>
                @endif
                <h1 class="text-4xl md:text-6xl font-bold text-white mb-3">{{ $destination->name }}</h1>
                <p class="text-xl md:text-2xl text-white/90 mb-4">{{ $destination->tagline }}</p>

                <!-- Quick Stats -->
                <div class="flex items-center flex-wrap gap-3 text-white">
                    <div class="flex items-center gap-2 bg-white/20 backdrop-blur-sm px-4 py-2 rounded-lg">
                        <i class="fa-solid fa-user-tie text-xl"></i>
                        <span class="font-semibold">{{ $destination->guides_count }} Guides</span>
                    </div>
                    <div class="flex items-center gap-2 bg-white/20 backdrop-blur-sm px-4 py-2 rounded-lg">
                        <i class="fa-solid fa-building text-xl"></i>
                        <span class="font-semibold">{{ $destination->agencies_count }} Agencies</span>
                    </div>
                    @if($destination->tours_count > 0)
                        <div class="flex items-center gap-2 bg-white/20 backdrop-blur-sm px-4 py-2 rounded-lg">
                            <i class="fa-solid fa-route text-xl"></i>
                            <span class="font-semibold">{{ $destination->tours_count }} Tours</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Share Buttons -->
    <div class="absolute top-6 right-6">
        <div class="bg-white/90 backdrop-blur-sm rounded-lg p-2 flex gap-2">
            <button onclick="shareOnFacebook()" class="w-10 h-10 flex items-center justify-center rounded-lg hover:bg-blue-50 transition-colors" title="Share on Facebook">
                <i class="fa-brands fa-facebook text-blue-600"></i>
            </button>
            <button onclick="shareOnTwitter()" class="w-10 h-10 flex items-center justify-center rounded-lg hover:bg-blue-50 transition-colors" title="Share on Twitter">
                <i class="fa-brands fa-twitter text-sky-500"></i>
            </button>
            <button onclick="shareOnWhatsApp()" class="w-10 h-10 flex items-center justify-center rounded-lg hover:bg-green-50 transition-colors" title="Share on WhatsApp">
                <i class="fa-brands fa-whatsapp text-green-600"></i>
            </button>
            <button onclick="copyLink()" class="w-10 h-10 flex items-center justify-center rounded-lg hover:bg-gray-100 transition-colors" title="Copy Link">
                <i class="fa-solid fa-link text-gray-600"></i>
            </button>
        </div>
    </div>
</section>

@push('scripts')
    <script>
        function shareOnFacebook() {
            const url = encodeURIComponent(window.location.href);
            window.open(`https://www.facebook.com/sharer/sharer.php?u=${url}`, '_blank', 'width=600,height=400');
        }

        function shareOnTwitter() {
            const url = encodeURIComponent(window.location.href);
            const text = encodeURIComponent('Check out {{ $destination->name }} on AroundUz!');
            window.open(`https://twitter.com/intent/tweet?url=${url}&text=${text}`, '_blank', 'width=600,height=400');
        }

        function shareOnWhatsApp() {
            const url = encodeURIComponent(window.location.href);
            const text = encodeURIComponent('Check out {{ $destination->name }} on AroundUz! ');
            window.open(`https://wa.me/?text=${text}${url}`, '_blank');
        }

        function copyLink() {
            navigator.clipboard.writeText(window.location.href).then(() => {
                alert('Link copied to clipboard!');
            });
        }
    </script>
@endpush
