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

                {{--  Model Number --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;"> Model Number <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control " name="model_number[0][value]"
                            placeholder="Example: RXZER23" required/>
                        <input type="hidden" name="model_number[0][language_tag]" value="en_US" />
                        <input type="hidden" name="model_number[0][marketplace_id]"
                            value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                    </div>
                </div>
                {{--  Model Number --}}

                {{--  Model Name --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;"> Model Name <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control " name="model_name[0][value]"
                            placeholder="Example: RXZER23" required/>
                        <input type="hidden" name="model_name[0][language_tag]" value="en_US" />
                        <input type="hidden" name="model_name[0][marketplace_id]"
                            value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                    </div>
                </div>
                {{--  Model Name --}}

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

                {{-- style --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
                        Style </label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control " name="style[0][value]"
                            placeholder="Example: Art Deco, Contemporary, Modern" />
                             <input type="hidden" name="style[0][language_tag]" value="en_US" />
                        <input type="hidden" name="style[0][marketplace_id]" value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                    </div>
                </div>
                {{-- style --}}

                {{-- Material --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold"
                        style="color:#002f36;">Material <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        {{-- <input type="text" class="form-control " name="material[0][value]" placeholder="Example: Cherry, Plastic, Rosewood" required="" /> --}}
                        <select class="form-control aiz-selectpicker" placeholder="Example: Plastic"
                            name="material[0][value]" id="material[0][type]" data-live-search="true" required>
                            <option value="" default>Select</option>
                           <option value="Acacia Wood">Acacia Wood</option>
<option value="Acrylic">Acrylic</option>
<option value="Acrylonitrile Butadiene Styrene">Acrylonitrile Butadiene Styrene</option>
<option value="Alloy Steel">Alloy Steel</option>
<option value="Aluminum">Aluminum</option>
<option value="Bamboo-Derived Rayon">Bamboo-Derived Rayon</option>
<option value="Beech">Beech</option>
<option value="Birch">Birch</option>
<option value="Brass">Brass</option>
<option value="Bronze">Bronze</option>
<option value="Carbon Steel">Carbon Steel</option>
<option value="Cashmere">Cashmere</option>
<option value="Cast Iron">Cast Iron</option>
<option value="Cedar">Cedar</option>
<option value="Cedar Wood">Cedar Wood</option>
<option value="Ceramic">Ceramic</option>
<option value="Cherry">Cherry</option>
<option value="Cherry Wood">Cherry Wood</option>
<option value="Chrome">Chrome</option>
<option value="Clay">Clay</option>
<option value="Copper">Copper</option>
<option value="Cotton">Cotton</option>
<option value="Elm">Elm</option>
<option value="Engineered Wood">Engineered Wood</option>
<option value="Eucalyptus Wood">Eucalyptus Wood</option>
<option value="Faux Leather">Faux Leather</option>
<option value="Felt">Felt</option>
<option value="Foam">Foam</option>
<option value="Gel">Gel</option>
<option value="Glass">Glass</option>
<option value="Hardwood">Hardwood</option>
<option value="High Density Polyethylene">High Density Polyethylene</option>
<option value="Iron">Iron</option>
<option value="Jute">Jute</option>
<option value="Latex">Latex</option>
<option value="Leather">Leather</option>
<option value="Linen">Linen</option>
<option value="Mahogany">Mahogany</option>
<option value="Mahogany Wood">Mahogany Wood</option>
<option value="Mango Wood">Mango Wood</option>
<option value="Maple">Maple</option>
<option value="Maple Wood">Maple Wood</option>
<option value="Melamine">Melamine</option>
<option value="Mesh">Mesh</option>
<option value="Metal">Metal</option>
<option value="Microfiber">Microfiber</option>
<option value="Natural Fibers">Natural Fibers</option>
<option value="Nickel">Nickel</option>
<option value="Nylon">Nylon</option>
<option value="Oak">Oak</option>
<option value="Oak Wood">Oak Wood</option>
<option value="Paulownia Wood">Paulownia Wood</option>
<option value="Pewter">Pewter</option>
<option value="Pine">Pine</option>
<option value="Pine Wood">Pine Wood</option>
<option value="Plastic">Plastic</option>
<option value="Polycarbonate">Polycarbonate</option>
<option value="Polyester">Polyester</option>
<option value="Polyethylene">Polyethylene</option>
<option value="Polypropylene">Polypropylene</option>
<option value="Polystyrene">Polystyrene</option>
<option value="Polyurethane">Polyurethane</option>
<option value="Polyvinyl Chloride">Polyvinyl Chloride</option>
<option value="Poplar Wood">Poplar Wood</option>
<option value="Rayon">Rayon</option>
<option value="Recycled Material">Recycled Material</option>
<option value="Resin">Resin</option>
<option value="Rosewood">Rosewood</option>
<option value="Rubber">Rubber</option>
<option value="Sheesham Wood">Sheesham Wood</option>
<option value="Silk">Silk</option>
<option value="Silver">Silver</option>
<option value="Stainless Steel">Stainless Steel</option>
<option value="Steel">Steel</option>
<option value="Suede">Suede</option>
<option value="Teak">Teak</option>
<option value="Teak Wood">Teak Wood</option>
<option value="Tempered Glass">Tempered Glass</option>
<option value="Tin">Tin</option>
<option value="Vinyl">Vinyl</option>
<option value="Walnut">Walnut</option>
<option value="Walnut Wood">Walnut Wood</option>
<option value="Willow">Willow</option>
<option value="Wood">Wood</option>
<option value="Wool">Wool</option>
<option value="Wrought Iron">Wrought Iron</option>
                        </select>
                        <input type="hidden" name="material[0][language_tag]" value="en_US" />
                        <input type="hidden" name="material[0][marketplace_id]"
                            value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                    </div>
                </div>
                {{-- Material --}}

                
                {{-- Fabric Type --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;"> Fabric Type <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <textarea class="form-control " name="fabric_type[0][value]"
                            placeholder="Example: 5" required></textarea>
                        <input type="hidden" name="fabric_type[0][marketplace_id]" value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                    </div>
                </div>
                {{-- Fabric Type --}}

                {{-- number of items --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Number of Items <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <input type="number" class="form-control " name="number_of_items[0][value]"
                            placeholder="Example: 5" required/>
                        <input type="hidden" name="number_of_items[0][marketplace_id]" value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                    </div>
                </div>
                {{-- number of items --}}

                   {{-- Item Package Quantity --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
                        Item Package Quantity </label>
                    <div class="col-xxl-9">
                        <input type="number" class="form-control " name="item_package_quantity[0][value]"
                            placeholder="Example: 5" />
                        <input type="hidden" name="item_package_quantity[0][marketplace_id]" value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                    </div>
                </div>
                {{-- Item Package Quantity --}}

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


                {{-- Size  --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Size </label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control " name="size[0][value]"
                            placeholder="Example: Extra Large" />
                        <input type="hidden" name="size[0][language_tag]" value="en_US" />
                        <input type="hidden" name="size[0][marketplace_id]"
                            value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                    </div>
                </div>
                {{-- Size  --}}


                 {{-- Number of Pieces  --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Number of Pieces </label>
                    <div class="col-xxl-9">
                        <input type="number" class="form-control " name="number_of_pieces[0][value]"
                            placeholder="Example: Extra Large" />
                        <input type="hidden" name="number_of_pieces[0][language_tag]" value="en_US" />
                        <input type="hidden" name="number_of_pieces[0][marketplace_id]"
                            value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                    </div>
                </div>
                {{-- Number of Pieces  --}}


                 {{--  Part Number --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Part
                        Number <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control " name="part_number[0][value]"
                            placeholder="Example: RIV001" required/>
                        <input type="hidden" name="part_number[0][marketplace_id]"
                            value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                    </div>
                </div>
                {{--  Part Number --}}


                 {{--  Item Shape --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Item Shape <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker" placeholder="Example: Shape" name="item_shape[0][value]" id="mount_thread_size[0][unit]" data-live-search="true">
                            <option value="" default>Select</option>
                            <option value="Hexagonal">Hexagonal</option>
                            <option value="Hourglass">Hourglass</option>
                            <option value="Octagonal">Octagonal</option>
                            <option value="Oval">Oval</option>
                            <option value="Pentagonal">Pentagonal</option>
                            <option value="Rectangular">Rectangular</option>
                            <option value="Round">Round</option>
                            <option value="Square">Square</option>
                            <option value="Triangular">Triangular</option>
                         </select>
                        <input type="hidden" name="item_shape[0][marketplace_id]"
                            value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                    </div>
                </div>
                {{--  Item Shape --}}

                 {{--  Care Instructions --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Care Instructions </label>
                    <div class="col-xxl-9">
                            <select class="form-control aiz-selectpicker" placeholder="Example: Shape" name="care_instructions[0][value]" id="care_instructions[0][unit]" data-live-search="true" multiple>
                            <option value="" default>Select</option>
                            <option value="Wipe with Damp Cloth">Wipe with Damp Cloth</option>
                            <option value="Wipe with Dry Cloth">Wipe with Dry Cloth</option>
                         </select>
                        <input type="hidden" name="care_instructions[0][marketplace_id]"
                            value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                    </div>
                </div>
                {{--  Care Instructions --}}

                {{-- Frame Material --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold"
                        style="color:#002f36;">Frame Material <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">                        
                        <select class="form-control aiz-selectpicker" placeholder="Example: Plastic"
                            name="frame[0][material][0][value]" id="frame[0][material][0][value]" data-live-search="true" required>
                            <option value="" default>Select</option>
                           <option value="Acacia Wood">Acacia Wood</option>
<option value="Acrylic">Acrylic</option>
<option value="Acrylonitrile Butadiene Styrene">Acrylonitrile Butadiene Styrene</option>
<option value="Alloy Steel">Alloy Steel</option>
<option value="Aluminum">Aluminum</option>
<option value="Bamboo-Derived Rayon">Bamboo-Derived Rayon</option>
<option value="Beech">Beech</option>
<option value="Birch">Birch</option>
<option value="Brass">Brass</option>
<option value="Bronze">Bronze</option>
<option value="Carbon Steel">Carbon Steel</option>
<option value="Cashmere">Cashmere</option>
<option value="Cast Iron">Cast Iron</option>
<option value="Cedar">Cedar</option>
<option value="Cedar Wood">Cedar Wood</option>
<option value="Ceramic">Ceramic</option>
<option value="Cherry">Cherry</option>
<option value="Cherry Wood">Cherry Wood</option>
<option value="Chrome">Chrome</option>
<option value="Clay">Clay</option>
<option value="Copper">Copper</option>
<option value="Cotton">Cotton</option>
<option value="Elm">Elm</option>
<option value="Engineered Wood">Engineered Wood</option>
<option value="Eucalyptus Wood">Eucalyptus Wood</option>
<option value="Faux Leather">Faux Leather</option>
<option value="Felt">Felt</option>
<option value="Foam">Foam</option>
<option value="Gel">Gel</option>
<option value="Glass">Glass</option>
<option value="Hardwood">Hardwood</option>
<option value="High Density Polyethylene">High Density Polyethylene</option>
<option value="Iron">Iron</option>
<option value="Jute">Jute</option>
<option value="Latex">Latex</option>
<option value="Leather">Leather</option>
<option value="Linen">Linen</option>
<option value="Mahogany">Mahogany</option>
<option value="Mahogany Wood">Mahogany Wood</option>
<option value="Mango Wood">Mango Wood</option>
<option value="Maple">Maple</option>
<option value="Maple Wood">Maple Wood</option>
<option value="Melamine">Melamine</option>
<option value="Mesh">Mesh</option>
<option value="Metal">Metal</option>
<option value="Microfiber">Microfiber</option>
<option value="Natural Fibers">Natural Fibers</option>
<option value="Nickel">Nickel</option>
<option value="Nylon">Nylon</option>
<option value="Oak">Oak</option>
<option value="Oak Wood">Oak Wood</option>
<option value="Paulownia Wood">Paulownia Wood</option>
<option value="Pewter">Pewter</option>
<option value="Pine">Pine</option>
<option value="Pine Wood">Pine Wood</option>
<option value="Plastic">Plastic</option>
<option value="Polycarbonate">Polycarbonate</option>
<option value="Polyester">Polyester</option>
<option value="Polyethylene">Polyethylene</option>
<option value="Polypropylene">Polypropylene</option>
<option value="Polystyrene">Polystyrene</option>
<option value="Polyurethane">Polyurethane</option>
<option value="Polyvinyl Chloride">Polyvinyl Chloride</option>
<option value="Poplar Wood">Poplar Wood</option>
<option value="Rayon">Rayon</option>
<option value="Recycled Material">Recycled Material</option>
<option value="Resin">Resin</option>
<option value="Rosewood">Rosewood</option>
<option value="Rubber">Rubber</option>
<option value="Sheesham Wood">Sheesham Wood</option>
<option value="Silk">Silk</option>
<option value="Silver">Silver</option>
<option value="Stainless Steel">Stainless Steel</option>
<option value="Steel">Steel</option>
<option value="Suede">Suede</option>
<option value="Teak">Teak</option>
<option value="Teak Wood">Teak Wood</option>
<option value="Tempered Glass">Tempered Glass</option>
<option value="Tin">Tin</option>
<option value="Vinyl">Vinyl</option>
<option value="Walnut">Walnut</option>
<option value="Walnut Wood">Walnut Wood</option>
<option value="Willow">Willow</option>
<option value="Wood">Wood</option>
<option value="Wool">Wool</option>
<option value="Wrought Iron">Wrought Iron</option>
                        </select>
                        <input type="hidden" name="frame[0][language_tag]" value="en_US" />
                        <input type="hidden" name="frame[0][marketplace_id]"
                            value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                    </div>
                </div>
                {{-- Frame Material --}}
                 
                
                {{-- Required Assembly --}}
                 <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Required Assembly <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <div class="row">
                            <div class="col-12 radio mar-btm d-flex align-items-center">
                                <input id="is_assembly_required_yes" class="customization" type="radio"
                                    name="is_assembly_required[0][value]" value="true" required checked>
                                <label for="is_assembly_required_yes" class="mb-0 ml-2">{{ translate('Yes') }}</label>
                            </div>
                            <div class="col-12 radio mar-btm d-flex align-items-center">
                                <input id="is_assembly_required_no" class="customization" type="radio"
                                    name="is_assembly_required[0][value]" value="false"  required>
                                <label for="is_assembly_required_no" class="mb-0 ml-2">{{ translate('No') }}</label>
                            </div>
                            {{-- <input type="hidden" name="gift_options[0][language_tag]" value="en_US" /> --}}
                            <input type="hidden" name="is_assembly_required[0][marketplace_id]" value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                        </div>
                    </div>
                </div>
                {{-- Required Assembly --}}


                {{--  Furniture Finish --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold"
                        style="color:#002f36;"> Furniture Finish <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">                        
                        <select class="form-control aiz-selectpicker" placeholder="Example: Plastic"
                            name="furniture_finish[0][value]" id="furniture_finish[0][value]" data-live-search="true" required>
                            <option value="" default>Select</option>                        
                            <option value="Acacia">Acacia</option>
<option value="Alloy Steel">Alloy Steel</option>
<option value="Aluminum">Aluminum</option>
<option value="Ash">Ash</option>
<option value="Bamboo">Bamboo</option>
<option value="Beech">Beech</option>
<option value="Beige">Beige</option>
<option value="Birch">Birch</option>
<option value="Brass">Brass</option>
<option value="Bronze">Bronze</option>
<option value="Cast Iron">Cast Iron</option>
<option value="Cherry">Cherry</option>
<option value="Chestnut">Chestnut</option>
<option value="Chrome">Chrome</option>
<option value="Copper">Copper</option>
<option value="Driftwood">Driftwood</option>
<option value="Elm">Elm</option>
<option value="Fir">Fir</option>
<option value="Iron">Iron</option>
<option value="Mahogany">Mahogany</option>
<option value="Maple">Maple</option>
<option value="Metal">Metal</option>
<option value="Nickel">Nickel</option>
<option value="Oak">Oak</option>
<option value="Pewter">Pewter</option>
<option value="Pine">Pine</option>
<option value="Rubberwood">Rubberwood</option>
<option value="Stainless Steel">Stainless Steel</option>
<option value="Teak">Teak</option>
<option value="Unfinished">Unfinished</option>
<option value="Walnut">Walnut</option>
<option value="Wood">Wood</option>
                        </select>
                        <input type="hidden" name="furniture_finish[0][language_tag]" value="en_US" />
                        <input type="hidden" name="furniture_finish[0][marketplace_id]"
                            value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                    </div>
                </div>
                {{--  Furniture Finish --}}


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

                 {{--  Included Components --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;"> Included Components <span class="text-danger">*</span></label>
                    <div class="col-xxl-9"> 
                        <input type="text" class="form-control " name="included_components[0][value]" placeholder="Example: Camera Body" required>
                        <input type="hidden" name="included_components[0][marketplace_id]" value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                    </div>
                </div>
                {{--  Included Components --}}

                 {{-- League Name --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">League Name
                    </label>
                    <div class="col-xxl-9"> 
                        {{-- <input type="text" class="form-control " name="league_name[0][value]"placeholder="Example: NBA"> --}}
                        <select class="form-control aiz-selectpicker" placeholder="Example: Pedestal" name="league_name[0][value]" id="league_name[0][value]" data-live-search="true" >
<option value="" default>Select</option>
<option value="Canadian Football League">Canadian Football League</option>
<option value="Canadian Premier League">Canadian Premier League</option>
<option value="Dutch Soccer">Dutch Soccer</option>
<option value="E-Sports">E-Sports</option>
<option value="English Soccer">English Soccer</option>
<option value="European Basketball">European Basketball</option>
<option value="Formula 1">Formula 1</option>
<option value="French Soccer">French Soccer</option>
<option value="German Soccer">German Soccer</option>
<option value="Hockey India League">Hockey India League</option>
<option value="I-League">I-League</option>
<option value="Indian Premier League">Indian Premier League</option>
<option value="Indian Soccer League">Indian Soccer League</option>
<option value="International Cricket">International Cricket</option>
<option value="Italian Soccer">Italian Soccer</option>
<option value="Japanese Baseball">Japanese Baseball</option>
<option value="Japanese Basketball">Japanese Basketball</option>
<option value="Japanese Soccer">Japanese Soccer</option>
<option value="LPGA">LPGA</option>
<option value="Mexican Football Federation">Mexican Football Federation</option>
<option value="Minor League Baseball">Minor League Baseball</option>
<option value="MLB">MLB</option>
<option value="MLS">MLS</option>
<option value="NASCAR">NASCAR</option>
<option value="National Lacrosse League">National Lacrosse League</option>
<option value="National Teams">National Teams</option>
<option value="NBA">NBA</option>
<option value="NCAA">NCAA</option>
<option value="NFL">NFL</option>
<option value="NHL">NHL</option>
<option value="NWSL">NWSL</option>
<option value="Other Soccer Leagues">Other Soccer Leagues</option>
<option value="PGA">PGA</option>
<option value="Portuguese Soccer">Portuguese Soccer</option>
<option value="Premier Badminton League">Premier Badminton League</option>
<option value="Pro Kabaddi League">Pro Kabaddi League</option>
<option value="Pro Volleyball League">Pro Volleyball League</option>
<option value="Pro Wrestling League">Pro Wrestling League</option>
<option value="Scottish Soccer">Scottish Soccer</option>
<option value="Spanish Soccer">Spanish Soccer</option>
<option value="Tennis">Tennis</option>
<option value="UFC">UFC</option>
<option value="WNBA">WNBA</option>
<option value="World Baseball Classic">World Baseball Classic</option>
<option value="World Cup Soccer">World Cup Soccer</option>
<option value="WUSA">WUSA</option>
<option value="WWE">WWE</option>
<option value="X-Games">X-Games</option>
</select>
                        <input type="hidden" name="league_name[0][language_tag]" value="en_US" />
                        <input type="hidden" name="league_name[0][marketplace_id]"
                            value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                    </div>
                </div>
                {{-- League Name --}}

                {{-- Team Name --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Team Name
                    </label>
                    <div class="col-xxl-9"> 
                        {{-- <input type="text" class="form-control " name="team_name[0][value]" placeholder="Example: Seattle Seahawks"> --}}
                        <select class="form-control aiz-selectpicker" placeholder="Example: Pedestal" name="team_name[0][value]" id="team_name[0][value]" data-live-search="true" >
<option value="" default>Select</option>
<option value="Canadian Football League">Canadian Football League</option>
<option value="Canadian Premier League">Canadian Premier League</option>
<option value="Dutch Soccer">Dutch Soccer</option>
<option value="E-Sports">E-Sports</option>
<option value="English Soccer">English Soccer</option>
<option value="European Basketball">European Basketball</option>
<option value="Formula 1">Formula 1</option>
<option value="French Soccer">French Soccer</option>
<option value="German Soccer">German Soccer</option>
<option value="Hockey India League">Hockey India League</option>
<option value="I-League">I-League</option>
<option value="Indian Premier League">Indian Premier League</option>
<option value="Indian Soccer League">Indian Soccer League</option>
<option value="International Cricket">International Cricket</option>
<option value="Italian Soccer">Italian Soccer</option>
<option value="Japanese Baseball">Japanese Baseball</option>
<option value="Japanese Basketball">Japanese Basketball</option>
<option value="Japanese Soccer">Japanese Soccer</option>
<option value="LPGA">LPGA</option>
<option value="Mexican Football Federation">Mexican Football Federation</option>
<option value="Minor League Baseball">Minor League Baseball</option>
<option value="MLB">MLB</option>
<option value="MLS">MLS</option>
<option value="NASCAR">NASCAR</option>
<option value="National Lacrosse League">National Lacrosse League</option>
<option value="National Teams">National Teams</option>
<option value="NBA">NBA</option>
<option value="NCAA">NCAA</option>
<option value="NFL">NFL</option>
<option value="NHL">NHL</option>
<option value="NWSL">NWSL</option>
<option value="Other Soccer Leagues">Other Soccer Leagues</option>
<option value="PGA">PGA</option>
<option value="Portuguese Soccer">Portuguese Soccer</option>
<option value="Premier Badminton League">Premier Badminton League</option>
<option value="Pro Kabaddi League">Pro Kabaddi League</option>
<option value="Pro Volleyball League">Pro Volleyball League</option>
<option value="Pro Wrestling League">Pro Wrestling League</option>
<option value="Scottish Soccer">Scottish Soccer</option>
<option value="Spanish Soccer">Spanish Soccer</option>
<option value="Tennis">Tennis</option>
<option value="UFC">UFC</option>
<option value="WNBA">WNBA</option>
<option value="World Baseball Classic">World Baseball Classic</option>
<option value="World Cup Soccer">World Cup Soccer</option>
<option value="WUSA">WUSA</option>
<option value="WWE">WWE</option>
<option value="X-Games">X-Games</option>
</select>
                        <input type="hidden" name="team_name[0][language_tag]" value="en_US" />
                        <input type="hidden" name="team_name[0][marketplace_id]"
                            value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                    </div>
                </div>
                {{-- Team Name --}}

               
                <hr>

                {{-- Seat --}}
                <div class="row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Seat</label>
                </div>
{{-- Seat Height --}}
<fieldset class="border p-4 mb-3">
    <legend style="font-size: 14px;" class="d-inline-block w-auto pr-2">Seat Height</legend>
<div class="form-group row">
    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;"> Seat Height </label>
    <div class="col-xxl-9"> 
        <input type="text" class="form-control " name="seat[0][height][0][value]" placeholder="Example: 10" />
        <input type="hidden" name="seat[0][marketplace_id]" value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
    </div>
</div>
<div class="form-group row">
    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Seat Height Unit</label>
    <div class="col-xxl-9">
        <select class="form-control aiz-selectpicker" name="seat[0][height][0][unit]" id="seat[0][height][0][unit]" data-live-search="true" placeholder="Example: New">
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
{{-- Seat Height --}}

{{--  Seat Material --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold"
                        style="color:#002f36;"> Seat Material <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">                        
                        <select class="form-control aiz-selectpicker" placeholder="Example: Plastic"
                            name="seat[0][material_type][0][value]" id="seat[0][material_type][0][value]" data-live-search="true" required>
                            <option value="" default>Select</option>
                          <option value="Acacia Wood">Acacia Wood</option>
<option value="Acrylic">Acrylic</option>
<option value="Acrylonitrile Butadiene Styrene (ABS)">Acrylonitrile Butadiene Styrene (ABS)</option>
<option value="Alloy Steel">Alloy Steel</option>
<option value="Aluminum">Aluminum</option>
<option value="Bamboo">Bamboo</option>
<option value="Cotton">Cotton</option>
<option value="Elm Wood">Elm Wood</option>
<option value="Engineered Wood">Engineered Wood</option>
<option value="Faux Leather">Faux Leather</option>
<option value="Faux Suede">Faux Suede</option>
<option value="Jute">Jute</option>
<option value="Leather">Leather</option>
<option value="Linen">Linen</option>
<option value="Mango Wood">Mango Wood</option>
<option value="Metal">Metal</option>
<option value="Pine Wood">Pine Wood</option>
<option value="Plastic">Plastic</option>
<option value="Polycarbonate (PC)">Polycarbonate (PC)</option>
<option value="Polyester">Polyester</option>
<option value="Polyethylene (PE)">Polyethylene (PE)</option>
<option value="Polypropylene (PP)">Polypropylene (PP)</option>
<option value="Polyurethane">Polyurethane</option>
<option value="Polyvinyl Chloride (PVC)">Polyvinyl Chloride (PVC)</option>
<option value="Rattan">Rattan</option>
<option value="Rubber">Rubber</option>
<option value="Sheesham Wood">Sheesham Wood</option>
<option value="Silk">Silk</option>
<option value="Stainless Steel">Stainless Steel</option>
<option value="Suede">Suede</option>
<option value="Vinyl">Vinyl</option>
<option value="Wood">Wood</option>
<option value="Wool">Wool</option>
                        </select>
                        <input type="hidden" name="frame[0][language_tag]" value="en_US" />
                        <input type="hidden" name="frame[0][marketplace_id]"
                            value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                    </div>
                </div>
                {{--  Seat Material --}}

{{-- Seat width --}}
<fieldset class="border p-4 mb-3">
    <legend style="font-size: 14px;" class="d-inline-block w-auto pr-2">Seat Width </legend>
<div class="form-group row"> 
    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;"> Seat Width</label>
    <div class="col-xxl-9"> 
        <input type="text" class="form-control " name="seat[0][width][0][value]" placeholder="Example: 10"/>
    </div>
</div>
<div class="form-group row">
    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Seat Width Unit</label>
    <div class="col-xxl-9">
        <select class="form-control aiz-selectpicker" name="seat[0][width][0][unit]" id="seat[0][width][0][unit]" data-live-search="true" placeholder="Example: New">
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
{{-- Seat width --}}
                {{-- Seat --}}

                <hr>


                  {{-- Maximum Weight Recommendation --}}
                <div class="row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Maximum Weight Recommendation</label>
                </div>
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Maximum Weight Recommendation
                         <span class="text-danger">*</span>
                    </label>
                    <div class="col-xxl-9"> 
                        <input type="text" class="form-control " name="maximum_weight_recommendation[0][value]" placeholder="Example: 0.65" required="" />
                        <input type="hidden" name="maximum_weight_recommendation[0][marketplace_id]" value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;"> Maximum Weight Recommendation Unit
                        <span class="text-danger">*</span>
                    </label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker" name="maximum_weight_recommendation[0][unit]" id="maximum_weight_recommendation[0][unit]" data-live-search="true" placeholder="Example: New">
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
                {{-- Maximum Weight Recommendation--}}
                <hr>

                {{--  Seat Material --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;"> Leg Style</label>
                    <div class="col-xxl-9">                        
                        <select class="form-control aiz-selectpicker" placeholder="Example: Plastic" name="furniture_leg[0][style][0][value]" id="seat[0][material_type][0][value]" data-live-search="true">
                            <option value="" default>Select</option>
                            <option value="Cabriole">Cabriole</option>
                            <option value="Fluted">Fluted</option>
                            <option value="Reeded">Reeded</option>
                            <option value="Saber">Saber</option>
                            <option value="Sled">Sled</option>
                            <option value="Spiral">Spiral</option>
                            <option value="Splayed">Splayed</option>
                            <option value="Square">Square</option>
                            <option value="Stiletto">Stiletto</option>
                            <option value="Straight">Straight</option>
                            <option value="Turned">Turned</option>
                        </select>
                        <input type="hidden" name="furniture_leg[0][style][0][language_tag]" value="en_US" />
                        {{-- <input type="hidden" name="furniture_leg[0][style][0][marketplace_id]" value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" /> --}}
                    </div>
                </div>
                {{--  Seat Material --}}

                <hr>

                 {{-- Item Dimensions D x W x H --}}
                <div class="row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Item Dimensions D x W x H</label>
                </div>
                 {{-- Item Depth  --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;"> Item Depth Front To Back
                         <span class="text-danger">*</span>
                    </label>
                    <div class="col-xxl-9"> 
                        <input type="text" class="form-control" name="item_depth_width_height[0][depth][value]" placeholder="Example: 0.65" required="" />
                        <input type="hidden" name="item_depth_width_height[0][marketplace_id]" value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">  Item Depth Unit
                        <span class="text-danger">*</span>
                    </label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker" name="item_depth_width_height[0][depth][unit]" id="item_depth_width_height[0][depth][unit]" data-live-search="true" placeholder="Example: New">
                            <option value="" default>Select</option>
                            <option value="inches">Inches</option>
                        </select>
                    </div>
                </div>
                 {{-- Item Depth  --}}

                  {{-- Item Height  --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Item Height Floor To Top
                         <span class="text-danger">*</span>
                    </label>
                    <div class="col-xxl-9"> 
                        <input type="text" class="form-control " name="item_depth_width_height[0][height][value]" placeholder="Example: 0.65" required="" />                        
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;"> Item Height Unit of Measure
                        <span class="text-danger">*</span>
                    </label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker" name="item_depth_width_height[0][height][unit]" id="item_depth_width_height[0][height][unit]" data-live-search="true" placeholder="Example: New">
                            <option value="" default>Select</option>
                            <option value="inches">Inches</option>
                        </select>
                    </div>
                </div>
                 {{-- Item Depth  --}}

                  {{-- Item Width Side To Side  --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Item Width Side To Side
                         <span class="text-danger">*</span>
                    </label>
                    <div class="col-xxl-9"> 
                        <input type="text" class="form-control " name="item_depth_width_height[0][width][value]" placeholder="Example: 0.65" required="" />                        
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;"> Item Width Unit
                        <span class="text-danger">*</span>
                    </label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker" name="item_depth_width_height[0][width][unit]" id="item_depth_width_height[0][width][unit]" data-live-search="true" placeholder="Example: New">
                            <option value="" default>Select</option>
                            <option value="inches">Inches</option>
                        </select>
                    </div>
                </div>
                 {{-- Item Width Side To Side  --}}

                {{-- Item Dimensions D x W x H--}}


                {{-- Assembly Instructions Description  --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;"> Assembly Instructions Description</label>
                    <div class="col-xxl-9"> 
                        <textarea class="form-control " name="assembly_instructions_description[0][value]" placeholder="Example: Camera Body"></textarea>
                        <input type="hidden" name="assembly_instructions_description[0][marketplace_id]" value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                    </div>
                </div>
                {{-- Assembly Instructions Description  --}}

             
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
                            <option value="pounds">Pounds</option>
                        </select>
                    </div>
                </div>
                {{-- package weight --}}

                <hr>

                {{-- Master Pack Layers per Pallet Quantity --}}                
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Master Pack Layers per Pallet Quantity </label>
                    <div class="col-xxl-9"> <input type="number" class="form-control " name="master_pack_layers_per_pallet_quantity[0][value]" placeholder="Example: 5"  /></div>
                </div>               
                {{-- Master Pack Layers per Pallet Quantity --}}

                {{-- Master Packs Per Layer Quantity --}}                
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Master Packs Per Layer Quantity </label>
                    <div class="col-xxl-9"> <input type="number" class="form-control " name="master_packs_per_layer_quantity[0][value]" placeholder="Example: 9"  /></div>
                </div>               
                {{-- Master Packs Per Layer Quantity --}}

               <hr>
            </div>
        </div>

        {{-- Safety & Compliance --}}
        <div class="tab-pane fade" id="safety_compliance" role="tabpanel"
            aria-labelledby="safety_compliance-tab">
            <div class="bg-white">

                 {{-- Safety Warning --}}                
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Safety Warning </label>
                    <div class="col-xxl-9"> <input type="number" class="form-control " name="safety_warning[0][value]" placeholder="Example: 9"  /></div>
                </div>               
                {{-- Safety Warning --}}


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
                <div class="row"><label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Item Weight <span class="text-danger">*</span></label></div>
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Item Weight </label>
                    <div class="col-xxl-9"> 
                        <input type="text" class="form-control " name="item_weight[0][value]" placeholder="Example: 0.65"  required/>
                        <input type="hidden" name="item_weight[0][marketplace_id]" value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;"> Item Weight Unit </label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker" name="item_weight[0][unit]" id="item_weight[0][unit]" data-live-search="true" placeholder="Example: New">
                            <option value="" default>Select</option>
                            <option value="pounds">Pounds</option>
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


         {{-- Contains PFAS --}}
        <div class="form-group row">
            <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Contains PFAS</label>
            <div class="col-xxl-9">
                <div class="row">
                    <div class="col-12 radio mar-btm d-flex align-items-center">
                        <input id="contains_pfas_yes" class="customization" type="radio"
                            name="contains_pfas[0][value]" value="true">
                        <label for="contains_pfas_yes" class="mb-0 ml-2">{{ translate('Yes') }}</label>
                    </div>
                    <div class="col-12 radio mar-btm d-flex align-items-center">
                        <input id="contains_pfas_no" class="customization" type="radio"
                            name="contains_pfas[0][value]" value="false" checked>
                        <label for="contains_pfas_no" class="mb-0 ml-2">{{ translate('No') }}</label>
                    </div>
                </div>

                <input type="hidden" name="contains_pfas[0][marketplace_id]" value="{{ env('SPAPI_LWA_MARKETPLACE_ID') }}" />
            </div>
        </div> {{-- Contains PFAS --}}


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
