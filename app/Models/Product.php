<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;


class Product extends Model
{
    protected $fillable = [
        'title',
        // 'slug',
        'text'
    ];
    protected $guarded = false;

    // public function getRouteKeyName(){
    //     return 'slug';
    // }

    public function resolveRouteBindingQuery($query, $value, $field = null){
        return $query->where($field ?? $this->getRouteKeyName(), $value);
    }

    public function getSlugAttribute(){
        return Str::slug($this->id.''.$this->title);
    }

  
}
