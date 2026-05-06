<x-market-layout>
    <div class="max-w-2xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-lg font-black">GCash Payment</h1>
            <a href="{{ route('orders.show', $order) }}" class="text-sm font-semibold text-market-orange hover:underline">← Back to order</a>
        </div>

        <div class="rounded-3xl bg-white p-6 shadow-sm dark:border dark:border-gray-800 dark:bg-gray-900">
            <div class="text-center mb-6">
                <div class="text-sm text-gray-500 dark:text-gray-400">Order Number</div>
                <div class="text-xl font-black text-gray-900 dark:text-white">{{ $order->order_number }}</div>
                <div class="mt-2 text-3xl font-black text-market-orange">₱{{ number_format($order->total, 2) }}</div>
            </div>

            <div class="border-t border-gray-100 dark:border-gray-800 pt-6">
                <div class="text-sm font-black mb-4">Pay to: {{ $order->shop->name }}</div>

                @if($order->shop->gcash_qr_path)
                    <div class="flex justify-center mb-6">
                        <div class="bg-white p-4 rounded-2xl shadow-sm">
                            <img src="{{ asset('storage/' . $order->shop->gcash_qr_path) }}" 
                                 alt="GCash QR Code" 
                                 class="w-64 h-64 object-contain">
                        </div>
                    </div>
                @endif

                @if($order->shop->gcash_number)
                    <div class="mb-6 p-4 bg-gray-50 dark:bg-gray-950 rounded-2xl">
                        <div class="text-xs font-semibold text-gray-500 dark:text-gray-400 mb-1">GCash Number</div>
                        <div class="text-lg font-black text-gray-900 dark:text-white">{{ $order->shop->gcash_number }}</div>
                    </div>
                @endif

                @if(!$order->shop->gcash_number && !$order->shop->gcash_qr_path)
                    <div class="mb-6 p-4 bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-2xl">
                        <div class="text-sm text-yellow-800 dark:text-yellow-200">
                            Seller has not set up GCash payment yet. Please contact the seller or choose Cash on Delivery.
                        </div>
                    </div>
                @endif

                <div class="border-t border-gray-100 dark:border-gray-800 pt-6">
                    <div class="text-sm font-black mb-4">Upload Payment Proof</div>
                    
                    @if($order->payment_proof_path)
                        <div class="mb-4 p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-2xl">
                            <div class="text-sm text-green-800 dark:text-green-200 mb-2">✓ Payment proof uploaded</div>
                            <img src="{{ asset('storage/' . $order->payment_proof_path) }}" 
                                 alt="Payment Proof" 
                                 class="w-full max-w-sm rounded-xl">
                        </div>
                    @endif

                    <form method="POST" action="{{ route('orders.gcash-payment.upload', $order) }}" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-4">
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                Screenshot of GCash payment *
                            </label>
                            <input type="file" 
                                   name="payment_proof" 
                                   accept="image/*" 
                                   required
                                   class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm shadow-sm focus:border-market-orange focus:ring-1 focus:ring-market-orange dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                            @error('payment_proof')
                                <div class="mt-2 text-xs text-red-600 dark:text-red-400">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" 
                                class="w-full bg-market-orange text-white py-4 rounded-2xl font-black text-lg shadow-lg hover:bg-market-orange/90">
                            {{ $order->payment_proof_path ? 'Update' : 'Upload' }} Payment Proof
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="mt-4 p-4 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-2xl">
            <div class="text-xs font-bold text-blue-900 dark:text-blue-200 mb-2">Instructions:</div>
            <ol class="text-xs text-blue-800 dark:text-blue-300 space-y-1 list-decimal list-inside">
                <li>Send ₱{{ number_format($order->total, 2) }} to the seller's GCash number</li>
                <li>Take a screenshot of the successful transaction</li>
                <li>Upload the screenshot as payment proof</li>
                <li>Wait for seller to confirm your payment</li>
            </ol>
        </div>
    </div>
</x-market-layout>
