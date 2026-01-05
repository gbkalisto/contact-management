<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ContactMergeService;
use App\Models\Contact;
use App\Models\ContactCustomFieldValue;
use App\Models\ContactMerge;
use Illuminate\Support\Facades\DB;


class ContactMergeController extends Controller
{
    // merge contact logic here
    public function merge(Request $request, ContactMergeService $mergeService)
    {
        $request->validate([
            'master_id'    => 'required|exists:contacts,id',
            'secondary_id' => 'required|exists:contacts,id|different:master_id',
        ]);

        try {
            //  Use service directly
            $mergeService->merge($request->master_id, $request->secondary_id);

            return response()->json([
                'message' => 'Contacts merged successfully'
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Merge failed',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
}
