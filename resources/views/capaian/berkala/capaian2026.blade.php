@extends('layouts.app')


@section('content')



<div class="header">


<div>

<h1>
Capaian Kinerja 2026
</h1>


<p>
Monitoring realisasi indikator kinerja tahun 2026
</p>


</div>



<button
class="btn-primary"
onclick="openModal()">

+ Input Capaian

</button>


</div>






<div class="stat-container">


<div class="card-stat">

<h3>
Total Target
</h3>


<h1>
{{$totalTarget}}
</h1>


</div>





<div class="card-stat">

<h3>
Rata-rata Capaian
</h3>


<h1>
{{$totalCapaian}}%
</h1>


</div>


</div>






<div class="box">


<table class="premium-table">


<thead>

<tr>

<th>No</th>

<th>Indikator</th>

<th>Target</th>

<th>Realisasi</th>

<th>Capaian</th>

<th>Status</th>

<th>Aksi</th>


</tr>


</thead>



<tbody>



@foreach($data as $item)


<tr>


<td>
{{$loop->iteration}}
</td>



<td>

{{$item->target->indikator->nama_indikator ?? '-'}}

</td>




<td>

{{$item->target->target}}
{{$item->target->satuan}}

</td>




<td>

{{$item->realisasi}}%

</td>




<td>


<span class="status">

{{round($item->persentase)}}%

</span>


</td>




<td>

{{$item->status}}

</td>





<td>


<form @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot
action="{{route('capaian.delete',$item->id)}}"
method="POST">


@csrf

@method('DELETE')


<button @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot
class="btn-delete">

Hapus

</button>


</form>


</td>



</tr>



@endforeach



</tbody>



</table>


</div>









<!-- MODAL -->

<div class="modal"
id="modal">


<div class="modal-content">


<h2>
Input Capaian 2026
</h2>




<form @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot
action="{{route('capaian.store')}}"
method="POST">


@csrf



<label>
Target
</label>


<select name="target_id">


@foreach($target as $t)


<option value="{{$t->id}}">


{{$t->indikator->nama_indikator}}


</option>


@endforeach


</select>





<label>
Realisasi
</label>


<input
type="number"
name="realisasi"
placeholder="Masukkan capaian">





<label>
Periode
</label>


<select name="periode">


<option>
Semester I 2026
</option>


<option>
Semester II 2026
</option>


</select>





<br><br>


<button @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot
class="btn-primary">

Simpan

</button>



</form>



</div>


</div>







<script>


function openModal(){

document.getElementById(
"modal"
).style.display="flex";


}



</script>



@endsection