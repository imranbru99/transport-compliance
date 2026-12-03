@extends('layouts.app')
@section('title', 'Primeline')
@section('meta_description', 'Primeline keeps Transport Compliance on one screen so a transport team in Toronto can see jobs, stock, and cash together.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Toronto · Transport</p>
<h1>Transport Compliance</h1>
<p>Primeline keeps Transport Compliance on one screen so a transport team in Toronto can see jobs, stock, and cash together.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Primeline</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Primeline keeps</h2>
<p class="lede">These six books are the operating record for Transport Compliance. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Transport Compliance</h3><p>Control, Rule reference, Next due, Departed</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Transport Compliance</h3><p>Account, Contact, Credit ok, Owner</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Primeline</h3><p>Money record, Payer, Issued, Paid</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Toronto</h3><p>Person, Role title, Hourly rate, Phone</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Transport Compliance</h3><p>Supplier, Item, Pack quantity, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Primeline</h3><p>Entry, Happened, Location, Closed</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Primeline Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@transport-compliance.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@transport-compliance.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
