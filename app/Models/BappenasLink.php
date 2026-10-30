<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class BappenasLink extends Model
{
    protected $fillable = ['year', 'url'];

    public static function yearlyLinks(): array
    {
        $links = config('bappenas.links', []);
        if (Schema::hasTable('bappenas_links')) {
            foreach (static::all(['year', 'url']) as $link) {
                $links[$link->year] = $link->url;
            }
        }
        return $links;
    }
}
