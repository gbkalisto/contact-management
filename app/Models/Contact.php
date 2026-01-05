<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'gender',
        'profile_image',
        'is_merged',
        'merged_into'
    ];

    public function files()
    {
        return $this->hasMany(ContactFile::class);
    }

    public function mergedInto()
    {
        return $this->belongsTo(Contact::class, 'merged_into');
    }

    public function customFieldValues()
    {
        return $this->hasMany(ContactCustomFieldValue::class);
    }
}
