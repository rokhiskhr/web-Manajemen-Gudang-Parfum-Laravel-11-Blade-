@extends('layouts.app')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="container-fluid px-4">
    <div class="row justify-content-center">
        <div class="col-lg-12">
            <div class="card shadow-sm border-0 mt-3" style="border-radius: 12px;">
                <div class="card-body p-4">
                    <form action="{{ route('master.material.store') }}" method="POST">
                        @csrf
                        
                        <div class="row mb-4">
                            <div class="col-md-4">
                                <label class="form-label fw-bold text-muted small mb-1">ID MATERIAL (OTOMATIS)</label>
                                <input type="text" name="id" class="form-control bg-light fw-bold" 
                                       value="MAT-{{ date('YmdHis') }}" readonly style="border-radius: 8px;">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold text-muted small mb-1">TANGGAL TERDAFTAR</label>
                                <input type="text" class="form-control bg-light" 
                                       value="{{ date('d/m/Y') }}" readonly style="border-radius: 8px;">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold text-muted small mb-1">SUPPLIER</label>
                                <select name="id_supplier" class="form-select" required style="border-radius: 8px;">
                                    <option selected disabled>- pilih supplier -</option>
                                    @foreach ($suppliers as $supplier)
                                        <option value="{{ $supplier->id }}">{{ $supplier->nama_sup }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <hr class="text-muted opacity-25 mb-4">

                        <div class="p-4 border rounded-3 bg-light bg-opacity-10">
                            <h6 class="text-muted fw-bold small mb-3 text-uppercase" style="letter-spacing: 1px;">Tambah ke Master Material</h6>
                            
                            <div class="row g-2 align-items-end">
                                <div class="col-md-3">
                                    <label class="form-label fw-bold text-muted small mb-1">NAMA MATERIAL</label>
                                    <input type="text" name="nama_barang" class="form-control" placeholder="Nama barang" required style="border-radius: 8px;">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label fw-bold text-muted small mb-1">KATEGORI</label>
                                    <select name="kategori" class="form-select" style="border-radius: 8px;">
                                        <option value="cair">Cair</option>
                                        <option value="padat">Padat</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label fw-bold text-muted small mb-1">SATUAN</label>
                                    <select name="satuan" class="form-select" style="border-radius: 8px;" required>
                                        <option value="Kg">Kg (Kilogram)</option>
                                        <option value="Dus">Dus</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label fw-bold text-muted small mb-1">VARIAN</label>
                                    <input type="text" name="varian" class="form-control" placeholder="Aroma/Ukuran..." style="border-radius: 8px;">
                                </div>
                                <div class="col-md-1">
                                    <label class="form-label fw-bold text-muted small mb-1">STOK</label>
                                    <input type="number" name="stok" class="form-control text-center" value="1" min="0" style="border-radius: 8px;">
                                </div>
                                
                                <div class="col-md-2">
                                    <button type="submit" class="btn btn-primary w-100 d-flex align-items-center justify-content-center shadow-sm" 
                                            style="border-radius: 8px; height: 38px; background-color: #5850ec; border: none;">
                                        <i class="fas fa-save me-2"></i> Simpan
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection