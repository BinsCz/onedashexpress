<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <div>
                <div class="text-xs font-semibold text-gray-500">Seller request</div>
                <h2 class="font-black text-xl text-gray-800 leading-tight">{{ $application->shop_name }}</h2>
            </div>
            <a href="{{ route('admin.seller-applications.index') }}" class="text-sm font-bold text-market-orange hover:underline">Back</a>
        </div>
    </x-slot>

    <div class="space-y-6">
        <div class="grid gap-6 lg:grid-cols-12">
            <section class="lg:col-span-7 rounded-2xl bg-white p-6 shadow-sm">
                <div class="text-sm font-black">Application details</div>

                <dl class="mt-4 space-y-3 text-sm">
                    <div class="flex items-start justify-between gap-6">
                        <dt class="text-gray-500">Applicant</dt>
                        <dd class="text-right font-semibold text-gray-900">{{ $application->user->email ?? '' }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-6">
                        <dt class="text-gray-500">Phone</dt>
                        <dd class="text-right font-semibold text-gray-900">{{ $application->phone ?? '—' }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-6">
                        <dt class="text-gray-500">City</dt>
                        <dd class="text-right font-semibold text-gray-900">{{ $application->city ?? '—' }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-6">
                        <dt class="text-gray-500">Address</dt>
                        <dd class="text-right font-semibold text-gray-900">{{ $application->address ?? '—' }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-6">
                        <dt class="text-gray-500">Status</dt>
                        <dd class="text-right">
                            <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-black text-gray-700">{{ ucfirst($application->status) }}</span>
                        </dd>
                    </div>
                    <div class="flex items-start justify-between gap-6">
                        <dt class="text-gray-500">Submitted</dt>
                        <dd class="text-right font-semibold text-gray-900">{{ $application->created_at?->format('M d, Y H:i') }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-6">
                        <dt class="text-gray-500">Reviewed</dt>
                        <dd class="text-right font-semibold text-gray-900">{{ $application->reviewed_at?->format('M d, Y H:i') ?? '—' }}</dd>
                    </div>
                </dl>

                @if ($application->description)
                    <div class="mt-6">
                        <div class="text-sm font-black">Description</div>
                        <div class="mt-2 whitespace-pre-line text-sm text-gray-700">{{ $application->description }}</div>
                    </div>
                @endif

                @if ($application->admin_note)
                    <div class="mt-6 rounded-2xl bg-gray-50 p-4 text-sm">
                        <div class="font-black text-gray-900">Admin note</div>
                        <div class="mt-2 text-gray-700 whitespace-pre-line">{{ $application->admin_note }}</div>
                    </div>
                @endif
            </section>

            <aside class="lg:col-span-5 space-y-4">
                <div class="rounded-2xl bg-white p-6 shadow-sm">
                    <div class="text-sm font-black">Review</div>

                    @if ($application->status !== 'pending')
                        <div class="mt-3 rounded-2xl bg-gray-50 p-4 text-sm text-gray-700">
                            This request has already been reviewed.
                        </div>
                    @else
                        <form method="POST" action="{{ route('admin.seller-applications.update', $application) }}" class="mt-4 space-y-3">
                            @csrf
                            @method('PUT')

                            <div>
                                <label class="text-xs font-semibold text-gray-600">Admin note (optional)</label>
                                <textarea name="admin_note" rows="4" class="mt-1 w-full rounded-2xl border-gray-200 text-sm focus:border-market-orange focus:ring-market-orange/20" placeholder="Reason / next steps...">{{ old('admin_note') }}</textarea>
                                <x-input-error :messages="$errors->get('admin_note')" class="mt-2" />
                            </div>

                            <div class="grid gap-3 sm:grid-cols-2">
                                <button name="action" value="approve" class="rounded-2xl bg-market-orange px-4 py-3 text-sm font-black text-white hover:bg-market-orange/90">
                                    Approve
                                </button>
                                <button name="action" value="reject" class="rounded-2xl border border-gray-200 bg-white px-4 py-3 text-sm font-black text-gray-900 hover:bg-gray-50">
                                    Decline
                                </button>
                            </div>
                        </form>
                    @endif
                </div>
            </aside>
        </div>
    </div>
</x-app-layout>

