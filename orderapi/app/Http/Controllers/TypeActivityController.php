<?php

namespace App\Http\Controllers;

use App\Models\TypeActivity;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;

class TypeActivityController extends Controller
{

     private $rules = [
        'description' => 'required |string|min:3|max:100'
    ];

    private $traductionAttributes = [
        'description' => 'descripcion'
    ];

   

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $typeactivities = TypeActivity::all();
        return response()->json($typeactivities, Response::HTTP_OK);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
          $data = $this->applyvalidator($request, $this->rules, $this->traductionAttributes);
        if(!empty($data)){
            return $data;
        }

        $typeactivity = TypeActivity::create($request->all());

        $response = [
            'message' => 'Registro creado exitosamente',
            'typeactivity' => $typeactivity
        ];
        return response()->json($response, Response::HTTP_CREATED);
    }
    

    /**
     * Display the specified resource.
     */
    public function show(TypeActivity $typeactivity)
    {
         return response()->json($typeactivity, Response::HTTP_OK);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, TypeActivity $typeactivity)
    {
         $data = $this->applyvalidator($request, $this->rules, $this->traductionAttributes);
        if(!empty($data)){
            return $data;
        }

        $typeactivity->update($request->all());

        $response = [
            'message' => 'Registro actualizado exitosamente',
            'typeactivity' => $typeactivity
        ];
        return response()->json($response, Response::HTTP_OK);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TypeActivity $typeactivity)
    {
          $typeactivity->delete();
        $response = [
            'message' => 'Registro eliminado exitosamente',
            'observation' => $typeactivity
        ];
        return response()->json($response, Response::HTTP_OK);
    }
}
