<?php

namespace App\Services;

use App\Models\Contact;
use App\Models\ContactCustomFieldValue;
use App\Models\ContactMerge;
use Illuminate\Support\Facades\DB;

class ContactMergeService
{
    public function merge(int $masterId, int $secondaryId): void
    {
        DB::beginTransaction();

        try {
            $master = Contact::with('customFieldValues')
                ->where('is_merged', false)
                ->findOrFail($masterId);

            $secondary = Contact::with('customFieldValues')
                ->where('is_merged', false)
                ->findOrFail($secondaryId);

            /* ================= SNAPSHOT ================= */
            $mergedSnapshot = [
                'secondary_contact' => [
                    'id'    => $secondary->id,
                    'name'  => $secondary->name,
                    'email' => $secondary->email,
                    'phone' => $secondary->phone,
                ],
                'custom_fields' => $secondary->customFieldValues->map(function ($field) {
                    return [
                        'custom_field_id' => $field->custom_field_id,
                        'value'           => $field->value,
                    ];
                })->toArray()
            ];

            /* ================= MERGE EMAIL ================= */
            $master->email = $this->mergeCommaValues(
                $master->email,
                $secondary->email
            );

            /* ================= MERGE PHONE ================= */
            $master->phone = $this->mergeCommaValues(
                $master->phone,
                $secondary->phone
            );

            /* ================= MERGE CUSTOM FIELDS ================= */
            foreach ($secondary->customFieldValues as $secField) {

                $masterField = $master->customFieldValues
                    ->where('custom_field_id', $secField->custom_field_id)
                    ->first();

                if (!$masterField) {
                    ContactCustomFieldValue::create([
                        'contact_id'      => $master->id,
                        'custom_field_id' => $secField->custom_field_id,
                        'value'           => $secField->value
                    ]);
                } else {
                    $masterField->update([
                        'value' => $this->mergePipeValues(
                            $masterField->value,
                            $secField->value
                        )
                    ]);
                }
            }

            /* ================= SAVE MASTER ================= */
            $master->save();

            /* ================= MARK SECONDARY ================= */
            $secondary->update([
                'is_merged'   => true,
                'merged_into' => $master->id
            ]);

            /* ================= MERGE HISTORY ================= */
            ContactMerge::create([
                'master_contact_id' => $master->id,
                'merged_contact_id' => $secondary->id,
                'merged_data'       => $mergedSnapshot
            ]);

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /* ================= HELPERS ================= */

    private function mergeCommaValues(?string $master, ?string $secondary): ?string
    {
        if (!$secondary) return $master;

        $values = array_unique(array_filter(array_map(
            'trim',
            explode(',', ($master ?? '') . ',' . $secondary)
        )));

        return implode(', ', $values);
    }

    private function mergePipeValues(?string $master, ?string $secondary): ?string
    {
        if (!$secondary) return $master;

        $values = array_unique(array_filter(array_map(
            'trim',
            explode(' | ', ($master ?? '') . ' | ' . $secondary)
        )));

        return implode(' | ', $values);
    }
}
