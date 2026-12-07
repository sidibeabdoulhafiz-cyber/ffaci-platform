<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageSeo extends Model
{
    protected $table = 'pages_seo';

    protected $fillable = ['cle', 'nom', 'titre', 'description', 'image'];

    public static function pour(string $cle): ?self
    {
        return once(fn () => static::all()->keyBy('cle'))->get($cle);
    }
}
