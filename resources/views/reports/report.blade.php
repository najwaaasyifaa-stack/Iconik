@extends('layouts.app')

@section('title', 'Laporan')

@push('styles')
    @vite('resources/css/reports.css')
@endpush

@section('content')

<div class="reports-page">

    {{-- HEADER --}}
    <div class="page-header">

        <div>
            <h1 class="page-title">
                Laporan
            </h1>

            <p class="page-description">
                Rekap aktivitas dan data perusahaan
            </p>
        </div>

        <button type="button" class="btn-primary">
            ⬇ Export PDF
        </button>

    </div>


    {{-- FILTER --}}
    <div class="report-card">

        <div class="report-filter">

            <input
                type="text"
                id="reportSearch"
                class="search-input"
                placeholder="Cari laporan..."
            >

            <select
                id="reportDivision"
                class="filter-select"
            >
                <option value="">Semua Divisi</option>
                <option value="HRD">HRD</option>
                <option value="Finance">Finance</option>
                <option value="Marketing">Marketing</option>
            </select>

        </div>

    </div>


    {{-- TABLE --}}
    <div class="report-card">

        <div class="table-wrapper">

            <table class="report-table">

                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Judul</th>
                        <th>Divisi</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody id="reportBody">

                    <tr>
                        <td>14/08/2026</td>
                        <td>Laporan Absensi</td>
                        <td>HRD</td>
                        <td>
                            <span class="report-badge success">
                                Selesai
                            </span>
                        </td>
                    </tr>

                    <tr>
                        <td>13/08/2026</td>
                        <td>Rekap Gaji</td>
                        <td>Finance</td>
                        <td>
                            <span class="report-badge warning">
                                Proses
                            </span>
                        </td>
                    </tr>

                    <tr>
                        <td>12/08/2026</td>
                        <td>Penjualan Bulanan</td>
                        <td>Marketing</td>
                        <td>
                            <span class="report-badge success">
                                Selesai
                            </span>
                        </td>
                    </tr>

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection

@push('scripts')
    @vite('resources/js/reports.js')
@endpush