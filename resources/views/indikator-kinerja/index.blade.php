<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Indikator Kinerja - SaKiRa</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #087fb8;
            padding: 30px;
        }

        .container {
            max-width: 1400px;
            margin: auto;
            background: #f4f8fa;
            border-radius: 25px;
            padding: 30px;
            min-height: calc(100vh - 60px);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .title h1 {
            margin: 0 0 7px;
            font-size: 25px;
        }

        .title p {
            margin: 0;
            color: #777;
            font-size: 13px;
        }

        .btn {
            display: inline-block;
            text-decoration: none;
            border: none;
            cursor: pointer;
            background: #087f5b;
            color: white;
            padding: 11px 18px;
            border-radius: 9px;
            font-size: 13px;
        }

        .btn:hover {
            background: #06694b;
        }

        .alert {
            padding: 12px 15px;
            border-radius: 9px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .success {
            background: #e5f6ed;
            color: #087f5b;
        }

        .error {
            background: #fff0f0;
            color: #c0392b;
        }

        .card {
            background: white;
            border-radius: 15px;
            padding: 22px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            padding: 13px 10px;
            border-bottom: 1px solid #eee;
            color: #888;
            font-size: 11px;
        }

        td {
            padding: 14px 10px;
            border-bottom: 1px solid #f0f0f0;
            font-size: 13px;
        }

        .code {
            background: #edf5f1;
            color: #087f5b;
            padding: 5px 9px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: bold;
        }

        .actions {
            display: flex;
            gap: 7px;
        }

        .edit {
            background: #edf4ff;
            color: #2865a8;
            text-decoration: none;
            padding: 6px 10px;
            border-radius: 7px;
            font-size: 11px;
        }

        .delete {
            background: #fff0f0;
            color: #c0392b;
            border: none;
            padding: 6px 10px;
            border-radius: 7px;
            cursor: pointer;
            font-size: 11px;
        }

        .empty {
            text-align: center;
            padding: 50px;
            color: #999;
        }

    </style>

</head>


<body>

<div class="container">

    <div class="header">

        <div class="title">

            <h1>
                Indikator Kinerja
            </h1>

            <p>
                Kelola indikator kinerja SaKiRa
            </p>

        </div>


        <a @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot
            href="{{ route('indikator-kinerja.create') }}"
            class="btn"
        >
            + Tambah Indikator
        </a>

    </div>


    @if(session('success'))

        <div class="alert success">
            {{ session('success') }}
        </div>

    @endif


    @if(session('error'))

        <div class="alert error">
            {{ session('error') }}
        </div>

    @endif


    <div class="card">

        <table>

            <thead>

                <tr>

                    <th>KODE</th>

                    <th>NAMA INDIKATOR</th>

                    <th>DESKRIPSI</th>

                    <th>SATUAN</th>

                    <th>AKSI</th>

                </tr>

            </thead>


            <tbody>

                @forelse($indikators as $indikator)

                    <tr>

                        <td>

                            <span class="code">
                                {{ $indikator->kode_indikator }}
                            </span>

                        </td>


                        <td>
                            {{ $indikator->nama_indikator }}
                        </td>


                        <td>
                            {{ $indikator->deskripsi ?? '-' }}
                        </td>


                        <td>
                            {{ $indikator->satuan }}
                        </td>


                        <td>

                            <div class="actions">

                                <a @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot
                                    href="{{ route('indikator-kinerja.edit', $indikator) }}"
                                    class="edit"
                                >
                                    Edit
                                </a>


                                <form @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot
                                    action="{{ route('indikator-kinerja.destroy', $indikator) }}"
                                    method="POST"
                                >

                                    @csrf

                                    @method('DELETE')

                                    <button @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot
                                        type="submit"
                                        class="delete"
                                        onclick="return confirm('Hapus indikator ini?')"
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
                            colspan="5"
                            class="empty"
                        >
                            Belum ada data indikator kinerja.
                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@include('components.sakira-panorama')
<link rel="stylesheet" href="{{ asset('css/sakira-panorama.css') }}?v=20261022-4">
<script defer src="{{ asset('js/sakira-panorama.js') }}?v=20261022-4"></script>
</body>

</html>