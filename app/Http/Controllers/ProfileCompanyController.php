<?php

namespace App\Http\Controllers;

use App\Models\profile_company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class ProfileCompanyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $profileCompanies = profile_company::all();
        $res = [
            'success' => true,
            'message' => 'List Data Profile Company',
            'data'    => $profileCompanies
        ];
        return response()->json($res, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //validasi data
        $validator = Validator::make($request->all(), [
            'name_company' => 'required',
            'logo_company' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'address_company' => 'required',
            'phone_company' => 'required',
            'vision_company' => 'nullable',
            'mission_company' => 'nullable',
            'email_company' => 'required|email|unique:profile_companies,email_company',
            'about_company' => 'nullable',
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
        if ($request->hasFile('logo_company')) {
            $file = $request->file('logo_company')->store('logo_companies', 'public');
            $input['logo_company'] = $file;
        }
        $profileCompany = profile_company::create($input);

        //response
        $res = [
            'success' => true,
            'message' => 'Profile Company Created Successfully.',
            'data'    => $profileCompany
        ];
        return response()->json($res, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $profile_company = profile_company::find($id);
        if (! $profile_company) {
            return response()->json([
                'message' => 'Data Not Found',
            ], 401);
        }
        return response()->json([
            'success' => true,
            'data' => $profile_company,
            'message' => 'Show profile company successfully',
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'name_company' => 'sometimes|required',
            'logo_company' => 'sometimes|nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'address_company' => 'sometimes|required',
            'phone_company' => 'sometimes|required',
            'vision_company' => 'sometimes|nullable',
            'mission_company' => 'sometimes|nullable',
            'email_company' => 'sometimes|required|email|unique:profile_companies,email_company,'.$id,
            'about_company' => 'sometimes|nullable',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation Error.',
                'data'    => $validator->errors()
            ], 400);
        }

        $updateData = profile_company::find($id);
        $updateData->name_company = $request->name_company;
        $updateData->address_company = $request->address_company;
        $updateData->phone_company = $request->phone_company;
        $updateData->vision_company = $request->vision_company;
        $updateData->mission_company = $request->mission_company;
        $updateData->email_company = $request->email_company;
        $updateData->about_company = $request->about_company;
        if ($request->hasFile('logo_company')) {
            if ($updateData->logo_company && Storage::disk('public')->exists($updateData->logo_company)){
                Storage::disk('public')->delete($updateData->logo_company);
            
            $path = $request->file('logo_company')->store('logo_companies', 'public');
            $updateData->logo_company = $path;
            }
        }
        $updateData->save();

        return response()->json([
            'success' => true,
            'data' => $updateData,
            'message' => 'Profile Company Updated Successfully',
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $profile_company = profile_company::find($id);
        if (! $profile_company) {
            return response()->json(['message'=>'Data Not Found'], 404);
        }
        if ($profile_company->logo_company && Storage::disk('public')->exists($profile_company->logo_company)){
            Storage::disk('public')->delete($profile_company->logo_company);
        }

        $profile_company->delete();
        return response()->json([
            'data' => [],
            'message' => 'Profile Company deleted successfully',
            'success' => true
        ]);
    }
}
