<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <h2 class="font-black text-xl text-gray-800 leading-tight">{{ $user->name }}</h2>
            <a href="{{ route('admin.users.index') }}" class="text-sm font-bold text-market-orange hover:underline">Back</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-flash-messages />
            <div class="rounded-2xl bg-white p-6 shadow-sm space-y-2 text-sm">
                <div><span class="text-gray-500">Email:</span> <span class="font-semibold">{{ $user->email }}</span></div>
                <div><span class="text-gray-500">Role:</span> <span class="font-semibold">{{ $user->role->value }}</span></div>
                @if ($user->shop)
                    <div><span class="text-gray-500">Shop:</span> <span class="font-semibold">{{ $user->shop->name }}</span></div>
                @endif
            </div>

            <div class="rounded-2xl bg-white p-6 shadow-sm">
                <div class="text-sm font-black">Update Role</div>
                <form method="POST" action="{{ route('admin.users.update', $user) }}" class="mt-4 flex gap-3">
                    @csrf
                    @method('PUT')
                    <select name="role" class="flex-1 rounded-2xl border-gray-200 text-sm focus:border-market-orange focus:ring-market-orange/20">
                        @foreach (['admin','seller','customer','rider'] as $r)
                            <option value="{{ $r }}" @selected($user->role->value === $r)>{{ $r }}</option>
                        @endforeach
                    </select>
                    <button class="rounded-2xl bg-gray-900 px-4 py-3 text-sm font-black text-white hover:bg-gray-800">Save</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

