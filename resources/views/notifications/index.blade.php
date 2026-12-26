@extends(auth()->user()->is_admin ? 'layouts.admin' : 'layouts.frontend')
@section('content')
<section class="py-5"><div class="container">
<h2>Notifikasi</h2>
<form method="POST" action="{{ route('notifications.readAll') }}">@csrf<button class="btn btn-sm btn-primary mb-3">Tandai semua dibaca</button></form>
<ul class="list-group">
@forelse($notifications as $notification)
<li class="list-group-item rm-notif-item {{ $notification->read_at ? '' : 'unread font-weight-bold' }}">
{{ $notification->data['message'] ?? 'Notifikasi' }}
<small class="text-muted d-block">{{ $notification->created_at->format('d-m-Y H:i') }}</small></li>
@empty<li class="list-group-item text-muted text-center py-4">Belum ada notifikasi.</li>@endforelse
</ul>{{ $notifications->links() }}
</div></section>
@endsection
