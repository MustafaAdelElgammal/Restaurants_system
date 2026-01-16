@extends('admin::layouts.admin')
<title>{{ __('admin.areas') }} /{{ __('admin.add_new_item') }}</title>

@section('style')
 <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
  <!-- Leaflet Draw CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet-draw@1.0.4/dist/leaflet.draw.css"/>

  <style>
    #map {
      height: 550px;
      width: 100%;
      border-radius: 10px;
    }
  </style>
@endsection
@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.areas') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('areas.index') }}">{{ __('admin.areas') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.add_new_item') }}</li>
            </ol>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                
                <div class="card-body">
                    <div class="card-block">
                        {!! Form::open(['route' => 'areas.store', 'data-toggle'=>'validator', 'files'=>'true']) !!}

                        <div class="form-group">
                            <label>{{ trans('home.name') }} {{ trans('home.en') }}</label>
                            <input type="text" class="form-control" placeholder="{{trans('home.name_en')}}" name="name_en"
                                   required>
                        </div>
                        
                        <div class="form-group">
                            <label>{{ trans('home.name') }} {{ trans('home.ar') }}</label>
                            <input type="text" class="form-control" placeholder="{{trans('home.name_ar')}}" name="name_ar"
                                   required>
                        </div>
                        
                        <div class="form-group select-group">
                            <label>{{ trans('home.Branches') }}</label>
                            <select class="form-control select2" name="branch_id" id="branch_id" required>
                                <option></option>
                                @foreach($Branches as $Branch)
                                    <option value="{{ $Branch->id }}">{{ $Branch->title_en }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>{{ trans('home.status') }}</label>
                            <select class="form-control" name="status" id="status" required>
                                <option></option>
                                <option value="1">{{ trans('home.yes') }}</option>
                                <option value="0" selected>{{ trans('home.no') }}</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>{{ trans('home.delivery_time') }} </label>
                            <input type="text" class="form-control" placeholder="{{trans('home.delivery_time')}}" name="delivery_time"
                                   required>
                        </div>
                        <div class="form-group">
                            <label>{{ trans('home.delivery_cost') }} </label>
                            <input type="text" class="form-control" placeholder="{{trans('home.delivery_cost')}}" name="delivery_cost"
                                   required>
                        </div>
                        
                        <div id="map"> </div>

                          <br>
                        <input type="hidden" name="polygon" id="coords">

                        <div class="btns-bottom">
                            <button type="submit" id="saveAreas" class="btn btn-success"><i class="icon-note"></i>{{trans('home.submit')}}
                            </button>
                            <a href="{{ route('areas.index') }}" id="back" class="btn btn-danger mr-1">{{trans('home.back')}}</a>
                        </div>

                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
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

  const otherPolygons = @json($otherPolygons ?? []);
  if (otherPolygons.length > 0) {
    otherPolygons.forEach(poly => {
      if (poly.length > 2) {
        L.polygon(poly, {
          color: '#ff6600',
          fillColor: '#ffb84d',
          fillOpacity: 0.4,
          weight: 2,
          interactive: false // 🔒 لا يمكن التعديل
        }).addTo(map);
      }
    });
  }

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