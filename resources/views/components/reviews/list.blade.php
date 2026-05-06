@props(['reviews'])

<div class="rounded-2xl bg-white shadow-sm p-6">
    <h3 class="font-black text-lg mb-4">Customer Reviews</h3>
    <div class="space-y-4">
        @forelse ($reviews as $review)
            <div class="border-b border-gray-100 pb-4 last:border-0">
                <div class="flex items-center gap-2 mb-2">
                    <div class="text-sm font-bold">{{ $review->user->name }}</div>
                    <div class="flex text-yellow-400">
                        @for ($i = 1; $i <= 5; $i++)
                            <svg class="w-4 h-4 {{ $i <= $review->rating ? 'fill-current' : 'fill-gray-300' }}" viewBox="0 0 20 20">
                                <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/>
                            </svg>
                        @endfor
                    </div>
                    <span class="text-xs text-gray-400">{{ $review->created_at->diffForHumans() }}</span>
                </div>
                @if ($review->comment)
                    <p class="text-sm text-gray-700">{{ $review->comment }}</p>
                @endif
            </div>
        @empty
            <p class="text-sm text-gray-500 text-center py-8">No reviews yet. Be the first to review!</p>
        @endforelse
    </div>
</div>
