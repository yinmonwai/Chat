<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Answer extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function parent_category()
    {
        return $this->belongsTo(ParentCategory::class);
    }

    public function child_category()
    {
        return $this->belongsTo(ChildCategory::class);
    }

    public function sub_category()
    {

        return $this->belongsTo(SubCategory::class);
    }

    public function options()
    {
        return $this->hasMany(Option::class);
    }
}
