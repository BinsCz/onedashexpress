<x-profile-layout>
    <div class="flex items-center justify-between gap-3 mb-8">
        <div>
            <div class="text-xs font-semibold text-gray-500 dark:text-gray-400">My Account</div>
            <h1 class="text-xl font-extrabold tracking-tight">Rider Application Status</h1>
        </div>
        <a href="{{ route('market.profile.edit') }}" class="text-sm font-semibold text-market-orange hover:underline">
            Back to profile
        </a>
    </div>
            @if (session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

    <div class="group relative rounded-3xl border border-gray-200 bg-white p-8 shadow-md transition hover:shadow-xl dark:border-gray-800 dark:bg-gray-900">
        <div class="pointer-events-none absolute inset-0 rounded-3xl ring-1 ring-inset ring-white/40 dark:ring-gray-800/40"></div>
                    <div class="mb-6">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100">Application Status</h3>
                            <span class="px-4 py-2 text-sm font-semibold rounded-full 
                                @if($application->status === 'approved') bg-green-100 text-green-800
                                @elseif($application->status === 'rejected') bg-red-100 text-red-800
                                @else bg-yellow-100 text-yellow-800
                                @endif">
                                {{ ucfirst($application->status) }}
                            </span>
                        </div>
                        <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                            Submitted on {{ $application->created_at->format('F d, Y \a\t h:i A') }}
                        </p>
                    </div>

                    @if($application->status === 'pending')
                        <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg p-4 mb-6">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-yellow-800 dark:text-yellow-200">
                                        Application Under Review
                                    </h3>
                                    <p class="mt-2 text-sm text-yellow-700 dark:text-yellow-300">
                                        Your application is currently being reviewed by our admin team. You will be notified once a decision has been made.
                                    </p>
                                </div>
                            </div>
                        </div>
                    @elseif($application->status === 'approved')
                        <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg p-4 mb-6">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-green-800 dark:text-green-200">
                                        Application Approved!
                                    </h3>
                                    <p class="mt-2 text-sm text-green-700 dark:text-green-300">
                                        Congratulations! Your rider application has been approved on {{ $application->approved_at->format('F d, Y') }}. You can now access the rider dashboard.
                                    </p>
                                    <div class="mt-4">
                                        <a href="{{ route('rider.dashboard') }}" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700">
                                            Go to Rider Dashboard
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @elseif($application->status === 'rejected')
                        <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-4 mb-6">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-red-800 dark:text-red-200">
                                        Application Rejected
                                    </h3>
                                    <p class="mt-2 text-sm text-red-700 dark:text-red-300">
                                        Unfortunately, your rider application has been rejected.
                                    </p>
                                    @if($application->rejection_reason)
                                        <div class="mt-3 p-3 bg-red-100 dark:bg-red-900/40 rounded">
                                            <p class="text-sm font-medium text-red-800 dark:text-red-200">Reason:</p>
                                            <p class="text-sm text-red-700 dark:text-red-300">{{ $application->rejection_reason }}</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Application Details Summary -->
                    <div class="border-t dark:border-gray-700 pt-6">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100 mb-4">Application Details</h3>
                        <div class="grid grid-cols-2 gap-4 text-sm">
                            <div>
                                <span class="font-semibold text-gray-700 dark:text-gray-300">Full Name:</span>
                                <span class="text-gray-600 dark:text-gray-400">{{ $application->full_name }}</span>
                            </div>
                            <div>
                                <span class="font-semibold text-gray-700 dark:text-gray-300">Mobile:</span>
                                <span class="text-gray-600 dark:text-gray-400">{{ $application->mobile_number }}</span>
                            </div>
                            <div>
                                <span class="font-semibold text-gray-700 dark:text-gray-300">Vehicle Type:</span>
                                <span class="text-gray-600 dark:text-gray-400">{{ ucfirst($application->vehicle_type) }}</span>
                            </div>
                            <div>
                                <span class="font-semibold text-gray-700 dark:text-gray-300">Preferred Area:</span>
                                <span class="text-gray-600 dark:text-gray-400">{{ $application->preferred_area }}</span>
                            </div>
                            <div>
                                <span class="font-semibold text-gray-700 dark:text-gray-300">Employment Type:</span>
                                <span class="text-gray-600 dark:text-gray-400">{{ ucfirst($application->employment_type) }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6">
                        <a href="{{ route('market.profile.edit') }}" class="inline-flex items-center rounded-2xl bg-gray-300 px-6 py-3 text-sm font-black text-gray-700 transition hover:bg-gray-400">
                            Back to Profile
                        </a>
                    </div>
                </div>
</x-profile-layout>
