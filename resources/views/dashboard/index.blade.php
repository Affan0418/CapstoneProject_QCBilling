@extends('layouts.app')

@section('title', 'Dashboard - QC Billco')

@section('content')
    <h1>Dashboard QC Billco</h1>
    <p>Selamat datang, <strong>{{ $user->name }}</strong>.</p>

    {{-- BLOK KHUSUS ROLE: REGION --}}
    @if($user->isRegion())
        <section>
            <h2>Panel Region Sumbagsel (Kosong)</h2>
            <p>Area untuk Filter (Branch, Agency, Periode PS, Performa Sales), Kartu KPI, Grafik % QC per Branch & Pemahaman Billing, serta Tabel Performa Agency.</p>
        </section>
    @endif

    {{-- BLOK KHUSUS ROLE: ADMIN BRANCH --}}
    @if($user->isBranch())
        <section>
            <h2>Panel Admin Branch {{ $user->branch?->name }} (Kosong)</h2>
            <p>Area untuk Ringkasan Pelanggan Cabang, Akses Cepat Import Excel, dan Monitoring Agency di wilayah cabang.</p>
        </section>
    @endif

    {{-- BLOK KHUSUS ROLE: AGENCY (SPV) --}}
    @if($user->isAgency())
        <section>
            <h2>Panel Agency {{ $user->agency?->name }} (Kosong)</h2>
            <p>Area untuk Ringkasan Antrean Pelanggan Belum QC / In Progress / Selesai pada area agency ini.</p>
        </section>
    @endif
@endsection