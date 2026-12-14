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
        <form action="{{ route('tugasupdate', $tugas->id) }}" method="post">
            @csrf
            <div class="row">


                <div class="col-xl-12 mb-2">
                    <label class="from-label">
                        <span class="text-danger">*</span>
                        Nama :
                    </label>
                    <input type="text" value="{{ $tugas->user->nama }}" class="form-control" disabled>

                </div>

                <div class="col-xl-12">
                    <label class="from-label">
                        <span class="text-danger">*</span>
                        Tugas :
                    </label>
                    <textarea name="tugas" rows="5" class="form-control @error('tugas') is-invalid @enderror">{{ $tugas->tugas }}</textarea>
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
                        class="form-control @error('tanggal_mulai') is-invalid @enderror"
                        value="{{ $tugas->tanggal_mulai }}">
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
                        class="form-control @error('tanggal_selesai') is-invalid @enderror"
                        value="{{ $tugas->tanggal_selesai }}">
                    @error('tanggal_selesai')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-sm btn-primary mt-3">
                        <i class="fas fa-edit mr-2"></i>
                        Edit
                </div>

                </button>

        </form>

    </div>
    </div>
@endsection
