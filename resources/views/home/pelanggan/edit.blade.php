@extends('layouts.master')
@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Dashboard</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Dashboard v1</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->
      <section class="content">
        <section class="content">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h3>Edit Data Pelanggan</h3>
                            <a class="btn btn-primary" href="{{ route('pelanggan.index') }}">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('pelanggan.update', $pelanggan->id) }}" method="post" enctype="multipart/form-data">
                                @csrf
                               <div class="mb-3">
    <label class="form-label fw-semibold">id_Admin</label>

    <select class="form-control" name="id_admin" id="id_admin">
        <option value="" disabled>Pilih admin</option>
        @foreach ($user as $u)
            <option value="{{ $u->id }}"
                {{ $pelanggan->id_admin == $u->id ? 'selected' : '' }}>
                {{ $u->name }}
            </option>
        @endforeach
    </select>

    @error('id_admin')
        <div class="alert alert-danger mt-2">{{ $message }}</div>
    @enderror
</div>
                                <div class="mb-3">
                                    <label class="form-label">Nama Pelanggan</label>
                                    <input type="text" class="form-control" name="nama" value="{{ $pelanggan->nama }}" />
                                    @error('nama')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">No Telepon</label>
                                    <input type="number" class="form-control" name="no_telpon" value="{{ $pelanggan->no_telpon }}" />
                                    @error('no_telpon')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                    @enderror
                                </div>
                                 <div class="mb-3">
                                    <label class="form-label">Alamat</label>
                                    <input type="text" class="form-control" name="alamat" value="{{ $pelanggan->alamat }}" />
                                    @error('alamat')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                    @enderror
                                </div>
                                <button type="submit" class="btn btn-primary"><i class="fas fa-check"></i> Submit</button>
                                <a class="btn btn-warning" href="{{ route('pelanggan.index') }}">Batal</a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
</div>       
@endsection

