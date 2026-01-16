<?php

namespace Modules\Admin\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Admin\Entities\Area;
use Modules\Admin\Entities\Region;
use Modules\Restaurant\Entities\Branch;
use Modules\Restaurant\Entities\BranchDeliveryPlace;
use App\Traits\StoreImageTrait;
use App\DataTables\AreaDataTable as AreaDataTable;
use File;
use Image;
use DB;
use Auth;
use Illuminate\Support\Str;

class AreaController extends Controller
{
    use StoreImageTrait;
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(Request $request)
    {
        if(Auth::guard('admin')->user()->can('areas_show')){
            $branches = Branch::all();
            $areas = Area::where('status',1);
            if($request->branch_id){
                $areas->where('branch_id',$request->branch_id);
            }
            $areas = $areas->paginate(10);

            return view('admin::areas.index', compact('branches', 'areas'));
            // return $dataTable->render('admin::areas.index',compact('branches'));
        }else{
            return view('errors.401');
        }
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    // public function create()
    // {
    //     if(Auth::guard('admin')->user()->can('areas_create')){
    //         $regions = Region::all();
    //         $Branches = Branch::get();
    //         return view('admin::areas.create', compact('regions','Branches'));
    //     }else{
    //         return view('errors.401');
    //     }
    // }
    public function create()
    {
        if (Auth::guard('admin')->user()->can('areas_create')) {
            $Branches = DB::table('branches')->get();
    
            $otherAreas = DB::table('areas')->get();
            $otherPolygons = [];
    
            foreach ($otherAreas as $a) {
                $latArr = json_decode($a->lat ?? '[]', true);
                $lngArr = json_decode($a->lng ?? '[]', true);
                $points = [];
                foreach ($latArr as $i => $lat) {
                    if (isset($lngArr[$i])) {
                        $points[] = [(float)$lat, (float)$lngArr[$i]];
                    }
                }
                if (count($points) > 2) {
                    $otherPolygons[] = $points;
                }
            }
    
            return view('admin::areas.create', compact('Branches', 'otherPolygons'));
        } else {
            return view('errors.401');
        }
    }


    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    
    public function store(Request $request)
{
    // return $request->all();
    $data = $request->validate([
        'name_en'   => 'required',
        'name_ar'   => 'required',
        'branch_id' => 'required',
        'status'    => 'required',
        'delivery_time'    => 'required',
        'delivery_cost'    => 'required',
        'polygon'   => 'required',
    ]);

    $polygons = json_decode($request->polygon, true);


    if (empty($polygons) || !is_array($polygons)) {
        return back()->withErrors(['polygon' => 'Please draw at least one area on the map.']);
    }

    $polygonParts = [];
    $lat = [];
    $lng = [];

    foreach ($polygons as $poly) {
        if (count($poly) < 3) continue;

        $points = [];
        foreach ($poly as $p) {
            $points[] = "{$p[1]} {$p[0]}";
            $lat[] = $p[0];
            $lng[] = $p[1];
        }

        if ($points[0] !== end($points)) {
            $points[] = $points[0];
        }

        $polygonParts[] = '(' . implode(',', $points) . ')';
    }

    if (empty($polygonParts)) {
        return back()->withErrors(['polygon' => 'Invalid polygon data.']);
    }

    $polygonWKT = 'POLYGON(' . implode(',', $polygonParts) . ')';

   $id =  DB::table('areas')->insertGetId([
        'name_en'    => $data['name_en'],
        'name_ar'    => $data['name_ar'],
        'delivery_time' => $data['delivery_time'],
        'delivery_cost' => $data['delivery_cost'],
        'branch_id'  => $data['branch_id'],
        'status'     => $data['status'],
        'lat'        => json_encode($lat),
        'lng'        => json_encode($lng),
        'polygon'    => DB::raw("ST_GeomFromText('$polygonWKT')"),
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $area = DB::table('areas')->where('id', $id)->first();
    
    $branch_delivery = BranchDeliveryPlace::create([
                        'branch_id' => $area->branch_id,
                        'area_id' => $area->id,
                        'delivery_cost' => $area->delivery_cost,
                    ]);

    return redirect()->route('areas.index')->with('success', 'Area created successfully.');
}


    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('admin::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    // public function edit($id)
    // {
    //     if(Auth::guard('admin')->user()->can('areas_edit')){
    //         $area = DB::table('areas')->find($id);
    //         $Branches = DB::table('branches')->get();
    
    //         $latArray = json_decode($area->lat ?? '[]', true);
    //         $lngArray = json_decode($area->lng ?? '[]', true);
    
    //         $polygon = [];
    //         if (!empty($latArray) && !empty($lngArray)) {
    //             $points = [];
    //             foreach ($latArray as $i => $lat) {
    //                 if (isset($lngArray[$i])) {
    //                     $points[] = [(float)$lat, (float)$lngArray[$i]];
    //                 }
    //             }
    //             if (count($points) > 2) {
    //                 $polygon[] = $points;
    //             }
    //         }
    //         return view('admin::areas.edit', compact('area', 'Branches','polygon'));
    //     }else{
    //         return view('errors.401');
    //     }
    // }
public function edit($id)
{
    if (Auth::guard('admin')->user()->can('areas_edit')) {
        $area = DB::table('areas')->find($id);
        
        
        
        $Branches = DB::table('branches')->get();

        // ✅ المنطقة الحالية
        $latArray = json_decode($area->lat ?? '[]', true);
        $lngArray = json_decode($area->lng ?? '[]', true);
        $polygon = [];
        if (!empty($latArray) && !empty($lngArray)) {
            $points = [];
            foreach ($latArray as $i => $lat) {
                if (isset($lngArray[$i])) {
                    $points[] = [(float)$lat, (float)$lngArray[$i]];
                }
            }
            if (count($points) > 2) {
                $polygon[] = $points;
            }
        }

        // ✅ باقي المناطق للعرض فقط
        $otherAreas = DB::table('areas')->where('id', '!=', $id)->get();
        $otherPolygons = [];

        foreach ($otherAreas as $a) {
            $latArr = json_decode($a->lat ?? '[]', true);
            $lngArr = json_decode($a->lng ?? '[]', true);
            $points = [];
            foreach ($latArr as $i => $lat) {
                if (isset($lngArr[$i])) {
                    $points[] = [(float)$lat, (float)$lngArr[$i]];
                }
            }
            if (count($points) > 2) {
                $otherPolygons[] = $points;
            }
        }

        return view('admin::areas.edit', compact('area', 'Branches', 'polygon', 'otherPolygons'));
    } else {
        return view('errors.401');
    }
}


    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'name_en' => 'required',
            'name_ar' => 'required',
            'branch_id' => 'required',
            'status' => 'required',
            'delivery_time' => 'required',
            'delivery_cost' => 'required',
            'polygon' => 'nullable',
        ]);
        
        $polygons = json_decode($request->polygon, true);
        
        $lat = [];
        $lng = [];
        $points = [];
        
        if ($polygons && is_array($polygons) && count($polygons) > 0) {
            $poly = $polygons[0];
        
            foreach ($poly as $p) {
                $points[] = "{$p[1]} {$p[0]}"; // lng lat
                $lat[] = $p[0];
                $lng[] = $p[1];
            }
        
            if ($points[0] !== end($points)) {
                $points[] = $points[0];
            }
        }
        
        $polygonText = !empty($points)
            ? 'POLYGON((' . implode(',', $points) . '))'
            : null;
        
         DB::table('areas')->where('id', $id)->update([
            'name_en' => $data['name_en'],
            'name_ar' => $data['name_ar'],
            'delivery_time' => $data['delivery_time'],
            'delivery_cost' => $data['delivery_cost'],
            'branch_id' => $data['branch_id'],
            'status' => $data['status'],
            'lat' => json_encode($lat),
            'lng' => json_encode($lng),
            'polygon' => $polygonText
                ? DB::raw("ST_GeomFromText('$polygonText')")
                : DB::raw('NULL'),
            'updated_at' => now(),
        ]);
        
        $area = DB::table('areas')->where('id', $id)->first();

        
        BranchDeliveryPlace::where('area_id',$area->id)->delete();
        $branch_delivery = BranchDeliveryPlace::create([
                        'branch_id' => $area->branch_id,
                        'area_id' => $area->id,
                        'delivery_cost' => $area->delivery_cost,
                    ]);

        
        return redirect()->route('areas.index')->with('success', 'Area updated successfully.');
    
    }


    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        $area = Area::findOrFail($id);
        $area->delete();
        return redirect()->back();
    }
}
