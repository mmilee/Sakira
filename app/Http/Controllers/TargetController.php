<?php

namespace App\Http\Controllers;


use App\Models\Target;

use Illuminate\Http\Request;



class TargetController extends Controller
{


    public function index()
    {

        $data = Target::all();


        return view(
            'target.index',
            compact('data')
        );

    }





    public function create()
    {

        return view('target.create');

    }






    public function store(Request $request)
    {


        Target::create([


            'indikator'=>$request->indikator,


            'tahun'=>$request->tahun,


            'target'=>$request->target,


            'satuan'=>$request->satuan,


            'status'=>$request->status


        ]);



        return redirect()
        ->route('target.index');


    }





    public function edit(Target $target)
    {


        return view(
            'target.edit',
            compact('target')
        );


    }






    public function update(Request $request, Target $target)
    {


        $target->update([


            'indikator'=>$request->indikator,


            'tahun'=>$request->tahun,


            'target'=>$request->target,


            'satuan'=>$request->satuan,


            'status'=>$request->status


        ]);



        return redirect()
        ->route('target.index');


    }





    public function destroy(Target $target)
    {


        $target->delete();


        return redirect()
        ->route('target.index');


    }


}