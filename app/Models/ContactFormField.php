<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactFormField extends Model
{
     protected $table = 'contact_form_fields';

    protected $fillable = ['field_type', 'field_name', 'class', 'placeholder', 'image_type', 'default_image_url', 'field_attributes', 'order'];

    protected $casts = [
        'field_attributes' => 'array', // Cast JSON to array
    ];
}
