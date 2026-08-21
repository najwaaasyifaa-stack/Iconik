@extends('layouts.app')

@section('title', 'Karyawan')

@push('styles')
    @vite('resources/css/employees.css')
@endpush

@section('content')

<div class="employees-page">

    {{-- ================= HEADER ================= --}}
    <div class="page-header">

        <div>
            <h1 class="page-title">
                Karyawan
            </h1>

            <p class="page-description">
                Kelola data seluruh karyawan Iconik
            </p>
        </div>

        <button
            type="button"
            class="btn-primary"
            id="btnTambah"
        >
            + Tambah Karyawan
        </button>

    </div>


    {{-- ================= TABLE ================= --}}
    <div class="table-card">

        {{-- SEARCH --}}
        <div class="table-top">

            <input
                type="text"
                id="searchEmployee"
                class="search-input"
                placeholder="Cari nama atau divisi..."
            >

        </div>


        {{-- DATA --}}
        <div class="table-wrapper">

            <table class="employee-table">

                <thead>

                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Divisi</th>
                        <th>Jabatan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>

                </thead>


                <tbody id="employeeBody">

                    @forelse ($employees as $employee)

                        <tr>

                            <td>
                                {{ $employee->name }}
                            </td>

                            <td>
                                {{ $employee->email }}
                            </td>

                            <td>
                                {{ $employee->department ?? '-' }}
                            </td>

                            <td>
                                {{ $employee->position ?? '-' }}
                            </td>

                            <td>

                                @if ($employee->status === 'active')

                                    <span class="badge success">
                                        Aktif
                                    </span>

                                @else

                                    <span class="badge danger">
                                        Tidak Aktif
                                    </span>

                                @endif

                            </td>

                            <td>

                                <div class="employee-actions">

                                    <a
                                        href="{{ route('employees.edit', $employee->id) }}"
                                        class="action-button edit"
                                    >
                                        Edit
                                    </a>

                                    <a
                                        href="{{ route('employees.show', $employee->id) }}"
                                        class="action-button view"
                                    >
                                        Lihat
                                    </a>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="6"
                                class="empty-state"
                            >
                                Belum ada data karyawan.
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

{{-- ================= MODAL TAMBAH KARYAWAN ================= --}}

<div
    class="employee-modal"
    id="employeeModal"
    aria-hidden="true"
>

    <div
        class="employee-modal-content"
        role="dialog"
        aria-modal="true"
        aria-labelledby="modalTitle"
    >

        {{-- HEADER MODAL --}}
        <div class="modal-header">

            <div>
                <h2 id="modalTitle">
                    Tambah Karyawan
                </h2>

                <p>
                    Masukkan data karyawan baru
                </p>
            </div>

            <button
                type="button"
                class="modal-close"
                id="closeModal"
                aria-label="Tutup"
            >
                &times;
            </button>

        </div>


        {{-- FORM --}}
        <form
            id="employeeForm"
            action="{{ route('employees.store') }}"
            method="POST"
        >

            @csrf

            <div class="form-group">

                <label for="name">
                    Nama
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    placeholder="Masukkan nama karyawan"
                    required
                >

            </div>


            <div class="form-group">

                <label for="email">
                    Email
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Masukkan email"
                    required
                >

            </div>


            <div class="form-row">

                <div class="form-group">

                    <label for="department">
                        Divisi
                    </label>

                    <input
                        type="text"
                        id="department"
                        name="department"
                        placeholder="Contoh: Finance"
                    >

                </div>


                <div class="form-group">

                    <label for="position">
                        Jabatan
                    </label>

                    <input
                        type="text"
                        id="position"
                        name="position"
                        placeholder="Contoh: Staff"
                    >

                </div>

            </div>


            <div class="form-group">

                <label for="status">
                    Status
                </label>

                <select
                    id="status"
                    name="status"
                    required
                >

                    <option value="active">
                        Aktif
                    </option>

                    <option value="inactive">
                        Tidak Aktif
                    </option>

                </select>

            </div>


            {{-- FOOTER --}}
            <div class="modal-footer">

                <button
                    type="button"
                    class="btn-secondary"
                    id="cancelModal"
                >
                    Batal
                </button>

                <button
                    type="submit"
                    class="btn-primary"
                >
                    Simpan Karyawan
                </button>

            </div>

        </form>

    </div>

</div>
@endsection


@push('scripts')

    @vite('resources/js/employees.js')

@endpush