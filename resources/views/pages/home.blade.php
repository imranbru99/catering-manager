@extends('layouts.app')
@section('title', 'Velvetdesk')
@section('meta_description', 'In Oslo, Velvetdesk runs Catering Manager as the daily book of the kitchen, from the first quote to the paid invoice.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Oslo · Restaurant</p>
<h1>Catering Manager</h1>
<p>In Oslo, Velvetdesk runs Catering Manager as the daily book of the kitchen, from the first quote to the paid invoice.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Velvetdesk</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Velvetdesk keeps</h2>
<p class="lede">These six books are the operating record for Catering Manager. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Catering Manager</h3><p>Ticket, Table, Covers, Channel</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Catering Manager</h3><p>Guest, Favourite dish, Usual covers, Guest note</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Velvetdesk</h3><p>Money record, Due, Reference, Chase on</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Oslo</h3><p>Person, Phone, Hired, Review</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Catering Manager</h3><p>Supplier, Last cost, Preferred, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Velvetdesk</h3><p>Entry, Follow up, Closed, Severity</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Velvetdesk Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@catering-manager.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@catering-manager.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
