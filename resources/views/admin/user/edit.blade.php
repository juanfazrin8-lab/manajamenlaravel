@extends('layouts.app')

@section('content')
    <h1 class="h3 mb-4 text-gray-800">
        <i class="fas fa-edit mr-2"></i>
        {{ $title }}
    </h1>

    <div class="card">


        <div class="card-header">

            <a href="{{ route('user') }}" class="btn btn-sm btn-success "><i class="fas fa-arrow-left mr-2"></i> kembali</a>
        </div>
    </div>

    <div class="card-body">
        <form action="{{ route('userupdate', $user->id) }}" method="post">
            @csrf
            <div class="row">
                <div class="col-xl-6">
                    <label class="from-label">
                        <span class="text-danger">*</span>
                        Nama :
                    </label>
                    <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                        value="{{ $user->nama }}">
                    @error('nama')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror

                </div>

                <div class="col-xl-6 mb-2">
                    <label class="from-label">
                        <span class="text-danger">*</span>
                        email :
                    </label>
                    <input type="text" name="email" class="form-control @error('email') is-invalid @enderror"
                        value="{{ $user->email }}">
                    @error('email')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror

                </div>

                <div class="col-xl-12 mb-2">
                    <label class="from-label">
                        <span class="text-danger">*</span>
                        Jabatan :
                    </label>
                    <select name="jabatan" class="form-control @error('jabatan') is-invalid @enderror">
                        <option disabled>-- Pilih Jabatan --</option>
                        <option value="admin" {{ $user->jabatan == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="karyawan" {{ $user->jabatan == 'karyawan' ? 'selected' : '' }}>Karyawan</option>
                    </select>
                    @error('jabatan')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-xl-6 mb-2">
                    <label class="from-label">
                        <span class="text-danger">*</span>
                        password :
                    </label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
                    @error('password')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-xl-6 mb-2">
                    <label class="from-label">
                        <span class="text-danger">*</span>
                        password confirmation :
                    </label>
                    <input type="password" name="password_confirmation"
                        class="form-control @error('password') is-invalid @enderror">
                    @error('password_confirmation')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <button type="submit" class="btn btn-sm btn-primary mt-3">
                    <i class="fas fa-save mr-2"></i>
                    Edit

                </button>

        </form>












    </div>
    </div>
@endsection
