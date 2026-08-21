@extends('layouts.app')

@section('title','Karyawan')

@section('content')

<div class="page-header">
    <div>
        <h1 class="page-title">Karyawan</h1>
        <p class="page-description">Kelola data seluruh karyawan Iconik</p>
    </div>

    <button type="button" class="btn-primary" id="btnTambah">
        + Tambah Karyawan
    </button>
</div>

@if(session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="table-card">
    <div class="table-top">
        <input
            type="text"
            id="searchEmployee"
            class="search-input"
            placeholder="Cari nama atau divisi..."
        >
    </div>

    <table class="employee-table">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Email</th>
                <th>Divisi</th>
                <th>Jabatan</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody id="employeeBody">
            @forelse($employees as $employee)
                <tr>
                    <td>{{ $employee->name }}</td>
                    <td>{{ $employee->email }}</td>
                    <td>{{ $employee->department ?? '-' }}</td>
                    <td>{{ $employee->position ?? '-' }}</td>
                    <td>
                        <span class="badge {{ $employee->status === 'active' ? 'success' : 'danger' }}">
                            {{ $employee->status === 'active' ? 'Aktif' : 'Tidak Aktif' }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center; color:#94a3b8; padding:24px;">
                        Belum ada data karyawan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- MODAL TAMBAH KARYAWAN -->
<div class="employee-modal" id="employeeModal" hidden>

    <div class="employee-modal-content">

        <div class="modal-header">
            <h2>Tambah Karyawan</h2>
            <button type="button" id="closeModal">&times;</button>
        </div>

        <form id="employeeForm">

            <div class="modal-grid">

                <div class="form-group">
                    <label>Nama</label>
                    <input type="text" id="nama" required>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" id="email" required>
                </div>

                <div class="form-group">
                    <label>Divisi</label>
                    <input type="text" id="divisi" required>
                </div>

                <div class="form-group">
                    <label>Jabatan</label>
                    <input type="text" id="jabatan" required>
                </div>

                <div class="form-group full">
                    <label>Status</label>
                    <select id="status">
                        <option>Aktif</option>
                        <option>Cuti</option>
                        <option>Resign</option>
                    </select>
                </div>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn-secondary" id="cancelModal">
                    Batal
                </button>

                <button type="submit" class="btn-primary">
                    Simpan
                </button>
            </div>

        </form>

    </div>

</div>
@endsection