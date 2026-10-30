<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Indikator - SaKiRa</title>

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
            max-width: 1000px;
            margin: auto;
            background: #f4f8fa;
            border-radius: 25px;
            padding: 30px;
            min-height: calc(100vh - 60px);
        }

        .header {
            margin-bottom: 25px;
        }

        .header h1 {
            margin: 0 0 7px;
            font-size: 25px;
        }

        .header p {
            margin: 0;
            color: #777;
            font-size: 13px;
        }

        .card {
            background: white;
            border-radius: 15px;
            padding: 25px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-size: 13px;
            font-weight: 600;
        }

        input,
        textarea {
            width: 100%;
            padding: 11px 13px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-family: Arial, sans-serif;
            font-size: 13px;
            outline: none;
        }

        input:focus,
        textarea:focus {
            border-color: #087f5b;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        .error {
            color: #c0392b;
            font-size: 11px;
            margin-top: 5px;
        }

        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .btn {
            padding: 11px 18px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            font-size: 13px;
        }

        .btn-primary {
            background: #087f5b;
            color: white;
        }

        .btn-secondary {
            background: #eeeeee;
            color: #555;
        }

    </style>

</head>


<body>

<div class="container">

    <div class="header">

        <h1>
            Tambah Indikator Kinerja
        </h1>

        <p>
            Masukkan indikator kinerja baru
        </p>

    </div>


    <div class="card">

        <form @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot
            action="{{ route('indikator-kinerja.store') }}"
            method="POST"
        >

            @csrf


            <div class="form-group">

                <label>
                    Kode Indikator
                </label>

                <input
                    type="text"
                    name="kode_indikator"
                    value="{{ old('kode_indikator') }}"
                    placeholder="Contoh: IKU-001"
                    required
                >

                @error('kode_indikator')

                    <div class="error">
                        {{ $message }}
                    </div>

                @enderror

            </div>


            <div class="form-group">

                <label>
                    Nama Indikator
                </label>

                <input
                    type="text"
                    name="nama_indikator"
                    value="{{ old('nama_indikator') }}"
                    placeholder="Contoh: Persentase capaian kinerja"
                    required
                >

                @error('nama_indikator')

                    <div class="error">
                        {{ $message }}
                    </div>

                @enderror

            </div>


            <div class="form-group">

                <label>
                    Satuan
                </label>

                <input
                    type="text"
                    name="satuan"
                    value="{{ old('satuan') }}"
                    placeholder="Contoh: %, dokumen, orang"
                    required
                >

                @error('satuan')

                    <div class="error">
                        {{ $message }}
                    </div>

                @enderror

            </div>


            <div class="form-group">

                <label>
                    Deskripsi
                </label>

                <textarea
                    name="deskripsi"
                    placeholder="Masukkan deskripsi indikator..."
                >{{ old('deskripsi') }}</textarea>

                @error('deskripsi')

                    <div class="error">
                        {{ $message }}
                    </div>

                @enderror

            </div>


            <div class="buttons">

                <button @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot
                    type="submit"
                    class="btn btn-primary"
                >
                    Simpan Indikator
                </button>


                <a
                    href="{{ route('indikator-kinerja.index') }}"
                    class="btn btn-secondary"
                >
                    Kembali
                </a>

            </div>

        </form>

    </div>

</div>

@include('components.sakira-panorama')
<link rel="stylesheet" href="{{ asset('css/sakira-panorama.css') }}?v=20261022-4">
<script defer src="{{ asset('js/sakira-panorama.js') }}?v=20261022-4"></script>
</body>

</html>