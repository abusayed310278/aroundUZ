<!-- Photo Gallery -->
<div id="gallery" class="bg-white rounded-xl shadow-sm p-6 md:p-8">
    <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
        <i class="fa-solid fa-images text-skyblue mr-3"></i>
        @isset($agency)
            Photo Gallery
        @else
            Tour Photos
        @endisset
    </h2>

    <!-- Swiper Gallery -->
    <div class="swiper guideGallerySwiper mb-4">
        <div class="swiper-wrapper">
            @foreach($galleryImages as $index => $image)
                <div class="swiper-slide">
                    <img src="{{ $image }}"
                         alt="Gallery Image {{ $index + 1 }}"
                         class="w-full h-96 object-cover rounded-lg cursor-pointer"
                         onclick="openGuideLightbox({{ $index }})">
                </div>
            @endforeach
        </div>
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
        <div class="swiper-pagination"></div>
    </div>

    <!-- Thumbnail Gallery -->
    <div class="grid grid-cols-6 gap-2">
        @foreach(array_slice($galleryImages, 0, 6) as $index => $image)
            <img src="{{ $image }}"
                 alt="Thumbnail {{ $index + 1 }}"
                 class="w-full h-20 object-cover rounded cursor-pointer hover:opacity-75 transition-opacity"
                 onclick="openGuideLightbox({{ $index }})">
        @endforeach
    </div>
</div>

@push('scripts')
    <script>
        // Initialize Swiper
        const guideSwiper = new Swiper('.guideGallerySwiper', {
            slidesPerView: 1,
            spaceBetween: 10,
            loop: true,
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
        });

        function openGuideLightbox(index) {
            const images = @json($galleryImages);
            let html = '<div class="swiper lightboxSwiper">';
            html += '<div class="swiper-wrapper">';
            images.forEach(img => {
                html += `<div class="swiper-slide"><img src="${img}" class="w-full h-auto max-h-[80vh] object-contain mx-auto"></div>`;
            });
            html += '</div>';
            html += '<div class="swiper-button-next"></div><div class="swiper-button-prev"></div>';
            html += '</div>';

            Swal.fire({
                html: html,
                showConfirmButton: false,
                showCloseButton: true,
                width: '90%',
                padding: '2rem',
                background: '#000',
                didOpen: () => {
                    new Swiper('.lightboxSwiper', {
                        initialSlide: index,
                        navigation: {
                            nextEl: '.swiper-button-next',
                            prevEl: '.swiper-button-prev',
                        },
                    });
                }
            });
        }
    </script>
@endpush
