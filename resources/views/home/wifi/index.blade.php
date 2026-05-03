@extends('layouts.master') 
@section('content')

<div class="content-wrapper">

<div class="content-header">
<div class="container-fluid">
<div class="row mb-2">

<div class="col-sm-6">
<h1 class="m-0">Dashboard</h1>
</div>

<div class="col-sm-6">
<ol class="breadcrumb float-sm-right">
<li class="breadcrumb-item"><a href="#">Home</a></li>
<li class="breadcrumb-item active">Dashboard</li>
</ol>
</div>

</div>
</div>
</div>

<section class="content">
<div class="row">
<div class="col-lg-12">

<div class="card">

<div class="card-header">
<h3>Data Wifi - {{ $pelanggan->nama }}</h3>

<a class="btn btn-secondary" href="{{ route('pelanggan.index') }}">
<i class="fas fa-arrow-left"></i> Kembali
</a>
</div>

<div class="card-body">

<table class="table table-bordered table-striped align-middle">

<thead>
<tr>
<th>#</th>
<th>Nama Pelanggan</th>
<th>Nama Wifi</th>
<th>Password</th>
<th>MBPS</th>
<th>Waktu Tenggang</th>
<th>Status</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>

@foreach ($wifi as $w)

@php
    // 🔥 hitung selisih (PASTI MUNDUR)
    $selisih = floor($w->updated_at->diffInMinutes(now()));

    // 🔥 hitung sisa
    $sisa = (int) $w->waktu_tenggang - (int) $selisih;

    // 🔥 CEK PAUSE (updated_at di masa depan)
    if($w->updated_at > now()){
        $sisa = (int) $w->waktu_tenggang;
        $status = 'PAUSE';
    } else {
        if($sisa <= 0){
            $sisa = 0;
            $status = 'OFF';
        } else {
            $status = 'ON';
        }
    }
@endphp

<tr>

<td class="text-center">{{ $loop->iteration }}</td>
<td>{{ $w->pelanggan->nama ?? '-' }}</td>
<td>{{ $w->nama_wifi }}</td>
<td>{{ $w->password }}</td>
<td>{{ $w->m_b_p_s->kecepatan }} MBPS</td>

<td>
{{ $sisa }} hari
</td>

<td>
@if($status == 'ON')
    <span class="badge bg-success">ON</span>
@elseif($status == 'PAUSE')
    <span class="badge bg-warning">OFF</span>
@else
    <span class="badge bg-danger">OFF</span>
@endif
</td>

<td class="text-center">

<a class="btn btn-warning btn-sm" href="{{ route('wifi.edit', $w->id) }}">
<i class="fas fa-edit"></i> Edit
</a>

<a class="btn btn-success btn-sm" href="{{ route('wifi.refresh', $w->id) }}">
<i class="fas fa-sync"></i> Refresh
</a>

@if($status == 'ON')
    <a class="btn btn-danger btn-sm" href="{{ route('wifi.nonaktif', $w->id) }}">
        <i class="fas fa-power-off"></i> Non aktif
    </a>
@elseif($status == 'PAUSE')
    <a class="btn btn-primary btn-sm" href="{{ route('wifi.aktifkan', $w->id) }}">
        <i class="fas fa-play"></i> Aktifkan
    </a>
@endif

</td>

</tr>
@endforeach

</tbody>

</table>

</div>
</div>

</div>
</div>
</section>

</div>

{{-- 🔥 AUTO REFRESH TIAP 1 MENIT --}}
<script>
setInterval(() => {
    location.reload();
}, 60000);
</script>

@endsection