@extends('layouts.app')

@section('title', 'Karyawan')

@section('content')

<div class="page-header">

    <div>
        <h1 class="page-title">Karyawan</h1>
        <p class="page-description">
            Kelola seluruh data karyawan Iconik
        </p>
    </div>

    <a href="{{ route('employees.create') }}" class="btn-primary">
        + Tambah Karyawan
    </a>

</div>


<div class="table-card">

    <div class="table-top">
        <input
            type="text"
            id="searchEmployee"
            placeholder="Cari nama karyawan..."
            class="search-input"
        >
    </div>

    <table class="employee-table">

        <thead>
            <tr>
                <th>Nama</th>
                <th>Divisi</th>
                <th>Jabatan</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody id="employeeBody">

            <tr>
                <td>Rina</td>
                <td>Marketing</td>
                <td>Staff</td>
                <td><span class="badge success">Aktif</span></td>
                <td>✏️</td>
            </tr>

            <tr>
                <td>Andi</td>
                <td>Finance</td>
                <td>Supervisor</td>
                <td><span class="badge success">Aktif</span></td>
                <td>✏️</td>
            </tr>

            <tr>
                <td>Siska</td>
                <td>HRD</td>
                <td>Manager</td>
                <td><span class="badge warning">Cuti</span></td>
                <td>✏️</td>
            </tr>

        </tbody>

    </table>

</div>

@endsection