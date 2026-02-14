<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkTemplate extends Model
{
    protected $table = 'work_templates';

    protected $fillable = [
        'parent_id',
        'name'
    ];

    public function parent()
    {
        return $this->belongsTo(WorkTemplate::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(WorkTemplate::class, 'parent_id');
    }

    public function recursiveChildren()
    {
        return $this->children()->with('recursiveChildren');
    }

    public function materials()
    {
        return $this->hasMany(WorkTemplateMaterial::class);
    }

    public function labors()
    {
        return $this->hasMany(WorkTemplateLabor::class);
    }
}
