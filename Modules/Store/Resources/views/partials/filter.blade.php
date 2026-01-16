                <div class="row">
                    <div class="col-lg-5">
                        <div class="mg-b-20">
                            <label for="date_from">{{__('admin.date_from')}}</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <div class="input-group-text">
                                        <i class="fe fe-calendar lh--9 op-6"></i>
                                    </div>
                                </div>
                                <input  id="date_from" name="date_from" value="{{ old('date_from', request()->input('date_from'))}}" class="form-control fc-datepicker " placeholder="MM/DD/YYYY" type="text" >
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="mg-b-20">
                            <label for="date_to">{{__('admin.date_to')}}</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <div class="input-group-text">
                                        <i class="fe fe-calendar lh--9 op-6"></i>
                                    </div>
                                </div>
                                
                                <input id="date_to" name="date_to" value="{{ old('date_to', request()->input('date_to'))}}" class="form-control fc-datepicker " placeholder="MM/DD/YYYY" type="text" >
                            </div>
                        </div>
                    </div>
                    
                                    
                   
                       
                    <div class="col-2">
                        <div class="form-group">
                            <br>
                            <button type="submit" name="submit" class="btn ripple btn-info">{{__('admin.Search')}}</button>
                        </div>
                    </div>
                </div>
                
              