@extends('admin.layouts.app')

@section('style')
@endsection

@section('content')
    <div id="main">
        @include('admin.layouts.message')

        <section class="section">
            <div class="row" id="table-striped">
                <div class="col-12">
                    <div class="page-heading">
                        <h2>Daftar Bangunan</h2>
                    </div>
                    <div class="card">
                        <div class="card-content">
                            <div class="card-body">
                                <div class="mb-3">
                                    <a href="{{ route('buildings.create') }}" class="btn btn-primary"
                                        style="background-color: #0f636d; border-color: #0f636d;">Tambah</a>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered" id="table1">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Judul</th>
                                                <th>Harga</th>
                                                <th class="d-none d-md-table-cell">Tipe Bangunan</th>
                                                <th>Status</th>
                                                <th class="d-none d-md-table-cell">Lokasi</th>
                                                <th class="d-none d-md-table-cell">Gambar</th>
                                                <th class="d-none d-lg-table-cell">Status Sewa</th>
                                                <th class="d-none d-lg-table-cell">Tampil di Website</th>
                                                <th class="d-none d-xl-table-cell">Dibuat oleh</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php $no = 1; @endphp
                                            @if (isset($buildings) && count($buildings) > 0)
                                                @foreach ($buildings as $building)
                                                    <tr>
                                                        <td>{{ $no++ }}</td>
                                                        <td>{{ $building->judul }}</td>
                                                        <td>Rp{{ number_format((float) str_replace(['Rp', '.', ' '], '', $building->harga), 0, ',', '.') }}</td>
                                                        <td class="d-none d-md-table-cell">{{ ucfirst($building->tipe_bangunan) }}</td>
                                                        <td>
                                                            @if ($building->status == 'Dijual')
                                                                <span class="badge bg-success">Dijual</span>
                                                            @elseif ($building->status == 'Disewa')
                                                                <span class="badge bg-warning text-dark">Disewa</span>
                                                            @else
                                                                <span class="badge bg-danger">Tidak ada status</span>
                                                            @endif
                                                        </td>
                                                        <td class="d-none d-md-table-cell">{{ $building->lokasi }}</td>
                                                        <td class="d-none d-md-table-cell">
                                                            @if (!empty($building->gambar) && is_array($building->gambar))
                                                                @if (isset($building->gambar[0]))
                                                                    <img src="{{ asset($building->gambar[0]) }}" alt="Gambar" width="50" loading="lazy">
                                                                @else
                                                                    <span class="text-muted">Tidak ada</span>
                                                                @endif
                                                            @else
                                                                <span class="text-muted">Tidak ada</span>
                                                            @endif
                                                        </td>
                                                        <td class="d-none d-lg-table-cell">
                                                            <form action="{{ route('buildings.mark-sold', $building->id) }}" method="POST">
                                                                @csrf
                                                                @method('PATCH')
                                                                @if ($building->status_sewa == 'disewa')
                                                                    <button type="submit" class="btn btn-sm btn-warning text-dark">Disewa</button>
                                                                @else
                                                                    <button type="submit" class="btn btn-sm btn-success">Kosong</button>
                                                                @endif
                                                            </form>
                                                        </td>
                                                        <td class="d-none d-lg-table-cell">
                                                            <form action="{{ route('buildings.toggle-website', $building->id) }}" method="POST">
                                                                @csrf
                                                                @method('PATCH')
                                                                <button type="submit" class="btn btn-sm {{ $building->tampilkan_website ? 'btn-success' : 'btn-danger' }}">
                                                                    {{ $building->tampilkan_website ? 'Aktif' : 'Nonaktif' }}
                                                                </button>
                                                            </form>
                                                        </td>
                                                        <td class="d-none d-xl-table-cell">
                                                            {{ optional($building->user)->name ?? 'Tidak ditemukan' }}
                                                        </td>
                                                        <td>
                                                            <div class="d-flex gap-1">
                                                                <a href="{{ route('buildings.edit', $building->id) }}" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                                                                <form action="{{ route('buildings.destroy', $building->id) }}" method="POST">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin tandai sebagai terjual?')"><i class="bi bi-trash"></i></button>
                                                                </form>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td colspan="11" class="text-center">Data tidak ditemukan</td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <footer>
            <div class="footer clearfix mb-0 text-muted">
                <div class="float-start">
                    <p>2025 &copy; Dabelyuland Indonesia</p>
                </div>                
            </div>
        </footer>
    </div>
@endsection

@section('datatable-scripts')
<script src="{{ asset('assets/vendors/simple-datatables/simple-datatables.js') }}" defer></script>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    let table1 = document.querySelector('#table1');
    if (table1) {
      let dataTable = new simpleDatatables.DataTable(table1);
    }
  });
</script>
@endsection
@section('script')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Inisialisasi DataTable dengan opsi yang lebih ringan
            let table = document.querySelector("#table1");
            if (table) {
                new simpleDatatables.DataTable(table, {
                    perPage: 10,
                    searchable: true,
                    fixedHeight: false,
                    paging: true
                });
            }
        });
    </script>
@endsection
