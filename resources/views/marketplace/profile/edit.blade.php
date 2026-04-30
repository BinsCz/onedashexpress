<x-market-layout>
    <div class="flex items-center justify-between gap-3">
        <div>
            <div class="text-xs font-semibold text-gray-500 dark:text-gray-400">My Account</div>
            <h1 class="text-xl font-extrabold tracking-tight">Profile</h1>
        </div>
        <a href="{{ route('home') }}" class="text-sm font-semibold text-market-orange hover:underline">
            Back to shop
        </a>
    </div>

    <div class="mt-8 grid gap-8 lg:grid-cols-12">
        <!-- LEFT CARD -->
        <section class="lg:col-span-7">
            <div class="group relative rounded-3xl border border-gray-200 bg-white p-6 shadow-md transition hover:shadow-xl dark:border-gray-800 dark:bg-gray-900">
                
                <!-- subtle inner glow -->
                <div class="pointer-events-none absolute inset-0 rounded-3xl ring-1 ring-inset ring-white/40 dark:ring-gray-800/40"></div>

                <div class="mb-4 text-sm font-extrabold tracking-wide">Basic info</div>

                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    @method('PATCH')

                    <!-- AVATAR -->
                    <div class="flex items-center gap-5">
                        @if ($user->avatar_path)
                            <img src="{{ asset('storage/'.$user->avatar_path) }}"
                                 class="h-20 w-20 rounded-3xl object-cover ring-2 ring-gray-200 shadow-sm dark:ring-gray-700" />
                        @else
                            <div class="grid h-20 w-20 place-items-center rounded-3xl bg-gray-50 text-market-orange ring-2 ring-gray-200 shadow-sm dark:bg-gray-950 dark:ring-gray-700">
                                <span class="text-2xl font-black">
                                    {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                                </span>
                            </div>
                        @endif

                        <div class="flex-1">
                            <label class="text-xs font-semibold text-gray-600 dark:text-gray-400">
                                Profile picture
                            </label>

                            <input type="file" name="avatar" accept="image/*"
                                   class="mt-2 w-full rounded-2xl border border-gray-200 bg-white text-sm text-gray-900 shadow-sm file:mr-3 file:rounded-xl file:border-0 file:bg-gray-900 file:px-4 file:py-2 file:text-sm file:font-bold file:text-white hover:file:bg-gray-800 dark:border-gray-800 dark:bg-gray-950 dark:text-gray-100" />

                            <x-input-error :messages="$errors->get('avatar')" class="mt-2" />

                            <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                Max 5MB. Stored in storage/app/public/avatars.
                            </div>
                        </div>
                    </div>

                    <!-- INPUTS -->
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label class="text-xs font-semibold text-gray-600 dark:text-gray-400">Full name</label>
                            <input name="name" value="{{ old('name', $user->name) }}"
                                   class="mt-2 w-full rounded-2xl border-gray-200 bg-white text-sm shadow-sm focus:border-market-orange focus:ring-2 focus:ring-market-orange/20 dark:border-gray-800 dark:bg-gray-950 dark:text-gray-100" />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <div>
                            <label class="text-xs font-semibold text-gray-600 dark:text-gray-400">Phone</label>
                            <input name="phone" value="{{ old('phone', $user->phone) }}"
                                   class="mt-2 w-full rounded-2xl border-gray-200 bg-white text-sm shadow-sm focus:border-market-orange focus:ring-2 focus:ring-market-orange/20 dark:border-gray-800 dark:bg-gray-950 dark:text-gray-100" />
                            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                        </div>
                    </div>

                    <div>
                        <label class="text-xs font-semibold text-gray-600 dark:text-gray-400">Email</label>
                        <input value="{{ $user->email }}" disabled
                               class="mt-2 w-full rounded-2xl border-gray-200 bg-gray-50 text-sm text-gray-600 shadow-inner dark:border-gray-800 dark:bg-gray-950 dark:text-gray-300" />
                        <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                            To change email/password, use Dashboard → Profile page.
                        </div>
                    </div>

                    <button class="w-full rounded-2xl bg-market-orange px-4 py-3 text-sm font-black text-white shadow-md transition hover:shadow-lg hover:bg-market-orange/90">
                        Save profile
                    </button>
                </form>
            </div>
        </section>

        <!-- RIGHT CARD -->
        <aside class="lg:col-span-5">
            <div class="group relative rounded-3xl border border-gray-200 bg-white p-6 shadow-md transition hover:shadow-xl dark:border-gray-800 dark:bg-gray-900">

                <div class="pointer-events-none absolute inset-0 rounded-3xl ring-1 ring-inset ring-white/40 dark:ring-gray-800/40"></div>

                <div class="mb-1 text-sm font-extrabold tracking-wide">Saved address</div>
                <p class="mb-4 text-xs text-gray-500 dark:text-gray-400">
                    Used as default in checkout.
                </p>

                <form method="POST" action="{{ route('profile.update') }}" class="space-y-5">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label class="text-xs font-semibold text-gray-600 dark:text-gray-400">Address</label>
                        <input name="address[line1]"
                               value="{{ old('address.line1', $user->address['line1'] ?? '') }}"
                               class="mt-2 w-full rounded-2xl border-gray-200 bg-white text-sm shadow-sm focus:border-market-orange focus:ring-2 focus:ring-market-orange/20 dark:border-gray-800 dark:bg-gray-950 dark:text-gray-100"
                               placeholder="Street, building, barangay..." />
                        <x-input-error :messages="$errors->get('address.line1')" class="mt-2" />
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label class="text-xs font-semibold text-gray-600 dark:text-gray-400">City</label>
                            <input name="address[city]"
                                   value="{{ old('address.city', $user->address['city'] ?? '') }}"
                                   class="mt-2 w-full rounded-2xl border-gray-200 bg-white text-sm shadow-sm focus:border-market-orange focus:ring-2 focus:ring-market-orange/20 dark:border-gray-800 dark:bg-gray-950 dark:text-gray-100" />
                        </div>

                        <div>
                            <label class="text-xs font-semibold text-gray-600 dark:text-gray-400">Notes</label>
                            <input name="address[notes]"
                                   value="{{ old('address.notes', $user->address['notes'] ?? '') }}"
                                   class="mt-2 w-full rounded-2xl border-gray-200 bg-white text-sm shadow-sm focus:border-market-orange focus:ring-2 focus:ring-market-orange/20 dark:border-gray-800 dark:bg-gray-950 dark:text-gray-100"
                                   placeholder="Landmark, etc." />
                        </div>
                    </div>

                    <button class="w-full rounded-2xl bg-gray-900 px-4 py-3 text-sm font-black text-white shadow-md transition hover:shadow-lg hover:bg-gray-800">
                        Save address
                    </button>
                </form>
            </div>
        </aside>
    </div>
</x-market-layout>