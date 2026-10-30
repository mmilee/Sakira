<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Edit Capaian Kinerja - SaKiRa</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #087fb8;
        }

        .page {
            min-height: 100vh;
            padding: 30px;
        }

        .container {
            max-width: 800px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 10px 30px rgba(0,0,0,.12);
        }

        h1 {
            margin-top: 0;
            color: #1f2937;
        }

        .subtitle {
            color: #6b7280;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #374151;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 14px;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #087fb8;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 6px;
        }

        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .btn {
            border: none;
            cursor: pointer;
            padding: 12px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
        }

        .btn-primary {
            background: #087fb8;
            color: white;
        }

        .btn-secondary {
            background: #6b7280;
            color: white;
        }

    </style>

</head>

<body>

<div class="page">

    <div class="container">

        <h1>
            Edit Capaian Kinerja
        </h1>

        <p class="subtitle">
            Perbarui data realisasi capaian kinerja.
        </p>


        <form @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot
            action="{{ route('capaian-kinerja.update', $capaianKinerja) }}"
            method="POST"
        >

            @csrf

            @method('PUT')


            <div class="form-group">

                <label>
                    Target Kinerja
                </label>

                <select
                    name="target_kinerja_id"
                    required
                >

                    <option value="">
                        -- Pilih Target Kinerja --
                    </option>

                    @foreach($targets as $target)

                        <option
                            value="{{ $target->id }}"
                            {{ old(
                                'target_kinerja_id',
                                $capaianKinerja->target_kinerja_id
                            ) == $target->id ? 'selected' : '' }}
                        >

                            {{ $target->indikatorKinerja->kode_indikator ?? '-' }}

                            -

                            {{ $target->indikatorKinerja->nama_indikator ?? '-' }}

                            |

                            Tahun {{ $target->tahun }}

                            |

                            Target {{ number_format((float) $target->target, 2, ',', '.') }}

                            {{ $target->satuan }}

                        </option>

                    @endforeach

                </select>

                @error('target_kinerja_id')

                    <div class="error">
                        {{ $message }}
                    </div>

                @enderror

            </div>


            <div class="form-group">

                <label>
                    Realisasi
                </label>

                <input
                    type="number"
                    name="realisasi"
                    value="{{ old('realisasi', $capaianKinerja->realisasi) }}"
                    min="0"
                    step="0.01"
                    required
                >

                @error('realisasi')

                    <div class="error">
                        {{ $message }}
                    </div>

                @enderror

            </div>


            <div class="form-group">

                <label>
                    Tanggal Realisasi
                </label>

                <input
                    type="date"
                    name="tanggal_realisasi"
                    value="{{ old(
                        'tanggal_realisasi',
                        $capaianKinerja->tanggal_realisasi
                            ? $capaianKinerja->tanggal_realisasi->format('Y-m-d')
                            : ''
                    ) }}"
                    required
                >

                @error('tanggal_realisasi')

                    <div class="error">
                        {{ $message }}
                    </div>

                @enderror

            </div>


            <div class="form-group">

                <label>
                    Keterangan
                </label>

                <textarea
                    name="keterangan"
                    placeholder="Masukkan keterangan capaian..."
                >{{ old('keterangan', $capaianKinerja->keterangan) }}</textarea>

                @error('keterangan')

                    <div class="error">
                        {{ $message }}
                    </div>

                @enderror

            </div>


            <div class="buttons">

                <a
                    href="{{ route('capaian-kinerja.index') }}"
                    class="btn btn-secondary"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    class="btn btn-primary"
                >
                    Update Capaian
                </button>

            </div>

        </form>

    </div>

</div>

@include('components.sakira-panorama')
<link rel="stylesheet" href="{{ asset('css/sakira-panorama.css') }}?v=20261022-4">
<script defer src="{{ asset('js/sakira-panorama.js') }}?v=20261022-4"></script>
</body>

</html>