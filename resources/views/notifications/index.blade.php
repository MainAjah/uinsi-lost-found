<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Notifikasi') }}
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    {{ __(':jumlah belum dibaca', ['jumlah' => $unreadCount]) }}
                </p>
            </div>

            @if ($unreadCount > 0)
                <form method="POST" action="{{ route('notifications.read-all') }}">
                    @csrf
                    <button type="submit"
                            class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-xs font-semibold uppercase tracking-widest text-gray-700 hover:bg-gray-50">
                        {{ __('Tandai Semua Dibaca') }}
                    </button>
                </form>
            @endif
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if ($notifications->isEmpty())
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-10 text-center">
                    <h3 class="text-base font-medium text-gray-900">{{ __('Belum ada notifikasi') }}</h3>
                    <p class="mt-2 text-sm text-gray-500">
                        {{ __('Pembaruan status laporan dan klaim akan muncul di sini.') }}
                    </p>
                </div>
            @else
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <ul class="divide-y divide-gray-100">
                        @foreach ($notifications as $notification)
                            <li class="p-5 flex flex-wrap items-start justify-between gap-4 {{ $notification->read_at === null ? 'bg-indigo-50/50' : '' }}">
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-2">
                                        @if ($notification->read_at === null)
                                            <span class="inline-block h-2 w-2 rounded-full bg-indigo-600"></span>
                                        @endif
                                        <h3 class="text-sm font-semibold text-gray-900">{{ $notification->title }}</h3>
                                    </div>
                                    <p class="mt-1 text-sm text-gray-700">{{ $notification->body }}</p>
                                    <p class="mt-1 text-xs text-gray-400">
                                        {{ $notification->created_at->translatedFormat('d M Y H:i') }}
                                    </p>
                                </div>

                                @if ($notification->read_at === null)
                                    <form method="POST" action="{{ route('notifications.read', $notification) }}">
                                        @csrf
                                        <button type="submit"
                                                class="inline-flex items-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50">
                                            {{ __('Tandai Dibaca') }}
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-gray-400">{{ __('Dibaca') }}</span>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>

                @if ($notifications->hasPages())
                    <div>
                        {{ $notifications->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
</x-app-layout>
