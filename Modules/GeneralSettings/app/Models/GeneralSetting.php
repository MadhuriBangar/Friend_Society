<?php

namespace Modules\GeneralSettings\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\GeneralSettings\Database\Factories\GeneralSettingsFactory;

class GeneralSetting extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'general_settings';
    protected $fillable = ['website_name', 'description', 'favicon_logo','header_logo','footer_logo','email','phone','address','location_url'];

    
}
