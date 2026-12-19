@extends('admin.layouts.app')

@section('title', 'Robots.txt Manager – NIF Global Ghatkopar Admin')
@section('page_title', 'Robots.txt Manager')

@section('content')
@include('admin.seo._nav')

@if($errors->any())
    <div class="adm-alert adm-alert-error">{{ $errors->first() }}</div>
@endif

@php
    $rules = $robots->rules ?? [
        ['directive' => 'Disallow', 'path' => '/admin', 'enabled' => true],
        ['directive' => 'Disallow', 'path' => '/admin/', 'enabled' => true],
        ['directive' => 'Allow', 'path' => '/', 'enabled' => true],
    ];
    $versions = $robots->previous_versions ?? [];
@endphp

<div class="adm-panel">
    <div class="adm-panel-head adm-panel-head-row">
        <div>
            <h3>Robots.txt Editor &amp; Rule Builder</h3>
            <p>Changes save karne par database aur physical <code>/robots.txt</code> file dono securely update hote hain.</p>
        </div>
        <div style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
            <a href="{{ route('seo.robots') }}" target="_blank" rel="noopener noreferrer" class="adm-btn-outline">Preview /robots.txt</a>
            <form method="POST" action="{{ route('admin.seo.robots.restore') }}" onsubmit="return confirm('Restore default robots.txt configuration?');">
                @csrf
                <button type="submit" class="adm-btn-outline">Restore Default</button>
            </form>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.seo.robots.update') }}" class="adm-form" id="robotsForm">
        @csrf
        @method('PUT')

        <div style="margin-bottom: 18px;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;gap:10px;flex-wrap:wrap;">
                <label style="font-weight:700;font-size:.92rem;">Quick Rule Builder (Enable / Disable / Add Allow &amp; Disallow)</label>
                <div style="display:flex;gap:8px;">
                    <button type="button" id="addRuleBtn" class="adm-btn-outline">+ Add Rule</button>
                    <button type="button" id="syncRulesToTextBtn" class="adm-btn-outline">Apply Rules to Editor</button>
                </div>
            </div>

            <div id="rulesWrap" style="display:grid;gap:8px;">
                @foreach($rules as $i => $rule)
                    <div class="rule-row" style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;padding:10px 12px;border:1px solid #ecd9d4;border-radius:10px;background:#fffaf8;">
                        <label class="adm-check" style="margin:0;">
                            <input type="checkbox" name="rule_enabled[{{ $i }}]" value="1" class="rule-enabled" @checked($rule['enabled'] ?? true)>
                            <span>On</span>
                        </label>
                        <select name="rule_directives[]" class="rule-directive" style="height:38px;padding:0 10px;border:1px solid #dcc5c0;border-radius:8px;font:inherit;">
                            <option value="Disallow" @selected(($rule['directive'] ?? '') === 'Disallow')>Disallow</option>
                            <option value="Allow" @selected(($rule['directive'] ?? '') === 'Allow')>Allow</option>
                        </select>
                        <input type="text" name="rule_paths[]" value="{{ $rule['path'] ?? '' }}" class="rule-path" placeholder="/path/" style="flex:1;min-width:180px;height:38px;padding:0 12px;border:1px solid #dcc5c0;border-radius:8px;font:inherit;">
                        <button type="button" class="adm-btn-danger remove-rule-btn">Remove</button>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="adm-field">
            <label for="robotsContent">Robots.txt Content (Direct Text Editor)</label>
            <textarea id="robotsContent" name="content" rows="10" required style="font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: .88rem;">{{ old('content', $robots->content) }}</textarea>
        </div>

        <div class="adm-form-actions adm-form-actions-between">
            <label class="adm-check">
                <input type="checkbox" name="include_sitemap" id="includeSitemapChk" value="1" @checked(old('include_sitemap', $robots->include_sitemap))>
                <span>Automatically include Sitemap URL ({{ url('/sitemap.xml') }})</span>
            </label>
            <button type="submit" class="adm-btn">Save &amp; Publish Robots.txt</button>
        </div>
    </form>
</div>

@if(!empty($versions))
<div class="adm-panel">
    <div class="adm-panel-head">
        <div>
            <h3>Previous Robots.txt Backups</h3>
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
                            <form method="POST" action="{{ route('admin.seo.robots.restore-version') }}">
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

<script>
(function () {
    var rulesWrap = document.getElementById('rulesWrap');
    var addRuleBtn = document.getElementById('addRuleBtn');
    var syncBtn = document.getElementById('syncRulesToTextBtn');
    var contentEl = document.getElementById('robotsContent');
    var sitemapChk = document.getElementById('includeSitemapChk');
    var sitemapLine = 'Sitemap: ' + @json(rtrim(url('/'), '/') . '/sitemap.xml');

    if (!rulesWrap || !contentEl) return;

    function bindRow(row) {
        var rm = row.querySelector('.remove-rule-btn');
        if (rm) {
            rm.addEventListener('click', function () {
                row.remove();
            });
        }
    }

    rulesWrap.querySelectorAll('.rule-row').forEach(bindRow);

    if (addRuleBtn) {
        addRuleBtn.addEventListener('click', function () {
            var idx = rulesWrap.querySelectorAll('.rule-row').length;
            var row = document.createElement('div');
            row.className = 'rule-row';
            row.style.cssText = 'display:flex;gap:8px;align-items:center;flex-wrap:wrap;padding:10px 12px;border:1px solid #ecd9d4;border-radius:10px;background:#fffaf8;';
            row.innerHTML =
                '<label class="adm-check" style="margin:0;"><input type="checkbox" name="rule_enabled[' + idx + ']" value="1" class="rule-enabled" checked><span>On</span></label>' +
                '<select name="rule_directives[]" class="rule-directive" style="height:38px;padding:0 10px;border:1px solid #dcc5c0;border-radius:8px;font:inherit;"><option value="Disallow">Disallow</option><option value="Allow">Allow</option></select>' +
                '<input type="text" name="rule_paths[]" class="rule-path" placeholder="/path/" style="flex:1;min-width:180px;height:38px;padding:0 12px;border:1px solid #dcc5c0;border-radius:8px;font:inherit;">' +
                '<button type="button" class="adm-btn-danger remove-rule-btn">Remove</button>';
            rulesWrap.appendChild(row);
            bindRow(row);
        });
    }

    if (syncBtn) {
        syncBtn.addEventListener('click', function () {
            var lines = ['User-agent: *'];
            rulesWrap.querySelectorAll('.rule-row').forEach(function (row) {
                var on = row.querySelector('.rule-enabled')?.checked;
                var dir = row.querySelector('.rule-directive')?.value || 'Disallow';
                var path = (row.querySelector('.rule-path')?.value || '').trim();
                if (on && path !== '') {
                    lines.push(dir + ': ' + path);
                }
            });
            if (sitemapChk && sitemapChk.checked) {
                lines.push('');
                lines.push(sitemapLine);
            }
            contentEl.value = lines.join('\n') + '\n';
        });
    }
})();
</script>
@endsection
