@extends('admin.layouts.app')

@section('content')
<div id="main">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>Laporan Pemasukan Properti per Bulan</h4>
                <div>
                    <button class="btn btn-outline-primary btn-sm me-1" disabled>
                        <i class="bi bi-file-earmark-pdf"></i> Export PDF
                    </button>
                    <button class="btn btn-outline-success btn-sm" disabled>
                        <i class="bi bi-file-earmark-excel"></i> Export Excel
                    </button>
                </div>
            </div>
            <div class="card-body">
                {{-- Chart Placeholder --}}
                <div id="chart-property-income" style="height: 300px; background-color: #f8f9fa; display: flex; align-items: center; justify-content: center; color: #aaa;">
                    <em>Chart belum tersedia</em>
                </div>

                {{-- Table Static --}}
                <div class="mt-4 table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Bulan</th>
                                <th>Total Pemasukan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td>Januari</td><td>Rp -</td></tr>
                            <tr><td>Februari</td><td>Rp -</td></tr>
                            <tr><td>Maret</td><td>Rp -</td></tr>
                            <tr><td>April</td><td>Rp -</td></tr>
                            <tr><td>Mei</td><td>Rp -</td></tr>
                            <tr><td>Juni</td><td>Rp -</td></tr>
                            <tr><td>Juli</td><td>Rp -</td></tr>
                            <tr><td>Agustus</td><td>Rp -</td></tr>
                            <tr><td>September</td><td>Rp -</td></tr>
                            <tr><td>Oktober</td><td>Rp -</td></tr>
                            <tr><td>November</td><td>Rp -</td></tr>
                            <tr><td>Desember</td><td>Rp -</td></tr>
                        </tbody>
                    </table>
                </div>

                {{-- Info Box --}}
              <div class="alert alert-warning mt-4" role="alert">
                            <strong>Perhatian:</strong> Sistem laporan dan fitur export PDF/Excel belum aktif. Data masih dalam tahap simulasi.
                        </div>
            </div>
        </div>
    </div>
</div>
@endsection
