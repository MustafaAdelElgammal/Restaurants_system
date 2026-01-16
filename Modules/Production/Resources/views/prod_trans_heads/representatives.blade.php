    <div class="form-group">
        <label for="representatives" >{{__('admin.representatives')}}: </label>
        <!--<p class="mg-b-10">{{__('admin.type_head')}}: </p>-->
        <select name="representative_id" id="representatives" class="form-control select2">
            <option></option>
            @foreach($representatives as $representative)
                <option value="{{$representative->id}}">{{session()->get('locale') == 'ar' ? $representative->name_ar:$representative->name_en }}</option>
            @endforeach
        </select>
        @error('representative_id')<span class="text-danger">{{ $message }}</span>@enderror
    </div>
