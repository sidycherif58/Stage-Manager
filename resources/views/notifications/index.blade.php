@extends('base')

@section('title', 'Notifications')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-brand-900">Notifications</h1>
        @if ($notifications->total() > 0)
            <form method="POST" action="{{ route('notifications.read-all') }}">
                @csrf
                @method('PATCH')
                <button class="brand-button">
                    Tout marquer comme lu
                </button>
            </form>
        @endif
    </div>

    <div class="space-y-3">
        @forelse ($notifications as $notification)
            <div class="brand-card p-4 {{ $notification->read_at ? 'opacity-70' : 'border-l-4 border-rosebrand-500' }}">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="font-semibold">{{ $notification->data['title'] ?? 'Notification' }}</p>
                        <p class="text-sm text-gray-600 mt-1">{{ $notification->data['message'] ?? '' }}</p>
                        @if (!empty($notification->data['url']))
                            <a href="{{ $notification->data['url'] }}" class="mt-2 inline-flex text-sm font-medium brand-link hover:underline">
                                Consulter
                            </a>
                        @endif
                        <p class="text-xs text-gray-400 mt-2">{{ $notification->created_at->diffForHumans() }}</p>
                    </div>
                    @unless ($notification->read_at)
                        <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                            @csrf
                            @method('PATCH')
                            <button class="text-sm font-medium brand-link hover:underline">Marquer comme lu</button>
                        </form>
                    @endunless
                </div>
            </div>
        @empty
            <div class="brand-card p-6 text-slate-500">Aucune notification.</div>
        @endforelse
    </div>

    <div class="mt-6">{{ $notifications->links() }}</div>
@endsection
