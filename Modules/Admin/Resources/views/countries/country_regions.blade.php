@if($regions ->count() > 0)
    <label class="" for="region">{{ __('admin.choose_region') }}</label>
    <select class="form-control select select2" name="region_id" id="region" required>
        <option label="{{ __('admin.choose_region') }}"></option>
        @foreach($regions as $region)
            <option value="{{$region->id}}">{{(app()->getLocale()=='en')? $region->name_en:$region->name_ar}}</option>
        @endforeach
    </select>
@endif