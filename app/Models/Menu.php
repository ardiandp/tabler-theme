<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    protected $table = 'menus';
       protected $fillable = ['name', 'icon', 'url', 'parent_id', 'order'];

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'menu_role');
    }

   public function parent()
{
    return $this->belongsTo(Menu::class, 'parent_id');
}

public function children()
{
    return $this->hasMany(Menu::class, 'parent_id')->orderBy('order');
}

}
