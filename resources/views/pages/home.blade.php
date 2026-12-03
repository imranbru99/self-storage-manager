@extends('layouts.app')
@section('title', 'Kindredhall')
@section('meta_description', 'Self Storage Manager at Kindredhall is how a Mumbai desk opens the day: who is booked, what is owed, and what is running low.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Mumbai · Local business</p>
<h1>Self Storage Manager</h1>
<p>Self Storage Manager at Kindredhall is how a Mumbai desk opens the day: who is booked, what is owed, and what is running low.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Kindredhall</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Kindredhall keeps</h2>
<p class="lede">These six books are the operating record for Self Storage Manager. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Self Storage Manager</h3><p>Job title, Booked for, Charge, Desk note</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Self Storage Manager</h3><p>Account, Phone, City, Open balance</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Kindredhall</h3><p>Currency, Money note, Net, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Mumbai</h3><p>Phone, Hired, Skill, Review</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Self Storage Manager</h3><p>Ships from, Currency, Last cost, Next delivery</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Kindredhall</h3><p>Location, Severity, Minutes, Cost impact</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Kindredhall Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@self-storage-manager.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@self-storage-manager.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
