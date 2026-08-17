<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $table = 'settings';

    protected $primaryKey = 'setting_id';

    public $incrementing = true;

    protected $fillable = [
        'setting_name',
        'setting_value',
    ];

    /**
     * Helper to fetch a setting value by name.
     */
    public static function value(string $name, ?string $default = null): ?string
    {
        $setting = static::where('setting_name', $name)->first();

        return $setting ? $setting->setting_value : $default;
    }
}
