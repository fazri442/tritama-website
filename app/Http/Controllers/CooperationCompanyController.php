<?php

namespace App\Http\Controllers;

use App\Models\cooperation_company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CooperationCompanyController extends Controller
{
    public function index()
    {
        $collaborations = cooperation_company::latest();
        return response()->json([
            'success' => true,
            'message' => 'List Company Collaboration Messages',
            'data' => $collaborations
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'company_name'              => 'required|string|max:255',
            'field_of_collaboration'    => 'required|string|max:255',
            'type_collaboration'        => 'required|string|max:255',
            'description_collaboration' => 'nullable|string',
            'start_collaboration'       => 'required|date',
            'finish_collaboration'      => 'nullable|date|after_or_equal:start_collaboration',
            'document_collaboration'    => 'nullable|file|mimes:pdf,doc,docx,png,jpg,jpeg',
            'status'                    => 'in:active,finished,cancelled',
        ]);
        //pengecekan error validasi
        if ($validator->fails()) {
            $res = [
                'success' => false,
                'message' => 'Validation Error.',
                'data'    => $validator->errors()
            ];
            return response()->json($res, 400);
        }
        //upload file dan simpan data

        $input = $request->all();
        $cooperation = cooperation_company::create($input);

        //response
        $res = [
            'success' => true,
            'message' => 'Cooperation Company Created Successfully.',
            'data'    => $cooperation
        ];
        return response()->json($res, 201);
    }

    public function show(string $id)
    {
        $cooperation = cooperation_company::find($id);
        if (! $cooperation) {
            return response()->json([
                'message' => 'Data Not Found',
            ], 401);
        }
        return response()->json([
            'success' => true,
            'data' => $cooperation,
            'message' => 'Show Collaboration Company successfully',
        ], 200);
    }

    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'company_name'              => 'required|string|max:255',
            'field_of_collaboration'    => 'required|string|max:255',
            'type_collaboration'        => 'required|string|max:255',
            'description_collaboration' => 'nullable|string',
            'start_collaboration'       => 'required|date',
            'finish_collaboration'      => 'nullable|date|after_or_equal:start_collaboration',
            'document_collaboration'    => 'nullable|file|mimes:pdf,doc,docx,png,jpg,jpeg',
            'status'                    => 'in:active,finished,cancelled',
        ]);
        //pengecekan error validasi
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation Error.',
                'data'    => $validator->errors()
            ], 400);
        }

        $updateData = cooperation_company::find($id);
        $updateData->company_name = $request->company_name;
        $updateData->field_of_collaboration = $request->field_of_collaboration;
        $updateData->type_collaboration = $request->type_collaboration;
        $updateData->description_collaboration = $request->description_collaboration;
        $updateData->start_collaboration = $request->start_collaboration;
        $updateData->finish_collaboration = $request->finish_collaboration;
        $updateData->document_collaboration = $request->document_collaboration;
        $updateData->status = $request->status;
        $updateData->save();

        return response()->json([
            'success' => true,
            'data' => $updateData,
            'message' => 'Cooperation Company Updated Successfully',
        ], 200);
    }

    public function destroy(string $id)
    {
        $collaboration = cooperation_company::find($id);
        $collaboration->delete();
        return response()->json([
            'success' => true,
            'message' => 'Collaboration Company Deleted Successfully',
        ], 200);
    }
}
