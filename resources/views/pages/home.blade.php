@extends('layouts.app')
@section('title', 'Harborwest')
@section('meta_description', 'Harborwest in Accra: For local business in Accra, Harborwest uses Country Business Manager instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Accra · Local business</p>
<h1>Country Business Manager</h1>
<p>Harborwest in Accra: For local business in Accra, Harborwest uses Country Business Manager instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Harborwest</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Harborwest keeps</h2>
<p class="lede">These six books are the operating record for Country Business Manager. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Country Business Manager</h3><p>Job title, Booked for, Due, Desk note</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Country Business Manager</h3><p>Account, Phone, City, Due</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Harborwest</h3><p>Money record, Payer, Due, Paid</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Accra</h3><p>Person, Role title, Phone, Hired</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Country Business Manager</h3><p>Supplier, Item, Lead days, Next delivery</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Harborwest</h3><p>Entry, Happened, Closed, What happened</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Harborwest Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@country-business-manager.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@country-business-manager.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
