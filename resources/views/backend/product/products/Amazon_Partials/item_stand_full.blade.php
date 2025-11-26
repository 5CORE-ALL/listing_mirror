<form id="amazonFormSubmit" action="{{ route('products.amazon.submitDraftDirect') }}" method="post"
    enctype="multipart/form-data">
    @csrf
    <div class="tab-content">
        <div class="tab-pane fade active show" id="general" role="tabpanel" aria-labelledby="general-tab">
            <div class="bg-white">

                {{-- 1 --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
                        Item Name <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control " name="item_name[0][value]"
                            placeholder="Example: Sony QuietComfort Noise Cancelling Wireless Headphones"
                            onchange="findItemName($(this).val())" required="" value="{{ $itemName ?? '' }}" />
                        <input type="hidden" name="item_name[0][language_tag]" value="en_US" />
                        <input type="hidden" name="item_name[0][marketplace_id]"
                            value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                    </div>
                </div>
                {{-- 1 --}}

                {{-- product Type --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
                        Product Type <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control " name="searchbykeyword" id="searchbykeyword"
                            placeholder="Select Product Type: Search for Category"
                            onchange="findAmazonkeywords($(this).val())" style="display: none;" />
                        <select class="form-control aiz-selectpicker" name="productType" id="productType"
                            data-live-search="true" required>
                            <option value="">{{ translate('Select Product Type') }}</option>
                            @if (isset($productType))
                                <option value="{{ $productType }}" selected>{{ strtoupper($productTypeText) }}</option>
                            @endif
                        </select>
                    </div>
                </div>
                {{-- product Type --}}


                {{-- item_type_keyword --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
                        Item Type Keyword <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control " name="item_type_keyword[0][value]"
                            placeholder="Tripod microphone stand" required="" />
                    </div>
                </div>
                {{-- item_type_keyword --}}


                {{-- Variations --}}
                {{-- <div class="form-group row">
                                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
                                        Variations</label>
                                    <div class="col-xxl-9">
                                        <label class="aiz-checkbox">
                                            <input type="checkbox" name="variations"
                                                {{ old('variations') ? 'checked' : '' }} value="false">
                                            <span
                                                class="has-transition fs-12 fw-400 text-gray-dark hov-text-primary">{{ translate('This product has variations') }}</span>
                                            <span class="aiz-square-check"></span>
                                        </label>
                                    </div>
                                </div> --}}
                {{-- Variations --}}

                {{-- Brand Name --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
                        Brand Name <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker" name="brand[0][value]" id="brand"
                            data-live-search="true">
                            <option value="5 CORE" selected>{{ translate('5 CORE') }}</option>
                        </select>
                        <input type="hidden" name="brand[0][language_tag]" value="en_US" />
                        <input type="hidden" name="brand[0][marketplace_id]"
                            value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                    </div>
                </div>
                {{-- Brand Name --}}



                {{-- External Product ID --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
                        External Product ID <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <div class="row">
                            <div class="col-xxl-6"><input type="text" class="form-control "
                                    name="externally_assigned_product_identifier[0][value]"
                                    placeholder="Example: 714532191586" /></div>
                            <div class="col-xxl-6">
                                <select class="form-control aiz-selectpicker"
                                    name="externally_assigned_product_identifier[0][type]"
                                    id="externally_assigned_product_identifier" data-live-search="true"
                                    placeholder="Example: UPC">
                                    <option value="asin">{{ translate('ASIN') }}</option>
                                    <option value="upc" selected>{{ translate('UPC/EAN/GTIN') }}
                                    </option>
                                </select>
                                <input type="hidden" name="externally_assigned_product_identifier[0][language_tag]"
                                    value="en_US" />
                                <input type="hidden" name="externally_assigned_product_identifier[0][marketplace_id]"
                                    value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                            </div>
                        </div>
                    </div>
                </div>
                {{-- External Product ID --}}

                {{-- SKU --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
                        SKU <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control " name="sku"
                            placeholder="SKU Example: DEMO-SW-BLK-M" />
                    </div>
                </div>
                {{-- SKU --}}



                {{-- Model Number --}}
                {{-- <div class="form-group row">
                                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;"> Model Number <span
                                            class="text-danger">*</span></label>
                                    <div class="col-xxl-9">
                                        <input type="text" class="form-control " name="model_number"
                                            placeholder="Example: RXZER23" required="" />
                                    </div>
                                </div> --}}
                {{--  Model Number --}}

                {{-- manufacturer --}}
                {{-- <div class="form-group row">
                                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;"> Manufacturer <span
                                            class="text-danger">*</span></label>
                                    <div class="col-xxl-9">
                                        <input type="text" class="form-control " name="manufacturer"
                                            placeholder="Example: Nike, Procter & Gamble" required="" />
                                    </div>
                                </div> --}}
                {{-- manufacturer --}}



            </div>
        </div>
        <div class="tab-pane fade" id="description" role="tabpanel" aria-labelledby="description-tab">
            <div class="bg-white">

                {{-- Product Description --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
                        Product Description <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <textarea class="form-control" rows="3" name="product_description[0][value]"
                            placeholder="Example: This summer, boots by Jette made from high quality suede leather are real gems. They visually highlight the craftsmanship and fine leather braid positioned at the top of the shaft"
                            required=""></textarea>
                        <input type="hidden" name="product_description[0][language_tag]" value="en_US" />
                        <input type="hidden" name="product_description[0][marketplace_id]"
                            value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                    </div>
                </div>
                {{-- Product Description --}}

                {{-- Bullet Point --}}
                <div id="bulletpoint_container">
                    <div class="form-group row">
                        <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
                            Bullet Point <span class="text-danger">*</span></label>
                        <div class="col-xxl-9">
                            <textarea class="form-control" rows="2" name="bullet_point[0][value]"
                                placeholder="Example: Breathable Leather Lining" required=""></textarea>
                            <input type="hidden" name="bullet_point[0][language_tag]" value="en_US" />
                            <input type="hidden" name="bullet_point[0][marketplace_id]"
                                value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                        </div>
                    </div>
                </div>
                <div class="row offset-3">
                    <button id="addmorebulletpoint" class="bg-transparent border-0">Add More</button>
                    <button id="removelastbulletpoint" class="bg-transparent border-0">Remove
                        Last</button>
                </div>
                {{-- Bullet Point --}}

                {{-- Images --}}
                <div class="form-group row mt-3">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
                        Images <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="input-group d-block" data-toggle="aizuploader" data-type="image"
                                    data-multiple="false">
                                    <div class="input-group-prepend">
                                        <div
                                            class="input-group-text bg-soft-secondary font-weight-medium p-0 file-preview1">
                                            <img src="{{ static_asset('assets/img/upload_placeholder.jpg') }}"
                                                class="img-fluid">
                                            {{-- {{ translate('Browse') }} --}}
                                        </div>
                                    </div>
                                    <div class="form-control file-amount d-block w-100 text-center font-weight-bold">
                                        {{ translate('MAIN') }}</div>
                                    <input type="hidden" name="main_product_image_locator[0][media_location]"
                                        value="" class="selected-files">

                                </div>
                                <div class="file-preview box sm"></div>
                            </div>
                            <div class="col-md-3">
                                <div class="input-group  d-block" data-toggle="aizuploader" data-type="image"
                                    data-multiple="false">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text bg-soft-secondary font-weight-medium p-0">
                                            <img src="{{ static_asset('assets/img/upload_placeholder.jpg') }}"
                                                class="img-fluid">
                                            {{-- {{ translate('Browse') }} --}}
                                        </div>
                                    </div>
                                    <div class="form-control file-amount d-block w-100 text-center font-weight-bold">
                                        {{ translate('1') }}</div>
                                    <input type="hidden" name="other_product_image_locator_1[0][media_location]"
                                        value="" class="selected-files">
                                </div>
                                <div class="file-preview box sm"></div>
                            </div>
                            <div class="col-md-3">
                                <div class="input-group" data-toggle="aizuploader" data-type="image"
                                    data-multiple="false">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text bg-soft-secondary font-weight-medium p-0">
                                            <img src="{{ static_asset('assets/img/upload_placeholder.jpg') }}"
                                                class="img-fluid">
                                            {{-- {{ translate('Browse') }} --}}
                                        </div>
                                    </div>
                                    <div class="form-control file-amount d-block w-100 text-center font-weight-bold">
                                        {{ translate('2') }}</div>
                                    <input type="hidden" name="other_product_image_locator_2[0][media_location]"
                                        value="" class="selected-files">
                                </div>
                                <div class="file-preview box sm"></div>
                            </div>
                            <div class="col-md-3">
                                <div class="input-group" data-toggle="aizuploader" data-type="image"
                                    data-multiple="false">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text bg-soft-secondary font-weight-medium p-0">
                                            <img src="{{ static_asset('assets/img/upload_placeholder.jpg') }}"
                                                class="img-fluid">
                                            {{-- {{ translate('Browse') }} --}}
                                        </div>
                                    </div>
                                    <div class="form-control file-amount d-block w-100 text-center font-weight-bold">
                                        {{ translate('3') }}</div>
                                    <input type="hidden" name="other_product_image_locator_3[0][media_location]"
                                        value="" class="selected-files">
                                </div>
                                <div class="file-preview box sm"></div>
                            </div>
                        </div>
                        <div class="row mt-2">

                            <div class="col-md-3">
                                <div class="input-group" data-toggle="aizuploader" data-type="image"
                                    data-multiple="false">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text bg-soft-secondary font-weight-medium p-0">
                                            <img src="{{ static_asset('assets/img/upload_placeholder.jpg') }}"
                                                class="img-fluid">
                                            {{-- {{ translate('Browse') }} --}}
                                        </div>
                                    </div>
                                    <div class="form-control file-amount d-block w-100 text-center font-weight-bold">
                                        {{ translate('4') }}</div>
                                    <input type="hidden" name="other_product_image_locator_4[0][media_location]"
                                        value="" class="selected-files">
                                </div>
                                <div class="file-preview box sm"></div>
                            </div>
                            <div class="col-md-3">
                                <div class="input-group" data-toggle="aizuploader" data-type="image"
                                    data-multiple="false">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text bg-soft-secondary font-weight-medium p-0">
                                            <img src="{{ static_asset('assets/img/upload_placeholder.jpg') }}"
                                                class="img-fluid">
                                            {{-- {{ translate('Browse') }} --}}
                                        </div>
                                    </div>
                                    <div class="form-control file-amount d-block w-100 text-center font-weight-bold">
                                        {{ translate('5') }}</div>
                                    <input type="hidden" name="other_product_image_locator_5[0][media_location]"
                                        value="" class="selected-files">
                                </div>
                                <div class="file-preview box sm"></div>
                            </div>
                            <div class="col-md-3">
                                <div class="input-group" data-toggle="aizuploader" data-type="image"
                                    data-multiple="false">
                                    <div class="input-group-text bg-soft-secondary font-weight-medium p-0">
                                        <div class="input-group-prepend">
                                            <img src="{{ static_asset('assets/img/upload_placeholder.jpg') }}"
                                                class="img-fluid">
                                            {{-- {{ translate('Browse') }} --}}
                                        </div>
                                    </div>
                                    <div class="form-control file-amount d-block w-100 text-center font-weight-bold">
                                        {{ translate('6') }}</div>
                                    <input type="hidden" name="other_product_image_locator_6[0][media_location]"
                                        value="" class="selected-files">
                                </div>
                                <div class="file-preview box sm"></div>
                            </div>
                            <div class="col-md-3">
                                <div class="input-group" data-toggle="aizuploader" data-type="image"
                                    data-multiple="false">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text bg-soft-secondary font-weight-medium p-0">
                                            <img src="{{ static_asset('assets/img/upload_placeholder.jpg') }}"
                                                class="img-fluid">
                                            {{-- {{ translate('Browse') }} --}}
                                        </div>
                                    </div>
                                    <div class="form-control file-amount d-block w-100 text-center font-weight-bold">
                                        {{ translate('7') }}</div>
                                    <input type="hidden" name="other_product_image_locator_7[0][media_location]"
                                        value="" class="selected-files">
                                </div>
                                <div class="file-preview box sm"></div>
                            </div>
                        </div>
                        <div class="row mt-2">

                            <div class="col-md-3">
                                <div class="input-group" data-toggle="aizuploader" data-type="image"
                                    data-multiple="false">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text bg-soft-secondary font-weight-medium p-0">
                                            <img src="{{ static_asset('assets/img/upload_placeholder.jpg') }}"
                                                class="img-fluid">
                                            {{-- {{ translate('Browse') }} --}}
                                        </div>
                                    </div>
                                    <div class="form-control file-amount d-block w-100 text-center font-weight-bold">
                                        {{ translate('8') }}</div>
                                    <input type="hidden" name="other_product_image_locator_8[0][media_location]"
                                        value="" class="selected-files">
                                </div>
                                <div class="file-preview box sm"></div>
                            </div>
                        </div>

                    </div>
                </div>
                {{-- Images --}}

            </div>
        </div>
        <div class="tab-pane fade" id="product_details" role="tabpanel" aria-labelledby="product_details-tab">
            <div class="bg-white">
                {{-- customizations --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
                        Customizations</label>
                    <div class="col-xxl-9">
                        <b>Does this product have customizations?</b>
                        <div class="row">
                            <div class="col-1 radio mar-btm d-flex align-items-center">
                                <input id="customization_yes" class="customization" type="radio"
                                    {{-- name="customization" --}}
                                     value="yes">
                                <label for="customization_yes" class="mb-0 ml-2">{{ translate('Yes') }}</label>
                            </div>
                            <div class="col-1 radio mar-btm d-flex align-items-center">
                                <input id="customization_no" class="customization" type="radio"
                                    {{-- name="customization" --}}
                                     value="no" checked>
                                <label for="customization_no" class="mb-0 ml-2">{{ translate('No') }}</label>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- customizations --}}

                   {{-- manufacturer --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
                        Manufacturer <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control " name="manufacturer[0][value]"
                            placeholder="Example: Nike, Procter & Gamble" required="" />
                        <input type="hidden" name="manufacturer[0][language_tag]" value="en_US" />
                        <input type="hidden" name="manufacturer[0][marketplace_id]"
                            value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                    </div>
                </div>
                {{-- manufacturer --}}

                {{-- generic keyword --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
                        Generic Keyword </label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control " name="generic_keyword[0][value]"
                            placeholder="Example: Water sport shoes; Derek Rose; Electric; Wi-Fi; Banana" />
                        <input type="hidden" name="generic_keyword[0][language_tag]" value="en_US" />
                        <input type="hidden" name="generic_keyword[0][marketplace_id]"
                            value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                    </div>
                </div>
                {{-- generic keyword --}}


                  {{-- Special Features --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Special Features</label>
                    <div class="col-xxl-9">
                        <select class="form-control " name="special_feature[0][value]" placeholder="Example: Drawer" >
                            <option default>Select</option>
                            <option value="Drawer">Drawer</option>
                            <option value="Grow Light">Grow Light</option>
                            <option value="Wheels">Wheels</option>
                        </select>
                        <input type="hidden" name="special_feature[0][language_tag]" value="en_US" />
                        <input type="hidden" name="special_feature[0][marketplace_id]"
                            value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                    </div>
                </div>
                {{-- Special Features --}}

                 {{-- Material --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold"
                        style="color:#002f36;">Material</label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker" placeholder="Example: Plastic" name="material[0][value]" id="material[0][value]" data-live-search="true">
                            <option value="" default>Select</option>
                            <option value="Acacia Wood">Acacia Wood</option>
                            <option value="Acrylic">Acrylic</option>
                            <option value="Acrylonitrile Butadiene Styrene (ABS)">Acrylonitrile Butadiene Styrene (ABS)</option>
                            <option value="Alloy Steel">Alloy Steel</option>
                            <option value="Aluminum">Aluminum</option>
                            <option value="Ash Wood">Ash Wood</option>
                            <option value="Bamboo">Bamboo</option>
                            <option value="Beech Wood">Beech Wood</option>
                            <option value="Bone China">Bone China</option>
                            <option value="Brass">Brass</option>
                            <option value="Carbon Steel">Carbon Steel</option>
                            <option value="Cardboard">Cardboard</option>
                            <option value="Cast Iron">Cast Iron</option>
                            <option value="Ceramic">Ceramic</option>
                            <option value="Copper">Copper</option>
                            <option value="Earthenware">Earthenware</option>
                            <option value="Engineered Wood">Engineered Wood</option>
                            <option value="Eucalyptus Wood">Eucalyptus Wood</option>
                            <option value="Faux Marble">Faux Marble</option>
                            <option value="Fir Wood">Fir Wood</option>
                            <option value="Glass">Glass</option>
                            <option value="Iron">Iron</option>
                            <option value="Mahogany Wood">Mahogany Wood</option>
                            <option value="Mango Wood">Mango Wood</option>
                            <option value="Maple Wood">Maple Wood</option>
                            <option value="Marble">Marble</option>
                            <option value="Melamine">Melamine</option>
                            <option value="Metal">Metal</option>
                            <option value="Oak Wood">Oak Wood</option>
                            <option value="Paulownia Wood">Paulownia Wood</option>
                            <option value="Pewter">Pewter</option>
                            <option value="Pine Wood">Pine Wood</option>
                            <option value="Plastic">Plastic</option>
                            <option value="Polycarbonate (PC)">Polycarbonate (PC)</option>
                            <option value="Polypropylene (PP)">Polypropylene (PP)</option>
                            <option value="Polystyrene (PS)">Polystyrene (PS)</option>
                            <option value="Polyvinyl Chloride (PVC)">Polyvinyl Chloride (PVC)</option>
                            <option value="Porcelain">Porcelain</option>
                            <option value="Rattan">Rattan</option>
                            <option value="Resin">Resin</option>
                            <option value="Rosewood">Rosewood</option>
                            <option value="Rubberwood">Rubberwood</option>
                            <option value="Sheesham Wood">Sheesham Wood</option>
                            <option value="Stainless Steel">Stainless Steel</option>
                            <option value="Stone">Stone</option>
                            <option value="Stoneware">Stoneware</option>
                            <option value="Teak Wood">Teak Wood</option>
                            <option value="Tempered Glass">Tempered Glass</option>
                            <option value="Walnut Wood">Walnut Wood</option>
                            <option value="Wood">Wood</option>
                            <option value="Wrought Iron">Wrought Iron</option>
                            <option value="Zinc">Zinc</option>
                        </select>
                        <input type="hidden" name="material[0][language_tag]" value="en_US" />
                        <input type="hidden" name="material[0][marketplace_id]"
                            value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                    </div>
                </div>
                {{-- Material --}}


                {{-- Color  --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Color <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control " name="color[0][value]" placeholder="Cranberry" required/>
                        <input type="hidden" name="color[0][language_tag]" value="en_US" />
                        <input type="hidden" name="color[0][marketplace_id]"
                            value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                    </div>
                </div>
                {{-- Color  --}}

                {{--  Part Number --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Part Number <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control " name="part_number[0][value]" placeholder="Example: RIV001" required/>
                        <input type="hidden" name="part_number[0][marketplace_id]" value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                    </div>
                </div>
                {{--  Part Number --}}


                {{-- Item Shape --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Item Shape</label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker" placeholder="Example: Plastic" name="item_shape[0][value]" id="item_shape[0][value]" data-live-search="true">
                            <option value="" default>Select</option>
                            <option value="A-Shape">A-Shape</option>
                            <option value="Diamond">Diamond</option>
                            <option value="Heart">Heart</option>
                            <option value="Hexagonal">Hexagonal</option>
                            <option value="L-Shape">L-Shape</option>
                            <option value="Octagonal">Octagonal</option>
                            <option value="Oval">Oval</option>
                            <option value="Rectangular">Rectangular</option>
                            <option value="Round">Round</option>
                            <option value="S-Shape">S-Shape</option>
                            <option value="Semicircular">Semicircular</option>
                            <option value="Square">Square</option>
                            <option value="T-Shape">T-Shape</option>
                            <option value="Triangular">Triangular</option>
                            <option value="X-Shape">X-Shape</option>
                            <option value="Z-Shape">Z-Shape</option>
                        </select>
                        <input type="hidden" name="item_shape[0][language_tag]" value="en_US" />
                        <input type="hidden" name="item_shape[0][marketplace_id]" value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                    </div>
                </div>
                {{-- Item Shape --}}

                


                {{--  Model Number --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;"> Model Number</label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control " name="model_number[0][value]"
                            placeholder="Example: RXZER23" />
                        <input type="hidden" name="model_number[0][language_tag]" value="en_US" />
                        <input type="hidden" name="model_number[0][marketplace_id]"
                            value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                    </div>
                </div>
                {{--  Model Number --}}

             


                {{-- style --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
                        Style <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control " name="style[0][value]"
                            placeholder="Example: Art Deco, Contemporary, Modern" required="" />
                             <input type="hidden" name="style[0][language_tag]" value="en_US" />
                        <input type="hidden" name="style[0][marketplace_id]" value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                    </div>
                </div>
                {{-- style --}}

               
                {{-- number of items --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
                        Number of Items </label>
                    <div class="col-xxl-9">
                        <input type="number" class="form-control " name="number_of_items[0][value]"
                            placeholder="Example: 5" />
                        <input type="hidden" name="number_of_items[0][marketplace_id]" value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                    </div>
                </div>
                {{-- number of items --}}

                {{-- Color Map --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
                        Color Map</label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control " name="color[0][standardized_values][0]"
                            placeholder="Red" />
                    </div>
                </div>
                {{-- Color Map --}}

               

                {{-- Size  --}}
                {{-- <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
                        Size </label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control " name="size[0][value]"
                            placeholder="Example: Extra Large" />
                        <input type="hidden" name="size[0][language_tag]" value="en_US" />
                        <input type="hidden" name="size[0][marketplace_id]"
                            value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                    </div>
                </div> --}}
                {{-- Size  --}}



                {{-- TEMPORARY FIELDS TO SINGLE PRODUCT --}}

                
                <hr>

                {{-- Mount thread size (inches) --}}

                <div class="row"><label class="col-xxl-3 col-from-label fs-13 font-weight-bold"
                        style="color:#002f36;">Mount thread size (inches)</label></div>
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Mount thread size (inches)</label>
                    <div class="col-xxl-9"> <input type="text" class="form-control "
                            name="mount_thread_size[0][value]" placeholder="Example: 3" >
                        <input type="hidden" name="mount_thread_size[0][marketplace_id]"
                            value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;"> Mount Thread Size Unit</label>
                    <div class="col-xxl-9">                         
                         <select class="form-control aiz-selectpicker" placeholder="Example: Enamel" name="mount_thread_size[0][unit]" id="mount_thread_size[0][unit]" data-live-search="true">
                            <option value="" default>Select</option>
                       <option value="thirty_seconds_inches">32nds</option>
<option value="amperes_per_watts">A/W</option>
<option value="accelerated_reader">Accelerated Reader</option>
<option value="adult_mx">Adult MEX</option>
<option value="adult_uk">Adult UK</option>
<option value="adult_us">Adult US</option>
<option value="afghan_afghani">Afghan afghani</option>
<option value="albanian_lek">Albanian lek</option>
<option value="algerian_dinar">Algerian dinar</option>
<option value="amp_hours">Amp Hours</option>
<option value="amps">Amps</option>
<option value="ampules">ampule(s)</option>
<option value="angolan_kwanza">Angolan kwanza</option>
<option value="angstrom">Angstrom</option>
<option value="arc_sec">arc sec</option>
<option value="arc_minute">arcmin</option>
<option value="argentine_peso">Argentine peso</option>
<option value="armenian_dram">Armenian dram</option>
<option value="aruban_florin">Aruban florin</option>
<option value="assistant">Assistant</option>
<option value="athens_reading_level">Athens Reading Level</option>
<option value="atmosphere">Atm</option>
<option value="attofarad">Attofarad</option>
<option value="australian_dollars">Australian Dollars</option>
<option value="austrian_schillings">Austrian Schillings</option>
<option value="azerbaijani_manat">Azerbaijani manat</option>
<option value="baby_boys_us">Baby Boys US</option>
<option value="baby_girls_us">Baby Girls US</option>
<option value="bahamian_dollar">Bahamian dollar</option>
<option value="bahraini_dinar">Bahraini dinar</option>
<option value="bangladeshi_taka">Bangladeshi taka</option>
<option value="bante">Bante</option>
<option value="food_bars">bar(s)</option>
<option value="barbados_dollar">Barbados dollar</option>
<option value="barcol">Barcol</option>
<option value="bars">Bars</option>
<option value="belarusian_ruble">Belarusian ruble</option>
<option value="belgian_francs">Belgian Francs</option>
<option value="belize_dollar">Belize dollar</option>
<option value="bermudian_dollar">Bermudian dollar</option>
<option value="bhutanese_ngultrum">Bhutanese ngultrum</option>
<option value="big_boys_us">Big Boys US</option>
<option value="big_child_us">Big Child US</option>
<option value="big_girls_us">Big Girls US</option>
<option value="bits">Bits</option>
<option value="bits_per_second">Bits Per Second</option>
<option value="boliviano">Boliviano</option>
<option value="botswana_pula">Botswana pula</option>
<option value="boys_us">Boys US</option>
<option value="brazilian_real">Brazilian Real</option>
<option value="brinnell">Brinell</option>
<option value="brinell">Brinell</option>
<option value="btus">British Thermal Units</option>
<option value="brunei_dollar">Brunei dollar</option>
<option value="btu_per_hour_per_foot_per_fahrenheit">BTU per Hour per Foot per Degree Fahrenheit</option>
<option value="bulgarian_lev">Bulgarian lev</option>
<option value="burundian_franc">Burundian franc</option>
<option value="bytes">Bytes</option>
<option value="bytes_per_second">Bytes Per Second</option>
<option value="canadian_dollars">CAD</option>
<option value="calls">Calls</option>
<option value="calories">Calories</option>
<option value="cambodian_riel">Cambodian riel</option>
<option value="candela">Candela</option>
<option value="candela_per_square_meter">Candela per Square Meter</option>
<option value="cape_verde_escudo">Cape Verde escudo</option>
<option value="capsules">capsule(s)</option>
<option value="carats">carats</option>
<option value="cayman_islands_dollar">Cayman Islands dollar</option>
<option value="center_beam_candle_power">cbcp</option>
<option value="cubic_centimeters_per_minute">cc/min</option>
<option value="cubic_centimeters_per_second">cc/sec</option>
<option value="centifarad">Centifarad</option>
<option value="centiliters">Centiliters</option>
<option value="centiliters_per_second">Centiliters per Second</option>
<option value="centimeter_kilograms">Centimeter Kilograms</option>
<option value="centimeters">Centimeters</option>
<option value="centimeters_mercury">Centimeters of Mercury</option>
<option value="centimeters_water">Centimeters of Water</option>
<option value="centimeters_per_second">Centimeters per Second</option>
<option value="centimeters_per_second_squared">Centimeters per Second Squared</option>
<option value="centimeters_squared">Centimeters Squared</option>
<option value="central_african_cfa_franc">Central African CFA franc</option>
<option value="cfp_franc">CFP franc</option>
<option value="cubic_feet_per_hour">CFPH</option>
<option value="chapters">Chapters</option>
<option value="characters_per_inch">Characters Per Second</option>
<option value="child_au">Child AU</option>
<option value="child_mx">Child MEX</option>
<option value="child_uk">Child UK</option>
<option value="chilean_peso">Chilean peso</option>
<option value="chinese_yuan">Chinese Yuan</option>
<option value="cubic_inches_per_minute">CIPM</option>
<option value="cubic_meters_per_hour">CMPH</option>
<option value="co">Co.</option>
<option value="colombian_peso">Colombian peso</option>
<option value="comoro_franc">Comoro franc</option>
<option value="congolese_franc">Congolese franc</option>
<option value="consulting">Consulting</option>
<option value="convertible_mark">convertible mark</option>
<option value="costa_rican_colon">Costa Rican colon</option>
<option value="candle_power">cp</option>
<option value="centipoise">cp</option>
<option value="croatian_kuna">Croatian kuna</option>
<option value="centistokes">cs</option>
<option value="cttw">CTTW</option>
<option value="cuban_convertible_peso">Cuban convertible peso</option>
<option value="cuban_peso">Cuban peso</option>
<option value="cubic_centimeters">Cubic Centimeters</option>
<option value="cubic_feet">Cubic Feet</option>
<option value="cubic_feet_per_minute">Cubic Feet Per Minute</option>
<option value="cubic_feet_per_minute_per_watt">Cubic Feet Per Minute Per Watt</option>
<option value="cubic_feet_per_second">Cubic Feet Per Second</option>
<option value="cubic_inches">Cubic Inches</option>
<option value="cubic_meters">Cubic Meters</option>
<option value="cubic_meters_per_minute">Cubic Meters per Minute</option>
<option value="cubic_meters_per_second">Cubic Meters per Second</option>
<option value="cubic_yards">Cubic Yards</option>
<option value="cups">Cups</option>
<option value="cycles">cycles</option>
<option value="cycles_per_gallon">Cycles per Gallon</option>
<option value="cycles_per_liter">Cycles Per Liter</option>
<option value="czech_koruna">Czech koruna</option>
<option value="daltons">Daltons</option>
<option value="danish_krone">Danish Krone</option>
<option value="days">days</option>
<option value="decibels">dB</option>
<option value="decibel_volt_per_pascal">dBV/Pascal</option>
<option value="decibel_volt_per_micro_bar">dBV/uBar</option>
<option value="decafarad">Decafarad</option>
<option value="decifarad">Decifarad</option>
<option value="deciliters">Deciliters</option>
<option value="decimeters">decimeters</option>
<option value="degrees_per_second">deg/sec</option>
<option value="degrees">Degrees</option>
<option value="degrees_balling">Degrees Balling</option>
<option value="degrees_baume">Degrees Baume</option>
<option value="degrees_brix">Degrees Brix</option>
<option value="degrees_celsius">Degrees Celsius</option>
<option value="degrees_fahrenheit">Degrees Fahrenheit</option>
<option value="degrees_ochsle">Degrees Oechsle</option>
<option value="degrees_per_second_squared">Degrees per Second Squared</option>
<option value="german_mark">DEM</option>
<option value="deputy">Deputy</option>
<option value="din">DIN</option>
<option value="diopters">Diopters</option>
<option value="djiboutian_franc">Djiboutian franc</option>
<option value="dominican_peso">Dominican peso</option>
<option value="dots">Dots</option>
<option value="dots_per_inch">Dots Per Inch</option>
<option value="drams">Drams</option>
<option value="drp_score">DRP Score</option>
<option value="dwt">DWT</option>
<option value="dyne_centimeters">Dyne-cm</option>
<option value="east_caribbean_dollar">East Caribbean dollar</option>
<option value="egyptian_pound">Egyptian pound</option>
<option value="emails">Emails</option>
<option value="eritrean_nakfa">Eritrean nakfa</option>
<option value="ethiopian_birr">Ethiopian birr</option>
<option value="euro">EUR</option>
<option value="exafarad">Exafarad</option>
<option value="f_stop">f</option>
<option value="falkland_islands_pound">Falkland Islands pound</option>
<option value="farad">Farad</option>
<option value="feet">Feet</option>
<option value="feet_per_second">Feet Per Second</option>
<option value="feet_per_second_squared">Feet per Second Squared</option>
<option value="femtofarad">Femtofarad</option>
<option value="femtoseconds">Femtoseconds</option>
<option value="fiji_dollar">Fiji dollar</option>
<option value="finnish_markka">Finnish Markka</option>
<option value="fluid_ounces">Fluid Ounces</option>
<option value="foot_pounds">Foot Pounds</option>
<option value="feet_per_minute">FPM</option>
<option value="frames_per_second">fps</option>
<option value="fr_school_grade">FR School Grade</option>
<option value="french_francs">FRF</option>
<option value="foot_ounces">ft-oz</option>
<option value="gravity">g</option>
<option value="gallons_per_day">G/day</option>
<option value="grams_per_liter">g/L</option>
<option value="gallons">Gallons</option>
<option value="gallons_per_flush">Gallons per Flush</option>
<option value="gallons_per_hour">Gallons per Hour</option>
<option value="gallons_per_minute">Gallons per Minute</option>
<option value="gambian_dalasi">Gambian dalasi</option>
<option value="gauge">Gauge</option>
<option value="GB">GB</option>
<option value="uk_pounds">GBP</option>
<option value="georgian_lari">Georgian lari</option>
<option value="ghanaian_cedi">Ghanaian cedi</option>
<option value="GHz">GHz</option>
<option value="gibraltar_pound">Gibraltar pound</option>
<option value="giga_samples_per_second">Giga Samples per Second</option>
<option value="gigabits_per_second">Gigabits Per Second</option>
<option value="gigabytes_per_hour">Gigabytes Per Hour</option>
<option value="gigabytes_per_second">Gigabytes Per Second</option>
<option value="gigafarad">Gigafarad</option>
<option value="gigaohms">Gigaohms</option>
<option value="gigapascals">gigapascals</option>
<option value="girls_us">Girls US</option>
<option value="us_school_grade">grades</option>
<option value="gram_meters">Gram Meters</option>
<option value="grams">Grams</option>
<option value="grams_per_100_kilometers">Grams per 100 kilometers</option>
<option value="grams_per_cubic_centimeter">Grams per Cubic Centimeter</option>
<option value="grams_per_kilometer">Grams per Kilometer</option>
<option value="grams_per_milliliter">Grams per Milliliter</option>
<option value="grams_per_minute">Grams Per Minute</option>
<option value="grams_per_square_meter">Grams per Square Meter</option>
<option value="greek_drachma">Greek Drachma</option>
<option value="guatemalan_quetzal">Guatemalan quetzal</option>
<option value="guinean_franc">Guinean franc</option>
<option value="guyanese_dollar">Guyanese dollar</option>
<option value="henry">H</option>
<option value="haitian_gourde">Haitian gourde</option>
<option value="hectofarad">Hectofarad</option>
<option value="honduran_lempira">Honduran lempira</option>
<option value="hong_kong_dollar">Hong Kong dollar</option>
<option value="hour">Hour</option>
<option value="hours">Hours</option>
<option value="hours_per_gallon">Hours per Gallon</option>
<option value="hours_per_liter">Hours per Liter</option>
<option value="horsepower">hp</option>
<option value="hectopascal">hPa</option>
<option value="hsl">HSL</option>
<option value="hsv">HSV</option>
<option value="hundredths_pounds">Hundredths Pounds</option>
<option value="hundredths_inches">hundredths-inches</option>
<option value="hungarian_forint">Hungarian forint</option>
<option value="hertz">Hz</option>
<option value="icelandic_krona">Icelandic króna</option>
<option value="images_per_minute">Images per Minute</option>
<option value="imperial_gallons">Imperial Gallons</option>
<option value="inches_mercury">in Hg</option>
<option value="inches_per_inches_degrees_fahrenheit">in/in Degrees Fahrenheit</option>
<option value="inch_ounces">Inch Ounces</option>
<option value="inch_pounds">Inch Pounds</option>
<option value="inches">Inches</option>
<option value="inches_water">Inches of Water</option>
<option value="inches_per_second">Inches per Second</option>
<option value="inches_per_second_squared">Inches per Second Squared</option>
<option value="inches_squared">Inches Squared</option>
<option value="indonesian_rupiah">Indonesian Rupiah</option>
<option value="infant_uk">Infant UK</option>
<option value="infant_us">Infant US</option>
<option value="indian_rupee">INR</option>
<option value="iranian_rial">Iranian rial</option>
<option value="iraqi_dinar">Iraqi dinar</option>
<option value="irla_score">IRLA Score</option>
<option value="iso">ISO</option>
<option value="israeli_new_shekel">Israeli new shekel</option>
<option value="italian_lira">Italian Lira</option>
<option value="jamaican_dollar">Jamaican dollar</option>
<option value="jordanian_dinar">Jordanian dinar</option>
<option value="joules">Joules</option>
<option value="japanese_yen">JPY</option>
<option value="juniors_us">Juniors US</option>
<option value="kazakhstani_tenge">Kazakhstani tenge</option>
<option value="KB">KB</option>
<option value="Kbaud">KBaud</option>
<option value="kilobits_per_second">Kbps</option>
<option value="kilobytes_per_second">Kbps</option>
<option value="kelvin">Kelvin</option>
<option value="kenyan_shilling">Kenyan shilling</option>
<option value="kilohenry">kH</option>
<option value="KHz">KHz</option>
<option value="kilo_samples_per_second">Kilo Samples per Second</option>
<option value="kiloamps">Kiloamps</option>
<option value="kilocalories">Kilocalories</option>
<option value="kilodaltons">Kilodaltons</option>
<option value="kilofarad">Kilofarad</option>
<option value="kilogram_centimeters">Kilogram Centimeters</option>
<option value="kilogram_force_meter">Kilogram Force Meter</option>
<option value="kilogram_meters">Kilogram Meters</option>
<option value="kilograms">Kilograms</option>
<option value="kilograms_per_cubic_meter">Kilograms per Cubic Meter</option>
<option value="kilograms_per_liter">Kilograms per Liter</option>
<option value="kilograms_per_millimeter">Kilograms per Millimeter</option>
<option value="kilograms_per_square_centimeter">Kilograms Per Square Centimeter</option>
<option value="kilojoules">Kilojoules</option>
<option value="kilometer">Kilometer</option>
<option value="kilometers">Kilometers</option>
<option value="kilometers_per_hour">Kilometers per Hour</option>
<option value="kilonewton_meters">Kilonewton Meters</option>
<option value="kilonewtons">Kilonewtons</option>
<option value="kiloohms">Kiloohms</option>
<option value="kilopixel">Kilopixel</option>
<option value="kilovolts">Kilovolts</option>
<option value="kilowatt_hours">Kilowatt Hours</option>
<option value="kilowatt_hours_per_100_cycles">Kilowatt Hours per 100 cycles</option>
<option value="kilowatt_hours_per_1000_hours">Kilowatt Hours per 1000 hours</option>
<option value="kilowatt_hours_per_year">Kilowatt Hours Per Year</option>
<option value="kilowatts">Kilowatts</option>
<option value="knoop">Knoop</option>
<option value="kilopascal">kPa</option>
<option value="kips_per_square_inch">KSI</option>
<option value="kuwaiti_dinar">Kuwaiti dinar</option>
<option value="kyrgyzstani_som">Kyrgyzstani som</option>
<option value="liters_per_day">L/day</option>
<option value="liters_per_second">L/sec</option>
<option value="liters_per_year">L/year</option>
<option value="lao_kip">Lao kip</option>
<option value="latvian_lats">Latvian lats</option>
<option value="layers">Layers</option>
<option value="lebanese_pound">Lebanese pound</option>
<option value="lesotho_loti">Lesotho loti</option>
<option value="levels">Levels</option>
<option value="lexile">Lexile</option>
<option value="lexile_code">Lexile Code</option>
<option value="lexile_number">Lexile Number</option>
<option value="liberian_dollar">Liberian dollar</option>
<option value="libyan_dinar">Libyan dinar</option>
<option value="lines">Lines</option>
<option value="lines_per_inch">Lines Per Inch</option>
<option value="links_per_foot">Links Per Foot</option>
<option value="links_per_inch">Links Per Inch</option>
<option value="liters">Liters</option>
<option value="liters_per_100_kilometers">Liters per 100 Kilometers</option>
<option value="liters_per_flush">Liters Per Flush</option>
<option value="lithuanian_litas">Lithuanian litas</option>
<option value="little_boys_us">Little Boys US</option>
<option value="little_child_us">Little Child US</option>
<option value="little_girls_us">Little Girls US</option>
<option value="lumen">lm</option>
<option value="load">load</option>
<option value="liters_per_hour">LPH</option>
<option value="liters_per_minute">LPM</option>
<option value="lux">Lux</option>
<option value="luxembourg_franc">Luxembourg Franc</option>
<option value="meters_per_meters_kelvin">m/m Kelvin</option>
<option value="macanese_pataca">Macanese pataca</option>
<option value="macedonian_denar">Macedonian denar</option>
<option value="malagasy_ariary">Malagasy ariary</option>
<option value="malawian_kwacha">Malawian kwacha</option>
<option value="malaysian_ringgit">Malaysian ringgit</option>
<option value="maldivian_rufiyaa">Maldivian rufiyaa</option>
<option value="mauritanian_ouguiya">Mauritanian ouguiya</option>
<option value="mauritian_rupee">Mauritian rupee</option>
<option value="MB">MB</option>
<option value="megabits">Mbit</option>
<option value="mega_samples_per_second">Mega Samples per Second</option>
<option value="megabits_per_second">Megabits Per Second</option>
<option value="megabytes_per_hour">Megabytes Per Hour</option>
<option value="megabytes_per_second">Megabytes Per Second</option>
<option value="megafarad">Megafarad</option>
<option value="megaohms">Megaohms</option>
<option value="megapascals">megapascals</option>
<option value="mens_au">Mens AU</option>
<option value="mens_uk">Mens UK</option>
<option value="mens_us">Mens US</option>
<option value="mesh_count_per_square_inch">Mesh Count Per Square Inch</option>
<option value="messages">Messages</option>
<option value="meter">Meter</option>
<option value="meters">Meters</option>
<option value="meters_per_second">Meters per Second</option>
<option value="meters_per_second_squared">Meters per Second Squared</option>
<option value="metric_tons_per_hectare">Metric Tons per Hectare</option>
<option value="mexican_peso">Mexican Peso</option>
<option value="millihenry">mH</option>
<option value="MHz">MHz</option>
<option value="microamps">Microamps</option>
<option value="microcandela">microCandela</option>
<option value="microfarad">Microfarad</option>
<option value="micrograms">Micrograms</option>
<option value="microhenry">microH</option>
<option value="microhertz">Microhertz</option>
<option value="microliters">Microliters</option>
<option value="microliters_per_minute">Microliters per Minute</option>
<option value="microliters_per_second">Microliters per Second</option>
<option value="micrometer">Micrometer</option>
<option value="micron">Micron</option>
<option value="micronewton_meters">Micronewton Meters</option>
<option value="microohms">Microohms</option>
<option value="microradian">microrad</option>
<option value="microseconds">Microseconds</option>
<option value="microvolts">Microvolts</option>
<option value="microwatts">Microwatts</option>
<option value="mile">Mile</option>
<option value="miles">Miles</option>
<option value="miles_per_hour">Miles per Hour</option>
<option value="milliamp_hours">Milliamp Hours</option>
<option value="milliampere_hour">Milliampere Hour (mAh)</option>
<option value="milliampere_second">Milliampere Second (mAs)</option>
<option value="milliamps">milliamps</option>
<option value="millibars">Millibars</option>
<option value="millicandela">milliCandela</option>
<option value="millifarad">Millifarad</option>
<option value="milligrams">Milligrams</option>
<option value="millihertz">Millihertz</option>
<option value="milliliters">Milliliters</option>
<option value="milliliters_per_second">Milliliters per Second</option>
<option value="millimeters">Millimeters</option>
<option value="millimeters_water">Millimeters of Water</option>
<option value="millimeters_per_second">Millimeters per Second</option>
<option value="millimeters_water_per_square_centimeter">Millimeters Water Per Square Centimeter</option>
<option value="millinewton_meters">Millinewton Meters</option>
<option value="milliohms">Milliohms</option>
<option value="milliradian">millirad</option>
<option value="milliseconds">Milliseconds</option>
<option value="millivolts">Millivolts</option>
<option value="milliwatts">Milliwatts</option>
<option value="milliwatts_per_centimeters_squared">Milliwatts per Centimeters Squared</option>
<option value="mils">Mils</option>
<option value="minute">Minute</option>
<option value="minutes">minutes</option>
<option value="minutes_per_liter">Minutes per Liter</option>
<option value="milliliters_per_minute">ml/min</option>
<option value="millimeters_mercury">mm Hg</option>
<option value="mohs">Mohs</option>
<option value="moldovan_leu">Moldovan leu</option>
<option value="mongolian_togrog">Mongolian tögrög</option>
<option value="months">months</option>
<option value="moroccan_dirham">Moroccan dirham</option>
<option value="mozambican_metical">Mozambican metical</option>
<option value="megapixels">MP</option>
<option value="mean_spherical_candle_power">mscp</option>
<option value="mt_s">MT/s</option>
<option value="millivolts_per_gravity">mV/g</option>
<option value="millivolts_per_pascals">mV/Pa</option>
<option value="millivolts_per_pounds_per_square_inch">mV/psi</option>
<option value="myanma_kyat">Myanmar kyat</option>
<option value="namibian_dollar">Namibian dollar</option>
<option value="nanoamps">Nanoamps</option>
<option value="nanofarad">Nanofarad</option>
<option value="nanoliters">Nanoliters</option>
<option value="nanoliters_per_minute">Nanoliters per Minute</option>
<option value="nanoliters_per_second">Nanoliters per Second</option>
<option value="nanometer">Nanometer</option>
<option value="nanoohms">Nanoohms</option>
<option value="nanoseconds">Nanoseconds</option>
<option value="nanovolts">Nanovolts</option>
<option value="nanowatts">Nanowatts</option>
<option value="nepalese_rupee">Nepalese rupee</option>
<option value="netherlands_antillean_guilder">Netherlands Antillean guilder</option>
<option value="new_taiwan_dollar">New Taiwan dollar</option>
<option value="new_zealand_dollar">New Zealand dollar</option>
<option value="newton_centimeters">Newton Centimeters</option>
<option value="newton_meters">Newton Meters</option>
<option value="newton_millimeters">Newton Millimeters</option>
<option value="newtons">Newtons</option>
<option value="newtons_per_square_millimeter">Newtons Per Square Millimeter (N/mm2)</option>
<option value="nanohenry">nH</option>
<option value="nicaraguan_cordoba">Nicaraguan córdoba</option>
<option value="nigerian_naira">Nigerian naira</option>
<option value="north_korean_won">North Korean won</option>
<option value="norwegian_krone">Norwegian krone</option>
<option value="ohm">Ohm</option>
<option value="ohms_per_centimeter">Ohms Per Centimeter</option>
<option value="ohms_per_inch">Ohms Per Inch</option>
<option value="ohms_per_meter">Ohms Per Meter</option>
<option value="omani_rial">Omani rial</option>
<option value="openings_per_square_cm">openings_per_square_cm</option>
<option value="openings_per_square_inch">openings_per_square_inch</option>
<option value="operations">operations</option>
<option value="ounces">ounces</option>
<option value="ounces_per_cubic_inch">Ounces Per Cubic Inch</option>
<option value="ounces_per_square_inch">Ounces Per Square Inch</option>
<option value="poise">P</option>
<option value="pascal_seconds">P/s</option>
<option value="pascal">Pa</option>
<option value="pages">Pages</option>
<option value="pages_per_month">Pages per month</option>
<option value="pages_per_second">Pages per second</option>
<option value="pages_per_sheet">Pages Per Sheet</option>
<option value="pakistani_rupee">Pakistani rupee</option>
<option value="panamanian_balboa">Panamanian balboa</option>
<option value="papua_new_guinean_kina">Papua New Guinean kina</option>
<option value="paraguayan_guarani">Paraguayan guaraní</option>
<option value="percent_by_volume">Percent by Volume</option>
<option value="percent_by_weight">Percent by Weight</option>
<option value="percent_daily_value_fda">Percent Daily Value</option>
<option value="percentage">Percentage</option>
<option value="peruvian_nuevo_sol">Peruvian nuevo sol</option>
<option value="petafarad">Petafarad</option>
<option value="ph">pH</option>
<option value="philippine_peso">Philippine peso</option>
<option value="photos">Photos</option>
<option value="picoamps">Picoamps</option>
<option value="picofarad">Picofarad</option>
<option value="picoliters">Picoliters</option>
<option value="picoliters_per_minute">Picoliters per Minute</option>
<option value="picoliters_per_second">Picoliters per Second</option>
<option value="picometer">Picometer</option>
<option value="picoohms">Picoohms</option>
<option value="picoseconds">Picoseconds</option>
<option value="picowatts">Picowatts</option>
<option value="pictures">Pictures</option>
<option value="pills">pill(s)</option>
<option value="pints">Pints</option>
<option value="pitch">Pitch</option>
<option value="pixels">Pixels</option>
<option value="pixels_per_inch">Pixels Per Inch</option>
<option value="place_settings">Place Settings</option>
<option value="pods">Pods</option>
<option value="polish_zloty">Polish Zloty</option>
<option value="portions">Portion(s)</option>
<option value="portuguese_escudos">Portuguese Escudos</option>
<option value="pound_per_square_foot">Pound per Square Foot</option>
<option value="pounds">Pounds</option>
<option value="pounds_per_cubic_foot">Pounds per Cubic Foot</option>
<option value="pounds_per_cubic_inch">Pounds per Cubic Inch</option>
<option value="pounds_per_cubic_yard">Pounds per Cubic Yard</option>
<option value="pounds_per_inch">Pounds Per Inch</option>
<option value="pounds_per_square_yard">Pounds Per Square Yard</option>
<option value="parts_per_billion">ppb</option>
<option value="parts_per_hundred">pph</option>
<option value="parts_per_million">ppm</option>
<option value="pages_per_minute">ppm</option>
<option value="parts_per_quadrillion">ppq</option>
<option value="parts_per_thousand">ppt</option>
<option value="parts_per_trillion">ppt</option>
<option value="primary">Primary</option>
<option value="pounds_per_square_inch">PSI</option>
<option value="pulses">pulses</option>
<option value="qatari_riyal">Qatari riyal</option>
<option value="quarters">quarters</option>
<option value="quarts">Quarts</option>
<option value="r_value">R-value</option>
<option value="r_value_metric">R-value (Metric)</option>
<option value="radians_per_second">rad/sec</option>
<option value="radians">Radians</option>
<option value="radians_per_second_squared">Radians per Second Squared</option>
<option value="revolutions_per_month">rev/month</option>
<option value="revolutions_per_second_squared">Revolutions per Second Squared</option>
<option value="revolutions">revs</option>
<option value="rockwell_15N">rockwell 15N</option>
<option value="rockwell_15T">rockwell 15T</option>
<option value="rockwell_30N">rockwell 30N</option>
<option value="rockwell_30T">rockwell 30T</option>
<option value="rockwell_45N">rockwell 45N</option>
<option value="rockwell_45T">rockwell 45T</option>
<option value="rockwell_a">Rockwell A</option>
<option value="rockwell_b">Rockwell B</option>
<option value="rockwell_c">Rockwell C</option>
<option value="rockwell_d">Rockwell D</option>
<option value="rockwell_E">rockwell E</option>
<option value="rockwell_f">rockwell F</option>
<option value="rockwell_g">Rockwell G</option>
<option value="rockwell_h">Rockwell H</option>
<option value="rockwell_k">Rockwell K</option>
<option value="rockwell_l">Rockwell L</option>
<option value="rockwell_M">rockwell M</option>
<option value="rockwell_p">Rockwell P</option>
<option value="rockwell_R">rockwell R</option>
<option value="rockwell_s">Rockwell S</option>
<option value="rockwell_v">Rockwell V</option>
<option value="romanian_leu">Romanian Leu</option>
<option value="rotations">rotations</option>
<option value="rows">Rows</option>
<option value="revolutions_per_hour">rph</option>
<option value="rpm">RPM</option>
<option value="revolutions_per_second">rps</option>
<option value="revolutions_per_week">rpw</option>
<option value="russian_rouble">Russian rouble</option>
<option value="russian_ruble">Russian Ruble</option>
<option value="rwandan_franc">Rwandan franc</option>
<option value="stokes">S</option>
<option value="saint_helena_pound">Saint Helena pound</option>
<option value="samoan_tala">Samoan tala</option>
<option value="samples_per_second">Samples per Second</option>
<option value="saudi_riyal">Saudi Riyal</option>
<option value="scoops">scoop(s)</option>
<option value="seconds">seconds</option>
<option value="serbian_dinar">Serbian dinar</option>
<option value="seychelles_rupee">Seychelles rupee</option>
<option value="shore_a">Shore A</option>
<option value="shore_b">Shore B</option>
<option value="shore_c">Shore C</option>
<option value="shore_d">Shore D</option>
<option value="shore_do">Shore DO</option>
<option value="shore_e">Shore E</option>
<option value="shore_m">Shore M</option>
<option value="shore_o">Shore O</option>
<option value="shore_oo">Shore OO</option>
<option value="shore_ooo">Shore OOO</option>
<option value="shore_ooo_s">Shore OOO-S</option>
<option value="shore_r">Shore R</option>
<option value="sierra_leonean_leone">Sierra Leonean leone</option>
<option value="singapore_dollar">Singapore dollar</option>
<option value="solomon_islands_dollar">Solomon Islands dollar</option>
<option value="somali_shilling">Somali shilling</option>
<option value="sones">Sones</option>
<option value="south_african_rand">South African rand</option>
<option value="south_korean_won">South Korean Won</option>
<option value="south_sudanese_pound">South Sudanese pound</option>
<option value="spanish_pesetas">Spanish Pesetas</option>
<option value="sun_protection_factor">SPF</option>
<option value="square_centimeters">Square Centimeters</option>
<option value="square_feet">Square Feet</option>
<option value="square_inches">Square Inches</option>
<option value="square_meters">Square Meters</option>
<option value="sri_lankan_rupee">Sri Lankan rupee</option>
<option value="stops">Stops</option>
<option value="sudanese_pound">Sudanese pound</option>
<option value="surinamese_dollar">Surinamese dollar</option>
<option value="swazi_lilangeni">Swazi lilangeni</option>
<option value="swedish_krona">Swedish Krona</option>
<option value="swiss_francs">Swiss Francs</option>
<option value="syrian_pound">Syrian pound</option>
<option value="sao_tome_and_principe_dobra">São Tomé and Príncipe dobra</option>
<option value="tablespoons">tablespoon(s)</option>
<option value="tajikistani_somoni">Tajikistani somoni</option>
<option value="tanzanian_shilling">Tanzanian shilling</option>
<option value="TB">TB</option>
<option value="terabytes_per_second">TB/sec</option>
<option value="teaspoons">teaspoon(s)</option>
<option value="teen_boys_us">Teen Boys US</option>
<option value="teen_girls_us">Teen Girls US</option>
<option value="teen_us">Teen US</option>
<option value="teeth">Teeth</option>
<option value="teeth_per_inch">Teeth per Inch</option>
<option value="ten_thousandths_inches">Ten Thousandths Inches</option>
<option value="terafarad">Terafarad</option>
<option value="teraohms">Teraohms</option>
<option value="tgw">TGW</option>
<option value="thai_baht">Thai baht</option>
<option value="thousandths_inches">Thousandths Inches</option>
<option value="threads_per_centimeter">Threads Per Centimeter</option>
<option value="threads_per_inch">Threads Per Inch</option>
<option value="terahertz">THz</option>
<option value="toddler_uk">Toddler UK</option>
<option value="toddler_us">Toddler US</option>
<option value="tog">Tog</option>
<option value="tongan_paanga">Tongan paʻanga</option>
<option value="tons">Tons</option>
<option value="tons_per_acre">Tons per Acre</option>
<option value="torr">Torr</option>
<option value="trinidad_and_tobago_dollar">Trinidad and Tobago dollar</option>
<option value="tunisian_dinar">Tunisian dinar</option>
<option value="turkish_lira">Turkish Lira</option>
<option value="turkmenistani_manat">Turkmenistani manat</option>
<option value="turns">turns</option>
<option value="turns_per_centimeter">Turns Per Centimeter</option>
<option value="turns_per_inch">Turns Per Inch</option>
<option value="ugandan_shilling">Ugandan shilling</option>
<option value="ukrainian_hryvnia">Ukrainian hryvnia</option>
<option value="unidad_de_valor_real">Unidad de Valor Real</option>
<option value="unisex_br">Unisex BR</option>
<option value="unisex_eu">Unisex EU</option>
<option value="unisex_jp">Unisex JP</option>
<option value="unit_of_alcohol">Unit of Alcohol</option>
<option value="united_arab_emirates_dirham">United Arab Emirates dirham</option>
<option value="units">Units</option>
<option value="unknown_modifier">Unknown modifier</option>
<option value="uruguayan_peso">Uruguayan peso</option>
<option value="us_dollars">USD</option>
<option value="uzbekistan_som">Uzbekistani sum</option>
<option value="volts_per_gravity">V/g</option>
<option value="vanuatu_vatu">Vanuatu vatu</option>
<option value="venezuelan_bolivar">Venezuelan bolívar</option>
<option value="vickers">Vickers</option>
<option value="vietnamese_dong">Vietnamese dong</option>
<option value="volt_amperes">Volt Amperes</option>
<option value="volts">Volts</option>
<option value="volts_of_alternating_current">Volts (AC)</option>
<option value="volts_of_direct_current">Volts (DC)</option>
<option value="watt_hours">Watt Hours</option>
<option value="watts">Watts</option>
<option value="watts_per_kilogram">Watts per Kilogram</option>
<option value="watts_per_meter_per_celsius">Watts per Meter per Degree Celsius</option>
<option value="watts_per_meter_per_kelvin">Watts per Meter per Kelvin</option>
<option value="weeks">weeks</option>
<option value="west_african_cfa_franc">West African CFA franc</option>
<option value="wir_euro">WIR Euro</option>
<option value="wir_franc">WIR Franc</option>
<option value="womens_au">Womens AU</option>
<option value="womens_uk">Womens UK</option>
<option value="womens_us">Womens US</option>
<option value="words">Words</option>
<option value="multiplier_x">x</option>
<option value="yards">Yards</option>
<option value="years">years</option>
<option value="yemeni_rial">Yemeni rial</option>
<option value="yoctofarad">Yoctofarad</option>
<option value="yottafarad">Yottafarad</option>
<option value="youth_uk">Youth UK</option>
<option value="youth_us">Youth US</option>
<option value="zambian_kwacha">Zambian kwacha</option>
<option value="zeptofarad">Zeptofarad</option>
<option value="zettafarad">Zettafarad</option>
<option value="zimbabwe_dollar">Zimbabwe dollar</option>
                        </select>
                        </div>
                </div>

                {{-- Mount thread size (inches) --}}

                <hr>
                {{-- Finish Type --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Finish
                        Type</label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker" placeholder="Example: Enamel"
                            name="finish_type[0][value]" id="finish_type[0][value]" data-live-search="true">
                            <option value="" default>Select</option>
                            <option value="Brushed">Brushed</option>
                            <option value="Lacquered">Lacquered</option>
                            <option value="Painted">Painted</option>
                            <option value="Polished">Polished</option>
                            <option value="Powder Coated">Powder Coated</option>
                        </select>
                        <input type="hidden" name="finish_type[0][language_tag]" value="en_US" />
                        <input type="hidden" name="finish_type[0][marketplace_id]"
                            value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                    </div>
                </div>
                {{-- Finish Type --}}
{{-- Base Type --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Base Type
                        <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker" placeholder="Example: Pedestal"
                            name="base_type[0][value]" id="base_type[0][value]" data-live-search="true" required>
                            <option>Select</option>
                            <option value="Flat">Flat</option>
                            <option value="Tripod">Tripod</option>
                        </select>
                    </div>
                </div>
                {{-- Base Type --}}

                <hr>
                {{-- Unit Count --}}

<div class="row"><label class="col-xxl-3 col-from-label fs-13 font-weight-bold"
style="color:#002f36;">Unit Count</label></div>
<div class="form-group row">
<label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Unit Count <span class="text-danger">*</span></label>
<div class="col-xxl-9"> <input type="text" class="form-control " name="unit_count[0][value]" placeholder="Example: 3" required>
<input type="hidden" name="unit_count[0][marketplace_id]" value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
</div>
</div>
<div class="form-group row">
<label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Unit Count Type <span class="text-danger">*</span></label>
<div class="col-xxl-9">                         
<input type="text" class="form-control " name="unit_count[0][type][value]" placeholder="Example: Ounces" required>
<input type="hidden" name="unit_count[0][type][language_tag]" value="en_US" />
</div>
</div>

{{-- Unit Count --}}
<hr>

 {{-- release Date --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Release Date </label>
                    <div class="col-xxl-9"> <input type="date" class="form-control "
                            name="street_date[0][value]" placeholder="MM/DD/YYYY">
                        <input type="hidden" name="street_date[0][marketplace_id]"
                            value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                    </div>
                </div>
                {{-- release Date --}}

                {{-- Product Site Launch Date --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Product Site
                        Launch Date </label>
                    <div class="col-xxl-9"> <input type="date" class="form-control "
                            name="product_site_launch_date[0][value]" placeholder="MM/DD/YYYY">
                        <input type="hidden" name="product_site_launch_date[0][marketplace_id]"
                            value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                    </div>
                </div>
                {{-- Product Site Launch Date --}}

             
            </div>
        </div>

        <div class="tab-pane fade" id="offer" role="tabpanel" aria-labelledby="offer-tab">
            <div class="bg-white">


                {{-- SKU --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">SKU</label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control " id="contribution_sku[0][value]"
                            placeholder="Example: ABC123" />
                    </div>
                </div>
                {{-- SKU --}}

                {{-- Quantity --}}
                
                <input type="hidden" name="fulfillment_availability[0][marketplace_id]" value="{{env('SPAPI_LWA_MARKETPLACE_ID')}}"/>
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;"> Quantity <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control " name="fulfillment_availability[0][quantity]" placeholder="152" required="" />                       
                    </div>
                </div>
                {{-- Quantity --}}

                {{-- Handling Time --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Handling Time</label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control " name="fulfillment_availability[0][lead_time_to_ship_max_days]" placeholder="5" />
                    </div>
                </div>
                {{-- Handling Time --}}

                {{-- Restock Date --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Restock
                        Date</label>
                    <div class="col-xxl-9">
                        <input type="date" class="form-control " name="fulfillment_availability[0][restock_date]"
                            placeholder="MM/DD/YYYY" />
                    </div>
                </div>
                
                {{-- <input type="hidden" class="form-control " name="fulfillment_availability[0][is_inventory_available]" value="true"/> --}}
                {{-- Restock Date --}}


                {{-- Minimum Advertised Price --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Minimum Advertised Price</label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control " name="purchasable_offer[0][map_price][0][schedule][0][value_with_tax]" placeholder="Example: 259.99" />
                    </div>
                </div>
                {{-- Minimum Advertised Price --}}


                {{--  Your Price --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;"> Your Price <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <div class="row">
                            <div class="col-3">
                                <select class="form-control aiz-selectpicker" name="purchasable_offer[0][currency]" id="purchasable_offer[0][currency]" data-live-search="true"
                                    placeholder="Example: New">
                                    <option value="USD">USD</option>
                                </select>
                            </div>
                            <div class="col-9">
                                <input type="text" class="form-control " name="purchasable_offer[0][our_price][0][schedule][0][value_with_tax]" placeholder="Example: 9.00" required="" />
                                {{-- <input type="hidden" name="purchasable_offer[0][marketplace_id]"value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" /> --}}
                            </div>
                        </div>
                    </div>
                </div>
                {{--  Your Price --}}

                {{-- Automated Pricing --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Automated Pricing</label>
                </div>
                {{-- Automated Pricing --}}

                {{-- Minimum Seller Allowed Price --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Minimum Seller Allowed Price</label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control" name="purchasable_offer[0][minimum_seller_allowed_price][0][schedule][0][value_with_tax]" placeholder="Example: 259.99" />
                    </div>
                </div>
                {{-- Minimum Seller Allowed Price --}}

                {{-- Maximum Seller Allowed Price --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Maximum Seller Allowed Price</label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control" name="purchasable_offer[0][maximum_seller_allowed_price][0][schedule][0][value_with_tax]" placeholder="Example: 259.99" />
                    </div>
                </div>
                {{-- Maximum Seller Allowed Price --}}

                {{-- Sale Price --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Sale Price</label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control" name="purchasable_offer[0][discounted_price][0][schedule][0][value_with_tax]" placeholder="Example: 259.99" />
                    </div>
                </div>
                {{-- Sale Price --}}

                {{-- Sale Start Date --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Sale Start Date</label>
                    <div class="col-xxl-9">
                        <input type="date" class="form-control" name="purchasable_offer[0][discounted_price][0][schedule][0][start_at]" placeholder="MM/DD/YYYY" />
                    </div>
                </div>
                {{-- Sale Start Date --}}

                {{-- Sale End Date --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Sale End Date</label>
                    <div class="col-xxl-9">
                        <input type="date" class="form-control" name="purchasable_offer[0][discounted_price][0][schedule][0][end_at]" placeholder="MM/DD/YYYY" />
                    </div>
                </div>
                {{-- Sale End Date --}}

                {{-- Offering Release Date --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Offering Release Date</label>
                    <div class="col-xxl-9">
                        <input type="date" class="form-control " name="purchasable_offer[0][start_at][value]" placeholder="MM/DD/YYYY" />
                    </div>
                </div>
                {{-- Offering Release Date --}}



                {{-- Item Condition --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
                        Item Condition <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker" name="condition_type[0][value]"
                            id="condition_type" data-live-search="true" placeholder="Example: New">
                            <option value="" default>Select</option>
                            <option value="collectible_acceptable">Collectible - Acceptable</option>
                            <option value="collectible_good">Collectible - Good</option>
                            <option value="collectible_like_new">Collectible - Like New</option>
                            <option value="collectible_very_good">Collectible - Very Good</option>
                            <option value="new_new" selected>New</option>
                            <option value="used_acceptable">Used - Acceptable</option>
                            <option value="used_good">Used - Good</option>
                            <option value="used_like_new">Used - Like New</option>
                            <option value="used_very_good">Used - Very Good</option>
                        </select>
                        <input type="hidden" name="condition_type[0][language_tag]" value="en_US" />
                        <input type="hidden" name="condition_type[0][marketplace_id]"
                            value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                    </div>
                </div>
                {{-- Item Condition --}}

                {{-- List Price --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
                        List Price <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <div class="row">
                            <div class="col-3">
                                <select class="form-control aiz-selectpicker" name="list_price[0][currency]"
                                    id="list_price[0][currency]" data-live-search="true" placeholder="Example: New">
                                    <option value="USD">USD</option>
                                </select>
                            </div>
                            <div class="col-9">
                                <input type="text" class="form-control " name="list_price[0][value]" placeholder="Example: 64" required="" />
                                {{-- <input type="hidden" name="list_price[0][language_tag]" value="en_US" /> --}}
                                <input type="hidden" name="list_price[0][marketplace_id]"
                                    value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                            </div>
                        </div>
                    </div>
                </div>
                {{-- List Price --}}

                {{-- Product Tax Code --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Product Tax Code</label>
                    <div class="col-xxl-9">
                        {{-- <input type="text" class="form-control " name="product_tax_code[0][value]" placeholder="Example: A_GEN_NOTAX" /> --}}
                        <select class="form-control aiz-selectpicker" name="product_tax_code[0][value]" id="product_tax_code[0][value]" data-live-search="true" placeholder="Example: New">
<option value="" default>Select</option>
<option value="A1_ANIMAL14">A1_ANIMAL14</option>
<option value="A1_TOOLS1">A1_TOOLS1</option>
<option value="A3_SERV73">A3_SERV73</option>
<option value="A3_SERV74">A3_SERV74</option>
<option value="A3_SERV_AP1">A3_SERV_AP1</option>
<option value="A3_SERV_AP2">A3_SERV_AP2</option>
<option value="A3_SERV_HCP1">A3_SERV_HCP1</option>
<option value="A_AUTOMOTIVE_MOTOROIL">A_AUTOMOTIVE_MOTOROIL</option>
<option value="A_BABY_BRSTPUMP">A_BABY_BRSTPUMP</option>
<option value="A_BABY_CARSEAT">A_BABY_CARSEAT</option>
<option value="A_BABY_CLOTH">A_BABY_CLOTH</option>
<option value="A_BABY_DIAPER">A_BABY_DIAPER</option>
<option value="A_BOOKS_GEN">A_BOOKS_GEN</option>
<option value="A_BOOKS_RELIG">A_BOOKS_RELIG</option>
<option value="A_BOOKS_RENTAL">A_BOOKS_RENTAL</option>
<option value="A_BUNDLE_PERDCL">A_BUNDLE_PERDCL</option>
<option value="A_CLSFD_52W-4Q">A_CLSFD_52W-4Q</option>
<option value="A_CLSFD_52WKLY">A_CLSFD_52WKLY</option>
<option value="A_CLSFD_ANNUAL">A_CLSFD_ANNUAL</option>
<option value="A_CLSFD_SEMIANNL">A_CLSFD_SEMIANNL</option>
<option value="A_CLTH_ATHL">A_CLTH_ATHL</option>
<option value="A_CLTH_BATH">A_CLTH_BATH</option>
<option value="A_CLTH_BOOKBAG">A_CLTH_BOOKBAG</option>
<option value="A_CLTH_BUCKLS">A_CLTH_BUCKLS</option>
<option value="A_CLTH_COMPON">A_CLTH_COMPON</option>
<option value="A_CLTH_CSTUMS">A_CLTH_CSTUMS</option>
<option value="A_CLTH_FORMAL">A_CLTH_FORMAL</option>
<option value="A_CLTH_FUR">A_CLTH_FUR</option>
<option value="A_CLTH_GEN">A_CLTH_GEN</option>
<option value="A_CLTH_HAIRACCESSORIES">A_CLTH_HAIRACCESSORIES</option>
<option value="A_CLTH_HANDKE">A_CLTH_HANDKE</option>
<option value="A_CLTH_HBAGS">A_CLTH_HBAGS</option>
<option value="A_CLTH_IFUR">A_CLTH_IFUR</option>
<option value="A_CLTH_PROTECTIVE">A_CLTH_PROTECTIVE</option>
<option value="A_CLTH_UMBRELLA">A_CLTH_UMBRELLA</option>
<option value="A_COLLECTIBLE_COIN">A_COLLECTIBLE_COIN</option>
<option value="A_COMP_COMPUTER">A_COMP_COMPUTER</option>
<option value="A_COMP_EDUSOFT">A_COMP_EDUSOFT</option>
<option value="A_COMP_EREADER">A_COMP_EREADER</option>
<option value="A_COMP_GAMPER">A_COMP_GAMPER</option>
<option value="A_COMP_PDA">A_COMP_PDA</option>
<option value="A_COMP_PERIPH">A_COMP_PERIPH</option>
<option value="A_COMP_PRINT">A_COMP_PRINT</option>
<option value="A_COMP_PRTSUP">A_COMP_PRTSUP</option>
<option value="A_COMP_SCANNER">A_COMP_SCANNER</option>
<option value="A_COMP_SOFTOP">A_COMP_SOFTOP</option>
<option value="A_COMP_SOFTRC">A_COMP_SOFTRC</option>
<option value="A_COMP_SOUNDANDVIDEOCARDS">A_COMP_SOUNDANDVIDEOCARDS</option>
<option value="A_COMP_STORAGEMEDIA">A_COMP_STORAGEMEDIA</option>
<option value="A_EGOODS_DIGITALAUDIOBOOKS">A_EGOODS_DIGITALAUDIOBOOKS</option>
<option value="A_EGOODS_DIGITALBOOK_RENTAL">A_EGOODS_DIGITALBOOK_RENTAL</option>
<option value="A_EGOODS_DIGITALBOOKS">A_EGOODS_DIGITALBOOKS</option>
<option value="A_EGOODS_DIGITALGAMES">A_EGOODS_DIGITALGAMES</option>
<option value="A_EGOODS_DIGITALMUSIC">A_EGOODS_DIGITALMUSIC</option>
<option value="A_EGOODS_DIGITALNEWS">A_EGOODS_DIGITALNEWS</option>
<option value="A_EGOODS_DIGITALNEWSSUBS">A_EGOODS_DIGITALNEWSSUBS</option>
<option value="A_EGOODS_DIGITALPERDCL">A_EGOODS_DIGITALPERDCL</option>
<option value="A_EGOODS_DIGITALPERDCLSUBS">A_EGOODS_DIGITALPERDCLSUBS</option>
<option value="A_EGOODS_MISC1">A_EGOODS_MISC1</option>
<option value="A_EGOODS_ONLINEGAMINGSUBS">A_EGOODS_ONLINEGAMINGSUBS</option>
<option value="A_EGOODS_SOFT">A_EGOODS_SOFT</option>
<option value="A_EMERGENCY_SUPPLIES">A_EMERGENCY_SUPPLIES</option>
<option value="A_FOOD_BKTCDY50-90">A_FOOD_BKTCDY50-90</option>
<option value="A_FOOD_BKTGN50-75">A_FOOD_BKTGN50-75</option>
<option value="A_FOOD_BKTGN76-90">A_FOOD_BKTGN76-90</option>
<option value="A_FOOD_CARBFLAVORWTR_NONSWEET">A_FOOD_CARBFLAVORWTR_NONSWEET</option>
<option value="A_FOOD_CARBSFTDK">A_FOOD_CARBSFTDK</option>
<option value="A_FOOD_CARBWTR">A_FOOD_CARBWTR</option>
<option value="A_FOOD_CNDY">A_FOOD_CNDY</option>
<option value="A_FOOD_CNDYFL">A_FOOD_CNDYFL</option>
<option value="A_FOOD_FLAVORWATER_NONSWEET">A_FOOD_FLAVORWATER_NONSWEET</option>
<option value="A_FOOD_GEN">A_FOOD_GEN</option>
<option value="A_FOOD_JUICE0-50">A_FOOD_JUICE0-50</option>
<option value="A_FOOD_JUICE51-99">A_FOOD_JUICE51-99</option>
<option value="A_FOOD_NCARBWTR">A_FOOD_NCARBWTR</option>
<option value="A_FOOD_PETFOOD">A_FOOD_PETFOOD</option>
<option value="A_FOOD_WINE">A_FOOD_WINE</option>
<option value="A_GEN_NOTAX">A_GEN_NOTAX</option>
<option value="A_GEN_RENTAL">A_GEN_RENTAL</option>
<option value="A_GEN_TAX">A_GEN_TAX</option>
<option value="A_HLTH_BABYSUPPLS">A_HLTH_BABYSUPPLS</option>
<option value="A_HLTH_BANDKIT">A_HLTH_BANDKIT</option>
<option value="A_HLTH_BRAILLE">A_HLTH_BRAILLE</option>
<option value="A_HLTH_CONTACTSOLN">A_HLTH_CONTACTSOLN</option>
<option value="A_HLTH_CONTRCEPV">A_HLTH_CONTRCEPV</option>
<option value="A_HLTH_COSMETIC">A_HLTH_COSMETIC</option>
<option value="A_HLTH_DIABSUPPLS">A_HLTH_DIABSUPPLS</option>
<option value="A_HLTH_DIETSUPMT">A_HLTH_DIETSUPMT</option>
<option value="A_HLTH_DISPOSABLE_PACK">A_HLTH_DISPOSABLE_PACK</option>
<option value="A_HLTH_FACIALTISSUE">A_HLTH_FACIALTISSUE</option>
<option value="A_HLTH_FAMPLANTEST">A_HLTH_FAMPLANTEST</option>
<option value="A_HLTH_FEMHYG">A_HLTH_FEMHYG</option>
<option value="A_HLTH_FEMHYGSPRAY">A_HLTH_FEMHYGSPRAY</option>
<option value="A_HLTH_HANDSANITIZER">A_HLTH_HANDSANITIZER</option>
<option value="A_HLTH_HEARINGAID_BATT">A_HLTH_HEARINGAID_BATT</option>
<option value="A_HLTH_INCONT">A_HLTH_INCONT</option>
<option value="A_HLTH_INCONTPADS">A_HLTH_INCONTPADS</option>
<option value="A_HLTH_INCONTPADS_DISP">A_HLTH_INCONTPADS_DISP</option>
<option value="A_HLTH_MEDHAIRLOSS">A_HLTH_MEDHAIRLOSS</option>
<option value="A_HLTH_MISCDURABLEMED">A_HLTH_MISCDURABLEMED</option>
<option value="A_HLTH_MISCMOBILITY1">A_HLTH_MISCMOBILITY1</option>
<option value="A_HLTH_MISCMOBILITY2">A_HLTH_MISCMOBILITY2</option>
<option value="A_HLTH_MOBILITY">A_HLTH_MOBILITY</option>
<option value="A_HLTH_MONITOR">A_HLTH_MONITOR</option>
<option value="A_HLTH_NASALSTRIP">A_HLTH_NASALSTRIP</option>
<option value="A_HLTH_OTCMED">A_HLTH_OTCMED</option>
<option value="A_HLTH_PROSTHETIC">A_HLTH_PROSTHETIC</option>
<option value="A_HLTH_REMEDY">A_HLTH_REMEDY</option>
<option value="A_HLTH_SPFCORALHYG">A_HLTH_SPFCORALHYG</option>
<option value="A_HLTH_SPFCOTCMED">A_HLTH_SPFCOTCMED</option>
<option value="A_HLTH_SUNSCRN">A_HLTH_SUNSCRN</option>
<option value="A_HLTH_TENS">A_HLTH_TENS</option>
<option value="A_HLTH_THRMTR">A_HLTH_THRMTR</option>
<option value="A_HLTH_TISSUETOW">A_HLTH_TISSUETOW</option>
<option value="A_HLTH_TOOTHPASTEFL">A_HLTH_TOOTHPASTEFL</option>
<option value="A_HOUSEHOLD_LINEN">A_HOUSEHOLD_LINEN</option>
<option value="A_HOUSEHOLD_PAPERPRODS">A_HOUSEHOLD_PAPERPRODS</option>
<option value="A_HOUSEHOLD_SOLAR">A_HOUSEHOLD_SOLAR</option>
<option value="A_NEWS_104PLUS">A_NEWS_104PLUS</option>
<option value="A_NEWS_12MTHLY">A_NEWS_12MTHLY</option>
<option value="A_NEWS_26BIWKLY">A_NEWS_26BIWKLY</option>
<option value="A_NEWS_4QTLY">A_NEWS_4QTLY</option>
<option value="A_NEWS_52WKLY">A_NEWS_52WKLY</option>
<option value="A_ORDER_FEE12">A_ORDER_FEE12</option>
<option value="A_ORDER_FEE13">A_ORDER_FEE13</option>
<option value="A_PERDCL_104PLUS">A_PERDCL_104PLUS</option>
<option value="A_PERDCL_52W-4Q">A_PERDCL_52W-4Q</option>
<option value="A_PERDCL_52WKLY">A_PERDCL_52WKLY</option>
<option value="A_PERDCL_ANNUAL">A_PERDCL_ANNUAL</option>
<option value="A_PERDCL_SEMIANNL">A_PERDCL_SEMIANNL</option>
<option value="A_REST_COLDPREPARED">A_REST_COLDPREPARED</option>
<option value="A_REST_DELIVERY">A_REST_DELIVERY</option>
<option value="A_REST_HOTPREPARED">A_REST_HOTPREPARED</option>
<option value="A_SCHL_GRAPHCALC">A_SCHL_GRAPHCALC</option>
<option value="A_SCHL_INSTRUMENT">A_SCHL_INSTRUMENT</option>
<option value="A_SCHL_SUPPLS">A_SCHL_SUPPLS</option>
<option value="A_SERV_CLEAN">A_SERV_CLEAN</option>
<option value="A_SERV_INSTALL">A_SERV_INSTALL</option>
<option value="A_SPORT_ASUPPORT">A_SPORT_ASUPPORT</option>
<option value="A_SPORT_ATHLSHOES">A_SPORT_ATHLSHOES</option>
<option value="A_SPORT_BIKEHLMT">A_SPORT_BIKEHLMT</option>
<option value="A_SPORT_MISCSPORTS1">A_SPORT_MISCSPORTS1</option>
<option value="A_SPORT_PROTECTIVEGEAR">A_SPORT_PROTECTIVEGEAR</option>
<option value="A_SPORT_SKISUIT">A_SPORT_SKISUIT</option>
<option value="A_SPORT_WINTERSPORTBOOTS">A_SPORT_WINTERSPORTBOOTS</option>
<option value="A_WARR_PARTSNSVCE">A_WARR_PARTSNSVCE</option>
</select>
                        {{-- <input type="hidden" name="product_tax_code[0][language_tag]" value="en_US" /> --}}
                        <input type="hidden" name="product_tax_code[0][marketplace_id]" value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                    </div>
                </div>
                {{-- Product Tax Code --}}

                {{-- Merchant Release Date --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Merchant Release Date</label>
                    <div class="col-xxl-9">
                        <input type="hidden" name="merchant_release_date[0][marketplace_id]" value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                        <input type="date" class="form-control " name="merchant_release_date[0][value]" placeholder="MM/DD/YYYY" />
                        {{-- <input type="hidden" name="merchant_release_date[0][language_tag]" value="en_US" /> --}}
                    </div>
                </div>
                {{-- Merchant Release Date --}}


                {{-- Maximum Order Quantity --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Maximum Order Quantity</label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control " name="max_order_quantity[0][value]"
                            placeholder="Example: 3" />
                        {{-- <input type="hidden" name="max_order_quantity[0][language_tag]" value="en_US" /> --}}
                        <input type="hidden" name="max_order_quantity[0][marketplace_id]" value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                    </div>
                </div>
                {{-- Maximum Order Quantity --}}
                <hr>
                {{-- Gift Options --}}
                <div class="row"><label class="col-xxl-3 col-from-label fs-13 font-weight-bold"
                        style="color:#002f36;">Gift Options</label></div>

                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Offering
                        Can Be Gift Messaged</label>
                    <div class="col-xxl-9">
                        <div class="row">
                            <div class="col-12 radio mar-btm d-flex align-items-center">
                                <input id="customization_yes" class="customization" type="radio"
                                    name="gift_options[0][can_be_messaged]" value="true">
                                <label for="customization_yes" class="mb-0 ml-2">{{ translate('Yes') }}</label>
                            </div>
                            <div class="col-12 radio mar-btm d-flex align-items-center">
                                <input id="customization_no" class="customization" type="radio"
                                    name="gift_options[0][can_be_messaged]" value="false" checked>
                                <label for="customization_no" class="mb-0 ml-2">{{ translate('No') }}</label>
                            </div>
                            {{-- <input type="hidden" name="gift_options[0][language_tag]" value="en_US" /> --}}
                            <input type="hidden" name="gift_options[0][marketplace_id]" value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                        </div>
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Is Gift
                        Wrap Available</label>
                    <div class="col-xxl-9">
                        <div class="row">
                            <div class="col-12 radio mar-btm d-flex align-items-center">
                                <input id="customization_yes" class="customization" type="radio"
                                    name="gift_options[0][can_be_wrapped]" value="true">
                                <label for="customization_yes" class="mb-0 ml-2">{{ translate('Yes') }}</label>
                            </div>
                            <div class="col-12 radio mar-btm d-flex align-items-center">
                                <input id="customization_no" class="customization" type="radio"
                                    name="gift_options[0][can_be_wrapped]" value="false" checked>
                                <label for="customization_no" class="mb-0 ml-2">{{ translate('No') }}</label>
                            </div>
                        </div>
                    </div>
                </div>


                {{-- Gift Options --}}

                <hr>
                {{-- Supplemental Condition Information --}}

                <div class="row"><label class="col-xxl-4 col-from-label fs-13 font-weight-bold"
                        style="color:#002f36;">Supplemental Condition Information</label></div>
                {{-- Accessories --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold"
                        style="color:#002f36;">Accessories</label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker"
                            name="supplemental_condition_information[0][accessories]"
                            id="supplemental_condition_information[0][accessories]" data-live-search="true"
                            placeholder="Example: New">
                            <option value="" default>Select</option>
                            <option value="generic">Generic</option>
                            <option value="not_applicable">Not Applicable</option>
                            <option value="not_included">Not Included</option>
                            <option value="oem">OEM</option>
                        </select>
                        {{-- <input type="hidden" name="supplemental_condition_information[0][language_tag]" value="en_US" /> --}}
                        <input type="hidden" name="supplemental_condition_information[0][marketplace_id]" value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                    </div>
                </div>
                {{-- Accessories --}}


                {{-- Battery Life Percentage --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Battery
                        Life Percentage</label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker"
                            name="supplemental_condition_information[0][battery_life_percentage]"
                            id="supplemental_condition_information[0][battery_life_percentage]"
                            data-live-search="true" placeholder="Example: New">
                            <option value="" default>Select</option>
                            <option value="no_battery">No Battery</option>
                            <option value="greater_than_90_percent">> 90%</option>
                            <option value="greater_than_80_percent">>80%</option>
                            <option value="greater_than_70_percent">> 70%</option>
                            <option value="greater_than_60_percent">> 60%</option>
                            <option value="equal_to_or_less_than_60_percent">=< 60%</option>
                        </select>
                    </div>
                </div>
                {{-- Battery Life Percentage --}}


                {{-- Cosmetic --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold"
                        style="color:#002f36;">Cosmetic</label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker"
                            name="supplemental_condition_information[0][cosmetic]"
                            id="supplemental_condition_information[0][cosmetic]" data-live-search="true"
                            placeholder="Example: New">
                            <option value="" default>Select</option>

                            <option value="almost_no_sign_of_use">Almost No Sign Of Use</option>
                            <option value="highly_visible_sign_of_use">Highly Visible Sign Of Use</option>
                            <option value="light_sign_of_use">Light Sign Of Use</option>
                            <option value="moderately_visible_sign_of_use">Moderately Visible Sign Of Use</option>
                            <option value="no_sign_of_use">No Sign Of Use</option>
                            <option value="unknown">Unknown</option>
                        </select>
                    </div>
                </div>
                {{-- Cosmetic --}}

                {{-- Features --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold"
                        style="color:#002f36;">Features</label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker"
                            name="supplemental_condition_information[0][features][0]"
                            id="supplemental_condition_information[0][features][0]" data-live-search="true"
                            placeholder="Example: New">
                            <option value="" default>Select</option>
                            <option value="green_refurbishment">Green Refurbishment</option>
                            <option value="parts_inspected">Parts Inspected</option>
                            <option value="parts_replaced">Parts Replaced</option>
                            <option value="with_tags">With Tags</option>
                        </select>
                    </div>
                </div>
                {{-- Features --}}


                {{-- Functional Condition --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Functional
                        Condition</label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker"
                            name="supplemental_condition_information[0][functional_condition]"
                            id="supplemental_condition_information[0][functional_condition]" data-live-search="true"
                            placeholder="Example: New">
                            <option value="" default>Select</option>
                            <option value="fully_functional">Fully Functional</option>
                            <option value="partly_functional">Partly Functional</option>
                            <option value="unknown">Unknown</option>
                        </select>
                    </div>
                </div>
                {{-- Functional Condition --}}


                {{-- Packaging --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold"
                        style="color:#002f36;">Packaging</label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker"
                            name="supplemental_condition_information[0][packaging]"
                            id="supplemental_condition_information[0][packaging]" data-live-search="true"
                            placeholder="Example: New">
                            <option value="" default>Select</option>
                            <option value="amazon">Amazon</option>
                            <option value="generic">Generic</option>
                            <option value="not_applicable">Not Applicable</option>
                            <option value="oem_original">OEM Original</option>
                            <option value="oem_pre_owned">OEM Pre-Owned</option>
                        </select>
                    </div>
                </div>
                {{-- Packaging --}}

                {{-- Source Type --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Source
                        Type</label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker"
                            name="supplemental_condition_information[0][source_type]"
                            id="supplemental_condition_information[0][source_type]" data-live-search="true"
                            placeholder="Example: New">
                            <option value="as_is">As Is</option>
                            <option value="cpo">CPO</option>
                            <option value="no_data">No Data</option>
                            <option value="refurbished_amazon">Refurbished Amazon</option>
                            <option value="refurbished_oem">Refurbished OEM</option>
                            <option value="refurbished_third_party">Refurbished Third Party</option>
                            <option value="returned_never_used">Returned Never Used</option>
                            <option value="returned_used">Returned Used</option>
                        </select>
                    </div>
                </div>
                {{-- Source Type --}}





                {{-- Supplemental Condition Information --}}
                <hr>

                {{--  Fulfillment Channel --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
                        Fulfillment Channel <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <div class="row">
                            <div class="col-12 radio mar-btm d-flex align-items-center p-2">
                                <input id="customization_yes" class="customization" type="radio"
                                    name="fulfillment_availability[0][fulfillment_channel_code]" value="DEFAULT"
                                    checked>
                                <label for="customization_yes"
                                    class="mb-0 ml-2">{{ translate('I will ship this item myself') }}<br><small>(Merchant
                                        Fulfilled)</small></label>
                            </div>
                            <hr class="w-100 my-1">
                            <div class="col-12 radio mar-btm d-flex align-items-center p-2">
                                <input id="customization_no" class="customization" type="radio"
                                    name="fulfillment_availability[0][fulfillment_channel_code]"
                                    value="76c54681-7010-4dfa-a0ef-a66d9c5f7fd7">
                                <label for="customization_no"
                                    class="mb-0 ml-2">{{ translate('Amazon will ship and provide customer service') }}
                                    <br><small>(Fulfilled by Amazon)</small></label>

                            </div>
                        </div>
                    </div>
                </div>

{{-- Item  Dimensions --}}
<hr>
<div class="row"><label class="col-xxl-3 col-from-label fs-13 font-weight-bold"
style="color:#002f36;">Item  Dimensions</label></div>
{{-- Item length --}}
<fieldset class="border p-4 mb-3">
<legend style="font-size: 14px;" class="d-inline-block w-auto pr-2">Item Length
</legend>
<div class="form-group row">
<label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;"> Item
 Length </label>
<div class="col-xxl-9"> <input type="text" class="form-control "
name="item_dimensions[0][length][value]" placeholder="Example: 10"
 />
{{-- <input type="hidden" name="item_dimensions[0][language_tag]" value="en_US" /> --}}
<input type="hidden" name="item_dimensions[0][marketplace_id]"
value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
</div>
</div>
<div class="form-group row">
<label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
Item
Length Unit</label>
<div class="col-xxl-9">
<select class="form-control aiz-selectpicker"
name="item_dimensions[0][length][unit]"
id="item_dimensions[0][length][unit]" data-live-search="true"
placeholder="Example: New">
<option value="" default>Select</option>
<option value="angstrom">Angstrom</option>
<option value="centimeters">Centimeters</option>
<option value="decimeters">Decimeters</option>
<option value="feet">Feet</option>
<option value="hundredths_inches">Hundredths-Inches</option>
<option value="inches">Inches</option>
<option value="kilometers">Kilometers</option>
<option value="meters">Meters</option>
<option value="micrometer">Micron</option>
<option value="miles">Miles</option>
<option value="millimeters">Millimeters</option>
<option value="mils">Mils</option>
<option value="nanometer">Nanometer</option>
<option value="picometer">Picometer</option>
<option value="yards">Yards</option>
</select>
</div>
</div>
</fieldset>
{{-- Item length --}}
{{-- Item width --}}
<fieldset class="border p-4 mb-3">
<legend style="font-size: 14px;" class="d-inline-block w-auto pr-2">Item Width
</legend>
<div class="form-group row">
<label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;"> Item
 Width</label>
<div class="col-xxl-9"> <input type="text" class="form-control "
name="item_dimensions[0][width][value]" placeholder="Example: 10"/></div>
</div>
<div class="form-group row">
<label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
Item
Width Unit</label>
<div class="col-xxl-9">
<select class="form-control aiz-selectpicker"
name="item_dimensions[0][width][unit]"
id="item_dimensions[0][width][unit]" data-live-search="true"
placeholder="Example: New">
<option value="" default>Select</option>
<option value="angstrom">Angstrom</option>
<option value="centimeters">Centimeters</option>
<option value="decimeters">Decimeters</option>
<option value="feet">Feet</option>
<option value="hundredths_inches">Hundredths-Inches</option>
<option value="inches">Inches</option>
<option value="kilometers">Kilometers</option>
<option value="meters">Meters</option>
<option value="micrometer">Micron</option>
<option value="miles">Miles</option>
<option value="millimeters">Millimeters</option>
<option value="mils">Mils</option>
<option value="nanometer">Nanometer</option>
<option value="picometer">Picometer</option>
<option value="yards">Yards</option>
</select>
</div>
</div>
</fieldset>
{{-- Item width --}}
{{-- Item height --}}
<fieldset class="border p-4 mb-3">
<legend style="font-size: 14px;" class="d-inline-block w-auto pr-2">Item Height
</legend>
<div class="form-group row">
<label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;"> Item
 Height </label>
<div class="col-xxl-9"> <input type="text" class="form-control "
name="item_dimensions[0][height][value]" placeholder="Example: 10"/></div>
</div>
<div class="form-group row">
<label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
Item
Height Unit</label>
<div class="col-xxl-9">
<select class="form-control aiz-selectpicker"
name="item_dimensions[0][height][unit]"
id="item_dimensions[0][height][unit]" data-live-search="true"
placeholder="Example: New">
<option value="" default>Select</option>
<option value="angstrom">Angstrom</option>
<option value="centimeters">Centimeters</option>
<option value="decimeters">Decimeters</option>
<option value="feet">Feet</option>
<option value="hundredths_inches">Hundredths-Inches</option>
<option value="inches">Inches</option>
<option value="kilometers">Kilometers</option>
<option value="meters">Meters</option>
<option value="micrometer">Micron</option>
<option value="miles">Miles</option>
<option value="millimeters">Millimeters</option>
<option value="mils">Mils</option>
<option value="nanometer">Nanometer</option>
<option value="picometer">Picometer</option>
<option value="yards">Yards</option>
</select>
</div>
</div>
</fieldset>
{{-- Item height --}}
{{-- Item Dimensions --}}

                {{-- Item Package Dimensions --}}
                <hr>
                <div class="row"><label class="col-xxl-3 col-from-label fs-13 font-weight-bold"
                        style="color:#002f36;">Item Package Dimensions</label></div>
                {{-- package length --}}
                <fieldset class="border p-4 mb-3">
                    <legend style="font-size: 14px;" class="d-inline-block w-auto pr-2">Package Length
                    </legend>
                    <div class="form-group row">
                        <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;"> Item
                            Package Length <span class="text-danger">*</span></label>
                        <div class="col-xxl-9"> <input type="text" class="form-control "
                                name="item_package_dimensions[0][length][value]" placeholder="Example: 10"
                                required="" />
                            {{-- <input type="hidden" name="item_package_dimensions[0][language_tag]" value="en_US" /> --}}
                            <input type="hidden" name="item_package_dimensions[0][marketplace_id]"
                                value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
                            Package
                            Length Unit<span class="text-danger">*</span></label>
                        <div class="col-xxl-9">
                            <select class="form-control aiz-selectpicker"
                                name="item_package_dimensions[0][length][unit]"
                                id="item_package_dimensions[0][length][unit]" data-live-search="true"
                                placeholder="Example: New">
                                <option value="" default>Select</option>
                                <option value="angstrom">Angstrom</option>
                                <option value="centimeters">Centimeters</option>
                                <option value="decimeters">Decimeters</option>
                                <option value="feet">Feet</option>
                                <option value="hundredths_inches">Hundredths-Inches</option>
                                <option value="inches">Inches</option>
                                <option value="kilometers">Kilometers</option>
                                <option value="meters">Meters</option>
                                <option value="micrometer">Micron</option>
                                <option value="miles">Miles</option>
                                <option value="millimeters">Millimeters</option>
                                <option value="mils">Mils</option>
                                <option value="nanometer">Nanometer</option>
                                <option value="picometer">Picometer</option>
                                <option value="yards">Yards</option>
                            </select>
                        </div>
                    </div>
                </fieldset>
                {{-- package length --}}
                {{-- package width --}}
                <fieldset class="border p-4 mb-3">
                    <legend style="font-size: 14px;" class="d-inline-block w-auto pr-2">Package Width
                    </legend>
                    <div class="form-group row">
                        <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;"> Item
                            Package Width <span class="text-danger">*</span></label>
                        <div class="col-xxl-9"> <input type="text" class="form-control "
                                name="item_package_dimensions[0][width][value]" placeholder="Example: 10"
                                required="" /></div>
                    </div>
                    <div class="form-group row">
                        <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
                            Package
                            Width Unit<span class="text-danger">*</span></label>
                        <div class="col-xxl-9">
                            <select class="form-control aiz-selectpicker"
                                name="item_package_dimensions[0][width][unit]"
                                id="item_package_dimensions[0][width][unit]" data-live-search="true"
                                placeholder="Example: New">
                                <option value="" default>Select</option>
                                <option value="angstrom">Angstrom</option>
                                <option value="centimeters">Centimeters</option>
                                <option value="decimeters">Decimeters</option>
                                <option value="feet">Feet</option>
                                <option value="hundredths_inches">Hundredths-Inches</option>
                                <option value="inches">Inches</option>
                                <option value="kilometers">Kilometers</option>
                                <option value="meters">Meters</option>
                                <option value="micrometer">Micron</option>
                                <option value="miles">Miles</option>
                                <option value="millimeters">Millimeters</option>
                                <option value="mils">Mils</option>
                                <option value="nanometer">Nanometer</option>
                                <option value="picometer">Picometer</option>
                                <option value="yards">Yards</option>
                            </select>
                        </div>
                    </div>
                </fieldset>
                {{-- package width --}}
                {{-- package height --}}
                <fieldset class="border p-4 mb-3">
                    <legend style="font-size: 14px;" class="d-inline-block w-auto pr-2">Package Height
                    </legend>
                    <div class="form-group row">
                        <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;"> Item
                            Package Height <span class="text-danger">*</span></label>
                        <div class="col-xxl-9"> <input type="text" class="form-control "
                                name="item_package_dimensions[0][height][value]" placeholder="Example: 10"
                                required="" /></div>
                    </div>
                    <div class="form-group row">
                        <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
                            Package
                            Height Unit<span class="text-danger">*</span></label>
                        <div class="col-xxl-9">
                            <select class="form-control aiz-selectpicker"
                                name="item_package_dimensions[0][height][unit]"
                                id="item_package_dimensions[0][height][unit]" data-live-search="true"
                                placeholder="Example: New">
                                <option value="" default>Select</option>
                                <option value="angstrom">Angstrom</option>
                                <option value="centimeters">Centimeters</option>
                                <option value="decimeters">Decimeters</option>
                                <option value="feet">Feet</option>
                                <option value="hundredths_inches">Hundredths-Inches</option>
                                <option value="inches">Inches</option>
                                <option value="kilometers">Kilometers</option>
                                <option value="meters">Meters</option>
                                <option value="micrometer">Micron</option>
                                <option value="miles">Miles</option>
                                <option value="millimeters">Millimeters</option>
                                <option value="mils">Mils</option>
                                <option value="nanometer">Nanometer</option>
                                <option value="picometer">Picometer</option>
                                <option value="yards">Yards</option>
                            </select>
                        </div>
                    </div>
                </fieldset>
                {{-- package height --}}
                {{-- Item Package Dimensions --}}
                <hr>
                {{-- package weight --}}
                <div class="row"><label class="col-xxl-3 col-from-label fs-13 font-weight-bold"
                        style="color:#002f36;">Package Weight</label></div>
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
                        Package weight <span class="text-danger">*</span></label>
                    <div class="col-xxl-9"> <input type="text" class="form-control "
                            name="item_package_weight[0][value]" placeholder="Example: 0.65" required="" />
                        {{-- <input type="hidden" name="item_package_weight[0][language_tag]" value="en_US" /> --}}
                        <input type="hidden" name="item_package_weight[0][marketplace_id]" value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
                        Package weight Unit<span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker" name="item_package_weight[0][unit]"
                            id="item_package_weight[0][unit]" data-live-search="true" placeholder="Example: New">
                            <option value="" default>Select</option>
                            <option value="grams">Grams</option>
                            <option value="hundredths_pounds">Hundredths Pounds</option>
                            <option value="kilograms">Kilograms</option>
                            <option value="milligrams">Milligrams</option>
                            <option value="ounces">Ounces</option>
                            <option value="pounds">Pounds</option>
                            <option value="tons">Tons</option>
                        </select>
                    </div>
                </div>
                {{-- package weight --}}

                <hr>
                {{-- Maximum Height --}}
                <div class="row"><label class="col-xxl-3 col-from-label fs-13 font-weight-bold"
                        style="color:#002f36;">Maximum Height</label></div>
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
                        Maximum Height </label>
                    <div class="col-xxl-9"> <input type="text" class="form-control "
                            name="maximum_height[0][value]" placeholder="Example: 0.65"  /></div>
                </div>
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
                        Maximum Height Unit</label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker" name="maximum_height[0][unit]"
                            id="maximum_height[0][unit]" data-live-search="true" placeholder="Example: New">
                            <option value="" default>Select</option>
                            <option value="grams">Grams</option>
                            <option value="hundredths_pounds">Hundredths Pounds</option>
                            <option value="kilograms">Kilograms</option>
                            <option value="milligrams">Milligrams</option>
                            <option value="ounces">Ounces</option>
                            <option value="pounds">Pounds</option>
                            <option value="tons">Tons</option>
                        </select>

                        {{-- <input type="hidden" name="maximum_height[0][language_tag]" value="en_US" /> --}}
                        <input type="hidden" name="maximum_height[0][marketplace_id]" value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                    </div>
                </div>
                {{-- Maximum Height --}}

               <hr>
            </div>
        </div>

        {{-- Safety & Compliance --}}
        <div class="tab-pane fade" id="safety_compliance" role="tabpanel"
            aria-labelledby="safety_compliance-tab">
            <div class="bg-white">
                {{-- country of origion --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
                        Country/Region of Origin <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <input type="hidden" name="country_of_origin[0][language_tag]" value="en_US" />
                        <input type="hidden" name="country_of_origin[0][marketplace_id]" value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                        <select class="form-control aiz-selectpicker" name="country_of_origin[0][value]"
                            id="country_of_origin[0][value]" data-live-search="true" placeholder="Example: China">
                            <option value="" default>Select</option>
                            <option value="AF">Afghanistan</option>
                            <option value="AX">Aland Islands</option>
                            <option value="AL">Albania</option>
                            <option value="DZ">Algeria</option>
                            <option value="AS">American Samoa</option>
                            <option value="AD">Andorra</option>
                            <option value="AO">Angola</option>
                            <option value="AI">Anguilla</option>
                            <option value="AQ">Antarctica</option>
                            <option value="AG">Antigua and Barbuda</option>
                            <option value="AR">Argentina</option>
                            <option value="AM">Armenia</option>
                            <option value="AW">Aruba</option>
                            <option value="AC">Ascension Island</option>
                            <option value="AU">Australia</option>
                            <option value="AT">Austria</option>
                            <option value="AZ">Azerbaijan</option>
                            <option value="BH">Bahrain</option>
                            <option value="BD">Bangladesh</option>
                            <option value="BB">Barbados</option>
                            <option value="BY">Belarus</option>
                            <option value="BE">Belgium</option>
                            <option value="BZ">Belize</option>
                            <option value="BJ">Benin</option>
                            <option value="BM">Bermuda</option>
                            <option value="BT">Bhutan</option>
                            <option value="BO">Bolivia</option>
                            <option value="BQ">Bonaire, Saint Eustatius and Saba</option>
                            <option value="BA">Bosnia and Herzegovina</option>
                            <option value="BW">Botswana</option>
                            <option value="BV">Bouvet Island</option>
                            <option value="BR">Brazil</option>
                            <option value="IO">British Indian Ocean Territory</option>
                            <option value="VG">British Virgin Islands</option>
                            <option value="BN">Brunei Darussalam</option>
                            <option value="BG">Bulgaria</option>
                            <option value="BF">Burkina Faso</option>
                            <option value="BI">Burundi</option>
                            <option value="KH">Cambodia</option>
                            <option value="CM">Cameroon</option>
                            <option value="CA">Canada</option>
                            <option value="IC">Canary Islands</option>
                            <option value="CV">Cape Verde</option>
                            <option value="KY">Cayman Islands</option>
                            <option value="CF">Central African Republic</option>
                            <option value="TD">Chad</option>
                            <option value="CL">Chile</option>
                            <option value="CN" selected>China</option>
                            <option value="CX">Christmas Island</option>
                            <option value="CC">Cocos (Keeling) Islands</option>
                            <option value="CO">Colombia</option>
                            <option value="KM">Comoros</option>
                            <option value="CG">Congo</option>
                            <option value="CK">Cook Islands</option>
                            <option value="CR">Costa Rica</option>
                            <option value="HR">Croatia</option>
                            <option value="CU">Cuba</option>
                            <option value="CW">Curaçao</option>
                            <option value="CY">Cyprus</option>
                            <option value="CZ">Czech Republic</option>
                            <option value="KP">Democratic People's Republic of Korea</option>
                            <option value="DK">Denmark</option>
                            <option value="DJ">Djibouti</option>
                            <option value="DM">Dominica</option>
                            <option value="DO">Dominican Republic</option>
                            <option value="TP">East Timor</option>
                            <option value="EC">Ecuador</option>
                            <option value="EG">Egypt</option>
                            <option value="SV">El Salvador</option>
                            <option value="GQ">Equatorial Guinea</option>
                            <option value="ER">Eritrea</option>
                            <option value="EE">Estonia</option>
                            <option value="ET">Ethiopia</option>
                            <option value="FK">Falkland Islands (Malvinas)</option>
                            <option value="FO">Faroe Islands</option>
                            <option value="FM">Federated States of Micronesia</option>
                            <option value="FJ">Fiji</option>
                            <option value="FI">Finland</option>
                            <option value="FR">France</option>
                            <option value="GF">French Guiana</option>
                            <option value="PF">French Polynesia</option>
                            <option value="TF">French Southern Territories</option>
                            <option value="GA">Gabon</option>
                            <option value="GE">Georgia</option>
                            <option value="DE">Germany</option>
                            <option value="GH">Ghana</option>
                            <option value="GI">Gibraltar</option>
                            <option value="GB">Great Britain</option>
                            <option value="GR">Greece</option>
                            <option value="GL">Greenland</option>
                            <option value="GD">Grenada</option>
                            <option value="GP">Guadeloupe</option>
                            <option value="GU">Guam</option>
                            <option value="GT">Guatemala</option>
                            <option value="GG">Guernsey</option>
                            <option value="GN">Guinea</option>
                            <option value="GW">Guinea-Bissau</option>
                            <option value="GY">Guyana</option>
                            <option value="HT">Haiti</option>
                            <option value="HM">Heard Island and the McDonald Islands</option>
                            <option value="VA">Holy See</option>
                            <option value="HN">Honduras</option>
                            <option value="HK">Hong Kong</option>
                            <option value="HU">Hungary</option>
                            <option value="IS">Iceland</option>
                            <option value="IN">India</option>
                            <option value="ID">Indonesia</option>
                            <option value="IR">Iran</option>
                            <option value="IE">Ireland</option>
                            <option value="IQ">Islamic Republic of Iraq</option>
                            <option value="IM">Isle of Man</option>
                            <option value="IL">Israel</option>
                            <option value="IT">Italy</option>
                            <option value="CI">Ivory Coast</option>
                            <option value="JM">Jamaica</option>
                            <option value="JP">Japan</option>
                            <option value="JE">Jersey</option>
                            <option value="JO">Jordan</option>
                            <option value="KZ">Kazakhstan</option>
                            <option value="KE">Kenya</option>
                            <option value="KI">Kiribati</option>
                            <option value="KW">Kuwait</option>
                            <option value="KG">Kyrgyzstan</option>
                            <option value="LA">Lao People's Democratic Republic</option>
                            <option value="LV">Latvia</option>
                            <option value="LB">Lebanon</option>
                            <option value="LS">Lesotho</option>
                            <option value="LR">Liberia</option>
                            <option value="LY">Libya</option>
                            <option value="LI">Liechtenstein</option>
                            <option value="LT">Lithuania</option>
                            <option value="LU">Luxembourg</option>
                            <option value="MO">Macao</option>
                            <option value="MK">Macedonia</option>
                            <option value="MG">Madagascar</option>
                            <option value="MW">Malawi</option>
                            <option value="MY">Malaysia</option>
                            <option value="MV">Maldives</option>
                            <option value="ML">Mali</option>
                            <option value="MT">Malta</option>
                            <option value="MH">Marshall Islands</option>
                            <option value="MQ">Martinique</option>
                            <option value="MR">Mauritania</option>
                            <option value="MU">Mauritius</option>
                            <option value="YT">Mayotte</option>
                            <option value="MX">Mexico</option>
                            <option value="MC">Monaco</option>
                            <option value="MN">Mongolia</option>
                            <option value="ME">Montenegro</option>
                            <option value="MS">Montserrat</option>
                            <option value="MA">Morocco</option>
                            <option value="MZ">Mozambique</option>
                            <option value="MM">Myanmar</option>
                            <option value="NA">Namibia</option>
                            <option value="NR">Nauru</option>
                            <option value="NP">Nepal</option>
                            <option value="NL">Netherlands</option>
                            <option value="AN">Netherlands Antilles</option>
                            <option value="NC">New Caledonia</option>
                            <option value="NZ">New Zealand</option>
                            <option value="NI">Nicaragua</option>
                            <option value="NE">Niger</option>
                            <option value="NG">Nigeria</option>
                            <option value="NU">Niue</option>
                            <option value="NF">Norfolk Island</option>
                            <option value="MP">Northern Mariana Islands</option>
                            <option value="NO">Norway</option>
                            <option value="OM">Oman</option>
                            <option value="PK">Pakistan</option>
                            <option value="PW">Palau</option>
                            <option value="PS">Palestinian Territories</option>
                            <option value="PA">Panama</option>
                            <option value="PG">Papua New Guinea</option>
                            <option value="PY">Paraguay</option>
                            <option value="PE">Peru</option>
                            <option value="PH">Philippines</option>
                            <option value="PN">Pitcairn</option>
                            <option value="PL">Poland</option>
                            <option value="PT">Portugal</option>
                            <option value="PR">Puerto Rico</option>
                            <option value="QA">Qatar</option>
                            <option value="KR">Republic of Korea</option>
                            <option value="MD">Republic of Moldova</option>
                            <option value="RE">Reunion</option>
                            <option value="RO">Romania</option>
                            <option value="RU">Russian Federation</option>
                            <option value="RW">Rwanda</option>
                            <option value="BL">Saint Barthelemy</option>
                            <option value="SH">Saint Helena, Ascension and Tristan da Cunha</option>
                            <option value="KN">Saint Kitts and Nevis</option>
                            <option value="LC">Saint Lucia</option>
                            <option value="MF">Saint Martin</option>
                            <option value="PM">Saint Pierre and Miquelon</option>
                            <option value="VC">Saint Vincent and the Grenadines</option>
                            <option value="WS">Samoa</option>
                            <option value="SM">San Marino</option>
                            <option value="ST">Sao Tome and Principe</option>
                            <option value="SA">Saudi Arabia</option>
                            <option value="SN">Senegal</option>
                            <option value="RS">Serbia</option>
                            <option value="CS">Serbia and Montenegro</option>
                            <option value="SC">Seychelles</option>
                            <option value="SL">Sierra Leone</option>
                            <option value="SG">Singapore</option>
                            <option value="SX">Sint Maarten</option>
                            <option value="SK">Slovakia</option>
                            <option value="SI">Slovenia</option>
                            <option value="SB">Solomon Islands</option>
                            <option value="SO">Somalia</option>
                            <option value="ZA">South Africa</option>
                            <option value="GS">South Georgia and the South Sandwich Islands</option>
                            <option value="SS">South Sudan</option>
                            <option value="ES">Spain</option>
                            <option value="LK">Sri Lanka</option>
                            <option value="SD">Sudan</option>
                            <option value="SR">Suriname</option>
                            <option value="SJ">Svalbard and Jan Mayen</option>
                            <option value="SZ">Swaziland</option>
                            <option value="SE">Sweden</option>
                            <option value="CH">Switzerland</option>
                            <option value="SY">Syria</option>
                            <option value="TW">Taiwan</option>
                            <option value="TJ">Tajikistan</option>
                            <option value="TH">Thailand</option>
                            <option value="BS">The Bahamas</option>
                            <option value="CD">The Democratic Republic of the Congo</option>
                            <option value="GM">The Gambia</option>
                            <option value="TL">Timor-Leste</option>
                            <option value="TG">Togo</option>
                            <option value="TK">Tokelau</option>
                            <option value="TO">Tonga</option>
                            <option value="TT">Trinidad and Tobago</option>
                            <option value="TA">Tristan da Cunha</option>
                            <option value="TN">Tunisia</option>
                            <option value="TR">Turkey</option>
                            <option value="TM">Turkmenistan</option>
                            <option value="TC">Turks and Caicos Islands</option>
                            <option value="TV">Tuvalu</option>
                            <option value="VI">U.S. Virgin Islands</option>
                            <option value="UG">Uganda</option>
                            <option value="UA">Ukraine</option>
                            <option value="AE">United Arab Emirates</option>
                            <option value="UK">United Kingdom</option>
                            <option value="TZ">United Republic of Tanzania</option>
                            <option value="US">United States</option>
                            <option value="UM">United States Minor Outlying Islands</option>
                            <option value="unknown">Unknown</option>
                            <option value="UY">Uruguay</option>
                            <option value="UZ">Uzbekistan</option>
                            <option value="VU">Vanuatu</option>
                            <option value="VE">Venezuela</option>
                            <option value="VN">Vietnam</option>
                            <option value="WF">Wallis and Futuna</option>
                            <option value="WD">WD</option>
                            <option value="EH">Western Sahara</option>
                            <option value="WZ">WZ</option>
                            <option value="XB">XB</option>
                            <option value="XC">XC</option>
                            <option value="XE">XE</option>
                            <option value="XK">XK</option>
                            <option value="XM">XM</option>
                            <option value="XN">XN</option>
                            <option value="XY">XY</option>
                            <option value="YE">Yemen</option>
                            <option value="YU">Yugoslavia</option>
                            <option value="ZR">Zaire</option>
                            <option value="ZM">Zambia</option>
                            <option value="ZW">Zimbabwe</option>
                        </select>
                    </div>
                </div>
                {{-- country of origion --}}


                {{-- Warranty Description --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
                        Warranty Description <span class="text-danger">*</span></label>
                    <div class="col-xxl-9"> <input type="text" class="form-control" name="warranty_description[0][value]" placeholder="Example: 2 Year Manufacturer" required="" />
                        <input type="hidden" name="warranty_description[0][language_tag]" value="en_US" />
                        <input type="hidden" name="warranty_description[0][marketplace_id]"
                            value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                    </div>
                </div>
                {{-- Warranty Description --}}

                {{--  Are batteries required? --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
                        Are batteries required? <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <div class="row">
                            <div class="col-12 radio mar-btm d-flex align-items-center">
                                <input id="customization_yes" class="customization" type="radio"
                                    name="batteries_required[0][value]" value="true" required>
                                <label for="customization_yes" class="mb-0 ml-2">{{ translate('Yes') }}</label>
                            </div>
                            <div class="col-12 radio mar-btm d-flex align-items-center">
                                <input id="customization_no" class="customization" type="radio"
                                    name="batteries_required[0][value]" value="false" checked required>
                                <label for="customization_no" class="mb-0 ml-2">{{ translate('No') }}</label>
                            </div>
                        </div>
                        {{-- <input type="hidden" name="batteries_required[0][language_tag]" value="en_US" /> --}}
                        <input type="hidden" name="batteries_required[0][marketplace_id]" value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                    </div>
                </div>
                {{--  Are batteries required? --}}

                {{-- Dangerous Goods Regulations --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold pr-0" style="color:#002f36;">
                        Dangerous Goods Regulations <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker"
                            name="supplier_declared_dg_hz_regulation[0][value]"
                            id="supplier_declared_dg_hz_regulation[0][value]" data-live-search="true"
                            placeholder="Example: GHS, Storage, Transportation">
                            <option value="" default>Select</option>
                            <option value="ghs">GHS</option>
                            <option value="not_applicable" selected>Not Applicable</option>
                            <option value="other">Other</option>
                            <option value="storage">Storage</option>
                            <option value="transportation">Transportation</option>
                            <option value="unknown">Unknown</option>
                            <option value="waste">Waste</option>
                        </select>

                        {{-- <input type="hidden" name="supplier_declared_dg_hz_regulation[0][language_tag]" value="en_US" /> --}}
                        <input type="hidden" name="supplier_declared_dg_hz_regulation[0][marketplace_id]" value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                    </div>
                </div>
                {{-- Dangerous Goods Regulations --}}
                <hr>

                {{-- Item Weight --}}
                <div class="row"><label class="col-xxl-3 col-from-label fs-13 font-weight-bold"
                        style="color:#002f36;">Item Weight</label></div>
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Item
                        Weight </label>
                    <div class="col-xxl-9"> <input type="text" class="form-control "
                            name="item_weight[0][value]" placeholder="Example: 0.65"  />
                        {{-- <input type="hidden" name="item_weight[0][language_tag]" value="en_US" /> --}}
                        <input type="hidden" name="item_weight[0][marketplace_id]" value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
                        Item Weight Unit </label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker" name="item_weight[0][unit]"
                            id="item_weight[0][unit]" data-live-search="true" placeholder="Example: New">
                            <option value="" default>Select</option>
                            <option value="milligrams">Milligrams</option>
                            <option value="grams">Grams</option>
                            <option value="kilograms">Kilograms</option>
                            <option value="ounces">Ounces</option>
                            <option value="hundredths_pounds">Hundredths Pounds</option>
                            <option value="pounds">Pounds</option>
                            <option value="tons">Tons</option>
                        </select>
                    </div>
                </div>
                {{-- Item Weight --}}

                <hr>

                {{--  Is This Product Subject To Buyer Age Restrictions --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Is This
                        Product Subject To Buyer Age Restrictions</label>
                    <div class="col-xxl-9">
                        <div class="row">
                            <div class="col-12 radio mar-btm d-flex align-items-center">
                                <input id="customization_yes" class="customization" type="radio"
                                    name="is_this_product_subject_to_buyer_age_restrictions[0][value]"
                                    value="true">
                                <label for="customization_yes" class="mb-0 ml-2">{{ translate('Yes') }}</label>
                            </div>
                            <div class="col-12 radio mar-btm d-flex align-items-center">
                                <input id="customization_no" class="customization" type="radio"
                                    name="is_this_product_subject_to_buyer_age_restrictions[0][value]"
                                    value="false" checked>
                                <label for="customization_no" class="mb-0 ml-2">{{ translate('No') }}</label>
                            </div>

                            {{-- <input type="hidden" name="is_this_product_subject_to_buyer_age_restrictions[0][language_tag]" value="en_US" /> --}}
                            <input type="hidden" name="is_this_product_subject_to_buyer_age_restrictions[0][marketplace_id]" value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                        </div>
                    </div>
                </div>
                {{--  Is This Product Subject To Buyer Age Restrictions --}}
                <hr>
                {{--  California Proposition 65 --}}
                <div class="row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">California
                        Proposition 65</label>
                </div>
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">California
                        Proposition 65 Warning Type</label>
                    <div class="col-xxl-9">
                        {{-- <input type="hidden" name="california_proposition_65[0][language_tag]" value="en_US" /> --}}
                        <input type="hidden" name="california_proposition_65[0][marketplace_id]" value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                        <select class="form-control aiz-selectpicker"
                            name="california_proposition_65[0][compliance_type]"
                            id="california_proposition_65[0][compliance_type]" data-live-search="true"
                            placeholder="Example: New">
                            <option value="" default>Select</option>
                            <option value="alcoholic_beverage">Alcoholic Beverage</option>
                            <option value="chemical">Chemical</option>
                            <option value="diesel_engines">Diesel Engines</option>
                            <option value="food">Food</option>
                            <option value="furniture">Furniture</option>
                            <option value="on_product_cancer">On Product Cancer</option>
                            <option value="on_product_combined_cancer_reproductive">On Product Combined Cancer
                                Reproductive</option>
                            <option value="on_product_reproductive">On Product Reproductive</option>
                            <option value="passenger_or_off_road_vehicle">Passenger or Off Road Vehicle</option>
                            <option value="raw_wood">Raw Wood</option>
                            <option value="recreational_vessel">Recreational Vessel</option>
                        </select>
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">California Proposition 65 Chemical Name(s)</label>
                    <div class="col-xxl-9">                        
                        <select class="form-control aiz-selectpicker"
                            name="california_proposition_65[0][chemical_names][0]"
                            id="california_proposition_65[0][chemical_names][0]" data-live-search="true"
                            placeholder="Example: New">
                            <option value="" default>Select</option>
                            <option value="alcoholic_beverage">Alcoholic Beverage</option>
                            <option value="chemical">Chemical</option>
                            <option value="diesel_engines">Diesel Engines</option>
                            <option value="food">Food</option>
                            <option value="furniture">Furniture</option>
                            <option value="on_product_cancer">On Product Cancer</option>
                            <option value="on_product_combined_cancer_reproductive">On Product Combined Cancer
                                Reproductive</option>
                            <option value="on_product_reproductive">On Product Reproductive</option>
                            <option value="passenger_or_off_road_vehicle">Passenger or Off Road Vehicle</option>
                            <option value="raw_wood">Raw Wood</option>
                            <option value="recreational_vessel">Recreational Vessel</option>
                        </select>
                    </div>
                </div>
                {{--  California Proposition 65 --}}
                <hr>

                {{--  FCC Radio Frequency Emission Compliance --}}
                <div class="row">
                    <label class="col-xxl-4 col-from-label fs-13 font-weight-bold" style="color:#002f36;">FCC Radio
                        Frequency Emission Compliance</label>
                </div>
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Radio
                        Frequency Emission & Authorization Status</label>
                    <div class="col-xxl-9">
                        {{-- <input type="hidden" name="fcc_radio_frequency_emission_compliance[0][language_tag]" value="en_US" /> --}}
                        <input type="hidden" name="fcc_radio_frequency_emission_compliance[0][marketplace_id]" value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                        <select class="form-control aiz-selectpicker"
                            name="fcc_radio_frequency_emission_compliance[0][registration_status]"
                            id="fcc_radio_frequency_emission_compliance[0][registration_status]"
                            data-live-search="true" placeholder="Example: New">
                            <option value="" default>Select</option>
                            <option value="fcc_supplier_declaration_of_conformity">Product has a Supplier's
                                Declaration of Conformity (SDoC) with the FCC Rules</option>,
                            <option value="has_fcc_id">Product has an FCC ID</option>,
                            <option value="fcc_incidental_radiator">"Product is an incidental radiator as defined by
                                the FCC. It is not designed to intentionally use, generate or emit RF energy over 9 kHz.
                                It does not require FCC RF equipment authorization</option>,
                            <option value="not_capable_emitting_rf_energy">Product not capable of emitting radio
                                frequency energy
                            <option>
                        </select>
                    </div>
                </div>
                {{--  FCC Radio Frequency Emission Compliance --}}

                {{--  FCC ID --}}

                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">FCC
                        ID</label>
                    <div class="col-xxl-9">-0-
                        <input type="text" class="form-control "
                            name="fcc_radio_frequency_emission_compliance[0][identification_number]"
                            placeholder="Example: John Doe" />

                    </div>
                </div>
                {{--  FCC ID --}}

                {{--  SDoC Contact Name --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">SDoC
                        Contact Name</label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control "
                            name="fcc_radio_frequency_emission_compliance[0][point_of_contact_name]"
                            placeholder="Example: John Doe" />
                    </div>
                </div>
                {{--  SDoC Contact Name --}}

                {{--  SDoC Contact US Mailing Address --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">SDoC
                        Contact US Mailing Address</label>
                    <div class="col-xxl-9">
                        <textarea class="form-control " name="fcc_radio_frequency_emission_compliance[0][point_of_contact_address]"
                            placeholder="Example: 500 Oak Street Chicago, IL 60707"></textarea>
                    </div>
                </div>
                {{--  SDoC Contact US Mailing Address --}}

                {{-- SDoC Contact Email Address --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">SDoC
                        Contact Email Address</label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control "
                            name="fcc_radio_frequency_emission_compliance[0][point_of_contact_email]"
                            placeholder="Example: jdoe@example.eg" />
                    </div>
                </div>
                {{-- SDoC Contact Email Address --}}

                {{--  SDOC Contact US Phone Number --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">SDOC
                        Contact US Phone Number</label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control "
                            name="fcc_radio_frequency_emission_compliance[0][point_of_contact_phone_number]"
                            placeholder="Example: 777-767-1000" />
                    </div>
                </div>
                {{--  SDOC Contact US Phone Number --}}

                <hr>

                {{--  Regulatory Compliance Certification --}}
                <div class="row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Regulatory
                        Compliance Certification</label>
                </div>
                {{--  Compliance Regulation Type --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Compliance
                        Regulation Type</label>
                    <div class="col-xxl-9">
                        {{-- <input type="hidden" name="regulatory_compliance_certification[0][language_tag]" value="en_US" /> --}}
                        <input type="hidden" name="regulatory_compliance_certification[0][marketplace_id]" value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                        <select class="form-control aiz-selectpicker"
                            name="regulatory_compliance_certification[0][regulation_type]"
                            id="regulatory_compliance_certification[0][regulation_type]" data-live-search="true"
                            placeholder="Example: New">
                            <option value="" default>Select</option>
                            <option value="carb_eo">CARB EO</option>
                            <option value="cdpr_pest_id">CDPR Pest Identification</option>
                            <option value="energy_star_unique_id">ENERGY STAR Unique ID</option>
                            <option value="certificate_of_conformity">EPA Certificate of Conformity (CoC)</option>
                            <option value="fda_510_k">FDA 510(k) Number</option>
                            <option value="intertek_certificate_no">Intertek Certificate Number</option>
                            <option value="national_organic_program_id">National Organic Program ID</option>
                            <option value="tuv_certificate_no">TUV Certificate Number</option>
                            <option value="ul_cetrification_no">UL Certificate Number</option>
                            <option value="wasda_pest_id">WASDA Pest Identification</option>
                        </select>
                    </div>
                </div>
                {{--  Compliance Regulation Type --}}

                {{--  Regulatory Identification --}}

                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Regulatory
                        Identification</label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control "
                            name="regulatory_compliance_certification[0][value]" placeholder="Example: John Doe" />
                    </div>
                </div> {{--  Regulatory Identification --}}



                {{--  Regulatory Compliance Certification --}}

                <hr>
                {{--  Responsible Person's Email or Electronic Address --}}

                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold"
                        style="color:#002f36;">Responsible Person's Email or Electronic Address</label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control " name="dsa_responsible_party_address[0][value]"
                            placeholder="Example: John Doe" />
                        {{-- <input type="hidden" name="dsa_responsible_party_address[0][language_tag]" value="en_US" /> --}}
                        <input type="hidden" name="dsa_responsible_party_address[0][marketplace_id]" value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                    </div>
                </div> {{--  Responsible Person's Email or Electronic Address --}}
                <hr>
            </div>

             {{--  Compliance Media --}}

        {{--  Compliance Media Content Type --}}
        <div class="form-group row">
            <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Compliance Media
                Content Type</label>
            <div class="col-xxl-9">

                <input type="hidden" name="compliance_media[0][marketplace_id]" value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                <select class="form-control aiz-selectpicker" name="compliance_media[0][content_type]"
                    id="compliance_media[0][content_type]" data-live-search="true" placeholder="Example: New">
                    <option value="" default>Select</option>
                    <option value="application_guide">Application Guide</option>
                    <option value="certificate_of_analysis">Certificate of Analysis</option>
                    <option value="certificate_of_compliance">Certificate of Compliance</option>
                    <option value="compatibility_guide">Compatibility Guide</option>
                    <option value="emergency_use_authorization">Emergency Use Authorization</option>
                    <option value="emergency_use_authorization_amendment">Emergency Use Authorization Amendment
                    </option>
                    <option value="installation_manual">Installation Manual</option>
                    <option value="instructions_for_use">Instructions for Use</option>
                    <option value="patient_fact_sheet">Patient Fact Sheet</option>
                    <option value="provider_fact_sheet">Provider Fact Sheet</option>
                    <option value="safety_data_sheet">Safety Data Sheet</option>
                    <option value="safety_information">Safety Information</option>
                    <option value="specification_sheet">Specification Sheet</option>
                    <option value="troubleshooting_guide">Troubleshooting Guide</option>
                    <option value="user_guide">User Guide</option>
                    <option value="user_manual">User Manual</option>
                    <option value="warranty">Warranty</option>
                </select>
            </div>
        </div>
        {{--  Compliance Media Content Type --}}


        {{--  Compliance Media Language --}}
        <div class="form-group row">
            <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Compliance Media
                Language</label>
            <div class="col-xxl-9">
                <select class="form-control aiz-selectpicker" name="compliance_media[0][content_language]"
                    id="compliance_media[0][content_language]" data-live-search="true" placeholder="Example: New">
                    <option value="" default>Select</option>
                    <option value="ar_AE">ar_AE</option>
                    <option value="ar_BH">ar_BH</option>
                    <option value="ar_DZ">ar_DZ</option>
                    <option value="ar_EG">ar_EG</option>
                    <option value="ar_IQ">ar_IQ</option>
                    <option value="ar_JO">ar_JO</option>
                    <option value="ar_KW">ar_KW</option>
                    <option value="ar_LB">ar_LB</option>
                    <option value="ar_LY">ar_LY</option>
                    <option value="ar_MA">ar_MA</option>
                    <option value="ar_OM">ar_OM</option>
                    <option value="ar_QA">ar_QA</option>
                    <option value="ar_SA">ar_SA</option>
                    <option value="ar_SD">ar_SD</option>
                    <option value="ar_SY">ar_SY</option>
                    <option value="ar_TN">ar_TN</option>
                    <option value="ar_YE">ar_YE</option>
                    <option value="az_AZ">az_AZ</option>
                    <option value="be_BY">be_BY</option>
                    <option value="bg_BG">bg_BG</option>
                    <option value="bn_IN">bn_IN</option>
                    <option value="bs_BA">bs_BA</option>
                    <option value="ca_AD">ca_AD</option>
                    <option value="ca_ES">ca_ES</option>
                    <option value="cs_CZ">cs_CZ</option>
                    <option value="da_DK">da_DK</option>
                    <option value="de_AT">de_AT</option>
                    <option value="de_CH">de_CH</option>
                    <option value="de_DE">de_DE</option>
                    <option value="de_LU">de_LU</option>
                    <option value="el_CY">el_CY</option>
                    <option value="el_GR">el_GR</option>
                    <option value="en_AE">en_AE</option>
                    <option value="en_AU">en_AU</option>
                    <option value="en_CA">en_CA</option>
                    <option value="en_GB">en_GB</option>
                    <option value="en_IE">en_IE</option>
                    <option value="en_IN">en_IN</option>
                    <option value="en_MT">en_MT</option>
                    <option value="en_NG">en_NG</option>
                    <option value="en_NZ">en_NZ</option>
                    <option value="en_PH">en_PH</option>
                    <option value="en_SG">en_SG</option>
                    <option value="en_US">en_US</option>
                    <option value="en_ZA">en_ZA</option>
                    <option value="es_AR">es_AR</option>
                    <option value="es_BO">es_BO</option>
                    <option value="es_CL">es_CL</option>
                    <option value="es_CO">es_CO</option>
                    <option value="es_CR">es_CR</option>
                    <option value="es_DO">es_DO</option>
                    <option value="es_EC">es_EC</option>
                    <option value="es_ES">es_ES</option>
                    <option value="es_GT">es_GT</option>
                    <option value="es_HN">es_HN</option>
                    <option value="es_MX">es_MX</option>
                    <option value="es_NI">es_NI</option>
                    <option value="es_PA">es_PA</option>
                    <option value="es_PE">es_PE</option>
                    <option value="es_PR">es_PR</option>
                    <option value="es_PY">es_PY</option>
                    <option value="es_SV">es_SV</option>
                    <option value="es_US">es_US</option>
                    <option value="es_UY">es_UY</option>
                    <option value="es_VE">es_VE</option>
                    <option value="et_EE">et_EE</option>
                    <option value="fi_FI">fi_FI</option>
                    <option value="fil">fil</option>
                    <option value="fil_PH">fil_PH</option>
                    <option value="fr_BE">fr_BE</option>
                    <option value="fr_CA">fr_CA</option>
                    <option value="fr_CH">fr_CH</option>
                    <option value="fr_FR">fr_FR</option>
                    <option value="fr_LU">fr_LU</option>
                    <option value="ga_IE">ga_IE</option>
                    <option value="gu_IN">gu_IN</option>
                    <option value="he_IL">he_IL</option>
                    <option value="hi_IN">hi_IN</option>
                    <option value="hr_HR">hr_HR</option>
                    <option value="hu_HU">hu_HU</option>
                    <option value="id_ID">id_ID</option>
                    <option value="in_ID">in_ID</option>
                    <option value="is_IS">is_IS</option>
                    <option value="it_CH">it_CH</option>
                    <option value="it_IT">it_IT</option>
                    <option value="iw_IL">iw_IL</option>
                    <option value="ja_JP">ja_JP</option>
                    <option value="ka_GE">ka_GE</option>
                    <option value="kn_IN">kn_IN</option>
                    <option value="ko_KR">ko_KR</option>
                    <option value="lt_LT">lt_LT</option>
                    <option value="lv_LV">lv_LV</option>
                    <option value="mk_MK">mk_MK</option>
                    <option value="ml_IN">ml_IN</option>
                    <option value="mr_IN">mr_IN</option>
                    <option value="ms_MY">ms_MY</option>
                    <option value="mt_MT">mt_MT</option>
                    <option value="nb_NO">nb_NO</option>
                    <option value="nl_BE">nl_BE</option>
                    <option value="nl_NL">nl_NL</option>
                    <option value="no_NO">no_NO</option>
                    <option value="pl_PL">pl_PL</option>
                    <option value="pt_BR">pt_BR</option>
                    <option value="pt_PT">pt_PT</option>
                    <option value="ro_RO">ro_RO</option>
                    <option value="ru_RU">ru_RU</option>
                    <option value="sk_SK">sk_SK</option>
                    <option value="sl_SI">sl_SI</option>
                    <option value="sq_AL">sq_AL</option>
                    <option value="sr_BA">sr_BA</option>
                    <option value="sr_CS">sr_CS</option>
                    <option value="sr_ME">sr_ME</option>
                    <option value="sr_RS">sr_RS</option>
                    <option value="sv_SE">sv_SE</option>
                    <option value="ta_IN">ta_IN</option>
                    <option value="te_IN">te_IN</option>
                    <option value="th_TH">th_TH</option>
                    <option value="tr_TR">tr_TR</option>
                    <option value="uk_UA">uk_UA</option>
                    <option value="vi_VN">vi_VN</option>
                    <option value="zh_CN">zh_CN</option>
                    <option value="zh_HK">zh_HK</option>
                    <option value="zh_SG">zh_SG</option>
                    <option value="zh_TW">zh_TW</option>
                </select>
            </div>
        </div>
        {{--  Compliance Media Language --}}

        {{--  Compliance Media Source Location --}}

        <div class="form-group row">
            <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Compliance Media
                Source Location</label>
            <div class="col-xxl-9">
                <input type="text" class="form-control " name="compliance_media[0][source_location]"
                    placeholder="Example: John Doe" />
            </div>
        </div> {{--  Compliance Media Source Location --}}



        {{--  Compliance Media --}}
        <hr>

        {{--  GPSR Safety Attestation --}}
        <div class="form-group row">
            <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">GPSR Safety
                Attestation</label>
            <div class="col-xxl-9">
                <div class="row">
                    <div class="col-12 radio mar-btm d-flex align-items-center">
                        <input id="customization_yes" class="customization" type="radio"
                            name="gpsr_safety_attestation[0][value]" value="true">
                        <label for="customization_yes" class="mb-0 ml-2">{{ translate('Yes') }}</label>
                    </div>
                    <div class="col-12 radio mar-btm d-flex align-items-center">
                        <input id="customization_no" class="customization" type="radio"
                            name="gpsr_safety_attestation[0][value]" value="false" checked>
                        <label for="customization_no" class="mb-0 ml-2">{{ translate('No') }}</label>
                    </div>
                    {{-- <input type="hidden" name="gpsr_safety_attestation[0][language_tag]" value="en_US" /> --}}
                    <input type="hidden" name="gpsr_safety_attestation[0][marketplace_id]" value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                </div>
            </div>
        </div> {{--  GPSR Safety Attestation --}}

        {{--  Manufacturer’s Email or Electronic Address --}}
        <div class="form-group row">
            <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Manufacturer’s
                Email or Electronic Address</label>
            <div class="col-xxl-9">
                <input type="text" class="form-control "
                    name="gpsr_manufacturer_reference[0][gpsr_manufacturer_email_address]"
                    placeholder="Example: John Doe" />
                {{-- <input type="hidden" name="gpsr_manufacturer_reference[0][language_tag]" value="en_US" /> --}}
                <input type="hidden" name="gpsr_manufacturer_reference[0][marketplace_id]" value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
            </div>
        </div> {{--  Manufacturer’s Email or Electronic Address --}}

        {{-- Ships Globally --}}
        <div class="form-group row">
            <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Ships
                Globally</label>
            <div class="col-xxl-9">
                <div class="row">
                    <div class="col-12 radio mar-btm d-flex align-items-center">
                        <input id="customization_yes" class="customization" type="radio"
                            name="ships_globally[0][value]" value="true">
                        <label for="customization_yes" class="mb-0 ml-2">{{ translate('Yes') }}</label>
                    </div>
                    <div class="col-12 radio mar-btm d-flex align-items-center">
                        <input id="customization_no" class="customization" type="radio"
                            name="ships_globally[0][value]" value="false" checked>
                        <label for="customization_no" class="mb-0 ml-2">{{ translate('No') }}</label>
                    </div>
                </div>

                {{-- <input type="hidden" name="ships_globally[0][language_tag]" value="en_US" /> --}}
                <input type="hidden" name="ships_globally[0][marketplace_id]" value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
            </div>
        </div> {{-- Ships Globally --}}


        {{-- GHS Chemical H Code --}}
        <div class="form-group row">
            <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">GHS Chemical H
                Code</label>
            <div class="col-xxl-9">
                {{-- <input type="hidden" name="ghs_chemical_h_code[0][language_tag]" value="en_US" /> --}}
                <input type="hidden" name="ghs_chemical_h_code[0][marketplace_id]" value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                <select class="form-control aiz-selectpicker" name="ghs_chemical_h_code[0][value]"
                    id="ghs_chemical_h_code[0][value]" data-live-search="true" placeholder="Example: New">
                    <option value="" default>Select</option>
                    <option value="EUH019">EUH014</option>
                    <option value="EUH029">EUH018</option>
                    <option value="EUH031">EUH019</option>
                    <option value="EUH032">EUH029</option>
                    <option value="EUH044">EUH031</option>
                    <option value="EUH066">EUH032</option>
                    <option value="EUH070">EUH044</option>
                    <option value="EUH071">EUH066</option>
                    <option value="EUH201">EUH070</option>
                    <option value="EUH201A">EUH071</option>
                    <option value="EUH202">EUH201</option>
                    <option value="EUH203">EUH201A</option>
                    <option value="EUH204">EUH202</option>
                    <option value="EUH205">EUH203</option>
                    <option value="EUH206">EUH204</option>
                    <option value="EUH207">EUH205</option>
                    <option value="EUH208">EUH206</option>
                    <option value="EUH209">EUH207</option>
                    <option value="EUH209A">EUH208</option>
                    <option value="EUH210">EUH209</option>
                    <option value="EUH211">EUH209A</option>
                    <option value="EUH212">EUH210</option>
                    <option value="EUH380">EUH211</option>
                    <option value="EUH381">EUH212</option>
                    <option value="EUH401">EUH380</option>
                    <option value="EUH430">EUH381</option>
                    <option value="EUH431">EUH401</option>
                    <option value="EUH440">EUH430</option>
                    <option value="EUH441">EUH431</option>
                    <option value="EUH450">EUH440</option>
                    <option value="EUH451">EUH441</option>
                    <option value="H200">EUH450</option>
                    <option value="H201">EUH451</option>
                    <option value="H202">H200</option>
                    <option value="H203">H201</option>
                    <option value="H204">H202</option>
                    <option value="H205">H203</option>
                    <option value="H220">H204</option>
                    <option value="H221">H205</option>
                    <option value="H222">H220</option>
                    <option value="H223">H221</option>
                    <option value="H224">H222</option>
                    <option value="H225">H223</option>
                    <option value="H226">H224</option>
                    <option value="H228">H225</option>
                    <option value="H229">H226</option>
                    <option value="H230">H228</option>
                    <option value="H231">H229</option>
                    <option value="H240">H230</option>
                    <option value="H241">H231</option>
                    <option value="H242">H240</option>
                    <option value="H250">H241</option>
                    <option value="H251">H242</option>
                    <option value="H252">H250</option>
                    <option value="H260">H251</option>
                    <option value="H261">H252</option>
                    <option value="H270">H260</option>
                    <option value="H271">H261</option>
                    <option value="H272">H270</option>
                    <option value="H280">H271</option>
                    <option value="H281">H272</option>
                    <option value="H290">H280</option>
                    <option value="H300">H281</option>
                    <option value="H301">H290</option>
                    <option value="H302">H300</option>
                    <option value="H304">H301</option>
                    <option value="H310">H302</option>
                    <option value="H311">H304</option>
                    <option value="H312">H310</option>
                    <option value="H314">H311</option>
                    <option value="H315">H312</option>
                    <option value="H317">H314</option>
                    <option value="H318">H315</option>
                    <option value="H319">H317</option>
                    <option value="H330">H318</option>
                    <option value="H331">H319</option>
                    <option value="H332">H330</option>
                    <option value="H334">H331</option>
                    <option value="H335">H332</option>
                    <option value="H336">H334</option>
                    <option value="H340">H335</option>
                    <option value="H341">H336</option>
                    <option value="H350">H340</option>
                    <option value="H350I">H341</option>
                    <option value="H351">H350</option>
                    <option value="H360">H350I</option>
                    <option value="H361">H351</option>
                    <option value="H362">H360</option>
                    <option value="H370">H361</option>
                    <option value="H371">H362</option>
                    <option value="H372">H370</option>
                    <option value="H373">H371</option>
                    <option value="H400">H372</option>
                    <option value="H410">H373</option>
                    <option value="H411">H400</option>
                    <option value="H412">H410</option>
                    <option value="H413">H411</option>
                    <option value="H420">H412</option>
                </select>
            </div>
        </div> {{-- GHS Chemical H Code --}}
        </div>


        {{-- ===emd --}}
        {{-- Safety & Compliance --}}



    </div>
    <hr>
    <div class="row pt-3">
        <div class="col-xxl-3">&nbsp;</div>
        <div class="col-xxl-9">
            <button type="submit" name="button" value="submit"
                class="mx-0 btn btn-success w-230px btn-md rounded-2 fs-14 fw-700 shadow-success action-btn"
                style="background:#138296;border:none;border-radius:0 !important;box-shadow:none !important;">Save</button>
        </div>
    </div>
</form>
