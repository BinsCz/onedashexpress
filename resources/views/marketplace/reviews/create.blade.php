<x-market-layout>
    <div class="max-w-2xl mx-auto">
        <h1 class="text-2xl font-black">Review Order</h1>
        <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Order #{{ $order->order_number }}</p>

        <form method="POST" action="{{ route('orders.review.store', $order) }}" class="mt-6 space-y-6">
            @csrf

            <div class="rounded-3xl bg-white p-6 shadow-sm dark:border dark:border-gray-800 dark:bg-gray-900">
                <h2 class="text-lg font-bold">{{ $order->shop->name }}</h2>

                <div class="mt-4">
                    <label class="block text-sm font-semibold">Rating</label>
                    <div class="mt-2 flex gap-2">
                        @for ($i = 1; $i <= 5; $i++)
                            <label class="cursor-pointer">
                                <input type="radio" name="rating" value="{{ $i }}" class="peer sr-only" required>
                                <svg class="h-8 w-8 text-gray-300 peer-checked:text-yellow-400 hover:text-yellow-300" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                            </label>
                        @endfor
                    </div>
                    @error('rating')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-4">
                    <label for="comment" class="block text-sm font-semibold">Comment (optional)</label>
                    <textarea id="comment" name="comment" rows="4" class="mt-2 w-full rounded-2xl border-gray-300 dark:border-gray-700 dark:bg-gray-800" placeholder="Share your experience...">{{ old('comment') }}</textarea>
                    @error('comment')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-4">
                    <label for="product_id" class="block text-sm font-semibold">Product (optional)</label>
                    <select id="product_id" name="product_id" class="mt-2 w-full rounded-2xl border-gray-300 dark:border-gray-700 dark:bg-gray-800">
                        <option value="">General review</option>
                        @foreach ($order->items as $item)
                            <option value="{{ $item->product_id }}">{{ $item->product_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mt-6 flex gap-3">
                    <button type="submit" class="rounded-full bg-market-orange px-6 py-3 font-bold text-white hover:bg-orange-600">
                        Submit Review
                    </button>
                    <a href="{{ route('orders.show', $order) }}" class="rounded-full border border-gray-300 px-6 py-3 font-bold hover:bg-gray-50 dark:border-gray-700 dark:hover:bg-gray-800">
                        Cancel
                    </a>
                </div>
            </div>
        </form>
    </div>
</x-market-layout>
