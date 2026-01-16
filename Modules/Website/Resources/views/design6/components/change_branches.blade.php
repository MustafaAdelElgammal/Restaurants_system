<div class="col-12 d-flex justify-content-center mt-2 mb-3">
    <div class="d-sm-flex align-items-center w-100">
        <h5 class="text-black">{{ trans('home.Select Order Type') }}</h5>

        @if ($branches != null && count($branches) > 0 && $package->pickup_status == 1 && $setting->pickup_status == 1)
            <button type="button" class="btn main-btn w-auto mx-sm-3 mx-0 px-3" data-bs-toggle="modal" data-bs-target="#mapModal1">
                {{ trans('home.Pickup') }}
                @if ($branch != null && $branch != '' && Cookie::get('order_type') == 'pickup')
                    @if ($branch->availability)
                        ({{ App::getLocale() == 'en' ? $branch->title_en : $branch->title_ar }} )
                    @else
                        ({{ App::getLocale() == 'en' ? $branch->title_en : $branch->title_ar }} : {{ $branch->availability_msg }})
                    @endif
                @endif
            </button>

            <div class="modal fade" id="mapModal1" tabindex="-1" aria-labelledby="mapModalLabel" aria-hidden="true" data-bs-backdrop="static">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">{{ trans('home.select branch') }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="{{ route('changeBranch') }}" method="POST" id="change_branch_form">
                            <div class="modal-body">
                                @csrf
                                <div class="d-flex pt-3">
                                    <select class="form-control restorant_input select_modal" name="branch_id" id="branch_id">
                                        <option value="">{{ trans('home.choose') }}</option>
                                        @foreach ($branches as $pickup_branch)
                                            <option value="{{ $pickup_branch->id }}" {{ \Cookie::get('order_type') == 'pickup' && \Cookie::get('branch_id') !== null && \Cookie::get('branch_id') == $pickup_branch->id ? 'selected' : '' }}>
                                                {{ App::getLocale() == 'en' ? $pickup_branch->title_en : $pickup_branch->title_ar }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif

        @if ($setting->delivery_status == 1)
            <!-- Button to open modal -->
            <button type="button" class="btn main-btn w-auto px-3  mt-sm-0 mt-3" data-bs-toggle="modal" data-bs-target="#mapModal">
                {{ trans('home.Delivery') }}

                @if ($branch != null && $branch != '' && Cookie::get('order_type') == 'delivery')
                    @if ($branch->availability)
                        ({{ App::getLocale() == 'en' ? $branch->title_en : $branch->title_ar }} )
                    @else
                        ({{ App::getLocale() == 'en' ? $branch->title_en : $branch->title_ar }} : {{ $branch->availability_msg }})
                    @endif
                @endif
            </button>
            <!-- Modal -->
            <div class="modal fade" id="mapModal" tabindex="-1" aria-labelledby="mapModalLabel" aria-hidden="true" data-bs-backdrop="static">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">{{ trans('home.Pick a Location') }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            <div id="result" class="alert mt-2 d-none"></div>

                        </div>
                        <div class="modal-body">
                            <div id="map" style="height: 400px; width: 100%;"></div>
                            <input type="hidden" id="lat">
                            <input type="hidden" id="lng">
                        </div>
                        <div class="modal-footer">
                            <button type="button" id="confirmLocation" class="btn btn-success">OK</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <h4 class="text-white fz-16 mb-0 px-2">
            @if (!\Cookie::get('branch_id'))
                {{ trans('home.No branch selected') }}
            @endif
        </h4>
    </div>
</div>
