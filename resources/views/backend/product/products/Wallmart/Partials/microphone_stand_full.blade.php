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
                                    <option value="Microphones" @selected(isset($productType) && $productType == 'Microphones')>Microphone</option>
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
                                    name="MPItem[0][Orderable][productIdentifiers][productId]" />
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
                            name="MPItem[0][Visible][Microphones][productName]" />
                    </div>
                </div>

                {{-- Site Description --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Site
                        Description <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <textarea class="form-control" rows="3" name="MPItem[0][Visible][Microphones][shortDescription]"
                            required></textarea>
                    </div>
                </div>

                {{-- Key Features --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Key
                        Features<span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <div id="bulletpoint_container">
                            <textarea class="form-control" rows="3" name="MPItem[0][Visible][Microphones][keyFeatures][0]"
                                required></textarea>
                            <textarea class="form-control" rows="3" name="MPItem[0][Visible][Microphones][keyFeatures][1]"
                                required></textarea>
                            <textarea class="form-control" rows="3" name="MPItem[0][Visible][Microphones][keyFeatures][2]"
                                required></textarea>
                            <textarea class="form-control" rows="3" name="MPItem[0][Visible][Microphones][keyFeatures][3]"
                                required></textarea>
                            <textarea class="form-control" rows="3" name="MPItem[0][Visible][Microphones][keyFeatures][4]"
                                required></textarea>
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
                            name="MPItem[0][Visible][Microphones][brand]" required value="5 CORE" />
                    </div>
                </div>

                {{-- Manufacturer --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Manufacturer
                        <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control"
                            name="MPItem[0][Visible][Microphones][manufacturer]" required />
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
                            name="MPItem[0][Visible][Microphones][condition]" data-live-search="true"
                            required>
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
                        <label class="col-xxl-12 px-0 col-from-label fs-13 font-weight-bold" style="color:red">Main Image of Product <span class="text-danger">*</span></label>
                        <div class="input-group" data-toggle="aizuploader" data-type="image" data-multiple="false">
                            <div class="input-group-prepend">
                                <div class="input-group-text bg-soft-secondary font-weight-medium">
                                    {{ translate('Browse') }}</div>
                            </div>
                            <div class="form-control file-amount">{{ translate('Choose File') }}</div>
                            <input type="hidden" name="MPItem[0][Visible][Microphones][mainImageUrl]"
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
                        <label class="col-xxl-12 px-0 col-from-label fs-13 font-weight-bold" style="color:red">Additional Images of Product <span class="text-danger">* (Minimum of 3 required)</span></label>
                        <div class="input-group" data-toggle="aizuploader" data-type="image" data-multiple="true">
                            <div class="input-group-prepend">
                                <div class="input-group-text bg-soft-secondary font-weight-medium">
                                    {{ translate('Browse') }}</div>
                            </div>
                            <div class="form-control file-amount">{{ translate('Choose File') }}</div>
                             <input type="hidden" name="MPItem[0][Visible][Microphones][productSecondaryImageURL][]" class="selected-files">
                        </div>
                        <div class="file-preview box sm">
                        </div>
                        <small class="text-muted"><span class="font-weight-bold text-danger"> </span>{{ translate('Secondary images of the item - File Format: JPEG (.jpg). Recommended Pixel Dimensions: 2200px x 2200px. Minimum Pixel Dimensions for Zoom 1500px x 1500px. Resolution: 300 ppi. Maximum file size: 5MB. Aspect Ratio: 1:1 (Square). Recommended File Naming: GTIN-14 digit\nImage URLs should end in an image file type (.jpg) to follow best practices. They must link to a public image file that loads as an image') }}</small>
                       
                            {{-- <input type="hidden"
                                name="MPItem[0][Visible][Microphones][productSecondaryImageURL][]" value="https://i5.walmartimages.com/asr/e2e15187-1913-4bf7-b255-4a590a7b246c.a9dbc9fd4983737ed9d59864cdb04c20.jpeg"
                                class="selected-files">
                                <input type="hidden"
                                name="MPItem[0][Visible][Microphones][productSecondaryImageURL][1]" value="https://i5.walmartimages.com/asr/2ff78675-5e28-4f4b-8d03-3f495225e851.7983410062504a8c6df966d880eff33f.jpeg"
                                class="selected-files">
                                <input type="hidden"
                                name="MPItem[0][Visible][Microphones][productSecondaryImageURL][2]" value="https://i5.walmartimages.com/asr/e786deb2-e810-48c9-864f-6678fda2a28a.23c2f2e878b99258b80008cc48ec9784.jpeg"
                                class="selected-files">
                                <input type="hidden"
                                name="MPItem[0][Visible][Microphones][productSecondaryImageURL][3]" value="https://i5.walmartimages.com/asr/84c21430-893a-4522-a2a6-21ef775b2db7.a5477bf532cc07f09309cb18909ae03f.jpeg"
                                class="selected-files"> --}}
                            {{-- <input type="hidden"
                                name="MPItem[0][Visible][Microphones][productSecondaryImageURL][]" value="https://i5.walmartimages.com/asr/e2e15187-1913-4bf7-b255-4a590a7b246c.a9dbc9fd4983737ed9d59864cdb04c20.jpeg"
                                class="selected-files">
                                <input type="hidden"
                                name="MPItem[0][Visible][Microphones][productSecondaryImageURL][]" value="https://i5.walmartimages.com/asr/2ff78675-5e28-4f4b-8d03-3f495225e851.7983410062504a8c6df966d880eff33f.jpeg"
                                class="selected-files">
                                <input type="hidden"
                                name="MPItem[0][Visible][Microphones][productSecondaryImageURL][]" value="https://i5.walmartimages.com/asr/e786deb2-e810-48c9-864f-6678fda2a28a.23c2f2e878b99258b80008cc48ec9784.jpeg"
                                class="selected-files">
                                <input type="hidden"
                                name="MPItem[0][Visible][Microphones][productSecondaryImageURL][]" value="https://i5.walmartimages.com/asr/84c21430-893a-4522-a2a6-21ef775b2db7.a5477bf532cc07f09309cb18909ae03f.jpeg"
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
                        <input type="number" class="form-control" name="MPItem[0][Orderable][price]" required />
                    </div>
                </div>
                {{-- Selling Price --}}


                {{-- ShippingWeight --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Shipping
                        Weight<span class="text-danger">*</span></label>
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

        <!-- Offer Tab -->
        <div class="tab-pane fade" id="offer" role="tabpanel" aria-labelledby="offer-tab">
            <div class="bg-white">
                <label class="col-xxl-12 p-0 pb-4 col-from-label fs-13 font-weight-bold">Required for
                    visibility</label>

                {{-- Prop 65 --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Is Prop 65
                        Warning Required</label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker"
                            name="MPItem[0][Visible][Microphones][isProp65WarningRequired]" required>
                            <option value="No" selected>No</option>
                            <option value="Yes">Yes</option>
                        </select>
                    </div>
                </div>
                
                 {{-- Color --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Color
                        <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control"
                            name="MPItem[0][Visible][Microphones][color]" required />
                    </div>
                </div>


                 {{-- Has Written Warranty --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Has Written
                        Warranty <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker"
                            name="MPItem[0][Visible][Microphones][has_written_warranty]" required>
                            <option value="No" selected>No</option>
                            <option value="Yes - Warranty Text">Yes - Warranty Text</option>
                            <option value="Yes - Warranty URL">Yes - Warranty URL</option>
                        </select>
                    </div>
                </div>



                {{-- Manufacture Part Number --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Manufacturer
                        Part Number <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control"
                            name="MPItem[0][Visible][Adhesive Tapes][manufacturerPartNumber]" required />
                    </div>
                </div>
                {{-- Manufacture Part Number --}}


                 {{-- Material --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Material
                        <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control"
                            name="MPItem[0][Visible][Microphones][material][]" required />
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
                                    name="MPItem[0][Visible][Microphones][netContent][productNetContentUnit]"
                                    required>
                                    <option value="Count" selected>Count</option>
                                    <option value="Pound">Pound</option>
                                    <!-- Add others as needed -->
                                </select>
                            </div>
                            <div class="col-xxl-9 pl-0">
                                <input type="number" class="form-control"
                                    name="MPItem[0][Visible][Microphones][netContent][productNetContentMeasure]"
                                    required />
                            </div>
                        </div>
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
                                    name="MPItem[0][Visible][Microphones][assembledProductLength][measure]" />
                            </div>
                            <div class="col-xxl-3 pr-0">
                                <select class="form-control aiz-selectpicker"
                                    name="MPItem[0][Visible][Microphones][assembledProductLength][unit]">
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
                                    name="MPItem[0][Visible][Microphones][assembledProductHeight][measure]" />
                            </div>
                            <div class="col-xxl-3 pr-0">
                                <select class="form-control aiz-selectpicker"
                                    name="MPItem[0][Visible][Microphones][assembledProductHeight][unit]">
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
                                    name="MPItem[0][Visible][Microphones][assembledProductWeight][measure]" />
                            </div>
                            <div class="col-xxl-3 pr-0">
                                <select class="form-control aiz-selectpicker"
                                    name="MPItem[0][Visible][Microphones][assembledProductWeight][unit]">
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
                                    name="MPItem[0][Visible][Microphones][assembledProductWidth][measure]" />
                            </div>
                            <div class="col-xxl-3 pr-0">
                                <select class="form-control aiz-selectpicker"
                                    name="MPItem[0][Visible][Microphones][assembledProductWidth][unit]">
                                    <option value="" default>Select</option>
                                    <option value="in">in</option>
                                    <option value="ft">ft</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

               

                {{-- Count Per Pack --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Count Per
                        Pack
                        <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <input type="number" class="form-control"
                            name="MPItem[0][Visible][Microphones][countPerPack]" value="2"
                            required />
                    </div>
                </div>

               

               

                {{-- Small Parts Warnings --}}
                {{-- <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Small Parts
                        Warning Code <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker"
                            name="MPItem[0][Visible][Microphones][smallPartsWarnings][]" multiple required>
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
