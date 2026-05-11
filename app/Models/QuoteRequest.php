<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class QuoteRequest extends Model {
    protected $fillable = 
    ['name','email','phone','company','country','vehicle_year','vehicle_make',
    'vehicle_model','vehicle_quantity','origin_country','destination_country',
    'destination_port','service_type','additional_info','status','admin_notes'];
}
