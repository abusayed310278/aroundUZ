<!-- Reviews Section -->
<div id="reviews" class="bg-white rounded-xl shadow-sm p-6 md:p-8">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-900 flex items-center">
            <i class="fa-solid fa-star text-skyblue mr-3"></i>
            Traveler Reviews
        </h2>
        <button onclick="writeGuideReview()" class="text-skyblue hover:underline text-sm font-medium">
            <i class="fa-solid fa-pen mr-1"></i>Write Review
        </button>
    </div>

    <!-- Rating Summary -->
    <div class="bg-gradient-to-r from-blue-50 to-cyan-50 rounded-lg p-6 mb-6">
        <div class="flex flex-col md:flex-row items-start md:items-center gap-6">
            <div class="text-center">
                <div class="text-5xl font-bold text-gray-900 mb-2">{{ $guide['rating'] }}</div>
                <div class="flex items-center justify-center text-yellow-400 mb-2">
                    @for($i = 0; $i < 5; $i++)
                        <i class="fa-solid fa-star"></i>
                    @endfor
                </div>
                <p class="text-gray-600 text-sm">{{ $guide['reviews_count'] }} reviews</p>
            </div>

            <div class="flex-1 w-full">
                @php
                    // Calculate rating distribution (this could be done in controller for better performance)
                    $ratingCounts = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
                    $totalReviews = $reviews->count();

                    foreach($reviews as $review) {
                        if(isset($ratingCounts[$review->rating])) {
                            $ratingCounts[$review->rating]++;
                        }
                    }

                    $ratingPercentages = [];
                    foreach($ratingCounts as $rating => $count) {
                        $ratingPercentages[$rating] = $totalReviews > 0 ? round(($count / $totalReviews) * 100) : 0;
                    }
                @endphp

                @foreach([5, 4, 3, 2, 1] as $star)
                    <div class="flex items-center gap-3 mb-2">
                        <span class="text-sm text-gray-600 w-12">{{ $star }} star</span>
                        <div class="flex-1 bg-gray-200 rounded-full h-2">
                            <div class="bg-yellow-400 h-2 rounded-full" style="width: {{ $ratingPercentages[$star] }}%"></div>
                        </div>
                        <span class="text-sm text-gray-600 w-12 text-right">{{ $ratingPercentages[$star] }}%</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Reviews List -->
    <div class="space-y-6">
        @forelse($reviews as $review)
            <div class="border-b border-gray-200 pb-6 last:border-b-0">
                <div class="flex items-start gap-4">
                    <img src="{{ App\Helpers\ImageHelper::getAvatarUrl($review->user_avatar, $review->user_name) }}"
                         alt="{{ $review->user_name }}"
                         class="w-12 h-12 rounded-full flex-shrink-0">
                    <div class="flex-1">
                        <div class="flex items-start justify-between mb-2">
                            <div>
                                <h4 class="font-semibold text-gray-900">{{ $review->user_name }}</h4>
                                <div class="flex items-center gap-2 mt-1">
                                    <div class="flex text-yellow-400 text-sm">
                                        @for($i = 0; $i < 5; $i++)
                                            <i class="fa-solid fa-star{{ $i < $review->rating ? '' : ' text-gray-300' }}"></i>
                                        @endfor
                                    </div>
                                    <span class="text-gray-500 text-xs">
                                        {{ $review->created_at ? \Carbon\Carbon::parse($review->created_at)->diffForHumans() : '' }}
                                    </span>

                                </div>
                            </div>
                        </div>

                        @if($review->tour_type)
                            <div class="bg-gray-50 px-3 py-1 rounded inline-block mb-3">
                                <span class="text-xs text-gray-600"><i class="fa-solid fa-route mr-1"></i>{{ $review->tour_type }}</span>
                            </div>
                        @endif

                        @if($review->title)
                            <h5 class="font-semibold text-gray-900 mb-2">{{ $review->title }}</h5>
                        @endif

                        <p class="text-gray-700 text-sm leading-relaxed mb-3">{{ $review->review }}</p>

                        <div class="flex items-center gap-4 text-sm">
                            <button class="text-gray-500 hover:text-skyblue transition-colors">
                                <i class="fa-solid fa-thumbs-up mr-1"></i>Helpful ({{ $review->helpful_count }})
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-8 text-gray-500">
                <i class="fa-solid fa-star text-4xl mb-3"></i>
                <p>No reviews yet. Be the first to leave a review!</p>
            </div>
        @endforelse
    </div>

    @if($reviews->count() >= 10)
        <div class="text-center mt-6">
            <button onclick="loadMoreGuideReviews()" class="text-skyblue hover:underline font-medium">
                Load More Reviews
            </button>
        </div>
    @endif
</div>

@push('scripts')
    <script>
        function writeGuideReview() {
            Swal.fire({
                title: 'Write a Review for {{ $guide["name"] }}',
                html: `
                <div class="text-left space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Your Rating</label>
                        <div class="flex gap-2 justify-center text-3xl">
                            <i class="fa-regular fa-star cursor-pointer hover:text-yellow-400" onclick="setGuideRating(1)"></i>
                            <i class="fa-regular fa-star cursor-pointer hover:text-yellow-400" onclick="setGuideRating(2)"></i>
                            <i class="fa-regular fa-star cursor-pointer hover:text-yellow-400" onclick="setGuideRating(3)"></i>
                            <i class="fa-regular fa-star cursor-pointer hover:text-yellow-400" onclick="setGuideRating(4)"></i>
                            <i class="fa-regular fa-star cursor-pointer hover:text-yellow-400" onclick="setGuideRating(5)"></i>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Review Title (Optional)</label>
                        <input type="text" id="guideReviewTitle" class="w-full border border-gray-300 rounded-md px-3 py-2" placeholder="Sum up your experience">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Your Review</label>
                        <textarea id="guideReviewText" rows="4" class="w-full border border-gray-300 rounded-md px-3 py-2" placeholder="Share your experience with this guide..."></textarea>
                    </div>
                </div>
            `,
                confirmButtonText: 'Submit Review',
                confirmButtonColor: '#87CEEB',
                showCancelButton: true,
                width: '600px',
                preConfirm: () => {
                    const text = document.getElementById('guideReviewText').value;
                    if (!text) {
                        Swal.showValidationMessage('Please write a review');
                        return false;
                    }
                    return { text };
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    showSuccessAlert('Thank you for your review!');
                }
            });
        }

        function loadMoreGuideReviews() {
            showSuccessAlert('Loading more reviews...');
        }
    </script>
@endpush
