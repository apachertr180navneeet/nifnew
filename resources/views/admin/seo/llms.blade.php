@extends('admin.layouts.app')

@section('title', 'LLMs.txt Manager – NIF Global Ghatkopar Admin')
@section('page_title', 'LLMs.txt Manager')

@section('content')
@include('admin.seo._nav')

@if($errors->any())
    <div class="adm-alert adm-alert-error">{{ $errors->first() }}</div>
@endif

@php
    $versions = $llms->previous_versions ?? [];
@endphp

<div class="adm-panel">
    <div class="adm-panel-head adm-panel-head-row">
        <div>
            <h3>LLMs.txt Editor (AI &amp; LLM Discovery)</h3>
            <p>Manage <code>/llms.txt</code> for AI assistants and search engines. Saving updates both database and physical <code>public/llms.txt</code>.</p>
        </div>
        <div style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
            <a href="{{ route('seo.llms') }}" target="_blank" rel="noopener noreferrer" class="adm-btn-outline">Preview /llms.txt</a>
            <form method="POST" action="{{ route('admin.seo.llms.restore') }}" onsubmit="return confirm('Restore default llms.txt content?');">
                @csrf
                <button type="submit" class="adm-btn-outline">Restore Default</button>
            </form>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.seo.llms.update') }}" class="adm-form">
        @csrf
        @method('PUT')

        <div class="adm-field">
            <label for="llmsContent">LLMs.txt Content (Markdown)</label>
            <textarea id="llmsContent" name="content" rows="16" required style="font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: .88rem; line-height: 1.55;">{{ old('content', $llms->content) }}</textarea>
        </div>

        <div class="adm-form-actions adm-form-actions-between">
            <label class="adm-check">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $llms->is_active))>
                <span>Enable Public /llms.txt</span>
            </label>
            <button type="submit" class="adm-btn">Save &amp; Publish LLMs.txt</button>
        </div>
    </form>
</div>

@if(!empty($versions))
<div class="adm-panel">
    <div class="adm-panel-head">
        <div>
            <h3>Previous LLMs.txt Backups</h3>
            <p>Rollback to a previously saved version if needed.</p>
        </div>
    </div>

    <div class="adm-table-wrap">
        <table class="adm-table">
            <thead>
                <tr>
                    <th>Saved At</th>
                    <th>Saved By</th>
                    <th>Preview</th>
                    <th class="adm-th-actions">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($versions as $idx => $ver)
                    <tr>
                        <td style="white-space:nowrap;">{{ $ver['saved_at'] ?? '—' }}</td>
                        <td>{{ $ver['saved_by'] ?? 'System' }}</td>
                        <td><code style="font-size:.78rem;">{{ \Illuminate\Support\Str::limit(str_replace("\n", ' | ', (string) ($ver['content'] ?? '')), 110) }}</code></td>
                        <td>
                            <form method="POST" action="{{ route('admin.seo.llms.restore-version') }}">
                                @csrf
                                <input type="hidden" name="version_index" value="{{ $idx }}">
                                <button type="submit" class="adm-btn-outline">Restore</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection
