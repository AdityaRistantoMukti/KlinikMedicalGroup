<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LandingPageSettings extends Model
{
    protected $fillable = [
        'navbar',
        'hero',
        'stats',
        'profile',
        'facilities_header',
        'certificates_header',
        'services',
        'footer',
    ];

    protected $casts = [
        // Using text columns for MySQL compatibility, handled by accessors/mutators
    ];

    // Accessors and Mutators for JSON fields
    public function getNavbarAttribute($value) { return json_decode($value, true) ?? []; }
    public function setNavbarAttribute($value) { $this->attributes['navbar'] = json_encode($value); }

    public function getHeroAttribute($value) { return json_decode($value, true) ?? []; }
    public function setHeroAttribute($value) { $this->attributes['hero'] = json_encode($value); }

    public function getStatsAttribute($value) { return json_decode($value, true) ?? []; }
    public function setStatsAttribute($value) { $this->attributes['stats'] = json_encode($value); }

    public function getProfileAttribute($value) { return json_decode($value, true) ?? []; }
    public function setProfileAttribute($value) { $this->attributes['profile'] = json_encode($value); }

    public function getFacilitiesHeaderAttribute($value) { return json_decode($value, true) ?? []; }
    public function setFacilitiesHeaderAttribute($value) { $this->attributes['facilities_header'] = json_encode($value); }

    public function getCertificatesHeaderAttribute($value) { return json_decode($value, true) ?? []; }
    public function setCertificatesHeaderAttribute($value) { $this->attributes['certificates_header'] = json_encode($value); }

    public function getServicesAttribute($value) { return json_decode($value, true) ?? []; }
    public function setServicesAttribute($value) { $this->attributes['services'] = json_encode($value); }

    public function getFooterAttribute($value) { return json_decode($value, true) ?? []; }
    public function setFooterAttribute($value) { $this->attributes['footer'] = json_encode($value); }
}