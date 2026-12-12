@extends('admin.layouts.app')

@section('title', 'Dashboard – NIF Global Ghatkopar Admin')
@section('page_title', 'Dashboard')

@section('content')
<div class="adm-hero-banner">
    <div>
        <h3>Welcome back, {{ auth()->user()->name }}</h3>
        <p>NIF Global Ghatkopar admin panel ready hai. Ab step-by-step modules dynamic kiye ja sakte hain.</p>
    </div>
</div>

<div class="adm-stats">
    <div class="adm-stat-card">
        <span>Total Pages</span>
        <b>10</b>
    </div>
    <div class="adm-stat-card">
        <span>Enquiries</span>
        <b>0</b>
    </div>
    <div class="adm-stat-card">
        <span>Hero Slides</span>
        <b>{{ $heroSlidesCount }}</b>
    </div>
    <div class="adm-stat-card">
        <span>Admin Status</span>
        <b>Active</b>
    </div>
</div>

<h3 class="adm-section-title">Dynamic Modules Roadmap</h3>
<div class="adm-modules">
    @foreach($modules as $module)
        <div class="adm-module-card">
            <div class="adm-module-top">
                <h4>{{ $module['title'] }}</h4>
                <span class="adm-badge {{ $module['status'] === 'Active' ? 'is-live' : '' }}">{{ $module['status'] }}</span>
            </div>
            <p>{{ $module['description'] }}</p>
            @if(!empty($module['url']))
                <a href="{{ $module['url'] }}" class="adm-module-link">Manage &rarr;</a>
            @endif
        </div>
    @endforeach
</div>
@endsection
