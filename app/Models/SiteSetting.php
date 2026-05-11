<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SiteSetting extends Model {
    protected $fillable = 
    ['key','group','label','type','value','sort_order'];

    public static function get(string $key, $default = null) {
        return Cache::rememberForever("ss_{$key}", fn() => static::where('key',$key)->value('value') ?? $default);
    }

    public static function set(string $key, $value) {
        static::where('key',$key)->update(['value'=>$value]);
        Cache::forget("ss_{$key}");
    }
    
    public static function allGrouped() {
        return static::orderBy('group')->orderBy('sort_order')->get()->groupBy('group');
    }
}
