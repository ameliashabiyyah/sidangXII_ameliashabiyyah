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
<div class="container-fluid">

<div class="row">

<div class="col-lg-4 col-12">
<div class="small-box bg-info shadow">
<div class="inner">
<h3>{{ $totalMbps }}</h3>
<p>Total Paket Mbps</p>
</div>
<div class="icon">
<i class="fas fa-wifi"></i>
</div>
<a href="{{ route('m_b_p_s.index') }}" class="small-box-footer">
Lihat Data <i class="fas fa-arrow-circle-right"></i>
</a>
</div>
</div>

<div class="col-lg-4 col-12">
<div class="small-box bg-success shadow">
<div class="inner">
<h3>{{ $totalPelanggan }}</h3>
<p>Total Pelanggan</p>
</div>
<div class="icon">
<i class="fas fa-users"></i>
</div>
<a href="{{ route('pelanggan.index') }}" class="small-box-footer">
Lihat Data <i class="fas fa-arrow-circle-right"></i>
</a>
</div>
</div>

<div class="col-lg-4 col-12">
<div class="small-box bg-warning shadow">
<div class="inner">
<h3>{{ $totalAdmin }}</h3>
<p>Total Admin</p>
</div>
<div class="icon">
<i class="fas fa-user-shield"></i>
</div>
<a href="{{ route('user.index') }}" class="small-box-footer">
Lihat Data <i class="fas fa-arrow-circle-right"></i>
</a>
</div>
</div>

</div>

</div>
</section>

<section class="content">
<div class="row">
<div class="col-lg-12">

<div class="card">

<div class="card-header">
<h3>Data Wifi</h3>
</div>

<div class="card-body">

<!-- 🔍 SEARCH -->
<div class="mb-3">
    <input 
        type="text" 
        id="searchPelanggan" 
        class="form-control" 
        placeholder="Cari nama pelanggan..."
    >
</div>

<table class="table table-bordered table-striped align-middle">

<thead>
<tr>
<th>#</th>
<th>Nama Pelanggan</th>
<th>Waktu Tenggang</th>
<th>Status</th>
</tr>
</thead>

<tbody>

@foreach ($wifi as $w)

@php
    $selisih = floor($w->updated_at->diffInMinutes(now()));
    $sisa = (int) $w->waktu_tenggang - (int) $selisih;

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

<td class="nama-pelanggan">
    {{ $w->pelanggan->nama ?? '-' }}
</td>

<td class="tenggang">
    {{ $sisa }} hari
</td>

<td>
@if($status == 'ON')
    <span class="badge bg-success status-badge">ON</span>
@elseif($status == 'PAUSE')
    <span class="badge bg-warning status-badge">OFF</span>
@else
    <span class="badge bg-danger status-badge">OFF</span>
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

<!-- ✅ SCRIPT SEARCH -->
<script>
document.getElementById("searchPelanggan").addEventListener("keyup", function(){

let keyword = this.value.toLowerCase();
let rows = document.querySelectorAll("tbody tr");

rows.forEach(function(row){

    let nama = row.querySelector(".nama-pelanggan").innerText.toLowerCase();

    if(nama.includes(keyword)){
        row.style.display = "";
    } else {
        row.style.display = "none";
    }

});

});
</script>

<script>
document.addEventListener("DOMContentLoaded", function(){

let rows = document.querySelectorAll("tbody tr");

rows.forEach(function(row){

    let tenggang = row.querySelector(".tenggang");
    let status = row.querySelector(".status-badge");

    if(tenggang && status){

        let value = parseInt(tenggang.innerText);

        // 🔥 Bedakan kondisi TANPA ubah data
        if(status.innerText === "PAUSE"){
            status.className = "badge bg-warning status-badge";
        }
        else if(value <= 0){
            status.innerText = "OFF";
            status.className = "badge bg-danger status-badge";
        }
        else if(status.innerText === "ON"){
            status.className = "badge bg-success status-badge";
        }

    }

});

});
</script>

<!-- ✅ SWEET ALERT -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
@if (session('success'))
Swal.fire({
icon: "success",
title: "Berhasil",
text: "{{ session('success') }}",
showConfirmButton: true
});
@elseif (session('error'))
Swal.fire({
icon: "error",
title: "Gagal !",
text: "{{ session('error') }}",
showConfirmButton: true
});
@endif
</script>

<script src="{{ asset('assets/js/adminlte.min.js') }}"></script>

@endsection