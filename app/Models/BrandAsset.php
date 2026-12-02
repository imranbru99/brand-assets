<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BrandAsset extends Model
{
    protected $table = 'brand_assets';

    protected $fillable = ['asset', 'format', 'path', 'current'];

    protected $casts = ['current' => 'boolean'];
}
