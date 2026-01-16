
									    @foreach($recipe_details as $recipe_detail)
									    @php 
									    $quantity = ($recipe_detail->quantity * ( $production_required / ($recipe_detail->recipe_head->minimum_production)));
									    
									    @endphp
										<tr class="end-trans-div">
										    	<td>
										   <input type="hidden" name="id[]" value="0">
                        						<select class="form-control custom-select product_type select-sm select2" name="product_type[]" required>
                                                    <option value="material" {{$recipe_detail->product_type == 'material' ? 'selected' : ''}}>{{__('admin.material')}}</option>
                                                    <option value="intermediate_product" {{$recipe_detail->product_type == 'intermediate_product' ? 'selected' : ''}}>{{__('admin.intermediate_product')}}</option>
                        						</select>
                            					</td>
    										    <td>
										        
												<select class="form-control custom-select product_id select-sm select2" name="product_id[]" required>
												  <option></option>
                                                    @foreach($products as $key => $product)
                                                    <option value="{{$product->id.','.$product->code }}" data-product-unit="{{$product->unit_id}}"  data-product-code="{{$product->code}}" data-product-name="{{$product->name_en}}" {{ ($recipe_detail->product_id == $product->id) ? 'selected' : null }}>{{$product->code .' - '. $product->name_ar .' - '. $product->name_en}}</option>
                                                    @endforeach
												</select>
												<button type="button" class="btn btn-info btn-sm product_filter"><i class="fas fa-filter"></i></button>
											</td>
											<td><input class="form-control name input-sm" type="text"  name="name[]" value="{{ $recipe_detail->product->name_ar .'-'.$recipe_detail->product->name_en}}" required></td>
											
											<td>
                    						<select class="form-control custom-select unit_id select-sm select2" name="unit_id[]" required>
                                                @foreach($units as $key => $unit)
                                                <option></option>
                                                <option value="{{$unit->id}}" {{ ($recipe_detail->unit_id == $unit->id) ? 'selected' : null }}>{{ $unit->name_ar .' - '. $unit->name_en}}</option>
                                                @endforeach
                    						</select>
                        					</td>
											<td><input type="text" step="1" min="0" class="form-control text-right quantity input-sm"  name="quantity[]" value="{{ old('quantity',$quantity) }}" required></td>
											<td><textarea class="form-control" name="note[]" rows="1"></textarea>{{ old('note',$recipe_detail->note)}}</td>
											<td>
											    @if($loop->first)
											    <button type="button" class="btn btn-info btn-sm" id="add-trans-details-div"><i class="fe fe-plus-circle"></i></button>
											    @else
											    <button type="button" class="btn btn-danger  btn-sm delete-trans-details-div"><i class="fa fa-trash"></i></button>
											    @endif
											    </td>
										</tr>
										@endforeach
								