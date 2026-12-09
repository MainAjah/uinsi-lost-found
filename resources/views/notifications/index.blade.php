<x-app-layout>
    <div class="page-shell py-8 sm:py-10">
        <div class="mx-auto max-w-4xl space-y-6">

            @php
                $messages = [
                    'notification-read' => __('Notifikasi ditandai sudah dibaca.'),
                    'notifications-all-read' => __('Semua notifikasi ditandai sudah dibaca.'),
                    'notifications-all-deleted' => __('Semua notifikasi berhasil dihapus.'),
                ];
            @endphp

            @if (session('status') && isset($messages[session('status')]))
                <div class="notice notice-success">
                    {{ $messages[session('status')] }}
                </div>
            @endif

            @if ($notifications->isNotEmpty())
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <p class="text-sm text-stone-600">
                        {{ __(':jumlah belum dibaca', ['jumlah' => $unreadCount]) }}
                    </p>

                    <div class="flex flex-wrap gap-2">
                        @if ($unreadCount > 0)
                            <form method="POST" action="{{ route('notifications.read-all') }}">
                                @csrf
                                <button type="submit" class="btn btn-secondary btn-sm">
                                    {{ __('Baca Semua') }}
                                </button>
                            </form>
                        @endif

                        <form method="POST" action="{{ route('notifications.destroy-all') }}"
                              onsubmit="return confirm('{{ __('Hapus semua notifikasi? Tindakan ini tidak dapat dibatalkan.') }}')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">
                                {{ __('Hapus Semua') }}
                            </button>
                        </form>
                    </div>
                </div>
            @endif

            @if ($notifications->isEmpty())
                <div class="card p-12 text-center">
                    <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-cream-100 text-clay-400">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                        </svg>
                    </span>
                    <h3 class="mt-4 font-display text-lg font-semibold text-stone-900">{{ __('Belum ada notifikasi') }}</h3>
                    <p class="mx-auto mt-2 max-w-sm text-sm text-stone-600">
                        {{ __('Pembaruan status laporan akan muncul di sini.') }}
                    </p>
                </div>
            @else
                <div class="card overflow-hidden">
                    <ul class="divide-y divide-stone-100">
                        @foreach ($notifications as $notification)
                            <li class="flex flex-wrap items-start justify-between gap-4 p-5 {{ $notification->read_at === null ? 'bg-clay-50/50' : '' }}">
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-2">
                                        @if ($notification->read_at === null)
                                            <span class="inline-block h-2 w-2 rounded-full bg-clay-600"></span>
                                        @endif
                                        <h3 class="text-sm font-semibold text-stone-900">{{ $notification->title }}</h3>
                                    </div>
                                    <p class="mt-1 text-sm leading-relaxed text-stone-700">{{ $notification->body }}</p>
                                    <p class="mt-1.5 text-xs text-stone-400">
                                        {{ $notification->created_at->translatedFormat('d M Y H:i') }}
                                    </p>
                                </div>

                                @if ($notification->read_at === null)
                                    <form method="POST" action="{{ route('notifications.read', $notification) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-secondary btn-sm">
                                            {{ __('Tandai Dibaca') }}
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-stone-400">{{ __('Dibaca') }}</span>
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