@extends('layouts.app')


@section('content')


<div class="page-header">

<div>

<h1>
Target Kinerja
</h1>


<p>
Data Target Kinerja SaKiRa
</p>


</div>



<a @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot href="{{route('target.create')}}"
class="btn-sheet">

+ Tambah

</a>


</div>






<div class="card">


<table>


<thead>

<tr>

<th>No</th>

<th>Indikator</th>

<th>Tahun</th>

<th>Target</th>

<th>Satuan</th>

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

@if($item->indikator)

{{$item->indikator->nama_indikator}}

@else

-

@endif


</td>


<td>
{{$item->tahun}}
</td>


<td>
{{$item->target}}
</td>


<td>
{{$item->satuan}}
</td>



<td>

<span class="badge">

{{$item->status}}

</span>

</td>




<td>


<a @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot href="{{route('target.edit',$item->id)}}"
class="btn-sheet">

Edit

</a>




<form @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot action="{{route('target.destroy',$item->id)}}"
method="POST"
style="display:inline">


@csrf

@method('DELETE')


<button @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot class="btn-delete">

Hapus

</button>


</form>



</td>


</tr>


@endforeach



</tbody>


</table>


</div>



@endsection