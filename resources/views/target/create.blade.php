@extends('layouts.app')


@section('content')


<div class="page-header">


<div>

<h1>
Tambah Target Kinerja
</h1>


<p>
Input data target kinerja baru
</p>


</div>


</div>






<div class="card">



<form @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot action="{{ route('target.store') }}"
method="POST">


@csrf



<label>
Indikator Kinerja
</label>


<input type="text"
name="indikator"
class="form-control"
placeholder="Contoh: Persentase Capaian Kinerja">





<label>
Tahun
</label>


<input type="text"
name="tahun"
class="form-control"
placeholder="2026">





<label>
Target
</label>


<input type="text"
name="target"
class="form-control"
placeholder="100%">





<label>
Satuan
</label>


<input type="text"
name="satuan"
class="form-control"
placeholder="Persen">





<label>
Status
</label>


<select name="status"
class="form-control">


<option>
Aktif
</option>


<option>
Selesai
</option>


</select>





<br>


<button @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot class="btn-sheet">

Simpan

</button>




</form>


</div>





@endsection