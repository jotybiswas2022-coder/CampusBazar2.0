@extends('backend.app')

@section('title', 'Contact messages — Campus Bazar Admin')

@section('content')
<div class="ad-page">

    <div class="ad-head">
        <div>
            <h1 class="ad-title">Contact messages</h1>
            <p class="ad-sub">Messages from the public contact page.</p>
        </div>
    </div>

    @include('backend.partials.flash')

    <div class="ad-card">
        @if ($contacts->isEmpty())
            <div class="ad-empty"><i class="bi bi-inbox"></i> No messages yet.</div>
        @else
            <div class="ad-table-wrap">
                <table class="ad-table">
                    <thead>
                        <tr><th>Name</th><th>Email</th><th>Message</th><th>Received</th><th></th></tr>
                    </thead>
                    <tbody>
                        @foreach ($contacts as $contact)
                            <tr>
                                <td style="font-weight:600;">{{ $contact->name }}</td>
                                <td>{{ $contact->email }}</td>
                                <td style="max-width:420px;">{{ $contact->message }}</td>
                                <td>{{ $contact->created_at->format('d M Y, h:i A') }}</td>
                                <td>
                                    <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST"
                                          onsubmit="return confirm('Delete this message?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="ad-btn ad-btn-danger ad-btn-sm"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-3">{{ $contacts->links() }}</div>
        @endif
    </div>

</div>
@endsection
