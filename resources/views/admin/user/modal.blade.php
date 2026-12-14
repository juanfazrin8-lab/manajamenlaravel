<div class="modal fade" id="exampleModalCenter{{ $item->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <div class="modal-title" id="exampleModalLongTitle">Hapus {{ $title }} ?</div>
                <button type="button" class="close" data-dismiss="modal">
                    <span aria-hidden="true" class="text-white">&times;</span>
                </button>
            </div>
            <div class="modal-body text-left">
                <div class="row">
                    <div class="col-6">
                        Nama
                    </div>
                    <div class="col-6">
                        :
                        {{ $item->nama }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-6">
                        Email
                    </div>
                    <div class="col-6">
                        :
                        <span class="badge badge-primary">
                            {{ $item->email }}
                        </span>

                    </div>
                </div>
                <div class="row">
                    <div class="col-6">
                        Jabatan
                    </div>
                    <div class="col-6">
                        :
                        @if ($item->jabatan == 'karyawan')
                            <span class="badge badge-info">
                                {{ $item->jabatan }}
                            </span>
                        @else
                            <span class="badge badge-dark">
                                {{ $item->jabatan }}
                            </span>
                        @endif

                    </div>
                </div>
                <div class="row">
                    <div class="col-6">
                        Status
                    </div>
                    <div class="col-6">
                        :
                        @if ($item->is_tugas == false)
                            <span class="badge badge-danger">
                                Belum Ditugaskan
                            </span>
                        @else
                            <span class="badge badge-success">
                                Sudah Ditugaskan
                            </span>
                        @endif

                        </span>

                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">
                    <i class="fas fa-times"></i>
                    Tutup
                </button>
                <form action="{{ route('userdestroy', $item->id) }}" method="post">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">
                        <i class="fas fa-trash"></i>
                        Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
