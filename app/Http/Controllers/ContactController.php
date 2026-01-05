<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use App\Models\CustomField;
use App\Models\ContactMerge;
use Illuminate\Support\Facades\Storage;
use App\Models\ContactCustomFieldValue;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;


class ContactController extends Controller
{

    // listing
    public function index()
    {
        $contacts = Contact::with('customFieldValues.field')
            // ->where('is_merged', false)
            ->latest()
            ->get();
        $customFields = CustomField::all();

        return view('contacts.index', compact('contacts', 'customFields'));
    }

    // show
    public function show($id)
    {
        //
    }

    public function list(Request $request)
    {

        $contacts = Contact::with('customFieldValues.field')
            // ->where('is_merged', false)

            ->when(
                $request->name,
                fn($q) =>
                $q->where('name', 'like', "%{$request->name}%")
            )

            ->when(
                $request->email,
                fn($q) =>
                $q->where('email', 'like', "%{$request->email}%")
            )

            ->when(
                $request->gender,
                fn($q) =>
                $q->where('gender', $request->gender)
            )

            ->latest()
            ->get();

        return view('contacts.partials.table-rows', compact('contacts'));
    }



    // filter the data based on request
    public function filter(Request $request)
    {
        //dd($request->all());
        $contacts = Contact::with('customFieldValues.field')
            // ->where('is_merged', false)
            ->when($request->name, function ($q) use ($request) {
                $search = $request->name;

                $q->where(function ($query) use ($search) {

                    // Search in contact name
                    $query->where('name', 'like', "%{$search}%")

                        // Search in custom field VALUES
                        ->orWhereHas('customFieldValues', function ($cf) use ($search) {
                            $cf->where('value', 'like', "%{$search}%");
                        })

                        // (Optional) Search in custom field NAME
                        ->orWhereHas('customFieldValues.field', function ($f) use ($search) {
                            $f->where('name', 'like', "%{$search}%");
                        });
                });
            })


            ->when($request->email, function ($q) use ($request) {
                $q->where('email', 'like', '%' . $request->email . '%');
            })

            ->when($request->gender, function ($q) use ($request) {
                $q->where('gender', $request->gender);
            })

            ->latest()
            ->get();

        $html = '';

        if ($contacts->count()) {
            foreach ($contacts as $contact) {

                // create the html to load in index file
                $customHtml = '<span class="text-muted">-</span>';

                if ($contact->customFieldValues->count()) {
                    $customHtml = '';
                    foreach ($contact->customFieldValues as $cf) {
                        $customHtml .=
                            '<div>
                            <strong>' . e($cf->field->name) . ':</strong>
                            ' . e($cf->value) . '
                        </div>';
                    }
                }

                $imageHtml = $contact->profile_image
                    ? '<img src="/storage/' . $contact->profile_image . '"
                        width="50" height="50"
                        class="rounded-circle"
                        alt="Profile Picture">'
                    : '<span class="text-muted">No Image</span>';

                if ($contact->is_merged) {
                    $actionButtons = '
        <button class="btn btn-sm btn-secondary" disabled>
            Merged
        </button>
    ';
                } else {
                    $actionButtons = '
        <button class="btn btn-sm btn-success mergeBtn"
            data-id="' . $contact->id . '">Merge</button>
        <button class="btn btn-sm btn-warning editBtn"
            data-id="' . $contact->id . '">Edit</button>
        <button class="btn btn-sm btn-danger deleteBtn"
            data-id="' . $contact->id . '">Delete</button>
    ';
                }


                $html .= '
            <tr id="row_' . $contact->id . '">
                <td>' . e($contact->name) . '</td>
                <td>' . e($contact->email ?? '') . '</td>
                <td>' . e($contact->phone ?? '') . '</td>
                <td>' . e(ucfirst($contact->gender)) . '</td>
                <td>' . $customHtml . '</td>
                <td>' . $imageHtml . '</td>
                <td>' . $actionButtons . '</td>

            </tr>';
            }
        } else {
            $html = '
        <tr>
            <td colspan="7" class="text-center text-muted">
                No records found
            </td>
        </tr>';
        }

        return response()->json([
            'html' => $html
        ]);
    }

