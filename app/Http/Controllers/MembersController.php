<?php

namespace App\Http\Controllers;

use App\Models\members;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MembersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $member = members::with('user')->orderBy('id', 'desc')->get();
         $res = [
            'success' => true,
            'message' => 'List Data Member Company',
            'data'    => $member
        ];
        return response()->json($res, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name_member' => 'required|string|max:255',
            'position_member' => 'required|string|max:255',
            'photo_member' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'description_member' => 'nullable|string',
        ]);

        $memberInput = $request->all();
        if ($request->hasFile('photo_member')) {
            $file = $request->file('photo_member')->store('photo_members', 'public');
            $memberInput['photo_member'] = $file;
        }
        $memberInput['member_id'] = Auth::id();
        $member = members::create($memberInput);

        return response()->json([
            'success' => true,
            'data' => $member,
            'message' => 'Member Created Successfully',
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $member = members::find($id);
        if (! $member) {
            return response()->json([
                'message' => 'Data Not Found',
            ], 401);
        }
        return response()->json([
            'success' => true,
            'data' => $member,
            'message' => 'Member Company Successfully',
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $member = members::find($id);

        if (!$member) {
            return response()->json([
                'success' => false,
                'message' => 'Member not found',
                'data'    => null
            ], 404);
        }

        $request->validate([
            'name_member' => 'sometimes|required|string|max:255',
            'position_member' => 'sometimes|required|string|max:255',
            'photo_member' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'description_member' => 'nullable|string',
        ]);

        $memberInput = $request->all();
        if ($request->hasFile('photo_member')) {
            $file = $request->file('photo_member')->store('photo_members', 'public');
            $memberInput['photo_member'] = $file;
        }

        $member->update($memberInput);

        return response()->json([
            'success' => true,
            'message' => 'Member updated successfully',
            'data'    => $member
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $member = members::find($id);

        if (!$member) {
            return response()->json([
                'success' => false,
                'message' => 'Member not found',
                'data'    => null
            ], 404);
        }

        $member->delete();

        return response()->json([
            'success' => true,
            'message' => 'Member deleted successfully',
            'data'    => []
        ], 200);
    }
}
