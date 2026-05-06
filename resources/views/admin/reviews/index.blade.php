<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-xl text-gray-800 leading-tight">Review Moderation</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-flash-messages />
            <div class="rounded-2xl bg-white shadow-sm overflow-hidden">
                <div class="divide-y divide-gray-100">
                    @forelse ($reviews as $review)
                        <div class="px-6 py-4">
                            <div class="flex items-start justify-between gap-4">
                                <div class="flex-1">
                                    <div class="flex items-center gap-2 mb-2">
                                        <div class="text-sm font-black">{{ $review->user->name }}</div>
                                        <div class="flex text-yellow-400">
                                            @for ($i = 1; $i <= 5; $i++)
                                                <svg class="w-4 h-4 {{ $i <= $review->rating ? 'fill-current' : 'fill-gray-300' }}" viewBox="0 0 20 20">
                                                    <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/>
                                                </svg>
                                            @endfor
                                        </div>
                                        @if ($review->is_approved)
                                            <span class="text-xs font-semibold rounded-full bg-green-100 px-2 py-0.5 text-green-700">Approved</span>
                                        @else
                                            <span class="text-xs font-semibold rounded-full bg-red-100 px-2 py-0.5 text-red-700">Rejected</span>
                                        @endif
                                    </div>
                                    <div class="text-xs text-gray-500 mb-2">
                                        Shop: <span class="font-semibold">{{ $review->shop->name }}</span>
                                        @if ($review->product)
                                            | Product: <span class="font-semibold">{{ $review->product->name }}</span>
                                        @endif
                                    </div>
                                    @if ($review->comment)
                                        <p class="text-sm text-gray-700">{{ $review->comment }}</p>
                                    @endif
                                    <div class="text-xs text-gray-400 mt-2">{{ $review->created_at->diffForHumans() }}</div>
                                </div>
                                <div class="flex gap-2">
                                    @if (!$review->is_approved)
                                        <form method="POST" action="{{ route('admin.reviews.approve', $review) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button class="rounded-lg bg-green-600 px-3 py-1.5 text-xs font-bold text-white hover:bg-green-700">Approve</button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('admin.reviews.reject', $review) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button class="rounded-lg bg-yellow-600 px-3 py-1.5 text-xs font-bold text-white hover:bg-yellow-700">Reject</button>
                                        </form>
                                    @endif
                                    <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}" onsubmit="return confirm('Delete this review?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="rounded-lg bg-red-600 px-3 py-1.5 text-xs font-bold text-white hover:bg-red-700">Delete</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="px-6 py-12 text-center text-gray-500">No reviews found</div>
                    @endforelse
                </div>
            </div>
            <div>{{ $reviews->links() }}</div>
        </div>
    </div>
</x-app-layout>
