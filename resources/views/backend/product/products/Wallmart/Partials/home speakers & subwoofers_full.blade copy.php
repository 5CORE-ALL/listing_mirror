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


               <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Category<span
                            class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <div class="row">
                            <div class="col-xxl-12">
                                <select class="form-control aiz-selectpicker" id="productType" name="productType"
                                    data-live-search="true">
                                    @if(isset($productType))
                                    {{ $productType }}
                                    @endif
                                    <option value="" {{ !isset($productType) ? 'selected' : '' }}>Select</option>
                                    <option value="speaker_amplifier_stand" @selected(isset($productType) && $productType == 'speaker_amplifier_stand')>Speaker Amplifier Stand</option>
                                    <option value="Microphone Stands & Booms" @selected(isset($productType) && $productType == 'Microphone Stands & Booms')>Microphone Stand</option>                                        
                                    <option value="Adhesive Tapes" @selected(isset($productType) && $productType == 'Adhesive Tapes')>Adhesive Tapes</option>
                                    <option value="Microphone" @selected(isset($productType) && $productType == 'Microphone')>Microphone</option>
                                    <option value="Home Speakers & Subwoofers" @selected(isset($productType) && $productType == 'Home Speakers & Subwoofers')>Home Speakers & Subwoofers</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>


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
                                    name="MPItem[0][Orderable][productIdentifiers][productId]"  value="#"/>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- SKU --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">SKU <span
                            class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control" name="MPItem[0][Orderable][sku]" />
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
                            name="MPItem[0][Visible][Home Speakers & Subwoofers][productName]" required/>
                    </div>
                </div>

                {{-- Site Description --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Site
                        Description <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <textarea class="form-control" rows="3" name="MPItem[0][Visible][Home Speakers & Subwoofers][shortDescription]" required></textarea>
                    </div>
                </div>

                {{-- Key Features --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Key
                        Features<span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <div id="bulletpoint_container">
                            <textarea class="form-control bullet_point my-1" rows="3" name="MPItem[0][Visible][Home Speakers & Subwoofers][keyFeatures][]"
                                required placeholder="Key Features 1"></textarea>
                            <textarea class="form-control bullet_point my-1" rows="3" name="MPItem[0][Visible][Home Speakers & Subwoofers][keyFeatures][]"
                                required placeholder="Key Features 2"></textarea>
                            {{-- <textarea class="form-control" rows="3" name="MPItem[0][Visible][Home Speakers & Subwoofers][keyFeatures][2]"
                                required></textarea>
                            <textarea class="form-control" rows="3" name="MPItem[0][Visible][Home Speakers & Subwoofers][keyFeatures][3]"
                                required></textarea>
                            <textarea class="form-control" rows="3" name="MPItem[0][Visible][Home Speakers & Subwoofers][keyFeatures][4]"
                                required></textarea> --}}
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
                        <input type="text" class="form-control " name="MPItem[0][Visible][Home Speakers & Subwoofers][brand]"
                            required value="5 CORE" />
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
                            name="MPItem[0][Visible][Home Speakers & Subwoofers][condition]" data-live-search="true" required>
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
                    <div class="col-md-6">
                        <label class="col-xxl-12 px-0 col-from-label fs-13 font-weight-bold" style="color:red">Main
                            Image of Product <span class="text-danger">*</span></label>
                        <div class="input-group" data-toggle="aizuploader" data-type="image" data-multiple="false">
                            <div class="input-group-prepend">
                                <div class="input-group-text bg-soft-secondary font-weight-medium">
                                    {{ translate('Browse') }}</div>
                            </div>
                            <div class="form-control file-amount">{{ translate('Choose File') }}</div>
                            <input type="hidden" name="MPItem[0][Visible][Home Speakers & Subwoofers][mainImageUrl]"
                                value="https://i5.walmartimages.com/asr/e28a7de9-4c42-4e45-9b2b-4178a394b5f3.282d79144e36320865040706e8a9c162.jpeg"
                                class="selected-files">
                        </div>
                        <div class="file-preview box sm">
                        </div>
                        <small
                            class="text-muted">{{ translate('Main image of the item - File Format: JPEG (.jpg). Recommended Pixel Dimensions: 2200px x 2200px. Minimum Pixel Dimensions for Zoom 1500px x 1500px. Resolution: 300 ppi. Maximum file size: 5MB. Aspect Ratio: 1:1 (Square). Recommended File Naming: GTIN-14 digit\nImage URLs should end in an image file type (.jpg) to follow best practices. They must link to a public image file that loads as an image') }}</small>
                    </div>

                    {{-- Secondary Images (3 required) --}}
                    <div class="col-md-6">
                        <label class="col-xxl-12 px-0 col-from-label fs-13 font-weight-bold"
                            style="color:red">Additional Images of Product <span class="text-danger">* (Minimum of 3
                                required)</span></label>
                        <div class="input-group" data-toggle="aizuploader" data-type="image" data-multiple="true">
                            <div class="input-group-prepend">
                                <div class="input-group-text bg-soft-secondary font-weight-medium">
                                    {{ translate('Browse') }}</div>
                            </div>
                            <div class="form-control file-amount">{{ translate('Choose File') }}</div>
                            <input type="hidden" name="MPItem[0][Visible][Home Speakers & Subwoofers][productSecondaryImageURL][]"
                                class="selected-files">
                        </div>
                        <div class="file-preview box sm">
                        </div>
                        <small class="text-muted"><span class="font-weight-bold text-danger">
                            </span>{{ translate('Secondary images of the item - File Format: JPEG (.jpg). Recommended Pixel Dimensions: 2200px x 2200px. Minimum Pixel Dimensions for Zoom 1500px x 1500px. Resolution: 300 ppi. Maximum file size: 5MB. Aspect Ratio: 1:1 (Square). Recommended File Naming: GTIN-14 digit\nImage URLs should end in an image file type (.jpg) to follow best practices. They must link to a public image file that loads as an image') }}</small>

                        {{-- <input type="hidden"
                                name="MPItem[0][Visible][Home Speakers & Subwoofers][productSecondaryImageURL][]" value="https://i5.walmartimages.com/asr/e2e15187-1913-4bf7-b255-4a590a7b246c.a9dbc9fd4983737ed9d59864cdb04c20.jpeg"
                                class="selected-files">
                                <input type="hidden"
                                name="MPItem[0][Visible][Home Speakers & Subwoofers][productSecondaryImageURL][1]" value="https://i5.walmartimages.com/asr/2ff78675-5e28-4f4b-8d03-3f495225e851.7983410062504a8c6df966d880eff33f.jpeg"
                                class="selected-files">
                                <input type="hidden"
                                name="MPItem[0][Visible][Home Speakers & Subwoofers][productSecondaryImageURL][2]" value="https://i5.walmartimages.com/asr/e786deb2-e810-48c9-864f-6678fda2a28a.23c2f2e878b99258b80008cc48ec9784.jpeg"
                                class="selected-files">
                                <input type="hidden"
                                name="MPItem[0][Visible][Home Speakers & Subwoofers][productSecondaryImageURL][3]" value="https://i5.walmartimages.com/asr/84c21430-893a-4522-a2a6-21ef775b2db7.a5477bf532cc07f09309cb18909ae03f.jpeg"
                                class="selected-files"> --}}
                        {{-- <input type="hidden"
                                name="MPItem[0][Visible][Home Speakers & Subwoofers][productSecondaryImageURL][]" value="https://i5.walmartimages.com/asr/e2e15187-1913-4bf7-b255-4a590a7b246c.a9dbc9fd4983737ed9d59864cdb04c20.jpeg"
                                class="selected-files">
                                <input type="hidden"
                                name="MPItem[0][Visible][Home Speakers & Subwoofers][productSecondaryImageURL][]" value="https://i5.walmartimages.com/asr/2ff78675-5e28-4f4b-8d03-3f495225e851.7983410062504a8c6df966d880eff33f.jpeg"
                                class="selected-files">
                                <input type="hidden"
                                name="MPItem[0][Visible][Home Speakers & Subwoofers][productSecondaryImageURL][]" value="https://i5.walmartimages.com/asr/e786deb2-e810-48c9-864f-6678fda2a28a.23c2f2e878b99258b80008cc48ec9784.jpeg"
                                class="selected-files">
                                <input type="hidden"
                                name="MPItem[0][Visible][Home Speakers & Subwoofers][productSecondaryImageURL][]" value="https://i5.walmartimages.com/asr/84c21430-893a-4522-a2a6-21ef775b2db7.a5477bf532cc07f09309cb18909ae03f.jpeg"
                                class="selected-files"> --}}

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
                        <input type="number" class="form-control" name="MPItem[0][Orderable][price]" required   step="0.01" min="0.01"/>
                    </div>
                </div>
                {{-- Selling Price --}}


                {{-- ShippingWeight --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Shipping
                        Weight (lbs)<span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <input type="number" class="form-control" name="MPItem[0][Orderable][ShippingWeight]"
                            required />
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


        <div class="tab-pane fade" id="inventory" role="tabpanel" aria-labelledby="inventory-tab">
            <div class="bg-white"></div>
        </div>
        <!-- Offer Tab -->
        <div class="tab-pane fade" id="offer" role="tabpanel" aria-labelledby="offer-tab">
            <div class="bg-white">
                {{-- <label class="col-xxl-12 p-0 pb-4 col-from-label fs-13 font-weight-bold">Required for
                    visibility</label> --}}

                 {{-- Count Per Pack --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Count Per
                        Pack </label>
                    <div class="col-xxl-9">
                        <input type="number" class="form-control"
                            name="MPItem[0][Visible][Home Speakers & Subwoofers][countPerPack]" value="2" />
                    </div>
                </div>
                {{-- Count Per Pack --}}

                {{-- Prop 65 --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Is Prop 65
                        Warning Required</label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker"
                            name="MPItem[0][Visible][Home Speakers & Subwoofers][isProp65WarningRequired]" required>
                            <option value="No" selected>No</option>
                            <option value="Yes">Yes</option>
                        </select>
                    </div>
                </div>
                {{-- Prop 65 --}}

                {{-- Assembled Product Depth --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Assembled
                        Product Depth <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <div class="row">
                            <div class="col-xxl-9 pl-0">
                                <input type="number" class="form-control"
                                    name="MPItem[0][Visible][Home Speakers & Subwoofers][assembledProductLength][measure]" step="0.01" min="0.01" />
                            </div>
                            <div class="col-xxl-3 pr-0">
                                <select class="form-control aiz-selectpicker"
                                    name="MPItem[0][Visible][Home Speakers & Subwoofers][assembledProductLength][unit]">
                                    <option value="" default>Select</option>
                                    <option value="in">in</option>
                                    <option value="ft">ft</option>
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
                                    name="MPItem[0][Visible][Home Speakers & Subwoofers][assembledProductHeight][measure]" step="0.01" min="0.01"/>
                            </div>
                            <div class="col-xxl-3 pr-0">
                                <select class="form-control aiz-selectpicker"
                                    name="MPItem[0][Visible][Home Speakers & Subwoofers][assembledProductHeight][unit]">
                                    <option value="" default>Select</option>
                                    <option value="in">in</option>
                                    <option value="ft">ft</option>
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
                                <input type="number" class="form-control"
                                    name="MPItem[0][Visible][Home Speakers & Subwoofers][assembledProductWeight][measure]" step="0.01" min="0.01" />
                            </div>
                            <div class="col-xxl-3 pr-0">
                                <select class="form-control aiz-selectpicker"
                                    name="MPItem[0][Visible][Home Speakers & Subwoofers][assembledProductWeight][unit]">
                                    <option value="" default>Select</option>
                                    <option value="lb">lb</option>
                                    <option value="oz">oz</option>
                                    <option value="g">g</option>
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
                                <input type="number" class="form-control"
                                    name="MPItem[0][Visible][Home Speakers & Subwoofers][assembledProductWidth][measure]" step="0.01" min="0.01" />
                            </div>
                            <div class="col-xxl-3 pr-0">
                                <select class="form-control aiz-selectpicker"
                                    name="MPItem[0][Visible][Home Speakers & Subwoofers][assembledProductWidth][unit]">
                                    <option value="" default>Select</option>
                                    <option value="in">in</option>
                                    <option value="ft">ft</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                 {{-- Has NRTL Listing Certification --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Has NRTL Listing Certification</label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker"
                            name="MPItem[0][Visible][Home Speakers & Subwoofers][has_nrtl_listing_certification]" required>
                            <option value="No" selected>No</option>
                            <option value="Yes">Yes</option>
                        </select>
                    </div>
                </div>
                {{-- Has NRTL Listing Certification --}}

                {{-- Has Written Warranty --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Has Written
                        Warranty <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker"
                            name="MPItem[0][Visible][Home Speakers & Subwoofers][has_written_warranty]" required>
                            <option value="No" selected>No</option>
                            <option value="Yes - Warranty Text">Yes - Warranty Text</option>
                            <option value="Yes - Warranty URL">Yes - Warranty URL</option>
                        </select>
                    </div>
                </div>
                {{-- Has Written Warranty --}}


                {{-- Home Speaker & Subwoofer Type --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Home Speaker & Subwoofer Type <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker"
                            name="MPItem[0][Visible][Home Speakers & Subwoofers][home_speaker_and_subwoofer_type]" required>
                            <option value="">Select</option>
                            <option value="Bookshelf Speakers">Bookshelf Speakers</option>
                            <option value="Center Channel Speakers">Center Channel Speakers</option>
                            <option value="Floorstanding Speakers">Floorstanding Speakers</option>
                            <option value="In Ceiling Speakers">In Ceiling Speakers</option>
                            <option value="In Wall Speakers">In Wall Speakers</option>
                            <option value="Marine Speakers">Marine Speakers</option>
                            <option value="Rear Speakers">Rear Speakers</option>
                            <option value="Rock Speakers">Rock Speakers</option>
                            <option value="Satellite Speakers">Satellite Speakers</option>
                            <option value="Sound Bars">Sound Bars</option>
                            <option value="Stereo Speakers">Stereo Speakers</option>
                            <option value="Subwoofers">Subwoofers</option>
                            <option value="Surround Sound Speakers">Surround Sound Speakers</option>
                            <option value="Tower Speakers">Tower Speakers</option>
                            <option value="Tweeters">Tweeters</option>
                            <option value="Wall Mount Speakers">Wall Mount Speakers</option>
                            <option value="Woofers">Woofers</option>
                        </select>
                    </div>
                </div>
                {{-- Home Speaker & Subwoofer Type --}}


                
                    {{-- Inputs/Outputs --}}
<div class="form-group row">
    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Inputs/Outputs</label>
    <div class="col-xxl-9">
        <div class="row">
            <div class="col-xxl-4 pr-0">
                <div class="form-group row">
                    <label class="col-xxl-12 col-from-label fs-13 font-weight-bold" style="color:#002f36;"> Input/Output Direction</label>
                    <div class="col-xxl-12">                                 
                        <select class="form-control aiz-selectpicker" name="MPItem[0][Visible][Home Speakers & Subwoofers][inputsAndOutputs][inputOutputDirection]" >
                          <option value="">Select</option>
                          <option value="Bi-Directional">Bi-Directional</option>
                          <option value="Input">Input</option>
                          <option value="Output">Output</option>                            
                        </select>
                    </div>
                </div> 
            </div>
            <div class="col-xxl-4 pr-0">
                <div class="form-group row">
                    <label class="col-xxl-12 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Input/Output Quantity</label>
                    <div class="col-xxl-12">
                        <input type="text" class="form-control" name="MPItem[0][Visible][Home Speakers & Subwoofers][inputsAndOutputs][inputOutputQuantity]" />
                    </div>
                </div>
            </div>
            <div class="col-xxl-4 pr-0">
                <div class="form-group row">
                    <label class="col-xxl-12 col-from-label fs-13 font-weight-bold" style="color:#002f36;"> Input & Output Type</label>
                    <div class="col-xxl-12">                                 
                        <select class="form-control aiz-selectpicker" name="MPItem[0][Visible][Home Speakers & Subwoofers][inputsAndOutputs][inputOutputType]" >
                            <option value="">Select</option>
                            <option value="180°">180°</option>
                            <option value="2.5 mm">2.5 mm</option>
                            <option value="262°">262°</option>
                            <option value="270°">270°</option>
                            <option value="3 Pin">3 Pin</option>
                            <option value="3.5 mm">3.5 mm</option>
                            <option value="4 Pin">4 Pin</option>
                            <option value="5 Pin">5 Pin</option>
                            <option value="6 Pin">6 Pin</option>
                            <option value="6.5 mm">6.5 mm</option>
                            <option value="7 Pin">7 Pin</option>
                            <option value="8 Pin">8 Pin</option>
                            <option value="Apple 30-pin">Apple 30-pin</option>
                            <option value="BNC">BNC</option>
                            <option value="Banana">Banana</option>
                            <option value="Bluetooth">Bluetooth</option>
                            <option value="Component Video RCA">Component Video RCA</option>
                            <option value="Composite Video RCA">Composite Video RCA</option>
                            <option value="DIN">DIN</option>
                            <option value="DVI">DVI</option>
                            <option value="DisplayPort">DisplayPort</option>
                            <option value="F Connection">F Connection</option>
                            <option value="FireWire">FireWire</option>
                            <option value="HDMI">HDMI</option>
                            <option value="Lightning">Lightning</option>
                            <option value="MIDI">MIDI</option>
                            <option value="Micro DisplayPort">Micro DisplayPort</option>
                            <option value="Micro Mini">Micro Mini</option>
                            <option value="Micro-USB">Micro-USB</option>
                            <option value="Micro-USB Type A">Micro-USB Type A</option>
                            <option value="Micro-USB Type B">Micro-USB Type B</option>
                            <option value="Mini DisplayPort">Mini DisplayPort</option>
                            <option value="Mini XLR">Mini XLR</option>
                            <option value="Mini-DIN">Mini-DIN</option>
                            <option value="Mini-DIN-3">Mini-DIN-3</option>
                            <option value="Mini-DIN-4">Mini-DIN-4</option>
                            <option value="Mini-DIN-6">Mini-DIN-6</option>
                            <option value="Mini-DIN-7">Mini-DIN-7</option>
                            <option value="Mini-DIN-8">Mini-DIN-8</option>
                            <option value="Mini-DIN-9">Mini-DIN-9</option>
                            <option value="Mini-USB">Mini-USB</option>
                            <option value="Mini-USB Type A">Mini-USB Type A</option>
                            <option value="Mini-USB Type B">Mini-USB Type B</option>
                            <option value="Optical">Optical</option>
                            <option value="PCI">PCI</option>
                            <option value="PCI-E">PCI-E</option>
                            <option value="PDN">PDN</option>
                            <option value="PS/2">PS/2</option>
                            <option value="RCA">RCA</option>
                            <option value="RJ">RJ</option>
                            <option value="RJ11(C/W)">RJ11(C/W)</option>
                            <option value="RJ12(C/W)">RJ12(C/W)</option>
                            <option value="RJ13(C/W)">RJ13(C/W)</option>
                            <option value="RJ14(C/W)">RJ14(C/W)</option>
                            <option value="RJ15C">RJ15C</option>
                            <option value="RJ18(C/W)">RJ18(C/W)</option>
                            <option value="RJ21X">RJ21X</option>
                            <option value="RJ25(C/W)">RJ25(C/W)</option>
                            <option value="RJ26X">RJ26X</option>
                            <option value="RJ27X">RJ27X</option>
                            <option value="RJ2MB">RJ2MB</option>
                            <option value="RJ31X">RJ31X</option>
                            <option value="RJ32X">RJ32X</option>
                            <option value="RJ33X">RJ33X</option>
                            <option value="RJ34X">RJ34X</option>
                            <option value="RJ35X">RJ35X</option>
                            <option value="RJ38X">RJ38X</option>
                            <option value="RJ41S">RJ41S</option>
                            <option value="RJ45">RJ45</option>
                            <option value="RJ45S">RJ45S</option>
                            <option value="RJ48C">RJ48C</option>
                            <option value="RJ48S">RJ48S</option>
                            <option value="RJ48X">RJ48X</option>
                            <option value="RJ49C">RJ49C</option>
                            <option value="RJ61X">RJ61X</option>
                            <option value="RJ71C">RJ71C</option>
                            <option value="RJA1X">RJA1X</option>
                            <option value="RJA2X">RJA2X</option>
                            <option value="RJA3X">RJA3X</option>
                            <option value="RS-232">RS-232</option>
                            <option value="SATA">SATA</option>
                            <option value="SCART">SCART</option>
                            <option value="SPDIF">SPDIF</option>
                            <option value="Serial">Serial</option>
                            <option value="T568A">T568A</option>
                            <option value="T568B">T568B</option>
                            <option value="TIA/EIA-568">TIA/EIA-568</option>
                            <option value="TRRS">TRRS</option>
                            <option value="TRS">TRS</option>
                            <option value="TS">TS</option>
                            <option value="Thunderbolt">Thunderbolt</option>
                            <option value="Thunderbolt 3">Thunderbolt 3</option>
                            <option value="Tip Ring Ring Sleeve (TRRS)">Tip Ring Ring Sleeve (TRRS)</option>
                            <option value="USB">USB</option>
                            <option value="USB Type A">USB Type A</option>
                            <option value="USB Type B">USB Type B</option>
                            <option value="USB Type-C">USB Type-C</option>
                            <option value="VGA">VGA</option>
                            <option value="Wireless">Wireless</option>
                            <option value="XLR">XLR</option>
                            <option value="XLR-LNE">XLR-LNE</option>
                            <option value="XLR3">XLR3</option>
                            <option value="XLR4">XLR4</option>
                            <option value="XLR5">XLR5</option>
                            <option value="XLR6">XLR6</option>
                            <option value="XLR7">XLR7</option>
                            <option value="speakON">speakON</option>
                        </select>
                    </div>
                </div> 
            </div>
            
        </div>
    </div>
    </div>
{{-- Inputs/Outputs --}}



   {{-- Manufacturer --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Manufacturer Name</label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control"
                            name="MPItem[0][Visible][Home Speakers & Subwoofers][manufacturer]" />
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
                                    name="MPItem[0][Visible][Home Speakers & Subwoofers][netContent][productNetContentUnit]" required>
                                    <option value="">Select</option>
                                    <option value="Case">Case</option>
                                    <option value="Centiliter">Centiliter</option>
                                    <option value="Centimeter">Centimeter</option>
                                    <option value="Count">Count</option>
                                    <option value="Cubic Foot">Cubic Foot</option>
                                    <option value="Each" selected>Each</option>
                                    <option value="Fluid Ounces">Fluid Ounces</option>
                                    <option value="Foot">Foot</option>
                                    <option value="Gallon">Gallon</option>
                                    <option value="Gram">Gram</option>
                                    <option value="Inch">Inch</option>
                                    <option value="Kilogram">Kilogram</option>
                                    <option value="Liter">Liter</option>
                                    <option value="Meter">Meter</option>
                                    <option value="Milliliter">Milliliter</option>
                                    <option value="Ounce">Ounce</option>
                                    <option value="Pallet/Unit Load">Pallet/Unit Load</option>
                                    <option value="Pint">Pint</option>
                                    <option value="Pound">Pound</option>
                                    <option value="Quart">Quart</option>
                                    <option value="Quart Dry">Quart Dry</option>
                                    <option value="Square Foot">Square Foot</option>
                                    <option value="Yard">Yard</option>
                                </select>
                            </div>
                            <div class="col-xxl-9 pl-0">
                                <input type="number" class="form-control"
                                    name="MPItem[0][Visible][Home Speakers & Subwoofers][netContent][productNetContentMeasure]"
                                    required  step="1" min="1" />
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Net Content --}}


                {{-- Recommended Locations --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Recommended Locations</label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker" name="MPItem[0][Visible][Home Speakers & Subwoofers][recommendedLocations]" multiple >
                            <option value="" >Select</option>
                             <option value="Indoor">Indoor</option>
                            <option value="Indoor and Outdoor">Indoor and Outdoor</option>
                            <option value="Outdoor">Outdoor</option>
                        </select>
                    </div>
                </div>
                {{-- Recommended Locations --}}


            {{-- Target Audience--}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Target Audience</label>
                    <div class="col-xxl-9">
                        <input type="number" class="form-control"
                            name="MPItem[0][Visible][Home Speakers & Subwoofers][targetAudience][]" value=""  />
                    </div>
                </div>
            {{-- Target Audience--}}

                


                

                

                {{-- Small Parts Warnings --}}
                {{-- <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Small Parts
                        Warning Code <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker"
                            name="MPItem[0][Visible][Home Speakers & Subwoofers][smallPartsWarnings][]" multiple required>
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

            <div class="tab-pane fade" id="rtisaboww" role="tabpanel" aria-labelledby="rtisaboww-tab">
                <div class="bg-white">
                    <b>Recommended to improve search and browse on Walmart website</b>

                {{-- Accessories Included--}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Accessories Included</label>
                    <div class="col-xxl-9">
                        <input type="number" class="form-control"
                            name="MPItem[0][Visible][Home Speakers & Subwoofers][accessoriesIncluded][]" value=""  />
                    </div>
                </div>
                {{-- Accessories Included--}}

                {{-- Audio Features  --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Audio Features</label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker" name="MPItem[0][Visible][Home Speakers & Subwoofers][audioFeatures][]" multiple>
                            <option value="" default>Select</option>
                            <option value="Surround Sound">Surround Sound</option>
                        </select>
                    </div>
                </div>
                {{-- Audio Features --}}

                    {{-- California Prop 65 Warning Text --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;"> California Prop 65 Warning Text</label>
                    <div class="col-xxl-9">
                          <input type="number" class="form-control" name="MPItem[0][Visible][Home Speakers & Subwoofers][prop65WarningText]" />
                    </div>
                </div> 
                {{-- California Prop 65 Warning Text --}}


                    {{-- Character --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;"> Character</label>
                    <div class="col-xxl-9">
                          <input type="number" class="form-control" name="MPItem[0][Visible][Home Speakers & Subwoofers][character][]" />
                    </div>
                </div> 
                {{-- Character --}}


                 {{-- Character Group --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;"> Character Group</label>
                    <div class="col-xxl-9">
                          <input type="number" class="form-control" name="MPItem[0][Visible][Home Speakers & Subwoofers][character_group][]" />
                    </div>
                </div> 
                {{-- Character Group --}}

                 {{-- Color --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Color <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control" name="MPItem[0][Visible][Home Speakers & Subwoofers][color]" required />
                    </div>
                </div>
                {{-- Color --}}

                {{-- Color Category--}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;"> Color Category</label>
                    <div class="col-xxl-9">                                 
                        <select class="form-control aiz-selectpicker" name="MPItem[0][Visible][Home Speakers & Subwoofers][colorCategory]" multiple>
                            <option value="">Select</option>
                            <option value="Blue">Blue</option>
<option value="Brown">Brown</option>
<option value="Gold">Gold</option>
<option value="Gray">Gray</option>
<option value="Purple">Purple</option>
<option value="Clear">Clear</option>
<option value="Yellow">Yellow</option>
<option value="Off-White">Off-White</option>
<option value="Multicolor">Multicolor</option>
<option value="Black">Black</option>
<option value="Beige">Beige</option>
<option value="Pink">Pink</option>
<option value="Orange">Orange</option>
<option value="Green">Green</option>
<option value="White">White</option>
<option value="Red">Red</option>
<option value="Silver">Silver</option>
<option value="Bronze">Bronze</option>
                        </select>
                    </div>
                </div> 
                {{-- Color Category--}}
                

  {{-- Compatible Devices --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Compatible Devices</label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control" name="MPItem[0][Visible][Home Speakers & Subwoofers][compatibleDevices][]"   />
                    </div>
                </div>
                {{-- Compatible Devices --}}

{{-- Cone Composition --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Cone Composition</label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control" name="MPItem[0][Visible][Home Speakers & Subwoofers][cone_composition][]"   />
                    </div>
                </div>
                {{-- Cone Composition --}}


  {{-- Electronics Feature --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;"> Electronics Feature</label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker" name="MPItem[0][Visible][Home Speakers & Subwoofers][electronics_feature][]" multiple>
                            <option value="">Select</option>
                            <option value="Low Profile">Low Profile</option>
                            <option value="Built-In Amplifier">Built-In Amplifier</option>
                            <option value="Up Firing">Up Firing</option>
                            <option value="Pulse Lighting">Pulse Lighting</option>
                        </select>
                    </div>
                </div> 
                {{-- Electronics Feature --}}


                {{-- Impedance --}}
<div class="form-group row">
    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Impedance</label>
    <div class="col-xxl-9">
        <div class="row">
            <div class="col-xxl-9 pr-0">
                <input type="number" class="form-control" name="MPItem[0][Visible][Home Speakers & Subwoofers][impedance][measure]">
            </div>
            <div class="col-xxl-3 pl-0">                                
                <select class="form-control aiz-selectpicker" name="MPItem[0][Visible][Home Speakers & Subwoofers][impedance][unit]" >
                    <option value="">Select</option>
                    <option value="Hz">Hz</option>
                    <option value="kHz">kHz</option>
                </select>                
                </div>
            </div>
        </div>
    </div>
{{-- {{-- Impedance --}}

{{-- Is Smart --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;"> Is Smart</label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker" name="MPItem[0][Visible][Home Speakers & Subwoofers][isSmart]">
                            <option value="">Select</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>                            
                        </select>
                    </div>
                </div> 
                {{-- Is Smart --}}


                
                {{-- Manufacture Part Number --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Manufacturer Part Number </label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control"
                            name="MPItem[0][Visible][Home Speakers & Subwoofers][manufacturerPartNumber]"  required/>
                    </div>
                </div>
                {{-- Manufacture Part Number --}}

                 {{-- Maximum Frequency Response --}}
<div class="form-group row">
    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Maximum Frequency Response</label>
    <div class="col-xxl-9">
        <div class="row">
            <div class="col-xxl-9 pr-0">
                <input type="number" class="form-control" name="MPItem[0][Visible][Home Speakers & Subwoofers][maximum_frequency_response][measure]">
            </div>
            <div class="col-xxl-3 pl-0">                                
                <select class="form-control aiz-selectpicker" name="MPItem[0][Visible][Home Speakers & Subwoofers][maximum_frequency_response][unit]" >
                    <option value="">Select</option>
                    <option value="Hz">Hz</option>
                </select>                
                </div>
            </div>
        </div>
    </div>
 {{-- Maximum Frequency Response --}}

     {{-- Minimum Frequency Response --}}
<div class="form-group row">
    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Minimum Frequency Response</label>
    <div class="col-xxl-9">
        <div class="row">
            <div class="col-xxl-9 pr-0">
                <input type="number" class="form-control" name="MPItem[0][Visible][Home Speakers & Subwoofers][minimum_frequency_response][measure]">
            </div>
            <div class="col-xxl-3 pl-0">                                
                <select class="form-control aiz-selectpicker" name="MPItem[0][Visible][Home Speakers & Subwoofers][minimum_frequency_response][unit]" >
                    <option value="">Select</option>
                    <option value="Hz">Hz</option>
                </select>                
                </div>
            </div>
        </div>
    </div>
 {{-- Minimum Frequency Response --}}

  {{-- Model Name --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Model Name</label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control"
                            name="MPItem[0][Visible][Home Speakers & Subwoofers][modelName]"  />
                    </div>
                </div>
                {{-- Model Name --}}


                 {{-- Model Number --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Model
                        Number </label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control"
                            name="MPItem[0][Visible][Home Speakers & Subwoofers][modelNumber]"  />
                    </div>
                </div>
                {{-- Model Number --}}


{{-- Multipack Quantity --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Multipack
                        Quantity</label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control"
                            name="MPItem[0][Visible][Home Speakers & Subwoofers][multipackQuantity]"  />
                    </div>
                </div>
                {{-- Multipack Quantity --}}

{{-- Net Content Statement --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Net Content
                        Statement</label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control"
                            name="MPItem[0][Visible][Home Speakers & Subwoofers][netContentStatement]"  />
                    </div>
                </div>
                {{-- Net Content Statement --}}


                

                {{-- NRTL Information --}}
                <div class="form-group row">
    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">NRTL Information</label>
    <div class="col-xxl-9">
        <div class="row">
            <div class="col-xxl-9 pr-0">
                <input type="number" class="form-control" name="MPItem[0][Visible][Home Speakers & Subwoofers][nrtl_information][nrtl_test_standard][]">
            </div>
            <div class="col-xxl-3 pl-0">                                
                <select class="form-control aiz-selectpicker" name="MPItem[0][Visible][Home Speakers & Subwoofers][nrtl_information][nrtl_organization][]" >
                    <option value="">Select</option>
                    <option value="Bay Area Compliance Laboratories">Bay Area Compliance Laboratories</option>
                    <option value="Bureau Veritas Consumer Products Services (BVCPS)">Bureau Veritas Consumer Products Services (BVCPS)</option>
                    <option value="CSA Group Testing and Certification">CSA Group Testing and Certification</option>
                    <option value="DEKRA Certification">DEKRA Certification</option>
                    <option value="Element Materials Technology Portland-Evergreen Inc">Element Materials Technology Portland-Evergreen Inc</option>
                    <option value="Eurofins Electrical and Electronic Testing NA">Eurofins Electrical and Electronic Testing NA</option>
                    <option value="FM Approvals">FM Approvals</option>
                    <option value="International Association of Plumbing and Mechanical Officials EGS (IAPMO)">International Association of Plumbing and Mechanical Officials EGS (IAPMO)</option>
                    <option value="Intertek Testing Services NA (ITSNA)">Intertek Testing Services NA (ITSNA)</option>
                    <option value="LabTest Certification">LabTest Certification</option>
                    <option value="NSF International (NSF)">NSF International (NSF)</option>
                    <option value="Nemko North America (NNA)">Nemko North America (NNA)</option>
                    <option value="QAI Laboratories (QAI)">QAI Laboratories (QAI)</option>
                    <option value="QPS Evaluation Services">QPS Evaluation Services</option>
                    <option value="SGS North America">SGS North America</option>
                    <option value="SolarPTL">SolarPTL</option>
                    <option value="Southwest Research Institute">Southwest Research Institute</option>
                    <option value="TUV Rheinland of North America">TUV Rheinland of North America</option>
                    <option value="TUV SUD America">TUV SUD America</option>
                    <option value="TUV SUD Product Services GmbH">TUV SUD Product Services GmbH</option>
                    <option value="UL LLC">UL LLC</option>
                </select>                
                </div>
            </div>
        </div>
    </div>
              
                {{-- NRTL Information --}}

    {{-- Number of Pieces --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Number of
                        Pieces</label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control" name="MPItem[0][Visible][Home Speakers & Subwoofers][pieceCount]"
                             />
                    </div>
                </div>
                {{-- Number of Pieces --}}


                {{-- Number of Speakers --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Number of Speakers</label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control" name="MPItem[0][Visible][Home Speakers & Subwoofers][numberOfSpeakers]"
                             />
                    </div>
                </div>
                {{-- Number of Speakers --}}

                    {{-- Occasion --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Occasion</label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control" name="MPItem[0][Visible][Home Speakers & Subwoofers][occasion][]"
                             />
                    </div>
                </div>
                {{-- Occasion --}}

                

 {{-- Impedance --}}
<div class="form-group row">
    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Impedance</label>
    <div class="col-xxl-9">
        <div class="row">
            <div class="col-xxl-9 pr-0">
                <input type="number" class="form-control" name="MPItem[0][Visible][Home Speakers & Subwoofers][impedance][measure]">
            </div>
            <div class="col-xxl-3 pl-0">                                
                <select class="form-control aiz-selectpicker" name="MPItem[0][Visible][Home Speakers & Subwoofers][impedance][unit]" >
                    <option value="">Select</option>
                    <option value="Hz">Hz</option>
                    <option value="kHz">kHz</option>
                </select>                
                </div>
            </div>
        </div>
    </div>
{{-- {{-- Impedance --}}



                {{-- Base Style --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;"> Base Style</label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker" name="MPItem[0][Visible][Home Speakers & Subwoofers][base_style]">
                            <option value="">Select</option>
                            <option value="Frame">Frame</option>
                            <option value="Pedestal">Pedestal</option>
                            <option value="Star Base">Star Base</option>
                            <option value="Tripod">Tripod</option>                            
                        </select>
                    </div>
                </div> 
                {{-- Base Style --}}


                  {{-- Battery Size --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;"> Battery Size</label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker" name="MPItem[0][Orderable][batterySize]" >
                            <option value="">Select</option>
                            <option value="18490">18490</option>
<option value="40152">40152</option>
<option value="AAAA">AAAA</option>
<option value="CR2477">CR2477</option>
<option value="25500">25500</option>
<option value="17670">17670</option>
<option value="10180">10180</option>
<option value="CR927">CR927</option>
<option value="9-volt">9-volt</option>
<option value="4.5-volt">4.5-volt</option>
<option value="2CR1/3N">2CR1/3N</option>
<option value="32650">32650</option>
<option value="675">675</option>
<option value="CRV3">CRV3</option>
<option value="10280">10280</option>
<option value="LR932">LR932</option>
<option value="A221">A221</option>
<option value="10440">10440</option>
<option value="Lantern">Lantern</option>
<option value="14500">14500</option>
<option value="CR1620">CR1620</option>
<option value="4SR44">4SR44</option>
<option value="Proprietary Device Specific">Proprietary Device Specific</option>
<option value="CP1">CP1</option>
<option value="AA">AA</option>
<option value="17650">17650</option>
<option value="Duplex">Duplex</option>
<option value="312">312</option>
<option value="CR2450">CR2450</option>
<option value="LR9">LR9</option>
<option value="BR2335">BR2335</option>
<option value="SR58">SR58</option>
<option value="SR59">SR59</option>
<option value="CR1632">CR1632</option>
<option value="SR54">SR54</option>
<option value="SR55">SR55</option>
<option value="SR56">SR56</option>
<option value="SR57">SR57</option>
<option value="2CR5">2CR5</option>
<option value="C">C</option>
<option value="CR2354">CR2354</option>
<option value="CR2050">CR2050</option>
<option value="16650">16650</option>
<option value="SR416">SR416</option>
<option value="BA5800">BA5800</option>
<option value="CR2">CR2</option>
<option value="SR48">SR48</option>
<option value="​1⁄2AA">​1⁄2AA</option>
<option value="SR43">SR43</option>
<option value="SR42">SR42</option>
<option value="SR41">SR41</option>
<option value="SR45">SR45</option>
<option value="SR44">SR44</option>
<option value="SR64">SR64</option>
<option value="38140">38140</option>
<option value="7540">7540</option>
<option value="CR2320">CR2320</option>
<option value="CR2325">CR2325</option>
<option value="CR123A">CR123A</option>
<option value="CR2040">CR2040</option>
<option value="AAA">AAA</option>
<option value="CR2430">CR2430</option>
<option value="18350">18350</option>
<option value="PP9">PP9</option>
<option value="PP8">PP8</option>
<option value="14430">14430</option>
<option value="CR3032">CR3032</option>
<option value="CR1616">CR1616</option>
<option value="18500">18500</option>
<option value="CR1025">CR1025</option>
<option value="CR1220">CR1220</option>
<option value="Sub-C">Sub-C</option>
<option value="DD">DD</option>
<option value="CR1225">CR1225</option>
<option value="630">630</option>
<option value="CR2330">CR2330</option>
<option value="B">B</option>
<option value="F">F</option>
<option value="J">J</option>
<option value="N">N</option>
<option value="6-Volt">6-Volt</option>
<option value="SR60">SR60</option>
<option value="SR63">SR63</option>
<option value="SR62">SR62</option>
<option value="8570">8570</option>
<option value="16340">16340</option>
<option value="SR67">SR67</option>
<option value="SR66">SR66</option>
<option value="SR69">SR69</option>
<option value="SR68">SR68</option>
<option value="CR2032">CR2032</option>
<option value="CR11108">CR11108</option>
<option value="​4⁄5AA">​4⁄5AA</option>
<option value="10">10</option>
<option value="13">13</option>
<option value="A23">A23</option>
<option value="4680">4680</option>
<option value="A27">A27</option>
<option value="SR512">SR512</option>
<option value="LR44">LR44</option>
<option value="CR1130">CR1130</option>
<option value="38120">38120</option>
<option value="14650">14650</option>
<option value="12-Volt">12-Volt</option>
<option value="CR2412">CR2412</option>
<option value="32600">32600</option>
<option value="21700">21700</option>
<option value="CR2025">CR2025</option>
<option value="26800">26800</option>
<option value="D">D</option>
<option value="Assorted">Assorted</option>
<option value="SR731">SR731</option>
<option value="CR2020">CR2020</option>
<option value="LR50">LR50</option>
<option value="LR52">LR52</option>
<option value="5">5</option>
<option value="LR1130">LR1130</option>
<option value="A">A</option>
<option value="17500">17500</option>
<option value="18650">18650</option>
<option value="AC41E">AC41E</option>
<option value="20700">20700</option>
<option value="Double Lantern">Double Lantern</option>
<option value="SR712">SR712</option>
<option value="26650">26650</option>
<option value="26500">26500</option>
<option value="CR2012">CR2012</option>
<option value="CR-P2">CR-P2</option>
<option value="CR2016">CR2016</option>
<option value="CR-V3">CR-V3</option>
<option value="CR1216">CR1216</option>
<option value="SR65">SR65</option>
<option value="14250">14250</option>                     
                        </select>
                    </div>
                </div> 
                {{-- Battery Size --}}


                
               



  {{-- Connector Type --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Connector Type</label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control" name="MPItem[0][Visible][Home Speakers & Subwoofers][connections]" />
                    </div>
                </div>
                {{-- Connector Type --}}




                {{-- Diaphragm Size --}}
<div class="form-group row">
    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Diaphragm Size</label>
    <div class="col-xxl-9">
        <div class="row">
            <div class="col-xxl-9 pr-0">
                <input type="number" class="form-control" name="MPItem[0][Visible][Home Speakers & Subwoofers][diaphragm_size][measure]">
            </div>
            <div class="col-xxl-3 pl-0">                
                <select class="form-control aiz-selectpicker" name="MPItem[0][Visible][Home Speakers & Subwoofers][diaphragm_size][unit]" tabindex="-98">
                    <option value="" default="">Select</option>
                    <option value="in">in</option>
                    <option value="ft">ft</option>
                </select>                
                </div>
            </div>
        </div>
    </div>
{{-- Diaphragm Size --}}



{{-- Frequency Response Range --}}
<div class="form-group row">
    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold">Frequency Response Range</label>
    <div class="col-xxl-9">
        <div class="row">
            <div class="col-xxl-9 pr-0">
                <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Measure</label>
                <input type="number" class="form-control" name="MPItem[0][Visible][Home Speakers & Subwoofers][frequency_response_range][measure]">
            </div>
            <div class="col-xxl-3 pl-0">                
                <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Unit</label>
                <select class="form-control aiz-selectpicker" name="MPItem[0][Visible][Home Speakers & Subwoofers][frequency_response_range][unit]" tabindex="-98">
                    <option value="">Select</option>
                    <option value="Hz">Hz</option>
                    <option value="kHz">kHz</option>
                </select>                
                </div>
            </div>
        </div>
    </div>
{{-- Frequency Response Range --}}






 
                

                {{-- Material --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Material
                        <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control" name="MPItem[0][Visible][Home Speakers & Subwoofers][material][]"
                             required/>
                    </div>
                </div>


                {{-- Maximum Operating Range --}}
<div class="form-group row">
    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Maximum Operating Range</label>
    <div class="col-xxl-9">
        <div class="row">
            <div class="col-xxl-9 pr-0">
                <input type="number" class="form-control" name="MPItem[0][Visible][Home Speakers & Subwoofers][maximum_operating_range][measure]">
            </div>
            <div class="col-xxl-3 pl-0">                                
                <select class="form-control aiz-selectpicker" name="MPItem[0][Visible][Home Speakers & Subwoofers][maximum_operating_range][unit]" tabindex="-98">
                    <option value="">Select</option>
                    <option value="Hz">Hz</option>
                    <option value="kHz">kHz</option>
                </select>                
                </div>
            </div>
        </div>
    </div>
{{-- {{-- Maximum Operating Range --}}


{{-- Maximum Sound Pressure Level --}}
<div class="form-group row">
    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Maximum Sound Pressure Level</label>
    <div class="col-xxl-9">
        <div class="row">
            <div class="col-xxl-9 pr-0">
                <input type="number" class="form-control" name="MPItem[0][Visible][Home Speakers & Subwoofers][maximum_sound_pressure_level][measure]">
            </div>
            <div class="col-xxl-3 pl-0">                                
                <select class="form-control aiz-selectpicker" name="MPItem[0][Visible][Home Speakers & Subwoofers][maximum_sound_pressure_level][unit]" tabindex="-98">
                    <option value="">Select</option>
                    <option value="Hz">Hz</option>
                    <option value="kHz">kHz</option>
                </select>                
                </div>
            </div>
        </div>
    </div>
 {{-- Maximum Sound Pressure Level --}}



     {{-- Microphone Polar Pattern --}}
<div class="form-group row">
    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Microphone Polar Pattern</label>
    <div class="col-xxl-9">
        <div class="row">
            <select class="form-control aiz-selectpicker" name="MPItem[0][Visible][Home Speakers & Subwoofers][microphone_polar_pattern]" tabindex="-98">
                    <option value="">Select</option>
                    <option value="Ambisonic">Ambisonic</option>
                    <option value="Cardioid">Cardioid</option>
                    <option value="Figure-8">Figure-8</option>
                    <option value="Half-Cardioid">Half-Cardioid</option>
                    <option value="Half-Supercardioid">Half-Supercardioid</option>
                    <option value="Hypercardioid">Hypercardioid</option>
                    <option value="Multi-pattern">Multi-pattern</option>
                    <option value="Omnidirectional">Omnidirectional</option>
                    <option value="Subcardioid">Subcardioid</option>
                    <option value="Supercardioid">Supercardioid</option>
                    <option value="Supercardioid/Lobar">Supercardioid/Lobar</option>
               </select>                            
            
            </div>
        </div>
    </div>
{{-- Microphone Polar Pattern --}}


   {{-- Microphone Technology --}}
<div class="form-group row">
    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Microphone Technology</label>
    <div class="col-xxl-9">
        <div class="row">
            <select class="form-control aiz-selectpicker" name="MPItem[0][Visible][Home Speakers & Subwoofers][microphoneTechnology]" tabindex="-98">
                    <option value="">Select</option>
                    <option value="Condenser">Condenser</option>
                    <option value="Condenser Shotgun">Condenser Shotgun</option>
                    <option value="Drum">Drum</option>
                    <option value="Dynamic">Dynamic</option>
                    <option value="Lavalier">Lavalier</option>
                    <option value="Ribbon">Ribbon</option>
                    <option value="Shotgun">Shotgun</option>
                    <option value="Tube">Tube</option>
               </select>                                        
            </div>
        </div>
    </div>
{{-- Microphone Technology --}}



{{-- Microphone Type --}}
<div class="form-group row">
    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Microphone Type</label>
    <div class="col-xxl-9">
        <div class="row">
            <select class="form-control aiz-selectpicker" name="MPItem[0][Visible][Home Speakers & Subwoofers][microphone_type]" tabindex="-98">
                   <option value="">Select</option>
                   <option value="Camera Microphone">Camera Microphone</option>
                   <option value="Corded Live Music Microphone">Corded Live Music Microphone</option>
                   <option value="Corded Microphone">Corded Microphone</option>
                   <option value="Corded Podcasting Microphone">Corded Podcasting Microphone</option>
                   <option value="Corded Recording Microphone">Corded Recording Microphone</option>
                   <option value="Corded Studio Microphone">Corded Studio Microphone</option>
                   <option value="Lapel Microphone">Lapel Microphone</option>
                   <option value="Microphone">Microphone</option>
                   <option value="Microphone Kit">Microphone Kit</option>
                   <option value="Microphone Set">Microphone Set</option>
                   <option value="Podcasting Pack">Podcasting Pack</option>
                   <option value="Streaming Pack">Streaming Pack</option>
                   <option value="Wireless Microphone">Wireless Microphone</option>
                   <option value="Wireless Microphone Kit">Wireless Microphone Kit</option>
                   <option value="Wireless Microphone Set">Wireless Microphone Set</option>
                   <option value="Wireless Mobile Recording Microphone">Wireless Mobile Recording Microphone</option>
                   <option value="Wireless Podcasting Microphone">Wireless Podcasting Microphone</option>
                   <option value="Wireless Recording Microphone">Wireless Recording Microphone</option>
                   <option value="Wireless Studio Microphone">Wireless Studio Microphone</option>
               </select>                                        
            </div>
        </div>
    </div>
{{-- Microphone Type --}}



  {{-- Output Mode --}}
<div class="form-group row">
    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Output Mode</label>
    <div class="col-xxl-9">
         <select class="form-control aiz-selectpicker" name="MPItem[0][Visible][Home Speakers & Subwoofers][output_mode]" tabindex="-98">
                    <option value="">Select</option>
                    <option value="Mono">Mono</option>
                    <option value="Stereo">Stereo</option>
                    <option value="Surround">Surround</option>
                </select>        
        </div>
    </div>
{{-- Output Mode --}}


{{-- Pattern --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold"
                        style="color:#002f36;">Pattern</label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control" name="MPItem[0][Visible][Home Speakers & Subwoofers][pattern]"
                             />
                    </div>
                </div>
                {{-- Pattern --}}

  {{-- Power Type --}}
<div class="form-group row">
    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Power Type</label>
    <div class="col-xxl-9">
         <select class="form-control aiz-selectpicker" name="MPItem[0][Visible][Home Speakers & Subwoofers][output_mode]" multiple>
                    <option value="">Select</option>
                    <option value="Battery">Battery</option>
                    <option value="Corded Electric">Corded Electric</option>
                </select>        
        </div>
    </div>
{{-- Power Type --}}


{{-- Product Line --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Product
                        Line</label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control"
                            name="MPItem[0][Visible][Home Speakers & Subwoofers][productLine][]"  />
                    </div>
                </div>
                {{-- Product Line --}}


                



    {{-- Signal-to-Noise Ratio --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;"> Signal-to-Noise Ratio</label>
                    <div class="col-xxl-9">
                          <input type="number" class="form-control" name="MPItem[0][Visible][Home Speakers & Subwoofers][signal_to_noise_ratio]" />
                    </div>
                </div> 
                {{-- Signal-to-Noise Ratio --}}




             




                
               
                ###
                
   {{-- Capacity --}}
                {{-- <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;"> Capacity</label>
                    <div class="col-xxl-9">
                          <input type="number" class="form-control" name="MPItem[0][Visible][Home Speakers & Subwoofers][capacity]" />
                    </div>
                </div>  --}}
                {{-- Capacity --}}


                  

                


                {{-- Finish --}}
                {{-- <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Finish</label>
                    <div class="col-xxl-9">
                        <input type="number" class="form-control"
                            name="MPItem[0][Visible][Home Speakers & Subwoofers][finish]" value="2" />
                    </div>
                </div> --}}
                {{-- Finish --}}

                
            


                
                   {{-- Maximum Length --}}
{{-- <div class="form-group row">
    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Maximum Length</label>
    <div class="col-xxl-9">
        <div class="row">
            <div class="col-xxl-9 pr-0">
                <input type="number" class="form-control" name="MPItem[0][Visible][Home Speakers & Subwoofers][maximum_length][measure]">
            </div>
            <div class="col-xxl-3 pl-0">                
                <select class="form-control aiz-selectpicker" name="MPItem[0][Visible][Home Speakers & Subwoofers][maximum_length][unit]" tabindex="-98">
                    <option value="" default="">Select</option>
                    <option value="in">in</option>
                </select>                
                </div>
            </div>
        </div>
    </div> --}}
{{-- Maximum Length --}}


                {{-- Microphone Stand & Boom Type --}}
                {{-- <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;"> Microphone Stand & Boom Type</label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker" name="MPItem[0][Orderable][microphone_stand_and_boom_type]" >
                            <option value="">Select</option>
                            <option value="Floor &amp; Table Microphone Stands">Floor &amp; Table Microphone Stands</option>
                            <option value="Microphone Booms">Microphone Booms</option>
                            <option value="Microphone Stands">Microphone Stands</option>
                            <option value="Microphone Stands and Booms">Microphone Stands and Booms</option>
                            <option value="Straight Microphone Stands">Straight Microphone Stands</option>
                        </select>
                    </div>
                </div> --}}
                {{-- Microphone Stand & Boom Type --}}

                
     {{-- Manufacturer --}}
                {{-- <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Manufacturer Name</label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control"
                            name="MPItem[0][Visible][Home Speakers & Subwoofers][manufacturer]" />
                    </div>
                </div> --}}
                
 
                {{-- #### --}}
                </div>
            </div>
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
