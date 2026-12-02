@extends('layouts.app')
@section('title', 'Brightworks')
@section('meta_description', 'Brightworks in Medellin: For retail in Medellin, Brightworks uses Customer Segment Retail instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Medellin · Retail</p>
<h1>Customer Segment Retail</h1>
<p>Brightworks in Medellin: For retail in Medellin, Brightworks uses Customer Segment Retail instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Brightworks</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Brightworks keeps</h2>
<p class="lede">These six books are the operating record for Customer Segment Retail. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Customer Segment Retail</h3><p>Counter, SKU, Aisle, Taxable</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Customer Segment Retail</h3><p>Shopper, Loyalty code, Visits, Last visit</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Brightworks</h3><p>Money record, Issued, Due, Reference</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Medellin</h3><p>Person, Shift, Phone, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Customer Segment Retail</h3><p>Supplier, Supplier SKU, Lead days, Supplier contact</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Brightworks</h3><p>Entry, Time, What happened, Severity</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Brightworks Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@customer-segment-retail.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@customer-segment-retail.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
