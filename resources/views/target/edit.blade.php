@extends('layouts.app')


@section('content')


<div class="header">

<div>

<h1>
Edit Target Kinerja
</h1>

<p>
Perubahan data target indikator kinerja
</p>

</div>

</div>





<div class="box">


<form @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot 
action="{{route('target.update',$data->id)}}"
method="POST">


@csrf

@method('PUT')





<label>
Target
</label>


<input 
class="form-control"
name="target"
value="{{$data->target}}">





<label>
Satuan
</label>


<input
class="form-control"
name="satuan"
value="{{$data->satuan}}">






<label>
Status
</label>


<select name="status">


<option>
Aktif
</option>


<option>
Tidak Aktif
</option>


</select>





<br><br>


<button @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot class="btn-primary">

Simpan Perubahan

</button>



</form>


</div>


@endsection