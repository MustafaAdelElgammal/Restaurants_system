@if($cities ->count() > 0)
    <label class="" for="city">{{ __('admin.choose_city') }}</label>
    <select class="form-control select select2" name="city_id" id="city" required>
        <option label="{{ __('admin.choose_city') }}"></option>
        @foreach($cities as $city)
            <option value="{{$city->id}}">{{(app()->getLocale()=='en')? $city->name_en:$city->name_ar}}</option>
        @endforeach
    </select>
@endif