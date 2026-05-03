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
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h3>Halaman Tambah Pelanggan</h3>
                            <a class="btn btn-primary" href="{{ route('pelanggan.index') }}">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                        </div>
                            <form action="{{ route('pelanggan.store') }}" method="post" enctype="multipart/form-data">
                                @csrf
                                
                                 <div class="form-section">
                        <label for="id_admin" class="form-label">id_admin</label>
                        <select class="form-control shadow-sm" name="id_admin" id="id_admin">
                            <option value="">Pilih Admin</option>
                            @foreach ($user as $u)
                                <option value="{{ $u->id }}" {{ old('id_admin') == $u->id ? 'selected' : '' }}>
                                    {{ $u->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_admin')
                            <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                               <!-- <div class="card-body">
                                 <select class="form-select" name="id_admin" id="id_admin">
                                 <option value="" disabled selected>Pilih Admin</option>
                                   @foreach ($user as $u)
                                  <option value="{{ $u->id }}" {{ old('id_admin') == $u->id ? 'selected' : '' }}>
                               {{ $u->name }}
                                </option>
                                @endforeach
                                </select>
                                </div> -->
                                <div class="mb-3">
                                    <label class="form-label">Nama Pelanggan</label>
                                    <input type="text" class="form-control" name="nama" value="{{ old('nama') }}" />
                                    @error('nama')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">No Telepon</label>
                                    <input type="number" class="form-control" name="no_telpon" value="{{ old('no_telpon') }}" />
                                    @error('no_telpon')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Alamat</label>
                                    <input type="text" class="form-control" name="alamat" value="{{ old('alamat') }}" />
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

<!-- <div class="mb-3">
                                    <label class="form-label">id_admin</label>
                                    <input type="text" class="form-control" name="name" value="{{ old('name') }}" />
                                    @error('name')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                    @enderror
                                </div> -->