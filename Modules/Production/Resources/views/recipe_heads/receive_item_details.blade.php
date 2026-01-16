                                     @foreach($receive_item_detail as $key=>$st_trans_detail)
                                     @php
                                     $total_value=0.00;
                                     $discount=0.00;
                                     $tax=0.00;
                                     $price=$st_trans_detail->product->price;
                                     $total_invoice=0.00;
                                     
                                     $total_value = $price * $st_trans_detail->total_quantity;
                                     $total_invoice = $total_value;
                                     @endphp
										<tr class="end-trans-div">
										    <input type="hidden" value="{{$st_trans_detail->receive_item_id}}" name="receive_item_id[]">
                        					<td><input class="form-control serial input-sm" type="text" readonly name="serial[]" value="{{ old('serial',$loop->index + 1) }}" required></td>
                        					<td>
                        						<select class="form-control custom-select product_id select-sm select2" name="product_id[]" required>
                        						  <option></option>
                                                    @foreach($products as $key => $product)
                                                    <option value="{{$product->id.','.$product->code }}"  data-product-price="{{$product->price}}" {{ old('product_id',$st_trans_detail->product_id) == $product->id ? 'selected' : null }}>{{$product->code .' - '. $product->name_ar .' - '. $product->name_en}}</option>
                                                    @endforeach
                        						</select>
                        						<button type="button" class="btn btn-info btn-sm product_filter"><i class="fas fa-filter"></i></button>
                        					</td>
                        					<td>
                        						<select class="form-control custom-select unit_id select-sm select2" name="unit_id[]" required>
                                                    @foreach($units as $key => $unit)
                                                    <option value="{{$unit->id}}" {{ old('unit_id',$st_trans_detail->unit_id) == $unit->id ? 'selected' : null }}>{{$unit->code .' - '. $unit->name_ar .' - '. $unit->name_en}}</option>
                                                    @endforeach
                        						</select>
                        					</td>
                        					<td><input type="hidden" value="{{$st_trans_detail->total_quantity}}" name="maxQuantity[]"><input type="number" step="1" max="{{$st_trans_detail->total_quantity}}" min="1" class="form-control text-right quantity input-sm"  name="quantity[]" value="{{ old('quantity',$st_trans_detail->total_quantity) }}" required></td>
                        					
                        					<td><input class="form-control text-right price input-sm"   data-price="{{$st_trans_detail->price}}" name="price[]" value="{{ old('price',number_format($price,2)) }}" required></td>
                        					<td><input class="form-control text-right total_value input-sm" readonly  data-total_value="{{ $st_trans_detail->total_value }}" name="total_value[]" value="{{ old('total_value',number_format($total_value,2)) }}" required></td>
                        					<td><input class="form-control text-right discount input-sm"  data-discount="{{ $st_trans_detail->discount }}" name="discount[]" value="{{ old('discount',number_format($discount,2)) }}" required></td>
                        					<td><input class="form-control text-right tax input-sm"  data-tax="{{ $st_trans_detail->tax }}" name="tax[]" value="{{ old('tax',number_format($tax,2)) }}" required></td>
                        					<td><input class="form-control text-right total_invoice input-sm" readonly  data-total_invoice="{{ $st_trans_detail->total_invoice }}" name="total_invoice[]" value="{{ old('total_invoice',number_format($total_invoice,2)) }}" required></td>
                        					<td><textarea class="form-control" name="note[]" rows="1"></textarea></td>
                        					<td>
                        					@if($loop->first)
											<button type="button" class="btn-sm btn btn-info" id="add-trans-details-div"><i class="fe fe-plus-circle"></i></button>
					                        @else
					                        <button type="button" class="btn btn-danger  btn-sm delete-trans-details-div"><i class="fa fa-trash"></i></button>
					                        @endif
					                        </td>
										</tr>
										@endforeach