<h5>{{ trans('home.Select Order Type') }}</h5>

@if ($branches != null && count($branches) > 0 && $package->pickup_status == 1 && $setting->pickup_status == 1)
    
    <a data-toggle="modal" href="#pickBranchModal" class="btn btn-theme effect btn-md">
        {{ trans('home.Pickup') }}
        @if ($branch != null && $branch != '' && Cookie::get('order_type') == 'pickup')
            @if ($branch->availability)
                ({{ App::getLocale() == 'en' ? $branch->title_en : $branch->title_ar }} )
            @else
                ({{ App::getLocale() == 'en' ? $branch->title_en : $branch->title_ar }} : {{ $branch->availability_msg }})
            @endif
        @endif
    </a>

    <!-- Modal -->
    <div class="modal fade" id="pickBranchModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title">{{ trans('home.select branch') }}</h4>
                </div>
                <div class="modal-body">
                    <form action="{{ route('changeBranch') }}" method="POST" id="change_branch_form">
                        <div class="form-group">
                            <select class="form-control restorant_input select_modal" name="branch_id" id="branch_id">
                                <option value="">{{ trans('home.choose') }}</option>
                                @foreach ($branches as $pickup_branch)
                                    <option value="{{ $pickup_branch->id }}" {{ \Cookie::get('order_type') == 'pickup' && \Cookie::get('branch_id') !== null && \Cookie::get('branch_id') == $pickup_branch->id ? 'selected' : '' }}>
                                        {{ App::getLocale() == 'en' ? $pickup_branch->title_en : $pickup_branch->title_ar }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">{{ trans('home.cancel') }}</button>
                </div>
            </div><!-- /.modal-content -->
        </div><!-- /.modal-dialog -->
    </div><!-- /.modal -->
@endif

@if ($setting->delivery_status == 1)
    
    <!-- Button trigger modal -->
    <a data-toggle="modal" href="#deliveryBranchModal" class="btn btn-theme effect btn-md">
        {{ trans('home.Delivery') }}

        @if ($branch != null && $branch != '' && Cookie::get('order_type') == 'delivery')
            @if ($branch->availability)
                ({{ App::getLocale() == 'en' ? $branch->title_en : $branch->title_ar }} )
            @else
                ({{ App::getLocale() == 'en' ? $branch->title_en : $branch->title_ar }} : {{ $branch->availability_msg }})
            @endif
        @endif
    </a>

    <!-- Modal -->
    <div class="modal fade" id="deliveryBranchModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title">{{ trans('home.Pick a Location') }}</h4>
                    <div id="result" class="alert mt-2 d-none"></div>
                </div>
                <div class="modal-body">
                    <div id="map" style="height: 400px; width: 100%;"></div>
                    <input type="hidden" id="lat">
                    <input type="hidden" id="lng">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">{{ trans('home.cancel') }}</button>
                    <button type="button" id="confirmLocation" class="btn btn-primary">Ok</button>
                </div>
            </div><!-- /.modal-content -->
        </div><!-- /.modal-dialog -->
    </div><!-- /.modal -->
@endif

<h4>
    @if (!\Cookie::get('branch_id'))
        {{ trans('home.No branch selected') }}
    @endif
</h4>
