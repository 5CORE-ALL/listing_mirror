<form id="wallmartFormSubmit" action="{{ route('products.wallmart.submitDraftDirect') }}" method="post"
    enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="MPItemFeedHeader[businessUnit]" value="WALMART_US" />
    <input type="hidden" name="MPItemFeedHeader[locale]" value="en" />
    <input type="hidden" name="MPItemFeedHeader[version]" value="5.0.20250121-19_24_23-api" />

    <div class="tab-content">
        <!-- General Tab -->
        <div class="tab-pane fade active show" id="general" role="tabpanel" aria-labelledby="general-tab">
            <div class="bg-white">
                {{-- Product ID --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Product ID
                        <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <div class="row">
                            <div class="col-xxl-3 pr-0">
                                <select class="form-control aiz-selectpicker"
                                    name="MPItem[0][Orderable][productIdentifiers][productIdType]"
                                    data-live-search="true">
                                    <option value="">Select</option>
                                    <option value="GTIN">GTIN</option>
                                    <option value="ISBN">ISBN</option>
                                    <option value="UPC" selected>UPC</option>
                                    <option value="EAN">EAN</option>
                                </select>
                            </div>
                            <div class="col-xxl-9 pl-0">
                                <input type="text" class="form-control"
                                    name="MPItem[0][Orderable][productIdentifiers][productId]" value="{{ $walmartPayload['MPItem'][0]['Orderable']['productIdentifiers']['productId'] }}" />
                            </div>
                        </div>
                    </div>
                </div>

                {{-- SKU --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">SKU <span
                            class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control" name="MPItem[0][Orderable][sku]" value="{{ $walmartPayload['MPItem'][0]['Orderable']['sku'] }}"/>
                    </div>
                </div>

                <hr>
                <label class="col-xxl-12 p-0 pb-4 col-from-label fs-13 font-weight-bold">Item info</label>

                {{-- Product Name --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Product Name
                        <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control"
                            name="MPItem[0][Visible][Pro Audio Speaker Stands][productName]" value="{{ $walmartPayload['MPItem'][0]['Visible']['Pro Audio Speaker Stands']['productName'] }}" />
                    </div>
                </div>

                {{-- Site Description --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Site
                        Description <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <textarea class="form-control" rows="3" name="MPItem[0][Visible][Pro Audio Speaker Stands][shortDescription]" required> {{ $walmartPayload['MPItem'][0]['Visible']['Pro Audio Speaker Stands']['shortDescription'] }}</textarea>
                    </div>
                </div>

                {{-- Key Features --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Key
                        Features<span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <div id="bulletpoint_container">
                        <textarea class="form-control" rows="3" name="MPItem[0][Visible][Pro Audio Speaker Stands][keyFeatures][0]" required>{{ $walmartPayload['MPItem'][0]['Visible']['Pro Audio Speaker Stands']['keyFeatures'][0] }}</textarea>
                        <textarea class="form-control" rows="3" name="MPItem[0][Visible][Pro Audio Speaker Stands][keyFeatures][1]" required>{{ $walmartPayload['MPItem'][0]['Visible']['Pro Audio Speaker Stands']['keyFeatures'][1] }}</textarea>
                        <textarea class="form-control" rows="3" name="MPItem[0][Visible][Pro Audio Speaker Stands][keyFeatures][2]" required>{{ $walmartPayload['MPItem'][0]['Visible']['Pro Audio Speaker Stands']['keyFeatures'][2] }}</textarea>
                        <textarea class="form-control" rows="3" name="MPItem[0][Visible][Pro Audio Speaker Stands][keyFeatures][3]" required>{{ $walmartPayload['MPItem'][0]['Visible']['Pro Audio Speaker Stands']['keyFeatures'][3] }}</textarea>
                        <textarea class="form-control" rows="3" name="MPItem[0][Visible][Pro Audio Speaker Stands][keyFeatures][4]" required>{{ $walmartPayload['MPItem'][0]['Visible']['Pro Audio Speaker Stands']['keyFeatures'][4] }}</textarea>
                        </div>
                    </div>
                </div>
                  <div class="row offset-3">
                    <button id="addmorebulletpoint" class="bg-transparent border-0">Add More</button>
                    <button id="removelastbulletpoint" class="bg-transparent border-0">Remove
                        Last</button>
                </div>

                <hr>
                <label class="col-xxl-12 p-0 pb-4 col-from-label fs-13 font-weight-bold">Brand info</label>

                {{-- Brand --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Brand name
                        <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control "
                            name="MPItem[0][Visible][Pro Audio Speaker Stands][brand]"
                            required value="5 CORE" />
                    </div>
                </div>

                {{-- Manufacturer --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Manufacturer
                        <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control"
                            name="MPItem[0][Visible][Pro Audio Speaker Stands][manufacturer]" required value="{{ $walmartPayload['MPItem'][0]['Visible']['Pro Audio Speaker Stands']['manufacturer'] }}"/>
                    </div>
                </div>

                {{-- Material --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Material
                        <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control"
                            name="MPItem[0][Visible][Pro Audio Speaker Stands][material][]" required value="{{ $walmartPayload['MPItem'][0]['Visible']['Pro Audio Speaker Stands']['material'][0] }}"/>
                    </div>
                </div>

                <hr>
                <label class="col-xxl-12 p-0 pb-4 col-from-label fs-13 font-weight-bold">Condition</label>

                {{-- Condition --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Type of
                        Condition <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker"
                            name="MPItem[0][Visible][Pro Audio Speaker Stands][condition]"
                            data-live-search="true" required>
                            <option value="">Select</option>
                            <option value="New" selected>New</option>
                            <!-- Add other condition options if needed -->
                        </select>
                    </div>
                </div>

                <hr>
                <label class="col-xxl-12 p-0 pb-4 col-from-label fs-13 font-weight-bold">Images</label>

                {{-- Main Image --}}
                <div class="row">
                    <div class="col-md-3">
                        <div class="input-group d-block" data-toggle="aizuploader" data-type="image"
                            data-multiple="false">
                            <div class="input-group-prepend">
                                <div class="input-group-text bg-soft-secondary font-weight-medium p-0 file-preview1">
                                    <img src="{{ static_asset('assets/img/upload_placeholder.jpg') }}" class="img-fluid">
                                </div>
                            </div>
                            <div class="form-control file-amount d-block w-100 text-center font-weight-bold">
                                MAIN</div>
                            <input type="hidden"
                                name="MPItem[0][Visible][Pro Audio Speaker Stands][mainImageUrl]" value="{{ $walmartPayload['MPItem'][0]['Visible']['Pro Audio Speaker Stands']['mainImageUrl'] }}"
                                class="selected-files">
                        </div>
                    </div>

                    {{-- Secondary Images (3 required) --}}
                    <div class="col-md-3">
                        <div class="input-group d-block" data-toggle="aizuploader" data-type="image" data-multiple="true">
                            <div class="input-group-prepend">
                                <div class="input-group-text bg-soft-secondary font-weight-medium p-0">
                                    <img src="{{ static_asset('assets/img/upload_placeholder.jpg') }}" class="img-fluid">
                                </div>
                            </div>
                            <div class="form-control file-amount d-block w-100 text-center font-weight-bold">1</div>
                            <input type="hidden"
                                name="MPItem[0][Visible][Pro Audio Speaker Stands][productSecondaryImageURL][0]" value="{{ $walmartPayload['MPItem'][0]['Visible']['Pro Audio Speaker Stands']['productSecondaryImageURL'][0] }}"
                                class="selected-files">
                                <input type="hidden"
                                name="MPItem[0][Visible][Pro Audio Speaker Stands][productSecondaryImageURL][1]" value="{{ $walmartPayload['MPItem'][0]['Visible']['Pro Audio Speaker Stands']['productSecondaryImageURL'][1] }}"
                                class="selected-files">
                                <input type="hidden"
                                name="MPItem[0][Visible][Pro Audio Speaker Stands][productSecondaryImageURL][2]" value="{{ $walmartPayload['MPItem'][0]['Visible']['Pro Audio Speaker Stands']['productSecondaryImageURL'][2] }}"
                                class="selected-files">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Description Tab -->
        <div class="tab-pane fade" id="description" role="tabpanel" aria-labelledby="description-tab">
            <div class="bg-white">
                {{-- Selling Price --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Selling
                        Price <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <input type="number" class="form-control" name="MPItem[0][Orderable][price]" required value="{{ $walmartPayload['MPItem'][0]['Orderable']['price'] }}" />
                    </div>
                </div>
                  {{-- Selling Price --}}

                  
                          {{-- ShippingWeight --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Shipping Weight<span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <input type="number" class="form-control" name="MPItem[0][Orderable][ShippingWeight]" required value="{{ $walmartPayload['MPItem'][0]['Orderable']['ShippingWeight'] }}" />
                    </div>
                </div>
                {{-- stateRestrictions --}}
                  {{-- ShippingWeight --}}

                {{-- Country of Origin --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Country of
                        Origin <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        {{-- <select class="form-control aiz-selectpicker"
                            name="MPItem[0][TradeItem][countryOfOriginAssembly][]" required>
                            <option value="">Select</option>
                            <option value="CN - China" selected>China</option>
                            <!-- Add other countries as needed -->
                        </select> --}}
                    </div>
                </div>
            </div>
        </div>

        <!-- Offer Tab -->
        <div class="tab-pane fade" id="offer" role="tabpanel" aria-labelledby="offer-tab">
            <div class="bg-white">
                <label class="col-xxl-12 p-0 pb-4 col-from-label fs-13 font-weight-bold">Required for visibility</label>

                {{-- Prop 65 --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Is Prop 65
                        Warning Required</label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker"
                            name="MPItem[0][Visible][Pro Audio Speaker Stands][isProp65WarningRequired]" required>
                            <option value="No" selected>No</option>
                            <option value="Yes">Yes</option>
                        </select>
                    </div>
                </div>

                {{-- Assembled Product Depth --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Assembled
                        Product Depth <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <div class="row">
                            <div class="col-xxl-9 pl-0">
                                
                                <input type="number" class="form-control"
                                    name="MPItem[0][Visible][Pro Audio Speaker Stands][assembledProductLength][measure]"  value="{{ $walmartPayload['MPItem'][0]['Visible']['Pro Audio Speaker Stands']['assembledProductLength']['measure']??'' }}"/>
                            </div>
                            <div class="col-xxl-3 pr-0">
                                <select class="form-control aiz-selectpicker"
                                    name="MPItem[0][Visible][Pro Audio Speaker Stands][assembledProductLength][unit]"  >
                                    <option value="" default>Select</option>
                                    <option value="in" @selected('in'==isset($walmartPayload['MPItem'][0]['Visible']['Pro Audio Speaker Stands']['assembledProductLength']['unit']))>in</option>
                                    <option value="ft" @selected('ft'==isset($walmartPayload['MPItem'][0]['Visible']['Pro Audio Speaker Stands']['assembledProductLength']['unit']))>ft</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Assembled Product Height --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Assembled
                        Product Height <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <div class="row">
                            <div class="col-xxl-9 pl-0">
                                <input type="number" class="form-control"
                                    name="MPItem[0][Visible][Pro Audio Speaker Stands][assembledProductHeight][measure]" value="{{ $walmartPayload['MPItem'][0]['Visible']['Pro Audio Speaker Stands']['assembledProductHeight']['measure']??'' }}"/>
                            </div>
                            <div class="col-xxl-3 pr-0">
                                <select class="form-control aiz-selectpicker"
                                    name="MPItem[0][Visible][Pro Audio Speaker Stands][assembledProductHeight][unit]">
                                    <option value="" default>Select</option>
                                    <option value="in" @selected('ft'==isset($walmartPayload['MPItem'][0]['Visible']['Pro Audio Speaker Stands']['assembledProductHeight']['unit']))>in</option>
                                    <option value="ft" @selected('ft'==isset($walmartPayload['MPItem'][0]['Visible']['Pro Audio Speaker Stands']['assembledProductHeight']['unit']))>ft</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Assembled Product Weight --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Assembled
                        Product Weight <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <div class="row">
                            <div class="col-xxl-9 pl-0">
                                <input type="number"  class="form-control"
                                    name="MPItem[0][Visible][Pro Audio Speaker Stands][assembledProductWeight][measure]"  value="{{ $walmartPayload['MPItem'][0]['Visible']['Pro Audio Speaker Stands']['assembledProductWeight']['measure']??'' }}"/>
                            </div>
                            <div class="col-xxl-3 pr-0">
                                <select class="form-control aiz-selectpicker"
                                    name="MPItem[0][Visible][Pro Audio Speaker Stands][assembledProductWeight][unit]" >
                                    <option value="" default>Select</option>
                                    <option value="lb" @selected('lb'==isset($walmartPayload['MPItem'][0]['Visible']['Pro Audio Speaker Stands']['assembledProductWeight']['unit']))>lb</option>
                                    <option value="oz" @selected('oz'==isset($walmartPayload['MPItem'][0]['Visible']['Pro Audio Speaker Stands']['assembledProductWeight']['unit']))>oz</option>
                                    <option value="g" @selected('g'==isset($walmartPayload['MPItem'][0]['Visible']['Pro Audio Speaker Stands']['assembledProductWeight']['unit']))>g</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Assembled Product Width --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Assembled
                        Product Width <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <div class="row">
                            <div class="col-xxl-9 pl-0">
                                <input type="number"  class="form-control"
                                    name="MPItem[0][Visible][Pro Audio Speaker Stands][assembledProductWidth][measure]" value="{{ $walmartPayload['MPItem'][0]['Visible']['Pro Audio Speaker Stands']['assembledProductWidth']['measure']??'' }}" />
                            </div>
                            <div class="col-xxl-3 pr-0">
                                <select class="form-control aiz-selectpicker"
                                    name="MPItem[0][Visible][Pro Audio Speaker Stands][assembledProductWidth][unit]" >
                                    <option value="" default>Select</option>
                                    <option value="in" @selected('in'==isset($walmartPayload['MPItem'][0]['Visible']['Pro Audio Speaker Stands']['assembledProductWeight']['unit']))>in</option>
                                    <option value="ft" @selected('ft'==isset($walmartPayload['MPItem'][0]['Visible']['Pro Audio Speaker Stands']['assembledProductWeight']['unit']))>ft</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Color --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Color
                        <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control"
                            name="MPItem[0][Visible][Pro Audio Speaker Stands][color]" required value="{{ $walmartPayload['MPItem'][0]['Visible']['Pro Audio Speaker Stands']['color'] }}" />
                    </div>
                </div>

                {{-- Count Per Pack --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Count Per Pack
                        <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <input type="number" class="form-control"
                            name="MPItem[0][Visible][Pro Audio Speaker Stands][countPerPack]" value="2" required value="{{ $walmartPayload['MPItem'][0]['Visible']['Pro Audio Speaker Stands']['countPerPack'] }}" />
                    </div>
                </div>

                {{-- Has Written Warranty --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Has Written
                        Warranty <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker"
                            name="MPItem[0][Visible][Pro Audio Speaker Stands][has_written_warranty]" required>
                            <option value="No" @selected('No'==$walmartPayload['MPItem'][0]['Visible']['Pro Audio Speaker Stands']['has_written_warranty'])>No</option>
                            <option value="Yes - Warranty Text" @selected('Yes - Warranty Text'==$walmartPayload['MPItem'][0]['Visible']['Pro Audio Speaker Stands']['has_written_warranty'])>Yes - Warranty Text</option>
                            <option value="Yes - Warranty URL" @selected('Yes - Warranty URL'==$walmartPayload['MPItem'][0]['Visible']['Pro Audio Speaker Stands']['has_written_warranty'])>Yes - Warranty URL</option>
                        </select>
                    </div>
                </div>

                {{-- Net Content --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Net Content
                        <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <div class="row">
                            <div class="col-xxl-3 pr-0">
                                <select class="form-control aiz-selectpicker"
                                    name="MPItem[0][Visible][Pro Audio Speaker Stands][netContent][productNetContentUnit]" required>                                    
                                    <option value="Count" @selected('Count'==isset($walmartPayload['MPItem'][0]['Visible']['Pro Audio Speaker Stands']['netContent']['productNetContentUnit']))>Count</option>
                                    <option value="Pound" @selected('Pound'==isset($walmartPayload['MPItem'][0]['Visible']['Pro Audio Speaker Stands']['netContent']['productNetContentUnit']))>Pound</option>
                                    <!-- Add others as needed -->
                                </select>
                            </div>
                            <div class="col-xxl-9 pl-0">
                                <input type="number" class="form-control"
                                    name="MPItem[0][Visible][Pro Audio Speaker Stands][netContent][productNetContentMeasure]" required value="{{ $walmartPayload['MPItem'][0]['Visible']['Pro Audio Speaker Stands']['netContent']['productNetContentMeasure']??'' }}"/>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Small Parts Warnings --}}
                {{-- <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Small Parts
                        Warning Code <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker"
                            name="MPItem[0][Visible][Pro Audio Speaker Stands][smallPartsWarnings][]" multiple required>
                            <option value="0 - No warning applicable" selected>0 - No warning applicable</option>
                            <option value="1 - Choking hazard is a small ball">1 - Choking hazard is a small ball</option>
                            <option value="2 - Choking hazard contains small ball">2 - Choking hazard contains small ball</option>
                            <option value="3 - Choking hazard contains small parts">3 - Choking hazard contains small parts</option>
                            <option value="4 - Choking hazard balloon">4 - Choking hazard balloon</option>
                            <option value="5 - Choking hazard is a marble">5 - Choking hazard is a marble</option>
                            <option value="6 - Choking hazard contains a marble">6 - Choking hazard contains a marble</option>
                        </select>
                    </div>
                </div> --}}
            </div>
        </div>

        <!-- Hidden TradeItem Section (Required) -->
        {{-- <input type="hidden" name="MPItem[0][TradeItem][sku]" value="" />
        <input type="hidden" name="MPItem[0][TradeItem][orderableGTIN]" value="" />
        <input type="hidden" name="MPItem[0][TradeItem][each][eachGTIN]" value="" />
        <input type="hidden" name="MPItem[0][TradeItem][each][eachHeight]" value="" />
        <input type="hidden" name="MPItem[0][TradeItem][each][eachWidth]" value="" />
        <input type="hidden" name="MPItem[0][TradeItem][each][eachDepth]" value="" />
        <input type="hidden" name="MPItem[0][TradeItem][each][eachWeight]" value="" /> --}}

        <hr>
        <div class="row pt-3">
            <div class="col-xxl-3">&nbsp;</div>
            <div class="col-xxl-9">
                <button type="submit" name="button" value="submit"
                    class="mx-0 btn btn-success w-230px btn-md rounded-2 fs-14 fw-700 shadow-success action-btn"
                    style="background:#138296;border:none;border-radius:0 !important;box-shadow:none !important;">
                    Save
                </button>
            </div>
        </div>
</form>