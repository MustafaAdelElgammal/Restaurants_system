@extends('admin::layouts.admin')
<title>{{ __('Edit Area') }}</title>
@section('style')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet-draw@1.0.4/dist/leaflet.draw.css"/>
<style>
  #map { height: 550px; width: 100%; border-radius: 10px; }
</style>
@endsection

@section('content')
<div class="page-header">
    <h2 class="main-content-title">{{ __('Edit Area') }}</h2>
</div>

<div class="card">
    <div class="card-body">
        {!! Form::open(['method'=>'PATCH','url' => route('areas.update',$area->id),'files'=>'true']) !!}
        
        <div class="form-group">
            <label>{{ trans('home.name') }} {{ trans('home.en') }}</label>
            <input type="text" class="form-control" name="name_en" value="{{ $area->name_en }}" required>
        </div>

        <div class="form-group">
            <label>{{ trans('home.name') }} {{ trans('home.ar') }}</label>
            <input type="text" class="form-control" name="name_ar" value="{{ $area->name_ar }}" required>
        </div>

        <div class="form-group">
            <label>{{trans('home.Branches')}}</label>
            <select name="branch_id" class="form-control" required>
                @foreach($Branches as $Branch)
                    <option value="{{ $Branch->id }}" {{ $area->branch_id == $Branch->id ? 'selected' : '' }}>
                        {{ $Branch->title_en }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>{{trans('home.status')}}</label>
            <select name="status" class="form-control" required>
                <option value="1" {{ $area->status == 1 ? 'selected' : '' }}>Active</option>
                <option value="0" {{ $area->status == 0 ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>

        <div class="form-group">
            <label>{{ trans('home.delivery_time') }} </label>
            <input type="text" class="form-control" name="delivery_time" value="{{ $area->delivery_time }}" required>
        </div>
        <div class="form-group">
            <label>{{ trans('home.delivery_cost') }} </label>
            <input type="text" class="form-control" name="delivery_cost" value="{{ $area->delivery_cost }}" required>
        </div>
        <div id="map"></div>
        <input type="hidden" name="polygon" id="coords">

        <div class="mt-3">
            <button type="submit" class="btn btn-success">Save</button>
            <a href="{{ route('areas.index') }}" class="btn btn-secondary">Back</a>
        </div>

        {!! Form::close() !!}
    </div>
</div>
@endsection


@section('script')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://cdn.jsdelivr.net/npm/leaflet-draw@1.0.4/dist/leaflet.draw.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
  const map = L.map('map').setView([30.0444, 31.2357], 11);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19 }).addTo(map);

  const drawnItems = new L.FeatureGroup();
  map.addLayer(drawnItems);

  // 🟦 أدوات الرسم فقط للمنطقة الحالية
  const drawControl = new L.Control.Draw({
    draw: { 
      polygon: true, 
      polyline: false, 
      rectangle: false, 
      circle: false, 
      marker: false, 
      circlemarker: false 
    },
    edit: { featureGroup: drawnItems }
  });
  map.addControl(drawControl);

  // ✅ باقي المناطق (عرض فقط)
  const otherPolygons = @json($otherPolygons ?? []);
  if (otherPolygons.length > 0) {
    otherPolygons.forEach(poly => {
      if (poly.length > 2) {
        L.polygon(poly, {
          color: '#ff6600',
          fillColor: '#ffb84d',
          fillOpacity: 0.4,
          weight: 2,
          interactive: false // ❗ يمنع التعديل أو التحديد
        }).addTo(map);
      }
    });
  }

  // ✅ المنطقة الحالية
  const currentPolygon = @json($polygon ?? []);
  if (currentPolygon.length > 0) {
    currentPolygon.forEach(poly => {
      const polygon = L.polygon(poly, {
        color: '#007bff',
        fillColor: '#4da3ff',
        fillOpacity: 0.5,
        weight: 3
      }).addTo(drawnItems);
      map.fitBounds(polygon.getBounds());
    });
  }

  // 🧭 حفظ الإحداثيات في input
  function updateCoordinates() {
    const polygons = [];
    drawnItems.eachLayer(layer => {
      const latlngs = layer.getLatLngs()[0].map(p => [p.lat, p.lng]);
      polygons.push(latlngs);
    });
    document.getElementById('coords').value = JSON.stringify(polygons);
  }

  map.on(L.Draw.Event.CREATED, e => { drawnItems.addLayer(e.layer); updateCoordinates(); });
  map.on(L.Draw.Event.EDITED, updateCoordinates);
  map.on(L.Draw.Event.DELETED, updateCoordinates);
});
</script>
@endsection
