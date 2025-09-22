<?php

namespace App\Http\Controllers;

use App\Models\contact_message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ContactMessageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $contactMessages = contact_message::latest()->get();
        return response()->json([
            'success' => true,
            'message' => 'List Contact Messages',
            'data' => $contactMessages
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //validasi data
        $validator = Validator::make($request->all(), [
            'name_contact' => 'required|string|max:255',
            'email_contact' => 'nullable|email',
            'subject_contact' => 'required',
            'message_contact' => 'required|string|max:1000',
            'status' => 'nullable|in:new,read,archived',
            'submitted_at' => 'nullable|date',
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
        $contact_message = contact_message::create($input);

        //response
        $res = [
            'success' => true,
            'message' => 'Contact Message Created Successfully.',
            'data'    => $contact_message
        ];
        return response()->json($res, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $contact = contact_message::find($id);
        if (! $contact) {
            return response()->json([
                'message' => 'Data Not Found',
            ], 401);
        }
        return response()->json([
            'success' => true,
            'data' => $contact,
            'message' => 'Show contact message to company successfully',
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'name_contact' => 'required|string|max:255',
            'email_contact' => 'nullable|email',
            'subject_contact' => 'required',
            'message_contact' => 'required|string|max:1000',
            'status' => 'nullable|in:new,read,archived',
            'submitted_at' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation Error.',
                'data'    => $validator->errors()
            ], 400);
        }

        $updateData = contact_message::find($id);
        $updateData->name_contact = $request->name_contact;
        $updateData->email_contact = $request->email_contact;
        $updateData->subject_contact = $request->subject_contact;
        $updateData->message_contact = $request->message_contact;
        $updateData->status = $request->status;
        $updateData->submitted_at = now();
        $updateData->save();

        return response()->json([
            'success' => true,
            'data' => $updateData,
            'message' => 'Message Contact Updated Successfully',
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(contact_message $contact_message)
    {
        $contact_message->delete();
        return response()->json([
            'success' => true,
            'message' => 'Contact Message Deleted Successfully',
        ], 200);
    }
}
