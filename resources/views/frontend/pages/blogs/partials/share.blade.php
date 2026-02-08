<div class="bg-white rounded-xl shadow-sm p-6">
    <h3 class="text-lg font-bold text-gray-900 mb-4">Share This Post</h3>
    <div class="flex flex-wrap gap-3">
        <button onclick="shareFacebook()" class="flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors">
            <i class="fa-brands fa-facebook"></i>
            Facebook
        </button>
        <button onclick="shareTwitter()" class="flex items-center gap-2 bg-sky-500 hover:bg-sky-600 text-white px-4 py-2 rounded-lg transition-colors">
            <i class="fa-brands fa-twitter"></i>
            Twitter
        </button>
        <button onclick="shareWhatsApp()" class="flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition-colors">
            <i class="fa-brands fa-whatsapp"></i>
            WhatsApp
        </button>
        <button onclick="copyLink()" class="flex items-center gap-2 bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg transition-colors">
            <i class="fa-solid fa-link"></i>
            Copy Link
        </button>
    </div>
</div>

@push('scripts')
    <script>
        function shareFacebook() {
            window.open('https://www.facebook.com/sharer/sharer.php?u=' + encodeURIComponent(window.location.href), '_blank', 'width=600,height=400');
        }

        function shareTwitter() {
            window.open('https://twitter.com/intent/tweet?url=' + encodeURIComponent(window.location.href) + '&text=' + encodeURIComponent('{{ $post->title }}'), '_blank', 'width=600,height=400');
        }

        function shareWhatsApp() {
            window.open('https://wa.me/?text=' + encodeURIComponent('{{ $post->title }} ' + window.location.href), '_blank');
        }

        function copyLink() {
            navigator.clipboard.writeText(window.location.href).then(() => {
                alert('Link copied to clipboard!');
            });
        }
    </script>
@endpush
