<?php

namespace Modules\Restaurant\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Restaurant\Entities\Meal;
use Modules\Restaurant\Entities\MenuSection;
use Illuminate\Database\Eloquent\SoftDeletes;

class Offer extends Model
{
    use SoftDeletes;
    
    protected $fillable = [
        'available_until','type','image','status','order_by','discount_status','discount','order_status','point',
        'total_order_price','menu_section_ids','meals_ids','branches_ids','all_branches','user_segment_id'
    ];

    private static function menuSections($ids)
    {
        $menu_section_ids = explode(",", $ids);
        //dd($ids);
        $menu_sections = MenuSection::whereIn('id', $menu_section_ids)->pluck('title_' . app()->getLocale())->toArray();
        $menu_sections = implode(", ", $menu_sections);
        return $menu_sections;
    }

    private static function meals($ids)
    {
        $meals_ids = explode(",", $ids);
        //dd($meals_ids);
        $meals = Meal::whereIn('id', $meals_ids)->pluck('title_' . app()->getLocale())->toArray();
        $meals = implode(", ", $meals);
        return $meals;
    }
}
