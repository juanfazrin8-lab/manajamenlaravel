@extends('layouts.app')

@section('content')
    <h1 class="h3 mb-4 text-gray-800">
        <i class="fas fa-plus mr-2"></i>
        {{ $title }}
    </h1>

    <div class="card">


        <div class="card-header">

            <a href="{{ route('tugas') }}" class="btn btn-sm btn-success "><i class="fas fa-arrow-left mr-2"></i> kembali</a>
        </div>
    </div>

    <div class="card-body">
        <form action="{{ route('tugasstore') }}" method="post">
            @csrf
            <div class="row">


                <div class="col-xl-12 mb-2">
                    <label class="from-label">
                        <span class="text-danger">*</span>
                        Nama :
                    </label>
                    <select name="user_id" class="form-control @error('user_id') is-invalid @enderror">
                        <option selected disabled>-- Pilih Nama --</option>
                        @foreach ($user as $usr)
                            <option value= "{{ $usr->id }}">{{ $usr->nama }}</option>
                        @endforeach
                    </select>
                    @error('user_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-xl-12">
                    <label class="from-label">
                        <span class="text-danger">*</span>
                        Tugas :
                    </label>
                    <textarea name="tugas" rows="5" class="form-control @error('tugas') is-invalid @enderror"></textarea>
                    @error('tugas')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="col-xl-6">
                    <label class="from-label">
                        <span class="text-danger">*</span>
                        Tanggal mulai :
                    </label>
                    <input type="date" name="tanggal_mulai"
                        class="form-control @error('tanggal_mulai') is-invalid @enderror">
                    @error('tanggal_mulai')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="col-xl-6">
                    <label class="from-label">
                        <span class="text-danger">*</span>
                        Tanggal Selesai :
                    </label>
                    <input type="date" name="tanggal_selesai"
                        class="form-control @error('tanggal_selesai') is-invalid @enderror">
                    @error('tanggal_selesai')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-sm btn-primary mt-3">
                        <i class="fas fa-save mr-2"></i>
                        Simpan
                </div>

                </button>

        </form>

    </div>
    </div>
@endsection
