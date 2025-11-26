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
                  {{-- Product Name --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Product Name
                        <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control" name="MPItem[0][Visible][Network Cables][productName]" id="productName" required/>
                    </div>
                </div>


                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Product Type<span
                            class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <div class="row">
                            <div class="col-xxl-12">
                                <select class="form-control aiz-selectpicker" id="productType" name="productType" data-live-search="true"></select>
                            </div>
                        </div>
                    </div>
                </div>


               <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Category<span
                            class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <div class="row">
                            <div class="col-xxl-12">
                                <select class="form-control aiz-selectpicker" id="productTypex" name="productTypex"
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
<option value="Musical Instrument Stands" @selected(isset($productType) && $productType == 'Musical Instrument Stands')>Musical Instrument Stands</option>
<option value="Music Performance Benches & Stools" @selected(isset($productType) && $productType == 'Music Performance Benches & Stools')>Music Performance Benches & Stools</option>
<option value="Music Performance Benches & Stools" @selected(isset($productType) && $productType == 'Music Performance Benches & Stools')>Benches</option>
<option value="Network Cables" @selected(isset($productType) && $productType == 'Network Cables')>Electronic Cables</option>
<option value="Audio Mixers" @selected(isset($productType) && $productType == 'Audio Mixers')>Audio Mixers</option>
<option value="Capos" @selected(isset($productType) && $productType == 'Capos')>Capos</option>
<option value="Megaphones" @selected(isset($productType) && $productType == 'Megaphones')>Megaphones</option>
<option value="Power Cables" @selected(isset($productType) && $productType == 'Power Cables')>Power Cables</option>
<option value="Instrument Power Amplifiers" @selected(isset($productType) && $productType == 'Instrument Power Amplifiers')>Instrument Power Amplifiers</option>
<option value="Bass Drum Pedals" @selected(isset($productType) && $productType == 'Bass Drum Pedals')>Bass Drum Pedals</option>
<option value="Guitar Picks" @selected(isset($productType) && $productType == 'Guitar Picks')>Guitar Picks</option>
<option value="Guitar Picks" @selected(isset($productType) && $productType == 'Guitar Picks')>Guitar Picks</option>
<option value="Musical Instrument Stands" @selected(isset($productType) && $productType == 'Musical Instrument Stands')>Musical Instrument Stands</option>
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

              

                {{-- Site Description --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Site
                        Description <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <textarea class="form-control" rows="3" name="MPItem[0][Visible][Network Cables][shortDescription]" required></textarea>
                    </div>
                </div>

                {{-- Key Features --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Key
                        Features<span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <div id="bulletpoint_container">
                            <textarea class="form-control bullet_point my-1" rows="3" name="MPItem[0][Visible][Network Cables][keyFeatures][]"
                                required placeholder="Key Features 1"></textarea>
                            <textarea class="form-control bullet_point my-1" rows="3" name="MPItem[0][Visible][Network Cables][keyFeatures][]"
                                required placeholder="Key Features 2"></textarea>
                            {{-- <textarea class="form-control" rows="3" name="MPItem[0][Visible][Network Cables][keyFeatures][2]"
                                required></textarea>
                            <textarea class="form-control" rows="3" name="MPItem[0][Visible][Network Cables][keyFeatures][3]"
                                required></textarea>
                            <textarea class="form-control" rows="3" name="MPItem[0][Visible][Network Cables][keyFeatures][4]"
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
                        <input type="text" class="form-control " name="MPItem[0][Visible][Network Cables][brand]"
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
                            name="MPItem[0][Visible][Network Cables][condition]" data-live-search="true" required>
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
                            <input type="hidden" name="MPItem[0][Visible][Network Cables][mainImageUrl]"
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
                            <input type="hidden" name="MPItem[0][Visible][Network Cables][productSecondaryImageURL][]"
                                class="selected-files">
                        </div>
                        <div class="file-preview box sm">
                        </div>
                        <small class="text-muted"><span class="font-weight-bold text-danger">
                            </span>{{ translate('Secondary images of the item - File Format: JPEG (.jpg). Recommended Pixel Dimensions: 2200px x 2200px. Minimum Pixel Dimensions for Zoom 1500px x 1500px. Resolution: 300 ppi. Maximum file size: 5MB. Aspect Ratio: 1:1 (Square). Recommended File Naming: GTIN-14 digit\nImage URLs should end in an image file type (.jpg) to follow best practices. They must link to a public image file that loads as an image') }}</small>

                        {{-- <input type="hidden"
                                name="MPItem[0][Visible][Network Cables][productSecondaryImageURL][]" value="https://i5.walmartimages.com/asr/e2e15187-1913-4bf7-b255-4a590a7b246c.a9dbc9fd4983737ed9d59864cdb04c20.jpeg"
                                class="selected-files">
                                <input type="hidden"
                                name="MPItem[0][Visible][Network Cables][productSecondaryImageURL][1]" value="https://i5.walmartimages.com/asr/2ff78675-5e28-4f4b-8d03-3f495225e851.7983410062504a8c6df966d880eff33f.jpeg"
                                class="selected-files">
                                <input type="hidden"
                                name="MPItem[0][Visible][Network Cables][productSecondaryImageURL][2]" value="https://i5.walmartimages.com/asr/e786deb2-e810-48c9-864f-6678fda2a28a.23c2f2e878b99258b80008cc48ec9784.jpeg"
                                class="selected-files">
                                <input type="hidden"
                                name="MPItem[0][Visible][Network Cables][productSecondaryImageURL][3]" value="https://i5.walmartimages.com/asr/84c21430-893a-4522-a2a6-21ef775b2db7.a5477bf532cc07f09309cb18909ae03f.jpeg"
                                class="selected-files"> --}}
                        {{-- <input type="hidden"
                                name="MPItem[0][Visible][Network Cables][productSecondaryImageURL][]" value="https://i5.walmartimages.com/asr/e2e15187-1913-4bf7-b255-4a590a7b246c.a9dbc9fd4983737ed9d59864cdb04c20.jpeg"
                                class="selected-files">
                                <input type="hidden"
                                name="MPItem[0][Visible][Network Cables][productSecondaryImageURL][]" value="https://i5.walmartimages.com/asr/2ff78675-5e28-4f4b-8d03-3f495225e851.7983410062504a8c6df966d880eff33f.jpeg"
                                class="selected-files">
                                <input type="hidden"
                                name="MPItem[0][Visible][Network Cables][productSecondaryImageURL][]" value="https://i5.walmartimages.com/asr/e786deb2-e810-48c9-864f-6678fda2a28a.23c2f2e878b99258b80008cc48ec9784.jpeg"
                                class="selected-files">
                                <input type="hidden"
                                name="MPItem[0][Visible][Network Cables][productSecondaryImageURL][]" value="https://i5.walmartimages.com/asr/84c21430-893a-4522-a2a6-21ef775b2db7.a5477bf532cc07f09309cb18909ae03f.jpeg"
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
                <div id="dRftitbvoWw"></div>  
            </div>
        </div>


            <div class="tab-pane fade" id="rtisaboww" role="tabpanel" aria-labelledby="rtisaboww-tab">
                <div class="bg-white">      
                    <div id="dRtisaboWw"></div>  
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


