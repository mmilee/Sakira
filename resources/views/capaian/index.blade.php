<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Capaian Kinerja - SaKiRa</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #087fb8;
            color: #1f2937;
        }

        .page {
            min-height: 100vh;
            padding: 30px;
        }

        .container {
            max-width: 1400px;
            margin: auto;
            background: #ffffff;
            border-radius: 14px;
            padding: 28px;
            box-shadow: 0 10px 30px rgba(0,0,0,.12);
        }

        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 25px;
        }

        .header h1 {
            margin: 0;
            font-size: 28px;
        }

        .header p {
            margin: 6px 0 0;
            color: #6b7280;
        }

        .btn {
            display: inline-block;
            text-decoration: none;
            border: none;
            cursor: pointer;
            padding: 11px 18px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
        }

        .btn-primary {
            background: #087fb8;
            color: white;
        }

        .btn-primary:hover {
            background: #066d9e;
        }

        .btn-warning {
            background: #f59e0b;
            color: white;
        }

        .btn-danger {
            background: #dc2626;
            color: white;
        }

        .btn-secondary {
            background: #6b7280;
            color: white;
        }

        .alert {
            padding: 14px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f3f4f6;
            padding: 14px;
            text-align: left;
            font-size: 13px;
            border-bottom: 2px solid #e5e7eb;
        }

        td {
            padding: 14px;
            border-bottom: 1px solid #e5e7eb;
            vertical-align: middle;
            font-size: 14px;
        }

        tr:hover td {
            background: #f9fafb;
        }

        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 999px;
            background: #dbeafe;
            color: #1d4ed8;
            font-size: 12px;
            font-weight: 600;
        }

        .actions {
            display: flex;
            gap: 7px;
        }

        .empty {
            text-align: center;
            padding: 50px 20px;
            color: #6b7280;
        }

        .form-delete {
            display: inline;
        }

        @media(max-width: 768px) {

            .page {
                padding: 15px;
            }

            .container {
                padding: 18px;
            }

            .header {
                flex-direction: column;
                align-items: flex-start;
            }

            .actions {
                flex-direction: column;
            }

        }

    </style>

</head>

<body>

<div class="page">

    <div class="container">

        <div class="header">

            <div>

                <h1>
                    Capaian Kinerja
                </h1>

                <p>
                    Kelola realisasi dan capaian indikator kinerja.
                </p>

            </div>

            <div>

                <a
                    href="{{ route('dashboard') }}"
                    class="btn btn-secondary"
                >
                    Dashboard
                </a>

                <a @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot
                    href="{{ route('capaian-kinerja.create') }}"
                    class="btn btn-primary"
                >
                    + Tambah Capaian
                </a>

            </div>

        </div>


        @if(session('success'))

            <div class="alert alert-success">
                {{ session('success') }}
            </div>

        @endif


        @if(session('error'))

            <div class="alert alert-error">
                {{ session('error') }}
            </div>

        @endif


        <div class="table-wrapper">

            <table>

                <thead>

                    <tr>

                        <th>No</th>

                        <th>Indikator</th>

                        <th>Tahun</th>

                        <th>Target</th>

                        <th>Realisasi</th>

                        <th>Capaian</th>

                        <th>Tanggal</th>

                        <th>Keterangan</th>

                        <th>Aksi</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($capaians as $index => $capaian)

                        <tr>

                            <td>
                                {{ $index + 1 }}
                            </td>

                            <td>

                                @if($capaian->targetKinerja && $capaian->targetKinerja->indikatorKinerja)

                                    <strong>
                                        {{ $capaian->targetKinerja->indikatorKinerja->kode_indikator }}
                                    </strong>

                                    <br>

                                    <small>
                                        {{ $capaian->targetKinerja->indikatorKinerja->nama_indikator }}
                                    </small>

                                @else

                                    -

                                @endif

                            </td>

                            <td>

                                {{ $capaian->targetKinerja->tahun ?? '-' }}

                            </td>

                            <td>

                                {{ number_format((float) ($capaian->targetKinerja->target ?? 0), 2, ',', '.') }}

                                {{ $capaian->targetKinerja->satuan ?? '' }}

                            </td>

                            <td>

                                {{ number_format((float) $capaian->realisasi, 2, ',', '.') }}

                            </td>

                            <td>

                                <span class="badge">

                                    {{ number_format((float) $capaian->persentase_capaian, 2, ',', '.') }}%

                                </span>

                            </td>

                            <td>

                                {{ $capaian->tanggal_realisasi
                                    ? $capaian->tanggal_realisasi->format('d-m-Y')
                                    : '-'
                                }}

                            </td>

                            <td>

                                {{ $capaian->keterangan ?: '-' }}

                            </td>

                            <td>

                                <div class="actions">

                                    <a @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot
                                        href="{{ route('capaian-kinerja.edit', $capaian) }}"
                                        class="btn btn-warning"
                                    >
                                        Edit
                                    </a>

                                    <form @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot
                                        action="{{ route('capaian-kinerja.destroy', $capaian) }}"
                                        method="POST"
                                        class="form-delete"
                                        onsubmit="return confirm('Yakin ingin menghapus data ini?')"
                                    >

                                        @csrf

                                        @method('DELETE')

                                        <button @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot
                                            type="submit"
                                            class="btn btn-danger"
                                        >
                                            Hapus
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="9"
                                class="empty"
                            >

                                Belum ada data capaian kinerja.

                                <br><br>

                                <a @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot
                                    href="{{ route('capaian-kinerja.create') }}"
                                    class="btn btn-primary"
                                >
                                    Tambah Capaian Kinerja
                                </a>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@include('components.sakira-panorama')
<link rel="stylesheet" href="{{ asset('css/sakira-panorama.css') }}?v=20261022-4">
<script defer src="{{ asset('js/sakira-panorama.js') }}?v=20261022-4"></script>
</body>

</html>