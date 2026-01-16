<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MenuItem extends Model
{
    use HasFactory;

    protected $table = 'menu_items';
    protected $fillable = ['name','name_ar','menu_id','type','type_value','status','parent_id','order','meta_keywords','meta_description'];

    public function Parent()
    {
        return $this->belongsTo('Modules\Admin\Entities\MenuItem','parent_id','id');
    }
    public function Menu()
    {
        return $this->belongsTo('Modules\Admin\Entities\Menu','menu_id','id');
    }
    protected static function newFactory()
    {
        return \Modules\Admin\Database\factories\MenuItemFactory::new();
    }
}
