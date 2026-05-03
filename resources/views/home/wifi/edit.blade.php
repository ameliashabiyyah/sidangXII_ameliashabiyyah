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
<li class="breadcrumb-item active">Dashboard v1</li>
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
<h3>Edit Data Wifi</h3>

<a class="btn btn-primary" href="{{ route('wifi.index', $wifi->id_pelanggan) }}">
<i class="fas fa-arrow-left"></i> Kembali
</a>
</div>

<div class="card-body">

<form action="{{ route('wifi.update', $wifi->id) }}" method="post">
@csrf

<div class="mb-3">
<label class="form-label">Pelanggan</label>
<input 
type="text" 
class="form-control" 
value="{{ $wifi->pelanggan->nama }}" 
readonly
/>
<input 
type="hidden" 
name="id_pelanggan" 
value="{{ $wifi->id_pelanggan }}"
/>
</div>

<div class="mb-3">
<label class="form-label">Nama Wifi</label>
<input type="text" class="form-control" name="nama_wifi" value="{{ $wifi->nama_wifi }}" >
</div>

<div class="mb-3">
<label class="form-label">Password</label>
<input 
    type="text" 
    class="form-control" 
    name="password" 
    id="password"
    maxlength="20"
    value="{{ $wifi->password }}"
>
<small class="text-danger">Password tidak boleh lebih dari 20 karakter</small>
</div>

<div class="mb-3">
<label class="form-label">MBPS</label>
<select class="form-control" name="id_m_b_p_s">
@foreach ($m_b_p_s as $m)
<option value="{{ $m->id }}" {{ $wifi->id_m_b_p_s == $m->id ? 'selected' : '' }}>
{{ $m->kecepatan }} MBPS
</option>
@endforeach
</select>
</div>

<!-- <div class="mb-3">
<label class="form-label">Waktu Tenggang (Hari)</label>
<input 
type="number"
class="form-control"
name="waktu_tenggang"
value="{{ (int) $wifi->waktu_tenggang }}"
readonly
/>
</div> -->

<button type="submit" class="btn btn-primary">
<i class="fas fa-check"></i> Update
</button>

<a class="btn btn-warning" href="{{ route('wifi.index', $wifi->id_pelanggan) }}">
Batal
</a>

</form>

</div>
</div>
</div>
</div>
</section>

</div>

<!-- ✅ SWEET ALERT -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.getElementById("password").addEventListener("input", function(){

let value = this.value;

if(value.length > 20){
Swal.fire({
    icon: 'error',
    title: 'Oops...',
    text: 'Password tidak boleh lebih dari 20 karakter!',
});
this.value = value.substring(0,20);
}

});
</script>

@endsection