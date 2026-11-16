@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-user-edit"></i> Edit Data Sopir
        </h1>
        <a href="{{ route('sopir.index') }}" class="btn btn-secondary btn-sm shadow-sm">
            <i class="fas fa-arrow-left fa-sm"></i> Kembali
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Edit Sopir</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('sopir.update', $sopir->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="nama">Nama Sopir <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nama') is-invalid @enderror" 
                                   id="nama" name="nama" value="{{ old('nama', $sopir->nama) }}" required>
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="no_telepon">No. Telepon</label>
                            <input type="text" class="form-control @error('no_telepon') is-invalid @enderror" 
                                   id="no_telepon" name="no_telepon" value="{{ old('no_telepon', $sopir->no_telepon) }}">
                            @error('no_telepon')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="alamat">Alamat</label>
                    <textarea class="form-control @error('alamat') is-invalid @enderror" 
                              id="alamat" name="alamat" rows="3">{{ old('alamat', $sopir->alamat) }}</textarea>
                    @error('alamat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="nama_bank">Nama Bank</label>
                            <input type="text" class="form-control @error('nama_bank') is-invalid @enderror" 
                                   id="nama_bank" name="nama_bank" value="{{ old('nama_bank', $sopir->nama_bank) }}"
                                   placeholder="contoh: BCA, Mandiri, BNI">
                            @error('nama_bank')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="no_rekening">No. Rekening</label>
                            <input type="text" class="form-control @error('no_rekening') is-invalid @enderror" 
                                   id="no_rekening" name="no_rekening" value="{{ old('no_rekening', $sopir->no_rekening) }}">
                            @error('no_rekening')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Existing Attachments -->
                @if($sopir->file_attachments && count($sopir->file_attachments) > 0)
                    <div class="form-group">
                        <label>Lampiran Tersimpan</label>
                        <div class="row">
                            @foreach($sopir->file_attachments as $file)
                                <div class="col-md-3 mb-2">
                                    <div class="card">
                                        <div class="card-body p-2 text-center">
                                            @if(Str::endsWith($file, ['.jpg', '.jpeg', '.png']))
                                                <img src="{{ asset($file) }}" class="img-fluid mb-2" style="max-height: 100px;">
                                            @else
                                                <i class="fas fa-file fa-3x text-secondary mb-2"></i>
                                            @endif
                                            <br>
                                            <small>{{ basename($file) }}</small>
                                            <form action="{{ route('sopir.delete-attachment', $sopir->id) }}" 
                                                  method="POST" style="display:inline;"
                                                  onsubmit="return confirm('Hapus file ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <input type="hidden" name="file_path" value="{{ $file }}">
                                                <button type="submit" class="btn btn-danger btn-sm mt-1">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="form-group">
                    <label for="file_attachments">Tambah Lampiran Baru (optional)</label>
                    <input type="file" class="form-control-file @error('file_attachments.*') is-invalid @enderror" 
                           id="file_attachments" name="file_attachments[]" multiple
                           accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
                    <small class="form-text text-muted">
                        Format: JPG, PNG, PDF, DOC, DOCX. Max: 5MB per file.
                    </small>
                    @error('file_attachments.*')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <hr>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Data
                    </button>
                    <a href="{{ route('sopir.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
