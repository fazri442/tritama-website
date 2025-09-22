<?php

namespace App\Http\Controllers;

use App\Models\fasility;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class FasilityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $fasility = fasility::get();
        return response()->json([
            'success' => true,
            'message' => 'List Fasility Messages',
            'data' => $fasility
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'type'        => 'nullable|string|max:255',
            'document'    => 'nullable|file|mimes:pdf,png,jpg,jpeg',
        ]);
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
        if ($request->hasFile('document')) {
            $file = $request->file('document')->store('document_facilities', 'public');
            $input['document'] = $file;
        }
        $input = $request->all();
        $fasility = fasility::create($input);

        //response
        $res = [
            'success' => true,
            'message' => 'Fasility Created Successfully.',
            'data'    => $fasility
        ];
        return response()->json($res, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $fasility = fasility::find($id);
        if (! $fasility) {
            return response()->json([
                'message' => 'Data Not Found',
            ], 401);
        }
        return response()->json([
            'success' => true,
            'data' => $fasility,
            'message' => 'Show Fasility company successfully',
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'type'        => 'nullable|string|max:255',
            'document'    => 'nullable|file|mimes:pdf,png,jpg,jpeg',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation Error.',
                'data'    => $validator->errors()
            ], 400);
        }

        $updateData = fasility::find($id);
        $updateData->name = $request->name;
        $updateData->description = $request->description;
        $updateData->type = $request->type;
        if ($request->hasFile('document')) {
            if ($updateData->document && Storage::disk('public')->exists($updateData->document)){
                Storage::disk('public')->delete($updateData->document);
            
            $path = $request->file('document')->store('document_facilities', 'public');
            $updateData->document = $path;
            }
        }
        $updateData->save();

        return response()->json([
            'success' => true,
            'data' => $updateData,
            'message' => 'Fasility Company Updated Successfully',
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $facilities = fasility::find($id);

        if (!$facilities) {
            return response()->json([
                'success' => false,
                'message' => 'Facilities not found',
                'data'    => null
            ], 404);
        }

        $facilities->delete();

        return response()->json([
            'success' => true,
            'message' => 'Facilities deleted successfully',
            'data'    => []
        ], 200);
    }
}
