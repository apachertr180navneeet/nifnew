@extends('admin.layouts.app')

@section('title', 'Enquiries & Leads – NIF Global Ghatkopar Admin')
@section('page_title', 'Enquiries & Leads')

@section('content')
<div class="adm-tabs" role="tablist">
    <a href="{{ route('admin.enquiries.index') }}" class="adm-tab-btn {{ $status === 'all' ? 'is-active' : '' }}">All</a>
    <a href="{{ route('admin.enquiries.index', ['status' => 'new']) }}" class="adm-tab-btn {{ $status === 'new' ? 'is-active' : '' }}">New</a>
    <a href="{{ route('admin.enquiries.index', ['status' => 'contacted']) }}" class="adm-tab-btn {{ $status === 'contacted' ? 'is-active' : '' }}">Contacted</a>
    <a href="{{ route('admin.enquiries.index', ['status' => 'closed']) }}" class="adm-tab-btn {{ $status === 'closed' ? 'is-active' : '' }}">Closed</a>
</div>

<div class="adm-panel">
    <div class="adm-panel-head adm-panel-head-row">
        <div>
            <h3>Submitted Enquiries ({{ $enquiries->count() }})</h3>
            <p>Contact page aur website forms se aane wali saari enquiries yahan save hoti hain.</p>
        </div>
    </div>

    @if($enquiries->isEmpty())
        <p class="adm-empty">No enquiries found yet.</p>
    @else
        <div class="adm-table-wrap">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Name &amp; Email</th>
                        <th>Phone</th>
                        <th>Course</th>
                        <th>Message</th>
                        <th>Status</th>
                        <th class="adm-th-actions">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($enquiries as $enquiry)
                        <tr>
                            <td style="white-space:nowrap;">{{ $enquiry->created_at?->format('d M Y, h:i A') }}</td>
                            <td>
                                <strong>{{ $enquiry->name }}</strong>
                                @if($enquiry->email)
                                    <div style="color: var(--adm-mute); font-size: .8rem;">{{ $enquiry->email }}</div>
                                @endif
                            </td>
                            <td style="white-space:nowrap;">{{ $enquiry->phone }}</td>
                            <td>{{ $enquiry->course ?: '—' }}</td>
                            <td style="max-width:260px;">{{ $enquiry->message ?: '—' }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.enquiries.status', $enquiry) }}">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" onchange="this.form.submit()" style="height:34px;padding:0 10px;border:1px solid #dcc5c0;border-radius:8px;font:inherit;font-size:.82rem;">
                                        <option value="new" @selected($enquiry->status === 'new')>New</option>
                                        <option value="contacted" @selected($enquiry->status === 'contacted')>Contacted</option>
                                        <option value="closed" @selected($enquiry->status === 'closed')>Closed</option>
                                    </select>
                                </form>
                            </td>
                            <td>
                                <div class="adm-table-actions">
                                    <form method="POST" action="{{ route('admin.enquiries.destroy', $enquiry) }}" onsubmit="return confirm('Delete this enquiry?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="adm-btn-danger">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
