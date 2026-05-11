<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model {
    protected $fillable = ['client_name','client_title','client_company','client_country','quote','rating','is_published','sort_order'];
    protected $casts = ['is_published'=>'boolean'];
}