    // create
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'          => 'required|string|max:255',
            'email'         => 'nullable|email',
            'phone'         => 'nullable|string|max:20',
            'gender'        => 'nullable|in:male,female',
            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        $imagePath = null;
        if ($request->hasFile('profile_image')) {
            $imagePath = $request->file('profile_image')
                ->store('profiles', 'public');
        }

        $contact = Contact::create([
            'name'          => $request->name,
            'email'         => $request->email,
            'phone'         => $request->phone,
            'gender'        => $request->gender,
            'profile_image' => $imagePath,
        ]);

        if ($request->custom_fields) {
            foreach ($request->custom_fields as $fieldId => $value) {
                ContactCustomFieldValue::create([
                    'contact_id'      => $contact->id,
                    'custom_field_id' => $fieldId,
                    'value'           => $value
                ]);
            }
        }
        $contact->load('customFieldValues.field');

        return response()->json([
            'message' => 'Contact created successfully',
            'contact' => $contact
        ]);
    }

    // edit
    public function edit(Contact $contact)
    {
        $customFields = ContactCustomFieldValue::where('contact_id', $contact->id)
            ->pluck('value', 'custom_field_id');

        return response()->json([
            'contact' => $contact,
            'custom_fields' => $customFields
        ]);
    }

    // update
    public function update(Request $request, Contact $contact)
    {
        $validator = Validator::make($request->all(), [
            'name'          => 'required|string|max:255',
            'email'         => 'nullable',
            'phone'         => 'nullable',
            'gender'        => 'nullable|in:male,female',
            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        // Update basic fields
        $contact->update($request->only('name', 'email', 'phone', 'gender'));

        // here upload image loogic start
        if ($request->hasFile('profile_image')) {

            // delete if old image exist
            if ($contact->profile_image && Storage::disk('public')->exists($contact->profile_image)) {
                Storage::disk('public')->delete($contact->profile_image);
            }

            // Store new image
            $imagePath = $request->file('profile_image')
                ->store('profiles', 'public');

            // Update DB
            $contact->update([
                'profile_image' => $imagePath
            ]);
        }

        // Update custom fields
        if ($request->custom_fields) {
            foreach ($request->custom_fields as $fieldId => $value) {
                ContactCustomFieldValue::updateOrCreate(
                    [
                        'contact_id' => $contact->id,
                        'custom_field_id' => $fieldId
                    ],
                    ['value' => $value]
                );
            }
        }
        $contact->load('customFieldValues.field');
        return response()->json([
            'message' => 'Contact updated successfully',
            'contact' => $contact
        ]);
    }

    // delete
    public function destroy(Contact $contact)
    {
        // first check secondary data if any contact merged then delete it also
        DB::beginTransaction();
        try {
            if (!$contact->is_merged) {

                $mergedContacts = Contact::where('merged_into', $contact->id)->get();

                foreach ($mergedContacts as $merged) {
                    if (
                        $merged->profile_image &&
                        Storage::disk('public')->exists($merged->profile_image)
                    ) {
                        Storage::disk('public')->delete($merged->profile_image);
                    }
                    $merged->delete();
                }
            }

            if (
                $contact->profile_image &&
                Storage::disk('public')->exists($contact->profile_image)
            ) {
                Storage::disk('public')->delete($contact->profile_image);
            }
            $contact->delete();

            DB::commit();

            return response()->json([
                'message' => 'Contact deleted successfully'
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'message' => 'Failed to delete contact',
                'error'   => $e->getMessage()
            ], 500);
        }
    }


    // merge options
    public function mergeOptions(Request $request)
    {
        $excludeId = $request->exclude_id;

        $contacts = Contact::where('is_merged', false)
            ->where('id', '!=', $excludeId)
            ->select('id', 'name', 'email')
            ->orderBy('name')
            ->get();

        return response()->json([
            'contacts' => $contacts
        ]);
    }
}
