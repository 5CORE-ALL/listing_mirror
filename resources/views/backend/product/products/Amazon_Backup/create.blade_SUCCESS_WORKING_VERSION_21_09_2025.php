@extends('backend.layouts.app')

@section('content')
<style>
    label{color:#232f3e !important;}
    .amazon-menu{min-height: auto;border-bottom: solid 1px #ccc;padding-bottom: 0 !important;overflow: hidden ;}
    .amazon-menu ul li a{font-size: 14px !important;color: #232f3e!important;letter-spacing: 0.9px;line-height: 20px!important;padding-bottom: 15px!important;padding-left: 15px!important;padding-right: 15px!important;border-radius: 0 !important;}
    .amazon-menu ul li a.active {font-weight: 700!important;border-bottom:5px solid #008296 !important;}
</style>
    @php
        CoreComponentRepository::instantiateShopRepository();
        CoreComponentRepository::initializeCache();
    @endphp

    <div class="page-content">
        <div class="aiz-titlebar text-left mt-2 pb-2 px-3 px-md-2rem border-bottom border-gray">
            <div class="row align-items-center">
                <div class="col">
                    <h1 class="h3">{{ translate('Add New Product') }}</h1>
                </div>
                <div class="col">
                    
                </div>
                <div class="col text-right">
                    <a class="btn btn-xs btn-soft-primary" href="javascript:void(0);" onclick="clearTempdata()">
                        {{ translate('Clear Tempdata') }}
                    </a>
                </div>

            </div>
        </div>

        <div class="col-12">
            
            {{-- MENU ITEMS --}}
            <div class="col-12">
                <!-- page side nav -->
            <div class="page-side-nav c-scrollbar-light px-3 py-2 col-12 h-auto w-100 text-center amazon-menu">
                <ul class="nav nav-tabs d-inline-flex border-0 mx-auto" role="tablist" aria-orientation="horizontal">
                    <!-- General -->
                    <li class="nav-item">
                        <a class="nav-link active" id="general-tab" href="#general" data-toggle="tab" data-target="#general"
                            type="button" role="tab" aria-controls="general" aria-selected="true">
                            {{ translate('Product Identity') }}
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" id="description-tab" href="#description" data-toggle="tab"
                            data-target="#description" type="button" role="tab" aria-controls="description"
                            aria-selected="true">
                            {{ translate('Description') }}
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" id="product_details-tab" href="#product_details" data-toggle="tab"
                            data-target="#product_details" type="button" role="tab" aria-controls="product_details"
                            aria-selected="true">
                            {{ translate('Product Details') }}
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" id="offer-tab" href="#offer" data-toggle="tab" data-target="#offer"
                            type="button" role="tab" aria-controls="offer" aria-selected="true">
                            {{ translate('Offer') }}
                        </a>
                    </li>



                    <li class="nav-item">
                        <a class="nav-link" id="safety_compliance-tab" href="#safety_compliance" data-toggle="tab"
                            data-target="#safety_compliance" type="button" role="tab" aria-controls="safety_compliance"
                            aria-selected="true">
                            {{ translate('Safety & Compliance') }}
                        </a>
                    </li>

                    {{-- <li class="nav-item">
                        <a class="nav-link" id="general-tab" href="#general" data-toggle="tab" data-target="#general"
                            type="button" role="tab" aria-controls="general" aria-selected="true">
                            {{ translate('Images') }}
                        </a>
                    </li> --}}


                </ul>
            </div>
            </div>
            {{-- MENU ITEMS --}}

            {{-- TAB ITEMS --}}
            <div class="col-12">
                <!-- tab content -->
            <div class="flex-grow-1 p-sm-3 p-lg-2rem mb-2rem mb-md-0">
                <!-- Error Meassages -->
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="col-12" id="amazon_errors"></div>
                <div class="col-12" id="formData"></div>

                <form id="amazonFormSubmit" action="{{ route('products.amazon.submitDraft') }}" method="post" enctype="multipart/form-data">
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
                                            onchange="findItemName($(this).val())" required="" />
                                    </div>
                                </div>
                                {{-- 1 --}}

                                {{-- product Type --}}
                                <div class="form-group row">
                                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
                                        Product Type <span class="text-danger">*</span></label>
                                    <div class="col-xxl-9">
                                        <input type="text" class="form-control " name="searchbykeyword"
                                            id="searchbykeyword" placeholder="Select Product Type: Search for Category"
                                            onchange="findAmazonkeywords($(this).val())" style="display: none;" />
                                        <select class="form-control aiz-selectpicker" name="productType" id="productType"
                                            data-live-search="true" required>
                                            <option value="">{{ translate('Select Product Type') }}</option>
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
                                        <select class="form-control aiz-selectpicker" name="brand[0][value]"
                                            id="brand" data-live-search="true">
                                            <option value="5 CORE" selected>{{ translate('5 CORE') }}</option>
                                        </select>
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
                                                    id="externally_assigned_product_identifier"
                                                    data-live-search="true" placeholder="Example: UPC">
                                                    <option value="asin">{{ translate('ASIN') }}</option>
                                                    <option value="upc" selected>{{ translate('UPC/EAN/GTIN') }}
                                                    </option>
                                                </select>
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
                                    </div>
                                </div>
                                {{-- Product Description --}}

                                {{-- Bullet Point --}}
                                <div id="bulletpoint_container">
                                    <div class="form-group row">
                                        <label class="col-xxl-3 col-from-label fs-13 font-weight-bold"
                                            style="color:#002f36;">
                                            Bullet Point <span class="text-danger">*</span></label>
                                        <div class="col-xxl-9">
                                            <textarea class="form-control" rows="2" name="bullet_point[0][value]"
                                                placeholder="Example: Breathable Leather Lining" required=""></textarea>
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
                                            <div class="col-md-4">
                                                <div class="input-group" data-toggle="aizuploader" data-type="image"
                                                    data-multiple="false">
                                                    <div class="input-group-prepend">
                                                        <div class="input-group-text bg-soft-secondary font-weight-medium">
                                                            {{ translate('Browse') }}</div>
                                                    </div>
                                                    <div class="form-control file-amount">{{ translate('MAIN') }}</div>
                                                    <input type="hidden"
                                                        name="main_product_image_locator[0][media_location]"
                                                        value="" class="selected-files">
                                                </div>
                                                <div class="file-preview box sm"></div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="input-group" data-toggle="aizuploader" data-type="image"
                                                    data-multiple="false">
                                                    <div class="input-group-prepend">
                                                        <div class="input-group-text bg-soft-secondary font-weight-medium">
                                                            {{ translate('Browse') }}</div>
                                                    </div>
                                                    <div class="form-control file-amount">{{ translate('1') }}</div>
                                                    <input type="hidden"
                                                        name="other_product_image_locator_1[0][media_location]"
                                                        value="" class="selected-files">
                                                </div>
                                                <div class="file-preview box sm"></div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="input-group" data-toggle="aizuploader" data-type="image"
                                                    data-multiple="false">
                                                    <div class="input-group-prepend">
                                                        <div class="input-group-text bg-soft-secondary font-weight-medium">
                                                            {{ translate('Browse') }}</div>
                                                    </div>
                                                    <div class="form-control file-amount">{{ translate('2') }}</div>
                                                    <input type="hidden"
                                                        name="other_product_image_locator_2[0][media_location]"
                                                        value="" class="selected-files">
                                                </div>
                                                <div class="file-preview box sm"></div>
                                            </div>
                                        </div>
                                        <div class="row mt-2">
                                            <div class="col-md-4">
                                                <div class="input-group" data-toggle="aizuploader" data-type="image"
                                                    data-multiple="false">
                                                    <div class="input-group-prepend">
                                                        <div class="input-group-text bg-soft-secondary font-weight-medium">
                                                            {{ translate('Browse') }}</div>
                                                    </div>
                                                    <div class="form-control file-amount">{{ translate('3') }}</div>
                                                    <input type="hidden"
                                                        name="other_product_image_locator_3[0][media_location]"
                                                        value="" class="selected-files">
                                                </div>
                                                <div class="file-preview box sm"></div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="input-group" data-toggle="aizuploader" data-type="image"
                                                    data-multiple="false">
                                                    <div class="input-group-prepend">
                                                        <div class="input-group-text bg-soft-secondary font-weight-medium">
                                                            {{ translate('Browse') }}</div>
                                                    </div>
                                                    <div class="form-control file-amount">{{ translate('4') }}</div>
                                                    <input type="hidden"
                                                        name="other_product_image_locator_4[0][media_location]"
                                                        value="" class="selected-files">
                                                </div>
                                                <div class="file-preview box sm"></div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="input-group" data-toggle="aizuploader" data-type="image"
                                                    data-multiple="false">
                                                    <div class="input-group-prepend">
                                                        <div class="input-group-text bg-soft-secondary font-weight-medium">
                                                            {{ translate('Browse') }}</div>
                                                    </div>
                                                    <div class="form-control file-amount">{{ translate('5') }}</div>
                                                    <input type="hidden"
                                                        name="other_product_image_locator_5[0][media_location]"
                                                        value="" class="selected-files">
                                                </div>
                                                <div class="file-preview box sm"></div>
                                            </div>
                                        </div>
                                        <div class="row mt-2">
                                            <div class="col-md-4">
                                                <div class="input-group" data-toggle="aizuploader" data-type="image"
                                                    data-multiple="false">
                                                    <div class="input-group-prepend">
                                                        <div class="input-group-text bg-soft-secondary font-weight-medium">
                                                            {{ translate('Browse') }}</div>
                                                    </div>
                                                    <div class="form-control file-amount">{{ translate('6') }}</div>
                                                    <input type="hidden"
                                                        name="other_product_image_locator_6[0][media_location]"
                                                        value="" class="selected-files">
                                                </div>
                                                <div class="file-preview box sm"></div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="input-group" data-toggle="aizuploader" data-type="image"
                                                    data-multiple="false">
                                                    <div class="input-group-prepend">
                                                        <div class="input-group-text bg-soft-secondary font-weight-medium">
                                                            {{ translate('Browse') }}</div>
                                                    </div>
                                                    <div class="form-control file-amount">{{ translate('7') }}</div>
                                                    <input type="hidden"
                                                        name="other_product_image_locator_7[0][media_location]"
                                                        value="" class="selected-files">
                                                </div>
                                                <div class="file-preview box sm"></div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="input-group" data-toggle="aizuploader" data-type="image"
                                                    data-multiple="false">
                                                    <div class="input-group-prepend">
                                                        <div class="input-group-text bg-soft-secondary font-weight-medium">
                                                            {{ translate('Browse') }}</div>
                                                    </div>
                                                    <div class="form-control file-amount">{{ translate('8') }}</div>
                                                    <input type="hidden"
                                                        name="other_product_image_locator_8[0][media_location]"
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
                        <div class="tab-pane fade" id="product_details" role="tabpanel"
                            aria-labelledby="product_details-tab">
                            <div class="bg-white">
                                {{-- customizations --}}
                                {{-- <div class="form-group row">
                                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
                                        Customizations</label>
                                    <div class="col-xxl-9">
                                        <b>Does this product have customizations?</b>
                                        <div class="row">
                                            <div class="col-1 radio mar-btm d-flex align-items-center">
                                                <input id="customization_yes" class="customization" type="radio"
                                                    name="customization" value="yes">
                                                <label for="customization_yes"
                                                    class="mb-0 ml-2">{{ translate('Yes') }}</label>
                                            </div>
                                            <div class="col-1 radio mar-btm d-flex align-items-center">
                                                <input id="customization_no" class="customization" type="radio"
                                                    name="customization" value="false" checked>
                                                <label for="customization_no"
                                                    class="mb-0 ml-2">{{ translate('No') }}</label>
                                            </div>
                                        </div>
                                    </div>
                                </div> --}}
                                {{-- customizations --}}

                                {{--  Model Number --}}
                                <div class="form-group row">
                                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
                                        Model Number <span class="text-danger">*</span></label>
                                    <div class="col-xxl-9">
                                        <input type="text" class="form-control " name="model_number[0][value]"
                                            placeholder="Example: RXZER23" required="" />
                                    </div>
                                </div>
                                {{--  Model Number --}}

                                 {{-- manufacturer --}}
                                <div class="form-group row">
                                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
                                        Manufacturer <span class="text-danger">*</span></label>
                                    <div class="col-xxl-9">
                                        <input type="text" class="form-control " name="manufacturer[0][value]"
                                            placeholder="Example: Nike, Procter & Gamble" required="" />
                                    </div>
                                </div>
                                {{-- manufacturer --}}

                                {{-- style --}}
                                <div class="form-group row">
                                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
                                        Style <span class="text-danger">*</span></label>
                                    <div class="col-xxl-9">
                                        <input type="text" class="form-control " name="style[0][value]"
                                            placeholder="Example: Art Deco, Contemporary, Modern" required="" />
                                    </div>
                                </div>
                                {{-- style --}}

                                 {{-- Material --}}
                                <div class="form-group row">
                                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Material <span class="text-danger">*</span></label>
                                    <div class="col-xxl-9">
                                        {{-- <input type="text" class="form-control " name="material[0][value]" placeholder="Example: Cherry, Plastic, Rosewood" required="" /> --}}
                                             <select class="form-control aiz-selectpicker" placeholder="Example: Cherry, Plastic, Rosewood" name="material[0][value]" id="material[0][type]" data-live-search="true" required>
                                                        <option>Select</option>
                                                        <option value="Acrylonitrile Butadiene Styrene (ABS)">Acrylonitrile Butadiene Styrene (ABS)</option>
                                                        <option value="Alloy Steel">Alloy Steel</option>
                                                        <option value="Aluminum">Aluminum</option>
                                                        <option value="Carbon Fiber">Carbon Fiber</option>
                                                        <option value="Cast Iron">Cast Iron</option>
                                                        <option value="Metal">Metal</option>
                                                        <option value="Plastic">Plastic</option>
                                                        <option value="Polycarbonate (PC)">Polycarbonate (PC)</option>
                                                        <option value="Stainless Steel">Stainless Steel</option>
                                                        <option value="Zinc">Zinc</option>
                                                </select>
                                    </div>
                                </div>
                                {{-- Material --}}


                                {{-- TEMPORARY FIELDS TO SINGLE PRODUCT --}}
                                
                                {{--  Part Number --}}
                                <div class="form-group row">
                                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Part Number <span class="text-danger">*</span></label>
                                    <div class="col-xxl-9">
                                        <input type="text" class="form-control " name="part_number[0][value]" placeholder="Example: RIV001" required="" />
                                    </div>
                                </div>
                                {{--  Part Number --}}

                                
                                 {{-- Base Type --}}
                                <div class="form-group row">
                                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Base Type <span class="text-danger">*</span></label>
                                    <div class="col-xxl-9">
                                             <select class="form-control aiz-selectpicker" placeholder="Example: Pedestal" name="base_type[0][value]" id="base_type[0][value]" data-live-search="true" required>
                                                        <option>Select</option>
                                                        <option value="Flat">Flat</option>
                                                        <option value="Tripod">Tripod</option>
                                                </select>
                                    </div>
                                </div>
                                {{-- Base Type --}}
                                
                                
                                {{--  Batteries Included --}}
                                <div class="form-group row">
                                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
                                        Are batteries included?</label>
                                    <div class="col-xxl-9">
                                        <div class="row">
                                            <div class="col-12 radio mar-btm d-flex align-items-center">
                                                <input id="customization_yes" class="customization" type="radio"
                                                    name="batteries_included[0][value]" value="true">
                                                <label for="customization_yes"
                                                    class="mb-0 ml-2">{{ translate('Yes') }}</label>
                                            </div>
                                            <div class="col-12 radio mar-btm d-flex align-items-center">
                                                <input id="customization_no" class="customization" type="radio"
                                                    name="batteries_included[0][value]" value="false" checked>
                                                <label for="customization_no"
                                                    class="mb-0 ml-2">{{ translate('No') }}</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                {{--  Batteries Included --}}

                                
                                
                                {{-- TEMPORARY FIELDS TO SINGLE PRODUCT --}}


                                {{--  Model name --}}
                                {{-- <div class="form-group row">
                                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
                                        Model Name <span class="text-danger">*</span></label>
                                    <div class="col-xxl-9">
                                        <input type="text" class="form-control " name="model_name[0][value]"
                                            placeholder="Example: MacBook Pro" required="" />
                                    </div>
                                </div> --}}
                                {{--  Model name --}}


                               


                                {{-- Fabric Type --}}
                                {{-- <div class="form-group row">
                                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
                                        Fabric Type <span class="text-danger">*</span></label>
                                    <div class="col-xxl-9">
                                        <input type="text" class="form-control " name="fabric_type[0][value]"
                                            placeholder="Example: 60% Cotton, 40% Polyester" required="" />
                                    </div>
                                </div> --}}
                                {{-- Fabric Type --}}

                            </div>
                        </div>

                        <div class="tab-pane fade" id="offer" role="tabpanel" aria-labelledby="offer-tab">
                            <div class="bg-white">
                                {{-- Quantity --}}
                                <div class="form-group row">
                                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
                                        Quantity <span class="text-danger">*</span></label>
                                    <div class="col-xxl-9">
                                        <input type="text" class="form-control "
                                            name="fulfillment_availability[0][quantity]" placeholder="152"
                                            required="" />
                                    </div>
                                </div>
                                {{-- Quantity --}}

                                {{--  Your Price --}}
                                <div class="form-group row">
                                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
                                        Your Price <span class="text-danger">*</span></label>
                                    <div class="col-xxl-9">
                                        <div class="row">
                                            <div class="col-3">
                                                <select class="form-control aiz-selectpicker"
                                                    name="purchasable_offer[0][currency]"
                                                    id="purchasable_offer[0][currency]" data-live-search="true"
                                                    placeholder="Example: New">
                                                    <option value="USD">USD</option>
                                                </select>
                                            </div>
                                            <div class="col-9">
                                                <input type="text" class="form-control "
                                                    name="purchasable_offer[0][our_price][0][schedule][0][value_with_tax]"
                                                    placeholder="Example: 9.00" required="" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                {{--  Your Price --}}

                                {{-- Item Condition --}}
                                <div class="form-group row">
                                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
                                        Item Condition <span class="text-danger">*</span></label>
                                    <div class="col-xxl-9">
                                        <select class="form-control aiz-selectpicker" name="condition_type[0][value]"
                                            id="condition_type" data-live-search="true" placeholder="Example: New">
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
                                                <select class="form-control aiz-selectpicker"
                                                    name="list_price[0][currency]" id="list_price[0][currency]"
                                                    data-live-search="true" placeholder="Example: New">
                                                    <option value="USD">USD</option>
                                                </select>
                                            </div>
                                            <div class="col-9">
                                                <input type="text" class="form-control " name="list_price[0][value]"
                                                    placeholder="Example: 64" required="" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                {{-- List Price --}}

                                {{--  Fulfillment Channel --}}
                                <div class="form-group row">
                                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
                                        Fulfillment Channel <span class="text-danger">*</span></label>
                                    <div class="col-xxl-9">
                                        <div class="row">
                                            <div class="col-12 radio mar-btm d-flex align-items-center p-2">
                                                <input id="customization_yes" class="customization" type="radio"
                                                    name="fulfillment_availability[0][fulfillment_channel_code]"
                                                    value="DEFAULT" checked>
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
                                        <label class="col-xxl-3 col-from-label fs-13 font-weight-bold"
                                            style="color:#002f36;"> Item Package Length <span
                                                class="text-danger">*</span></label>
                                        <div class="col-xxl-9"> <input type="text" class="form-control "
                                                name="item_package_dimensions[0][length][value]" placeholder="Example: 10"
                                                required="" /></div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-xxl-3 col-from-label fs-13 font-weight-bold"
                                            style="color:#002f36;"> Package Length Unit<span
                                                class="text-danger">*</span></label>
                                        <div class="col-xxl-9">
                                            <select class="form-control aiz-selectpicker"
                                                name="item_package_dimensions[0][length][unit]"
                                                id="item_package_dimensions[0][length][unit]" data-live-search="true"
                                                placeholder="Example: New">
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
                                        <label class="col-xxl-3 col-from-label fs-13 font-weight-bold"
                                            style="color:#002f36;"> Item Package Width <span
                                                class="text-danger">*</span></label>
                                        <div class="col-xxl-9"> <input type="text" class="form-control "
                                                name="item_package_dimensions[0][width][value]" placeholder="Example: 10"
                                                required="" /></div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-xxl-3 col-from-label fs-13 font-weight-bold"
                                            style="color:#002f36;"> Package Width Unit<span
                                                class="text-danger">*</span></label>
                                        <div class="col-xxl-9">
                                            <select class="form-control aiz-selectpicker"
                                                name="item_package_dimensions[0][width][unit]"
                                                id="item_package_dimensions[0][width][unit]" data-live-search="true"
                                                placeholder="Example: New">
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
                                        <label class="col-xxl-3 col-from-label fs-13 font-weight-bold"
                                            style="color:#002f36;"> Item Package Height <span
                                                class="text-danger">*</span></label>
                                        <div class="col-xxl-9"> <input type="text" class="form-control "
                                                name="item_package_dimensions[0][height][value]" placeholder="Example: 10"
                                                required="" /></div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-xxl-3 col-from-label fs-13 font-weight-bold"
                                            style="color:#002f36;"> Package Height Unit<span
                                                class="text-danger">*</span></label>
                                        <div class="col-xxl-9">
                                            <select class="form-control aiz-selectpicker"
                                                name="item_package_dimensions[0][height][unit]"
                                                id="item_package_dimensions[0][height][unit]" data-live-search="true"
                                                placeholder="Example: New">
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
                                            name="item_package_weight[0][value]" placeholder="Example: 0.65"
                                            required="" /></div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
                                        Package weight Unit<span class="text-danger">*</span></label>
                                    <div class="col-xxl-9">
                                        <select class="form-control aiz-selectpicker" name="item_package_weight[0][unit]"
                                            id="item_package_weight[0][unit]" data-live-search="true"
                                            placeholder="Example: New">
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
                                        <select class="form-control aiz-selectpicker" name="country_of_origin[0][value]"
                                            id="country_of_origin[0][value]" data-live-search="true"
                                            placeholder="Example: China">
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
                                            <option value="CN">China</option>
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
                                            <option value="US" selected>United States</option>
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
                                    <div class="col-xxl-9"> <input type="text" class="form-control "
                                            name="warranty_description[0][value]"
                                            placeholder="Example: 2 Year Manufacturer" required="" /></div>
                                </div>
                                {{-- Warranty Description --}}

                                {{--  Are batteries required? --}}
                                <div class="form-group row">
                                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
                                        Are batteries required?</label>
                                    <div class="col-xxl-9">
                                        <div class="row">
                                            <div class="col-12 radio mar-btm d-flex align-items-center">
                                                <input id="customization_yes" class="customization" type="radio"
                                                    name="batteries_required[0][value]" value="true">
                                                <label for="customization_yes"
                                                    class="mb-0 ml-2">{{ translate('Yes') }}</label>
                                            </div>
                                            <div class="col-12 radio mar-btm d-flex align-items-center">
                                                <input id="customization_no" class="customization" type="radio"
                                                    name="batteries_required[0][value]" value="false" checked>
                                                <label for="customization_no"
                                                    class="mb-0 ml-2">{{ translate('No') }}</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                {{--  Are batteries required? --}}

                                {{-- Dangerous Goods Regulations --}}
                                <div class="form-group row">
                                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold pr-0"
                                        style="color:#002f36;"> Dangerous Goods Regulations <span
                                            class="text-danger">*</span></label>
                                    <div class="col-xxl-9">
                                        <select class="form-control aiz-selectpicker"
                                            name="supplier_declared_dg_hz_regulation[0][value]"
                                            id="supplier_declared_dg_hz_regulation[0][value]" data-live-search="true"
                                            placeholder="Example: GHS, Storage, Transportation">
                                            <option value="ghs">GHS</option>
                                            <option value="not_applicable" selected>Not Applicable</option>
                                            <option value="other">Other</option>
                                            <option value="storage">Storage</option>
                                            <option value="transportation">Transportation</option>
                                            <option value="unknown">Unknown</option>
                                            <option value="waste">Waste</option>
                                        </select>
                                    </div>
                                </div>
                                {{-- Dangerous Goods Regulations --}}
                                <hr>

                                {{-- Item Weight --}}
                                <div class="row"><label class="col-xxl-3 col-from-label fs-13 font-weight-bold"
                                        style="color:#002f36;">Item Weight</label></div>
                                <div class="form-group row">
                                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold"
                                        style="color:#002f36;">Item Weight <span class="text-danger">*</span></label>
                                    <div class="col-xxl-9"> <input type="text" class="form-control "
                                            name="item_weight[0][value]" placeholder="Example: 0.65" required="" />
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
                                        Item Weight Unit<span class="text-danger">*</span></label>
                                    <div class="col-xxl-9">
                                        <select class="form-control aiz-selectpicker" name="item_weight[0][unit]"
                                            id="item_weight[0][unit]" data-live-search="true"
                                            placeholder="Example: New">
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
                            </div>
                        </div>
                        {{-- Safety & Compliance --}}



                    </div>
                    <hr>
                    <div class="row pt-3">
                        <div class="col-xxl-3">&nbsp;</div>
                        <div class="col-xxl-9">
                            <button type="submit" name="button" value="submit" class="mx-0 btn btn-success w-230px btn-md rounded-2 fs-14 fw-700 shadow-success action-btn" style="background:#138296;border:none;border-radius:0 !important;box-shadow:none !important;">Save</button>
                        </div>
                    </div>
                </form>
            </div>
            </div>
            {{-- TAB ITEMS --}}
            
        </div>
    </div>

@endsection

@section('script')
    <script type="text/javascript">
        const MAX_BULLETS = 10;

        function reindexBulletPoints() {
            const container = document.getElementById('bulletpoint_container');
            const children = container.children;

            for (let i = 0; i < children.length; i++) {
                const div = children[i];
                const label = div.querySelector('label');
                const textarea = div.querySelector('textarea');

                label.innerHTML = `Bullet Point ${i + 1} <span class="text-danger">*</span>`;
                textarea.name = `bullet_point[${i}][value]`;
            }

            // Update button visibility
            updateBulletPointButtons(children.length);
        }

        function addmorebulletpoint() {
            const container = document.getElementById('bulletpoint_container');

            if (container.children.length >= MAX_BULLETS) return;

            const div = document.createElement('div');
            div.className = 'form-group row';

            const label = document.createElement('label');
            label.className = 'col-xxl-3 col-from-label fs-13 font-weight-bold';
            label.style.color = '#002f36';

            const inputDiv = document.createElement('div');
            inputDiv.className = 'col-xxl-9';

            const textarea = document.createElement('textarea');
            textarea.className = 'form-control';
            textarea.placeholder = 'Example: 2 Year Manufacturer';
            textarea.required = true;

            inputDiv.appendChild(textarea);
            div.appendChild(label);
            div.appendChild(inputDiv);
            container.appendChild(div);

            reindexBulletPoints();
        }

        function removelastbulletpoint() {
            const container = document.getElementById('bulletpoint_container');

            if (container.children.length > 1) {
                container.removeChild(container.lastChild);
                reindexBulletPoints(); 
            }
        }

        function updateBulletPointButtons(count) {
            if (count >= MAX_BULLETS) { $("#addmorebulletpoint").hide(); } 
            else { $("#addmorebulletpoint").show(); }

            if (count <= 1) { $("#removelastbulletpoint").hide(); } 
            else { $("#removelastbulletpoint").show(); }
        }

        // Initial event bindings
        document.getElementById('addmorebulletpoint').addEventListener('click', addmorebulletpoint);
        document.getElementById('removelastbulletpoint').addEventListener('click', removelastbulletpoint);

document.getElementById("amazonFormSubmit").addEventListener("submit", function(event) {
    event.preventDefault();
    submitAmazonDraft(this);
});

function submitAmazonDraft(form) {
    // 🔴 Instead of custom build payload → use FormData for multipart
    const formData = new FormData(form);

    $.ajax({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        type: "POST",
        url: form.action,
        data: formData,
        processData: false,   // 🔴 important (don’t process into query string)
        contentType: false,   // 🔴 important (let browser set multipart/form-data boundary)
        success: function(response) {
            console.log(response);
            const container = document.getElementById("amazon_errors");
            container.innerHTML = "";

            if (response.issues && response.issues.length > 0) {
                const ul = document.createElement("ul");
                response.issues.forEach(issue => {
                    const li = document.createElement("li");
                    li.textContent = `${issue.message} (Code: ${issue.code}, Severity: ${issue.severity})`;
                    ul.appendChild(li);
                });
                container.appendChild(ul);
            } else {
                container.textContent = "✅ No issues found";
            }

            if (response.status === 'success') {
                // success पर कुछ action लिखना हो तो यहां करें
            } else {
                console.warn('Unexpected response:', response);
            }
        },
        error: function(xhr) {
            console.error('AJAX error:', xhr.responseText);
        }
    });

    return false;
}

        function findItemName(itemname) {
            if (!itemname || itemname.trim().length === 0) return;
            $.ajax({
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                type: "POST",
                url: '{{ route('products.amazon.findkeyword') }}',
                data: { keyword: itemname },
                success: function(response) {
                    if (response.status === 'success') {
                        let html = '<option value="">Select Product Type</option>';
                        response.options.forEach(function(item) { html += `<option value="${item.value}">${item.label}</option>`; });
                        if (!response.options.length) { $('#searchbykeyword').toggle(); }
                        $('#productType').html(html);
                        AIZ.plugins.bootstrapSelect('refresh');
                    } else { console.warn('Unexpected response:', response); }
                },
                error: function(xhr) { console.error('AJAX error:', xhr.responseText);}
            });
        }

        function findAmazonkeywords(keyword) {
            if (!keyword || keyword.trim().length === 0) return;
            $.ajax({
                headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                type: "POST",
                url: '{{ route('products.amazon.findkeyword') }}',
                data: {keyword: keyword},
                success: function(response) {
                    if (response.status === 'success') {
                        let html = '<option value="">Select Product Type</option>';
                        response.options.forEach(function(item) { html += `<option value="${item.value}">${item.label}</option>`; });
                        if (!response.options.length) { $('#searchbykeyword').hide(); }
                        $('#productType').html(html);
                        AIZ.plugins.bootstrapSelect('refresh');
                    } else { console.warn('Unexpected response:', response); }
                },
                error: function(xhr) { console.error('AJAX error:', xhr.responseText); }
            });
        }


        $(document).ready(function() {
            $('#productType').on('change', function() {
                const productType = $(this).val();
                if (!productType) return;
                $.ajax({
                    headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                    type: "POST",
                    url: '{{ route('products.amazon.getProductSchema') }}',
                    data: {productType},
                    dataType: 'json',
                    success: function(response) { $('#formData').html(response); },
                    error: function(xhr) {
                        console.error('AJAX error:', xhr.responseText);
                    }
                });
            });
        });
    </script>
    @include('partials.product.product_temp_data')
@endsection
