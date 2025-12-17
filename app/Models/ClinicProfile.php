<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicProfile extends Model
{
    protected $fillable = [
        'name',
        'address',
        'phone',
        'email',
        'description',
        'image',
        'operating_hours',
    ];

    protected $casts = [
        // 'operating_hours' => 'array', // Commented out for MySQL compatibility
    ];

    // Accessor for operating_hours
    public function getOperatingHoursAttribute($value)
    {
        return json_decode($value, true) ?? [];
    }

    // Mutator for operating_hours
    public function setOperatingHoursAttribute($value)
    {
        $this->attributes['operating_hours'] = json_encode($value);
    }
}
