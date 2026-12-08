@extends('layouts.app')

@section('title', 'Best Fashion Design Institute in Mumbai – NIF Global Ghatkopar')
@section('meta_description', 'Best Fashion Design Institute in Mumbai – NIF Global Ghatkopar. Certificate, Diploma, B.Des, B.Voc & M.Voc Fashion Design courses with celebrity mentorship.')

@section('content')
@include('partials.page-hero', [
    'breadcrumb' => 'Fashion Design',
    'heading' => 'Best Fashion Design Institute <em>in Mumbai</em>',
    'subtitle' => 'From concept sketching and pattern making to international runway collections — build a powerhouse career in Fashion Design at NIF Global Ghatkopar.'
])

<section class="inner-sec">
    <div class="wrap inner-grid">
        <div class="inner-copy">
            <div class="eyebrow">Fashion Design Programme</div>
            <h2>Learn Fashion With a <em>Global Perspective</em></h2>
            <p>Our Fashion Design curriculum blends traditional atelier craftsmanship with modern digital fashion tools, trend forecasting, sustainable textiles, and live garment construction.</p>
            <ul class="inner-points">
                <li><div><b>1 Year Foundation to M.Voc &amp; B.Des</b><span>Flexible pathways after 10th, 12th, or Graduation — all approved by NSDC / Skill India.</span></div></li>
                <li><div><b>Celebrity Masterclasses &amp; Fashion Weeks</b><span>Mentorship from Manish Malhotra, Ananya Panday &amp; Ashley Rebello with Lakmé, NYFW, LFW &amp; Dubai exposure.</span></div></li>
                <li><div><b>Portfolio &amp; Placement Support</b><span>94% placement assistance across leading couture houses, retail brands, and export studios.</span></div></li>
            </ul>
            <a class="btn" href="{{ route('contact') }}">Apply for Fashion Design ↗</a>
        </div>
        <div class="inner-media">
            <img src="{{ asset('images/nif-img-06.jpg') }}" alt="Fashion Design at NIF Global Ghatkopar">
        </div>
    </div>
</section>

<section class="inner-sec alt">
    <div class="wrap">
        <div class="cta-strip">
            <div>
                <h2>Explore Fashion Design Eligibility &amp; Fees</h2>
                <p>Compare 1-Year Certificate, 3-Year B.Voc, 4-Year B.Des, and 2-Year M.Voc options with our counsellors.</p>
            </div>
            <a class="btn" href="{{ route('programmes') }}#programme-details">View All Eligibility ↗</a>
        </div>
    </div>
</section>
@endsection
