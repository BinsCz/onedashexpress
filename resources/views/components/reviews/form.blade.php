@props(['shopId', 'productId' => null])

<div class="rounded-2xl bg-white shadow-sm p-6">
    <h3 class="font-black text-lg mb-4">Write a Review</h3>
    <form method="POST" action="{{ route('reviews.store') }}">
        @csrf
        <input type="hidden" name="shop_id" value="{{ $shopId }}">
        @if ($productId)
            <input type="hidden" name="product_id" value="{{ $productId }}">
        @endif
        
        <div class="mb-4">
            <label class="block text-sm font-bold mb-2">Rating</label>
            <div class="flex gap-2">
                @for ($i = 1; $i <= 5; $i++)
                    <label class="cursor-pointer">
                        <input type="radio" name="rating" value="{{ $i }}" class="peer sr-only" required>
                        <svg class="w-8 h-8 fill-gray-300 peer-checked:fill-yellow-400 hover:fill-yellow-300" viewBox="0 0 20 20">
                            <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/>
                        </svg>
                    </label>
                @endfor
            </div>
            <x-input-error :messages="$errors->get('rating')" class="mt-2" />
        </div>

        <div class="mb-4">
            <label class="block text-sm font-bold mb-2">Comment (Optional)</label>
            <textarea name="comment" rows="4" class="w-full rounded-xl border-gray-200 focus:border-market-orange focus:ring-market-orange/20" placeholder="Share your experience...">{{ old('comment') }}</textarea>
            <x-input-error :messages="$errors->get('comment')" class="mt-2" />
        </div>

        <button type="submit" class="rounded-xl bg-market-orange px-6 py-2.5 text-sm font-bold text-white hover:bg-orange-600">Submit Review</button>
    </form>
</div>
