@extends('layouts.app')
@section('title', 'Velvetpost')
@section('meta_description', 'In Mexico City, Velvetpost runs Multi Farm Manager as the daily book of the farm, from the first quote to the paid invoice.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Mexico City · Agriculture</p>
<h1>Multi Farm Manager</h1>
<p>In Mexico City, Velvetpost runs Multi Farm Manager as the daily book of the farm, from the first quote to the paid invoice.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Velvetpost</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Velvetpost keeps</h2>
<p class="lede">These six books are the operating record for Multi Farm Manager. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Multi Farm Manager</h3><p>Field, Crop or herd, Irrigated, Quantity</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Multi Farm Manager</h3><p>Account, Contact, Credit ok, Window start</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Velvetpost</h3><p>Money record, Payer, Reference, Chase on</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Mexico City</h3><p>Person, Shift, Hourly rate, Hours this week</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Multi Farm Manager</h3><p>Supplier, Supplier SKU, Last cost, Lead days</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Velvetpost</h3><p>Entry, Time, Location, File reference</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Velvetpost Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@multi-farm-manager.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@multi-farm-manager.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
