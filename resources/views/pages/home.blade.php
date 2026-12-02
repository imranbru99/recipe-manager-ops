@extends('layouts.app')
@section('title', 'Civicdesk')
@section('meta_description', 'Riyadh is where Civicdesk put Recipe Manager. The desk covers the sale, the work, the stock, and the staff rota.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Riyadh · Restaurant</p>
<h1>Recipe Manager</h1>
<p>Riyadh is where Civicdesk put Recipe Manager. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Civicdesk</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Civicdesk keeps</h2>
<p class="lede">These six books are the operating record for Recipe Manager. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Recipe Manager</h3><p>Recipe, Portions, Food cost, Approved</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Recipe Manager</h3><p>Guest, Favourite dish, Usual covers, Guest note</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Civicdesk</h3><p>Money record, Net, Tax, Method</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Riyadh</h3><p>Person, Phone, Hours this week, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Recipe Manager</h3><p>Supplier, Last cost, Minimum order, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Civicdesk</h3><p>Entry, Follow up, What happened, Severity</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Civicdesk Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@recipe-manager-ops.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@recipe-manager-ops.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
