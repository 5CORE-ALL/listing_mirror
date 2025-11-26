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
                        <input type="text" class="form-control" name="MPItem[0][Orderable][sku]" value="s" />
                    </div>
                </div>

                <hr>
                <label class="col-xxl-12 p-0 pb-4 col-from-label fs-13 font-weight-bold">Item info</label>

                {{-- Product Name --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Product Name
                        <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control" name="MPItem[0][Visible][Adhesive Tapes][productName]"
                            required />
                    </div>
                </div>

                {{-- Site Description --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Site
                        Description <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <textarea class="form-control" rows="3" name="MPItem[0][Visible][Adhesive Tapes][shortDescription]" required></textarea>
                    </div>
                </div>

                {{-- Key Features --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Key
                        Features<span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <div id="bulletpoint_container">
                            <textarea class="form-control bullet_point my-1" rows="3" name="MPItem[0][Visible][Adhesive Tapes][keyFeatures][]"
                                required placeholder="Key Features 1"></textarea>
                            <textarea class="form-control bullet_point my-1" rows="3" name="MPItem[0][Visible][Adhesive Tapes][keyFeatures][]"
                                required placeholder="Key Features 2"></textarea>
                            {{-- <textarea class="form-control" rows="3" name="MPItem[0][Visible][Adhesive Tapes][keyFeatures][2]"
                                required></textarea>
                            <textarea class="form-control" rows="3" name="MPItem[0][Visible][Adhesive Tapes][keyFeatures][3]"
                                required></textarea>
                            <textarea class="form-control" rows="3" name="MPItem[0][Visible][Adhesive Tapes][keyFeatures][4]"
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
                        <input type="text" class="form-control " name="MPItem[0][Visible][Adhesive Tapes][brand]"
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
                            name="MPItem[0][Visible][Adhesive Tapes][condition]" data-live-search="true" required>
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
                            <input type="hidden" name="MPItem[0][Visible][Adhesive Tapes][mainImageUrl]"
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
                            <input type="hidden" name="MPItem[0][Visible][Adhesive Tapes][productSecondaryImageURL][]"
                                class="selected-files">
                        </div>
                        <div class="file-preview box sm">
                        </div>
                        <small class="text-muted"><span class="font-weight-bold text-danger">
                            </span>{{ translate('Secondary images of the item - File Format: JPEG (.jpg). Recommended Pixel Dimensions: 2200px x 2200px. Minimum Pixel Dimensions for Zoom 1500px x 1500px. Resolution: 300 ppi. Maximum file size: 5MB. Aspect Ratio: 1:1 (Square). Recommended File Naming: GTIN-14 digit\nImage URLs should end in an image file type (.jpg) to follow best practices. They must link to a public image file that loads as an image') }}</small>

                        {{-- <input type="hidden"
                                name="MPItem[0][Visible][Adhesive Tapes][productSecondaryImageURL][]" value="https://i5.walmartimages.com/asr/e2e15187-1913-4bf7-b255-4a590a7b246c.a9dbc9fd4983737ed9d59864cdb04c20.jpeg"
                                class="selected-files">
                                <input type="hidden"
                                name="MPItem[0][Visible][Adhesive Tapes][productSecondaryImageURL][1]" value="https://i5.walmartimages.com/asr/2ff78675-5e28-4f4b-8d03-3f495225e851.7983410062504a8c6df966d880eff33f.jpeg"
                                class="selected-files">
                                <input type="hidden"
                                name="MPItem[0][Visible][Adhesive Tapes][productSecondaryImageURL][2]" value="https://i5.walmartimages.com/asr/e786deb2-e810-48c9-864f-6678fda2a28a.23c2f2e878b99258b80008cc48ec9784.jpeg"
                                class="selected-files">
                                <input type="hidden"
                                name="MPItem[0][Visible][Adhesive Tapes][productSecondaryImageURL][3]" value="https://i5.walmartimages.com/asr/84c21430-893a-4522-a2a6-21ef775b2db7.a5477bf532cc07f09309cb18909ae03f.jpeg"
                                class="selected-files"> --}}
                        {{-- <input type="hidden"
                                name="MPItem[0][Visible][Adhesive Tapes][productSecondaryImageURL][]" value="https://i5.walmartimages.com/asr/e2e15187-1913-4bf7-b255-4a590a7b246c.a9dbc9fd4983737ed9d59864cdb04c20.jpeg"
                                class="selected-files">
                                <input type="hidden"
                                name="MPItem[0][Visible][Adhesive Tapes][productSecondaryImageURL][]" value="https://i5.walmartimages.com/asr/2ff78675-5e28-4f4b-8d03-3f495225e851.7983410062504a8c6df966d880eff33f.jpeg"
                                class="selected-files">
                                <input type="hidden"
                                name="MPItem[0][Visible][Adhesive Tapes][productSecondaryImageURL][]" value="https://i5.walmartimages.com/asr/e786deb2-e810-48c9-864f-6678fda2a28a.23c2f2e878b99258b80008cc48ec9784.jpeg"
                                class="selected-files">
                                <input type="hidden"
                                name="MPItem[0][Visible][Adhesive Tapes][productSecondaryImageURL][]" value="https://i5.walmartimages.com/asr/84c21430-893a-4522-a2a6-21ef775b2db7.a5477bf532cc07f09309cb18909ae03f.jpeg"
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
                        <input type="number" class="form-control" name="MPItem[0][Orderable][price]" required
                            step="0.01" min="0.01" />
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
                <label class="col-xxl-12 p-0 pb-4 col-from-label fs-13 font-weight-bold">Required for
                    visibility</label>

                {{-- Prop 65 --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Is Prop 65
                        Warning Required <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker"
                            name="MPItem[0][Visible][Adhesive Tapes][isProp65WarningRequired]" required>
                            <option value="No" selected>No</option>
                            <option value="Yes">Yes</option>
                        </select>
                    </div>
                </div>
                {{-- Prop 65 --}}

                {{-- Has Written Warranty --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Has Written
                        Warranty <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker"
                            name="MPItem[0][Visible][Adhesive Tapes][has_written_warranty]" required>
                            <option value="No" selected>No</option>
                            <option value="Yes - Warranty Text">Yes - Warranty Text</option>
                            <option value="Yes - Warranty URL">Yes - Warranty URL</option>
                        </select>
                    </div>
                </div>
                {{-- Has Written Warranty --}}




                {{-- Net Content --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Net Content
                        <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <div class="row">
                            <div class="col-xxl-3 pr-0">
                                <select class="form-control aiz-selectpicker"
                                    name="MPItem[0][Visible][Adhesive Tapes][netContent][productNetContentUnit]" required>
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
                                    name="MPItem[0][Visible][Adhesive Tapes][netContent][productNetContentMeasure]"
                                    required step="1" min="1" />
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Net Content --}}









                {{-- Small Parts Warnings --}}
                {{-- <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Small Parts
                        Warning Code <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker"
                            name="MPItem[0][Visible][Adhesive Tapes][smallPartsWarnings][]" multiple required>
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


                {{-- Adhesive Tape Type --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Adhesive
                        Tape Type</label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker"
                            name="MPItem[0][Visible][Adhesive Tapes][smallPartsWarnings][]">
                            <option value="">Select</option>
                            <option value="Archival Tape">Archival Tape</option>
                            <option value="Artist Tape">Artist Tape</option>
                            <option value="Book Repair Tape">Book Repair Tape</option>
                            <option value="Craft Tape">Craft Tape</option>
                            <option value="Electrical Tape">Electrical Tape</option>
                            <option value="Filament Tape">Filament Tape</option>
                            <option value="Foil Tape">Foil Tape</option>
                            <option value="Gaffer's Tape">Gaffer's Tape</option>
                            <option value="Gel Tape">Gel Tape</option>
                            <option value="Gummed Paper Tape">Gummed Paper Tape</option>
                            <option value="Highlighter Tape">Highlighter Tape</option>
                            <option value="Invisible Tape">Invisible Tape</option>
                            <option value="Kraft Paper Tape">Kraft Paper Tape</option>
                            <option value="Plumber's Tape">Plumber's Tape</option>
                            <option value="Postal Tape">Postal Tape</option>
                            <option value="Safety Tape">Safety Tape</option>
                            <option value="Spike Tape">Spike Tape</option>
                            <option value="Tamper Evident Tape">Tamper Evident Tape</option>
                            <option value="Teflon Tape">Teflon Tape</option>
                        </select>
                    </div>
                </div>
                {{-- Adhesive Tape Type --}}

                {{-- Accessories Included --}}
                {{-- <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Accessories Included</label>
                    <div class="col-xxl-9">
                        <input type="number" class="form-control"
                            name="MPItem[0][Visible][Adhesive Tapes][accessoriesIncluded][]" value=""  />
                    </div>
                </div> --}}
                {{-- Accessories Included --}}

                {{-- Additional Features --}}
                {{-- <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Additional Features</label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker" name="MPItem[0][Visible][Adhesive Tapes][features][]" multiple>
                            <option value="" default>Select</option>
                            <option value="High-Fidelity">High-Fidelity</option>
                            <option value="On-Off Switch">On-Off Switch</option>
                        </select>
                    </div>
                </div> --}}
                {{-- Additional Features --}}

                {{-- Assembled Product Depth --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Assembled
                        Product Depth <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <div class="row">
                            <div class="col-xxl-9 pl-0">
                                <input type="number" class="form-control"
                                    name="MPItem[0][Visible][Adhesive Tapes][assembledProductLength][measure]"
                                    step="0.01" min="0.01" />
                            </div>
                            <div class="col-xxl-3 pr-0">
                                <select class="form-control aiz-selectpicker"
                                    name="MPItem[0][Visible][Adhesive Tapes][assembledProductLength][unit]">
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
                                    name="MPItem[0][Visible][Adhesive Tapes][assembledProductHeight][measure]"
                                    step="0.01" min="0.01" />
                            </div>
                            <div class="col-xxl-3 pr-0">
                                <select class="form-control aiz-selectpicker"
                                    name="MPItem[0][Visible][Adhesive Tapes][assembledProductHeight][unit]">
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
                                    name="MPItem[0][Visible][Adhesive Tapes][assembledProductWeight][measure]"
                                    step="0.01" min="0.01" />
                            </div>
                            <div class="col-xxl-3 pr-0">
                                <select class="form-control aiz-selectpicker"
                                    name="MPItem[0][Visible][Adhesive Tapes][assembledProductWeight][unit]">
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
                                    name="MPItem[0][Visible][Adhesive Tapes][assembledProductWidth][measure]"
                                    step="0.01" min="0.01" />
                            </div>
                            <div class="col-xxl-3 pr-0">
                                <select class="form-control aiz-selectpicker"
                                    name="MPItem[0][Visible][Adhesive Tapes][assembledProductWidth][unit]">
                                    <option value="" default>Select</option>
                                    <option value="in">in</option>
                                    <option value="ft">ft</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- California Prop 65 Warning Text --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;"> California
                        Prop 65 Warning Text</label>
                    <div class="col-xxl-9">
                        <input type="number" class="form-control"
                            name="MPItem[0][Visible][Adhesive Tapes][prop65WarningText]" />
                    </div>
                </div>
                {{-- California Prop 65 Warning Text --}}



                {{-- Character --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
                        Character</label>
                    <div class="col-xxl-9">
                        <input type="number" class="form-control"
                            name="MPItem[0][Visible][Adhesive Tapes][character]" />
                    </div>
                </div>
                {{-- Character --}}

                {{-- Color --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold"
                        style="color:#002f36;">Color</label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control" name="MPItem[0][Visible][Adhesive Tapes][color]" />
                    </div>
                </div>
                {{-- Color --}}

                {{-- Color Category --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;"> Color
                        Category</label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker"
                            name="MPItem[0][Visible][Adhesive Tapes][colorCategory]" multiple data-live-search="true"
                            data-selected-text-format="count">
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
                {{-- Color Category --}}

                {{-- Core Diameter --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Core
                        Diameter</label>
                    <div class="col-xxl-9">
                        <div class="row">
                            <div class="col-xxl-9 pr-0">
                                <input type="number" class="form-control"
                                    name="MPItem[0][Visible][Adhesive Tapes][core_diameter][measure]"
                                    placeholder="Measure">
                            </div>
                            <div class="col-xxl-3 pl-0">
                                <select class="form-control aiz-selectpicker"
                                    name="MPItem[0][Visible][Adhesive Tapes][core_diameter][unit]" tabindex="-98">
                                    <option value="">Select</option>
                                    <option value="cm">cm</option>
                                    <option value="ft">ft</option>
                                    <option value="in">in</option>
                                    <option value="mm">mm</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Core Diameter --}}


                {{-- Count Per Pack --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Count Per
                        Pack </label>
                    <div class="col-xxl-9">
                        <input type="number" class="form-control"
                            name="MPItem[0][Visible][Adhesive Tapes][countPerPack]" value="1" />
                    </div>
                </div>
                {{-- Count Per Pack --}}


                {{-- Items Included --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Items
                        Included</label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control"
                            name="MPItem[0][Visible][Adhesive Tapes][items_included]" />
                    </div>
                </div>
                {{-- Items Included --}}

                {{-- Manufacturer --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Manufacturer
                        Name
                        <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control"
                            name="MPItem[0][Visible][Adhesive Tapes][manufacturer]" required />
                    </div>
                </div>
                {{-- Manufacturer --}}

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
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold"
                        style="color:#002f36;">Material</label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control" name="MPItem[0][Visible][Adhesive Tapes][material]"
                             />
                    </div>
                </div>
                {{-- Material --}}


                {{-- Model Name --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Model
                        Name</label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control" name="MPItem[0][Visible][Adhesive Tapes][modelName]"
                             />
                    </div>
                </div>
                {{-- Model Name --}}

                {{-- Model Number --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Model
                        Number </label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control"
                            name="MPItem[0][Visible][Adhesive Tapes][modelNumber]"  />
                    </div>
                </div>
                {{-- Model Number --}}


                {{-- Multipack Quantity --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Multipack
                        Quantity</label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control"
                            name="MPItem[0][Visible][Adhesive Tapes][multipackQuantity]"  />
                    </div>
                </div>
                {{-- Multipack Quantity --}}

                {{-- Net Content Statement --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Net Content
                        Statement</label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control"
                            name="MPItem[0][Visible][Adhesive Tapes][netContentStatement]"  />
                    </div>
                </div>
                {{-- Net Content Statement --}}


                {{-- Number of Pieces --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Number of
                        Pieces</label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control" name="MPItem[0][Visible][Adhesive Tapes][pieceCount]"
                             />
                    </div>
                </div>
                {{-- Number of Pieces --}}

                {{-- Occasion --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold"
                        style="color:#002f36;">Occasion</label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control" name="MPItem[0][Visible][Adhesive Tapes][occasion]"
                             />
                    </div>
                </div>
                {{-- Occasion --}}

                {{-- Pattern --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold"
                        style="color:#002f36;">Pattern</label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control" name="MPItem[0][Visible][Adhesive Tapes][pattern]"
                             />
                    </div>
                </div>
                {{-- Pattern --}}

                {{-- Product Line --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Product
                        Line</label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control"
                            name="MPItem[0][Visible][Adhesive Tapes][productLine][]"  />
                    </div>
                </div>
                {{-- Product Line --}}




                {{-- Roll Length --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Roll
                        Length</label>
                    <div class="col-xxl-9">
                        <div class="row">
                            <div class="col-xxl-9 pr-0">
                                <input type="number" class="form-control"
                                    name="MPItem[0][Visible][Adhesive Tapes][rollLength][measure]" placeholder="Measure">
                            </div>
                            <div class="col-xxl-3 pl-0">
                                <select class="form-control aiz-selectpicker"
                                    name="MPItem[0][Visible][Adhesive Tapes][rollLength][unit]" tabindex="-98">
                                    <option value="">Select</option>
                                    <option value="cm">cm</option>
                                    <option value="ft">ft</option>
                                    <option value="in">in</option>
                                    <option value="mm">mm</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Roll Length --}}


                {{-- Roll Width --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Roll
                        Width</label>
                    <div class="col-xxl-9">
                        <div class="row">
                            <div class="col-xxl-9 pr-0">
                                <input type="number" class="form-control"
                                    name="MPItem[0][Visible][Adhesive Tapes][roll_width][measure]" placeholder="Measure">
                            </div>
                            <div class="col-xxl-3 pl-0">
                                <select class="form-control aiz-selectpicker"
                                    name="MPItem[0][Visible][Adhesive Tapes][roll_width][unit]" tabindex="-98">
                                    <option value="">Select</option>
                                    <option value="cm">cm</option>
                                    <option value="ft">ft</option>
                                    <option value="in">in</option>
                                    <option value="mm">mm</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Roll Width --}}


                {{-- Sports League --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Sports
                        League</label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control"
                            name="MPItem[0][Visible][Adhesive Tapes][sportsLeague]"  />
                    </div>
                </div>
                {{-- Sports League --}}

                {{-- Product Line --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Product
                        Line</label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control" name="MPItem[0][Visible][Adhesive Tapes][sportsTeam]"
                             />
                    </div>
                </div>
                {{-- Product Line --}}


                {{-- Tape Backing Thickness --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Tape Backing
                        Thickness</label>
                    <div class="col-xxl-9">
                        <div class="row">
                            <div class="col-xxl-9 pr-0">
                                <input type="number" class="form-control"
                                    name="MPItem[0][Visible][Adhesive Tapes][tape_backing_thickness][measure]"
                                    placeholder="Measure">
                            </div>
                            <div class="col-xxl-3 pl-0">
                                <select class="form-control aiz-selectpicker"
                                    name="MPItem[0][Visible][Adhesive Tapes][tape_backing_thickness][unit]"
                                    tabindex="-98">
                                    <option value="">Select</option>
                                    <option value="in">in</option>
                                    <option value="mil">mil</option>
                                    <option value="mm">mm</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Tape Backing Thickness --}}


                {{-- Third Party Accreditation Symbol on Product Package Code --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Third Party
                        Accreditation Symbol on Product Package Code</label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker"
                            name="MPItem[0][Visible][Adhesive Tapes][thirdPartyAccreditationSymbolOnProductPackageCode]"
                            multiple>
                            <option value="">Select</option>
                            <option value="CAC Absence of Peanut">CAC Absence of Peanut</option>
                            <option value="For Life (Social Responsibility)">For Life (Social Responsibility)</option>
                            <option value="Certified California Sustainable Vineyard and Winery (CCSW)">Certified
                                California Sustainable Vineyard and Winery (CCSW)</option>
                            <option value="CPE Vrije Uitloop Eieren">CPE Vrije Uitloop Eieren</option>
                            <option value="Glycaemic Index Foundation">Glycaemic Index Foundation</option>
                            <option value="Dermatology Review Panel (\"DRP\") independent dermatologists review">
                                Dermatology Review Panel (\"DRP\") independent dermatologists review</option>
                            <option value="Global Gap">Global Gap</option>
                            <option value="Blue Ribbon Kosher">Blue Ribbon Kosher</option>
                            <option value="Whole Grain 100 Percent Stamp">Whole Grain 100 Percent Stamp</option>
                            <option value="Fairtrade Sourced Ingredient Vanilla">Fairtrade Sourced Ingredient Vanilla
                            </option>
                            <option value="CCOF">CCOF</option>
                            <option value="Sustainable In Practice (SIP)">Sustainable In Practice (SIP)</option>
                            <option value="Erkend Streek Product">Erkend Streek Product</option>
                            <option value="Distilled in Canada to describe bottled water">Distilled in Canada to
                                describe bottled water</option>
                            <option
                                value="Ontario approved legend - Inspected meat products, provincially licensed plants">
                                Ontario approved legend - Inspected meat products, provincially licensed plants</option>
                            <option value="Ches K">Ches K</option>
                            <option value="Green Seal">Green Seal</option>
                            <option value="Aise">Aise</option>
                            <option value="Organic Certifying Body - Centre for Systems Integration,">Organic
                                Certifying Body - Centre for Systems Integration,</option>
                            <option value="Label Rouge">Label Rouge</option>
                            <option value="Kosher Oregon Kosher">Kosher Oregon Kosher</option>
                            <option value="Kosher Kosher Madrid Spain">Kosher Kosher Madrid Spain</option>
                            <option value="NF Marque">NF Marque</option>
                            <option value="GRASP – Risk Assessment on Social Practise">GRASP – Risk Assessment on
                                Social Practise</option>
                            <option value="Epeat Bronze">Epeat Bronze</option>
                            <option value="Kosher COR Fish">Kosher COR Fish</option>
                            <option value="Eczema Society of Canada- Accepted">Eczema Society of Canada- Accepted
                            </option>
                            <option value="Schweizer Alpprodukt">Schweizer Alpprodukt</option>
                            <option value="Kehilla Kosher Heart K">Kehilla Kosher Heart K</option>
                            <option value="CCF Rabbit Certification">CCF Rabbit Certification</option>
                            <option value="Orthodox Rabbinical Board">Orthodox Rabbinical Board</option>
                            <option value="Kosher Orthodox Jewish Congregation Parve">Kosher Orthodox Jewish
                                Congregation Parve</option>
                            <option value="Beter Leven 1 Ster">Beter Leven 1 Ster</option>
                            <option value="UTZ Certified">UTZ Certified</option>
                            <option value="British Retail Consortium Certification">British Retail Consortium
                                Certification</option>
                            <option value="Safe Feed Safe Food">Safe Feed Safe Food</option>
                            <option value="NPA">NPA</option>
                            <option value="DLG Award">DLG Award</option>
                            <option value="Schweizer Bergprodukt">Schweizer Bergprodukt</option>
                            <option value="Fair trade mark">Fair trade mark</option>
                            <option value="Green Restaurant Association Endorsed">Green Restaurant Association Endorsed
                            </option>
                            <option value="Ozone Friendly General Claim">Ozone Friendly General Claim</option>
                            <option value="ADCCPA">ADCCPA</option>
                            <option value="Certified Naturally Grown">Certified Naturally Grown</option>
                            <option value="Naturland">Naturland</option>
                            <option value="AMA Organic Seal">AMA Organic Seal</option>
                            <option value="Dansk Maelk">Dansk Maelk</option>
                            <option value="FairTSA">FairTSA</option>
                            <option value="Carbon Neutral NCOS Certified">Carbon Neutral NCOS Certified</option>
                            <option value="Vegan Awareness Foundation">Vegan Awareness Foundation</option>
                            <option value="PEFC Certified">PEFC Certified</option>
                            <option value="Organic Certifying Body – Pro-Cert Organic Systems, Saskatchewan, Canada">
                                Organic Certifying Body – Pro-Cert Organic Systems, Saskatchewan, Canada</option>
                            <option value="SKG Certificate">SKG Certificate</option>
                            <option value="TNO Approved">TNO Approved</option>
                            <option value="SKG 2 star">SKG 2 star</option>
                            <option value="Product of the Vinho Verde Region">Product of the Vinho Verde Region
                            </option>
                            <option value="Bk Check Vaad Hakashrus Of Buffalo">Bk Check Vaad Hakashrus Of Buffalo
                            </option>
                            <option value="Vegaplan">Vegaplan</option>
                            <option value="Sustainable Palm Oil RSPO Credits">Sustainable Palm Oil RSPO Credits
                            </option>
                            <option value="Bio Fisch">Bio Fisch</option>
                            <option value="CPE Scharrel Eieren">CPE Scharrel Eieren</option>
                            <option value="Bio Partenaire">Bio Partenaire</option>
                            <option value="IP Suisse">IP Suisse</option>
                            <option value="Certified Paleo Friendly">Certified Paleo Friendly</option>
                            <option
                                value="Organic Certifying Body - OTCO (OREGON TILTH CERTIFIED ORGANIC), Oregon, U.S.A.">
                                Organic Certifying Body - OTCO (OREGON TILTH CERTIFIED ORGANIC), Oregon, U.S.A.</option>
                            <option value="Traditional Specialty Guaranteed">Traditional Specialty Guaranteed</option>
                            <option value="Gebana">Gebana</option>
                            <option value="ISO Quality">ISO Quality</option>
                            <option value="Aliments du Quebec">Aliments du Quebec</option>
                            <option value="TCO Development">TCO Development</option>
                            <option value="SLG Child Safety">SLG Child Safety</option>
                            <option value="Suisse Garantie">Suisse Garantie</option>
                            <option value="Bio Suisse Knospe">Bio Suisse Knospe</option>
                            <option value="Bioland">Bioland</option>
                            <option value="Leaping Bunny">Leaping Bunny</option>
                            <option value="NOM">NOM</option>
                            <option value="IVN Natural Leather">IVN Natural Leather</option>
                            <option value="Real Food Seal">Real Food Seal</option>
                            <option value="Direct Trade">Direct Trade</option>
                            <option value="U.S. Department of Agriculture (USDA) – Grade A e.g., eggs">U.S. Department
                                of Agriculture (USDA) – Grade A e.g., eggs</option>
                            <option value="Star D Kosher">Star D Kosher</option>
                            <option value="Farmers & Growers (Organic Certification UK2)">Farmers & Growers (Organic
                                Certification UK2)</option>
                            <option value="100 Percent Canadian Milk">100 Percent Canadian Milk</option>
                            <option value="Ama Seal of Approval">Ama Seal of Approval</option>
                            <option value="Sunshine State Kosher">Sunshine State Kosher</option>
                            <option value="ICADA">ICADA</option>
                            <option value="Kosher Certification Service">Kosher Certification Service</option>
                            <option value="IKB VARKEN">IKB VARKEN</option>
                            <option value="Pro-Terra Non-GMO Certification">Pro-Terra Non-GMO Certification</option>
                            <option value="Certified Angus Beef">Certified Angus Beef</option>
                            <option value="EcoCert Certificate">EcoCert Certificate</option>
                            <option value="CAN/ BNQ Certified">CAN/ BNQ Certified</option>
                            <option value="Aliments du Quebec BIO">Aliments du Quebec BIO</option>
                            <option value="VEILIG WONEN POLITIE KEURMERK">VEILIG WONEN POLITIE KEURMERK</option>
                            <option value="Pro Specie Rara">Pro Specie Rara</option>
                            <option value="Appellation Origine Controlee">Appellation Origine Controlee</option>
                            <option value="CAC Absence of Almond">CAC Absence of Almond</option>
                            <option value="CO2 Reduceret Emballage">CO2 Reduceret Emballage</option>
                            <option value="Humane Heartland">Humane Heartland</option>
                            <option value="Kosher COR Dairy Equipment">Kosher COR Dairy Equipment</option>
                            <option value="ECOCert Cosmos Natural">ECOCert Cosmos Natural</option>
                            <option value="Marine Stewardship Council label">Marine Stewardship Council label</option>
                            <option value="Freshcare">Freshcare</option>
                            <option value="Proudly Canadian">Proudly Canadian</option>
                            <option value="Fairtrade Sourced Ingredient Pepper">Fairtrade Sourced Ingredient Pepper
                            </option>
                            <option value="Real California Milk">Real California Milk</option>
                            <option value="Design for the Environment (DfE)">Design for the Environment (DfE)</option>
                            <option value="KSA - Kosher">KSA - Kosher</option>
                            <option value="Roasted and blended in Canada to describe coffee">Roasted and blended in
                                Canada to describe coffee</option>
                            <option value="RT-QuIC">RT-QuIC</option>
                            <option value="Flamme Verte">Flamme Verte</option>
                            <option value="Mortadella Bologna">Mortadella Bologna</option>
                            <option value="Recognized Canadian Dermatology Association Sun Protection">Recognized
                                Canadian Dermatology Association Sun Protection</option>
                            <option value="GreenChoice">GreenChoice</option>
                            <option value="Groen Label Kas">Groen Label Kas</option>
                            <option value="American Dental Association">American Dental Association</option>
                            <option value="Cotton made in Africa">Cotton made in Africa</option>
                            <option value="Culinarium">Culinarium</option>
                            <option value="CAC Absence of Egg">CAC Absence of Egg</option>
                            <option value="Vaad Hoeir Kosher">Vaad Hoeir Kosher</option>
                            <option value="USDA">USDA</option>
                            <option value="ECARF Seal">ECARF Seal</option>
                            <option value="Equal Exchange Fairly Traded">Equal Exchange Fairly Traded</option>
                            <option value="Gezondere Keuze">Gezondere Keuze</option>
                            <option value="Non-GMO By Earthkosher">Non-GMO By Earthkosher</option>
                            <option value="Kosher Parve Natural Food Certifier">Kosher Parve Natural Food Certifier
                            </option>
                            <option value="Absence of Eggs and Milk is a Certified Allergen Control (CAC)">Absence of
                                Eggs and Milk is a Certified Allergen Control (CAC)</option>
                            <option value="Bio Gourmet Knospe">Bio Gourmet Knospe</option>
                            <option value="Absence of Peanuts & Almonds is a Certified Allergen Control (CAC)">Absence
                                of Peanuts & Almonds is a Certified Allergen Control (CAC)</option>
                            <option value="REGIONALFENSTER">REGIONALFENSTER</option>
                            <option value="Nature Care Product">Nature Care Product</option>
                            <option value="INSTITUT FRESENIUS">INSTITUT FRESENIUS</option>
                            <option value="Global Care">Global Care</option>
                            <option value="Eko">Eko</option>
                            <option value="Oregon Tilth">Oregon Tilth</option>
                            <option value="SLG Type Tested">SLG Type Tested</option>
                            <option value="Plastic Free Trust Mark">Plastic Free Trust Mark</option>
                            <option
                                value="Organic Certifying Body –Pacific Agricultural Certification Society (PACS), British Columbia, Canada">
                                Organic Certifying Body –Pacific Agricultural Certification Society (PACS), British
                                Columbia, Canada</option>
                            <option value="Green Shield Certified">Green Shield Certified</option>
                            <option value="Carbon Neutral packaging">Carbon Neutral packaging</option>
                            <option value="Fairtrade Sourced Ingredient Lime Juice">Fairtrade Sourced Ingredient Lime
                                Juice</option>
                            <option value="Bio-Bayern without Certificate of Provenance">Bio-Bayern without Certificate
                                of Provenance</option>
                            <option value="Eco Label Ladybug">Eco Label Ladybug</option>
                            <option value="Fairtrade Sourced Ingredient Roses">Fairtrade Sourced Ingredient Roses
                            </option>
                            <option value="GMO Guard from Natural Food Certifiers">GMO Guard from Natural Food
                                Certifiers</option>
                            <option value="Organic Certifying Body - JAS (Japanese Agricultural Standards)">Organic
                                Certifying Body - JAS (Japanese Agricultural Standards)</option>
                            <option value="PEFC Recycled">PEFC Recycled</option>
                            <option value="Streekproduct.be">Streekproduct.be</option>
                            <option value="Bios Kontrolle">Bios Kontrolle</option>
                            <option value="Paleo By Earthkosher">Paleo By Earthkosher</option>
                            <option value="Kosher Peru Certification">Kosher Peru Certification</option>
                            <option value="SOSTain">SOSTain</option>
                            <option value="IVO Seal – International Verified Omega-3 e.g., Fish oil">IVO Seal –
                                International Verified Omega-3 e.g., Fish oil</option>
                            <option value="Minnesota Kosher Council">Minnesota Kosher Council</option>
                            <option value="Absence of Eggs, Milk and Peanuts is a Certified Allergen Control (CAC)">
                                Absence of Eggs, Milk and Peanuts is a Certified Allergen Control (CAC)</option>
                            <option value="Cosmebio">Cosmebio</option>
                            <option value="Vignerons en Développement Durable (VDD)">Vignerons en Développement Durable
                                (VDD)</option>
                            <option value="Bord Bia Approved Meat">Bord Bia Approved Meat</option>
                            <option value="Equalitas Sustainable Wine">Equalitas Sustainable Wine</option>
                            <option value="NAOOA Certified Quality">NAOOA Certified Quality</option>
                            <option value="Bio Ring Allgaeu">Bio Ring Allgaeu</option>
                            <option value="The EcoLogo Certification">The EcoLogo Certification</option>
                            <option value="Bio Solidaire">Bio Solidaire</option>
                            <option value="Biodegradable Products Institute">Biodegradable Products Institute</option>
                            <option value="ACMI">ACMI</option>
                            <option value="Biodynamic Certification">Biodynamic Certification</option>
                            <option value="Paleo Approved">Paleo Approved</option>
                            <option value="Nature Et Progres">Nature Et Progres</option>
                            <option value="NSF Certified For Sport">NSF Certified For Sport</option>
                            <option value="Kosher Check">Kosher Check</option>
                            <option value="Ontario - Localize">Ontario - Localize</option>
                            <option value="IKB KIP">IKB KIP</option>
                            <option value="Made Green in Italy">Made Green in Italy</option>
                            <option value="Agriculture Biologique">Agriculture Biologique</option>
                            <option value="Cheese – World Champion Cheese Contest">Cheese – World Champion Cheese
                                Contest</option>
                            <option value="Vegan Society Vegan Logo">Vegan Society Vegan Logo</option>
                            <option value="Aise 2005">Aise 2005</option>
                            <option value="Best Aquaculture Practices 4 Stars">Best Aquaculture Practices 4 Stars
                            </option>
                            <option value="Food Federation">Food Federation</option>
                            <option value="RHP">RHP</option>
                            <option value="Made with Canadian Beef">Made with Canadian Beef</option>
                            <option value="ORBI">ORBI</option>
                            <option value="Aquaculture Stewardship Council">Aquaculture Stewardship Council</option>
                            <option value="Fair for Life">Fair for Life</option>
                            <option value="KAT">KAT</option>
                            <option value="Green-e Energy Certified">Green-e Energy Certified</option>
                            <option value="Certified Organic By Organic Certifiers">Certified Organic By Organic
                                Certifiers</option>
                            <option value="Kosher Supervisors of Wisconsin Certification">Kosher Supervisors of
                                Wisconsin Certification</option>
                            <option value="Kosher Inspection Service India">Kosher Inspection Service India</option>
                            <option value="Fidelio">Fidelio</option>
                            <option value="Vegan By Earthkosher">Vegan By Earthkosher</option>
                            <option value="Product of Canada">Product of Canada</option>
                            <option value="Made with Canadian Mustard Seeds">Made with Canadian Mustard Seeds</option>
                            <option value="Atlanta Kashrus Commission Certification">Atlanta Kashrus Commission
                                Certification</option>
                            <option value="Flandria">Flandria</option>
                            <option value="CAC Absence of Milk">CAC Absence of Milk</option>
                            <option value="Jay Kosher Pareve">Jay Kosher Pareve</option>
                            <option value="DZG Gluten Free">DZG Gluten Free</option>
                            <option value="IHTK Seal">IHTK Seal</option>
                            <option value="GCP – Global Coffee Platform">GCP – Global Coffee Platform</option>
                            <option value="Fairtrade Sourced Ingredient Cocoa">Fairtrade Sourced Ingredient Cocoa
                            </option>
                            <option value="RT-QuIC Tested">RT-QuIC Tested</option>
                            <option value="CO2 Neutral Certified">CO2 Neutral Certified</option>
                            <option value="Stiftung Warentest">Stiftung Warentest</option>
                            <option value="Consumer Choice Award">Consumer Choice Award</option>
                            <option value="Triman">Triman</option>
                            <option
                                value="Canadian Federal Government – CFIA Grade Stamps Canada Utility e.g. poultry & eggs">
                                Canadian Federal Government – CFIA Grade Stamps Canada Utility e.g. poultry & eggs
                            </option>
                            <option value="Claro Fair Trade">Claro Fair Trade</option>
                            <option value="Made with 100% Canadian Oats">Made with 100% Canadian Oats</option>
                            <option value="Vegan - VegeCert">Vegan - VegeCert</option>
                            <option value="Tarnopol Kashrus Kosher">Tarnopol Kashrus Kosher</option>
                            <option value="Bluesign Technologies AG Approved e.g., footwear insoles">Bluesign
                                Technologies AG Approved e.g., footwear insoles</option>
                            <option value="Beter Leven 2 Ster">Beter Leven 2 Ster</option>
                            <option value="Recyclable General Claim">Recyclable General Claim</option>
                            <option value="BSCI">BSCI</option>
                            <option value="Aqua GAP">Aqua GAP</option>
                            <option value="Fair Flowers Fair Plants">Fair Flowers Fair Plants</option>
                            <option value="OU Kosher Passover">OU Kosher Passover</option>
                            <option value="ATG">ATG</option>
                            <option value="Bioland Ennstal">Bioland Ennstal</option>
                            <option value="ECOCert Cosmos Organic">ECOCert Cosmos Organic</option>
                            <option value="Intertek Certificate">Intertek Certificate</option>
                            <option value="Label of the Allergy and Asthma Federation">Label of the Allergy and Asthma
                                Federation</option>
                            <option value="Recognized Canadian Dermatology Association Skin Health">Recognized Canadian
                                Dermatology Association Skin Health</option>
                            <option value="Best Aquaculture Practices 3 Stars">Best Aquaculture Practices 3 Stars
                            </option>
                            <option value="The Natural and Organic Awards">The Natural and Organic Awards</option>
                            <option value="Biodegradable Ingredients">Biodegradable Ingredients</option>
                            <option value="CEBEC">CEBEC</option>
                            <option value="IFANCA Halal">IFANCA Halal</option>
                            <option value="Fairtrade Sourced Ingredient Tea">Fairtrade Sourced Ingredient Tea</option>
                            <option value="Kosher OK Dairy">Kosher OK Dairy</option>
                            <option
                                value="Canadian Federal Government – CFIA Grade Stamps Canada C e.g. poultry & eggs">
                                Canadian Federal Government – CFIA Grade Stamps Canada C e.g. poultry & eggs</option>
                            <option value="Eesti Parim Toiduaine">Eesti Parim Toiduaine</option>
                            <option value="WEIDEMELK">WEIDEMELK</option>
                            <option value="Rabbinical Council Of British Columbia BCK">Rabbinical Council Of British
                                Columbia BCK</option>
                            <option value="On the way to planetproof">On the way to planetproof</option>
                            <option value="Proven Quality Bavaria">Proven Quality Bavaria</option>
                            <option
                                value="Organic Certifying Body – Province of British Columbia Certified Organic, British Columbia Association for Regenerative Agriculture (BCARA), Canada">
                                Organic Certifying Body – Province of British Columbia Certified Organic, British
                                Columbia Association for Regenerative Agriculture (BCARA), Canada</option>
                            <option value="NDOA">NDOA</option>
                            <option value="Cincinnati Kosher">Cincinnati Kosher</option>
                            <option value="Fairtrade Sourced Ingredient Rice">Fairtrade Sourced Ingredient Rice
                            </option>
                            <option value="Stop Climate Change">Stop Climate Change</option>
                            <option value="Glycaemic Research Institute">Glycaemic Research Institute</option>
                            <option value="Approved by the Asthma and Allergy Association">Approved by the Asthma and
                                Allergy Association</option>
                            <option value="Fairtrade Sourced Ingredient Dried Apricots">Fairtrade Sourced Ingredient
                                Dried Apricots</option>
                            <option value="Soil Association Organic Symbol">Soil Association Organic Symbol</option>
                            <option value="OEKO Quality Guarantee Bavaria">OEKO Quality Guarantee Bavaria</option>
                            <option value="Food Alliance Certified">Food Alliance Certified</option>
                            <option value="NSF Gluten Free">NSF Gluten Free</option>
                            <option value="ECOLAND">ECOLAND</option>
                            <option value="Heumilch">Heumilch</option>
                            <option value="PCO">PCO</option>
                            <option value="Caribbean Kosher">Caribbean Kosher</option>
                            <option value="Canadian Association of Fire Chiefs Approved">Canadian Association of Fire
                                Chiefs Approved</option>
                            <option value="IKB EIEREN">IKB EIEREN</option>
                            <option value="Green-e Energy">Green-e Energy</option>
                            <option value="No Product Package Certifications Apply">No Product Package Certifications
                                Apply</option>
                            <option value="Salmon Safe Certification">Salmon Safe Certification</option>
                            <option value="Rabbinical Council Of California">Rabbinical Council Of California</option>
                            <option value="KosherMex">KosherMex</option>
                            <option value="Certified Naturally Grown (CNG)">Certified Naturally Grown (CNG)</option>
                            <option value="GIG - Gluten Free Foodservice">GIG - Gluten Free Foodservice</option>
                            <option value="Canadian Agricultural Products">Canadian Agricultural Products</option>
                            <option value="National Eczema Association Seal of Acceptance">National Eczema Association
                                Seal of Acceptance</option>
                            <option
                                value="Organic Certifying Body – Quality Certification Services (QCS), Florida, U.S.A.">
                                Organic Certifying Body – Quality Certification Services (QCS), Florida, U.S.A.</option>
                            <option value="Certified Humane">Certified Humane</option>
                            <option value="Caring Consumer PETA">Caring Consumer PETA</option>
                            <option value="Better Business Bureau Accredited">Better Business Bureau Accredited
                            </option>
                            <option value="Klasa">Klasa</option>
                            <option value="Hochstamm Suisse">Hochstamm Suisse</option>
                            <option value="UTZ Certified Cocoa">UTZ Certified Cocoa</option>
                            <option value="Dallas Kosher Certification">Dallas Kosher Certification</option>
                            <option value="Organic Certifying Body – Global Organic Alliance (GOA), Ohio, U.S.A.">
                                Organic Certifying Body – Global Organic Alliance (GOA), Ohio, U.S.A.</option>
                            <option value="Puhtaasti Kotimainen">Puhtaasti Kotimainen</option>
                            <option value="Hypertension Canada Medical Device">Hypertension Canada Medical Device
                            </option>
                            <option value="Global Organic Latex Standard">Global Organic Latex Standard</option>
                            <option value="QS">QS</option>
                            <option value="Celiac Sprue Association">Celiac Sprue Association</option>
                            <option value="Made in Canada">Made in Canada</option>
                            <option value="OK Kosher Certification">OK Kosher Certification</option>
                            <option value="EarthKosher Kosher Certification">EarthKosher Kosher Certification</option>
                            <option value="LGA">LGA</option>
                            <option value="Certified Organic Baystate Organic Certifiers">Certified Organic Baystate
                                Organic Certifiers</option>
                            <option value="Bord Bia Approved">Bord Bia Approved</option>
                            <option value="IVN Natural Textiles Best">IVN Natural Textiles Best</option>
                            <option value="Carbon Footprint Standard">Carbon Footprint Standard</option>
                            <option value="Naturland Fair Trade">Naturland Fair Trade</option>
                            <option value="International Aloe Science Council Certificate">International Aloe Science
                                Council Certificate</option>
                            <option value="Natura- Beef">Natura- Beef</option>
                            <option value="Certified OE 100">Certified OE 100</option>
                            <option value="Organic Certifying Body – EcoCert, Quebec, Canada">Organic Certifying Body –
                                EcoCert, Quebec, Canada</option>
                            <option value="Quality Rhoen">Quality Rhoen</option>
                            <option value="Bio Knospe">Bio Knospe</option>
                            <option value="Asthma and Allergy Foundation of America">Asthma and Allergy Foundation of
                                America</option>
                            <option value="Best Aquaculture Practices 2 Stars">Best Aquaculture Practices 2 Stars
                            </option>
                            <option value="Asmi">Asmi</option>
                            <option value="QAI">QAI</option>
                            <option value="Kosher Kosher Greece">Kosher Kosher Greece</option>
                            <option value="KOMO">KOMO</option>
                            <option value="Bullfrog Power">Bullfrog Power</option>
                            <option value="KEMA KEUR">KEMA KEUR</option>
                            <option value="OEKO Kreislauf">OEKO Kreislauf</option>
                            <option value="V Label Vegan">V Label Vegan</option>
                            <option
                                value="Canadian Food Inspection Agency (CFIA) as Federally Registered & Inspected Facility e.g., meat">
                                Canadian Food Inspection Agency (CFIA) as Federally Registered & Inspected Facility
                                e.g., meat</option>
                            <option value="American Heart Association Certified">American Heart Association Certified
                            </option>
                            <option value="USDA Organic">USDA Organic</option>
                            <option value="Forest Products - Product Lines From a Certified Forest">Forest Products -
                                Product Lines From a Certified Forest</option>
                            <option value="Cocoa Life">Cocoa Life</option>
                            <option value="Aluminium Gesamtverband der Aluminiumindustrie">Aluminium Gesamtverband der
                                Aluminiumindustrie</option>
                            <option value="Krav Mark">Krav Mark</option>
                            <option value="Natrue Label">Natrue Label</option>
                            <option value="Intertek Electrical Testing Laboratories (ETL) Mark">Intertek Electrical
                                Testing Laboratories (ETL) Mark</option>
                            <option value="Steel Recycling">Steel Recycling</option>
                            <option value="Bio-LABEL Hessen">Bio-LABEL Hessen</option>
                            <option value="Kosher - Chicago Rabbinical Council (CRC) Dairy">Kosher - Chicago Rabbinical
                                Council (CRC) Dairy</option>
                            <option value="AFIA Pet Food Facility">AFIA Pet Food Facility</option>
                            <option value="Ecogarantie">Ecogarantie</option>
                            <option value="Donau Soya Standard">Donau Soya Standard</option>
                            <option
                                value="Canadian Food Inspection Agency (CFIA) as Federally Registered & Inspected Facility - Fish">
                                Canadian Food Inspection Agency (CFIA) as Federally Registered & Inspected Facility -
                                Fish</option>
                            <option value="Organic Certifying Body – Organisme de Certification Québec Vrai (OCQV)">
                                Organic Certifying Body – Organisme de Certification Québec Vrai (OCQV)</option>
                            <option value="Certified Paleo">Certified Paleo</option>
                            <option value="Naturland Wildfish">Naturland Wildfish</option>
                            <option value="OEKO-Tex Made in Green">OEKO-Tex Made in Green</option>
                            <option value="Kosher Ottawa Vaad HaKashrut Canada">Kosher Ottawa Vaad HaKashrut Canada
                            </option>
                            <option value="Fair 'n Green">Fair 'n Green</option>
                            <option value="Beter Leven 3 Ster">Beter Leven 3 Ster</option>
                            <option value="Deer Protection Program">Deer Protection Program</option>
                            <option value="Epeat Silver">Epeat Silver</option>
                            <option value="Gepruefte Sicherheit">Gepruefte Sicherheit</option>
                            <option value="Shopper Army">Shopper Army</option>
                            <option value="IFOAM">IFOAM</option>
                            <option value="Recupel">Recupel</option>
                            <option value="Aise 2010">Aise 2010</option>
                            <option value="SGS Organic">SGS Organic</option>
                            <option value="GMP Certified">GMP Certified</option>
                            <option value="Foundation Art">Foundation Art</option>
                            <option value="LACON">LACON</option>
                            <option value="IGP">IGP</option>
                            <option value="Forest Stewardship Council Mix">Forest Stewardship Council Mix</option>
                            <option value="Lodi Rules \"Certified Green\"">Lodi Rules \"Certified Green\"</option>
                            <option value="Canned in Canada to describe green beans">Canned in Canada to describe green
                                beans</option>
                            <option value="Biogarantie">Biogarantie</option>
                            <option value="Protected Geographical Indication">Protected Geographical Indication
                            </option>
                            <option value="Certified B Corporation">Certified B Corporation</option>
                            <option value="Bio-Bayern with Certificate of Provenance">Bio-Bayern with Certificate of
                                Provenance</option>
                            <option value="Neuland">Neuland</option>
                            <option value="Made with Canadian (ingredient)">Made with Canadian (ingredient)</option>
                            <option value="Fair Trade USA Ingredients">Fair Trade USA Ingredients</option>
                            <option value="Certified Sustainable Wine of Chile">Certified Sustainable Wine of Chile
                            </option>
                            <option value="Product of the Year, Consumer Survey">Product of the Year, Consumer Survey
                            </option>
                            <option value="Kosher KW Young Israel Of West Hempstead">Kosher KW Young Israel Of West
                                Hempstead</option>
                            <option value="Green Star Certified">Green Star Certified</option>
                            <option value="Food Safety System Certification 22000">Food Safety System Certification
                                22000</option>
                            <option value="OU Kosher Meat">OU Kosher Meat</option>
                            <option value="Oregon LIVE (Low Input Viticulture and Enology)">Oregon LIVE (Low Input
                                Viticulture and Enology)</option>
                            <option value="Biodegradable">Biodegradable</option>
                            <option value="Demeter Label">Demeter Label</option>
                            <option value="FairTrade Sugar">FairTrade Sugar</option>
                            <option value="Epeat Gold">Epeat Gold</option>
                            <option value="Federally Registered Inspected Canada">Federally Registered Inspected Canada
                            </option>
                            <option value="Certified Carbon Free">Certified Carbon Free</option>
                            <option value="Certified Humane Organisation">Certified Humane Organisation</option>
                            <option value="Canada Organic Canadian Organic Logo">Canada Organic Canadian Organic Logo
                            </option>
                            <option value="Organic Certifying Body – Agricultural Services Certified Organic (ASCO)">
                                Organic Certifying Body – Agricultural Services Certified Organic (ASCO)</option>
                            <option value="INT Protection">INT Protection</option>
                            <option value="Food Justice Certified">Food Justice Certified</option>
                            <option value="Energy Star">Energy Star</option>
                            <option value="Indeklima Maerket">Indeklima Maerket</option>
                            <option value="Parent Tested Parent Approved (PTPA) Winner's Seal of Approval">Parent
                                Tested Parent Approved (PTPA) Winner's Seal of Approval</option>
                            <option value="USDA Grade - AA">USDA Grade - AA</option>
                            <option value="Kosher Star-K-Parve">Kosher Star-K-Parve</option>
                            <option value="Fairtrade Sourced Ingredient Green Tea">Fairtrade Sourced Ingredient Green
                                Tea</option>
                            <option value="Hazard Analysis Critical Control Point">Hazard Analysis Critical Control
                                Point</option>
                            <option value="Natureplus">Natureplus</option>
                            <option value="Vegan Natural Food Certifiers">Vegan Natural Food Certifiers</option>
                            <option value="Global Organic Textile Standard">Global Organic Textile Standard</option>
                            <option value="OU Kosher Dairy">OU Kosher Dairy</option>
                            <option value="Delinat">Delinat</option>
                            <option value="Best Aquaculture Practices">Best Aquaculture Practices</option>
                            <option value="Erde Saat">Erde Saat</option>
                            <option value="Organic 100 Content Standard">Organic 100 Content Standard</option>
                            <option value="Round Table on Responsible Soy">Round Table on Responsible Soy</option>
                            <option value="Fair Trade USA">Fair Trade USA</option>
                            <option value="Forest Stewardship Council 100 Percent">Forest Stewardship Council 100
                                Percent</option>
                            <option value="BonSucro">BonSucro</option>
                            <option value="Three Line Kosher">Three Line Kosher</option>
                            <option value="ICEA">ICEA</option>
                            <option value="Gastec">Gastec</option>
                            <option value="BC SPCA">BC SPCA</option>
                            <option value="Produit en Bretagne">Produit en Bretagne</option>
                            <option value="Oeko Tex Label">Oeko Tex Label</option>
                            <option value="IFS HPC">IFS HPC</option>
                            <option value="AGRI Confiance">AGRI Confiance</option>
                            <option value="Montreal Vaad Hair Mk Pareve">Montreal Vaad Hair Mk Pareve</option>
                            <option value="BreatheWay">BreatheWay</option>
                            <option value="Friend of the Sea">Friend of the Sea</option>
                            <option value="Made with Ontario Pork">Made with Ontario Pork</option>
                            <option value="SKG 1 star">SKG 1 star</option>
                            <option value="NMX">NMX</option>
                            <option value="BDIH Logo">BDIH Logo</option>
                            <option value="Freiland">Freiland</option>
                            <option value="Enec">Enec</option>
                            <option
                                value="Canadian Federal Government – CFIA Grade Stamps Canada A e.g. poultry & eggs">
                                Canadian Federal Government – CFIA Grade Stamps Canada A e.g. poultry & eggs</option>
                            <option value="NSF Sustainability Certified">NSF Sustainability Certified</option>
                            <option value="Haute Valeur Environnementale">Haute Valeur Environnementale</option>
                            <option value="Whole Grain Basic Stamp">Whole Grain Basic Stamp</option>
                            <option value="Official Eco label Sun">Official Eco label Sun</option>
                            <option value="Ocean Wise Recommended Sourced Responsibly">Ocean Wise Recommended Sourced
                                Responsibly</option>
                            <option value="Mundusvini Gold">Mundusvini Gold</option>
                            <option value="Sustainable Forestry Initiative">Sustainable Forestry Initiative</option>
                            <option value="The Fair Rubber Association">The Fair Rubber Association</option>
                            <option value="KSA D - Kosher Dairy">KSA D - Kosher Dairy</option>
                            <option value="Fairtrade Sourced Ingredient Cashew Nuts">Fairtrade Sourced Ingredient
                                Cashew Nuts</option>
                            <option value="Vegetarian Society - Vegetarian">Vegetarian Society - Vegetarian</option>
                            <option value="Uniquely Finnish">Uniquely Finnish</option>
                            <option value="V.I.V.A.">V.I.V.A.</option>
                            <option value="Halal Correct">Halal Correct</option>
                            <option value="NSF">NSF</option>
                            <option value="Fair Food Program Label">Fair Food Program Label</option>
                            <option value="Good Housekeeping">Good Housekeeping</option>
                            <option value="CSA International">CSA International</option>
                            <option value="Corrugated Recycles">Corrugated Recycles</option>
                            <option value="KVH Kosher">KVH Kosher</option>
                            <option value="London Beth Din Kosher">London Beth Din Kosher</option>
                            <option value="Biopark">Biopark</option>
                            <option value="GAA">GAA</option>
                            <option value="Qualenvi">Qualenvi</option>
                            <option value="OEKO Control">OEKO Control</option>
                            <option value="100% Veganskt">100% Veganskt</option>
                            <option value="Orthodox Union Kosher">Orthodox Union Kosher</option>
                            <option value="Halal Islamic Society of North America (ISNA)">Halal Islamic Society of
                                North America (ISNA)</option>
                            <option value="LVA">LVA</option>
                            <option value="Kashruth Council of Canada Kosher Certification">Kashruth Council of Canada
                                Kosher Certification</option>
                            <option value="Organic Certifying Body – Debio">Organic Certifying Body – Debio</option>
                            <option value="Fairtrade Sourced Ingredient Mango Juice">Fairtrade Sourced Ingredient
                                Mango Juice</option>
                            <option value="Alpinavera">Alpinavera</option>
                            <option value="Sustainable Palm Oil RSPO Certified">Sustainable Palm Oil RSPO Certified
                            </option>
                            <option value="WINERIES for Climate Protection (WfCP)">WINERIES for Climate Protection
                                (WfCP)</option>
                            <option value="Bio Knospe Umstellung">Bio Knospe Umstellung</option>
                            <option value="Ama Organic Seal Black">Ama Organic Seal Black</option>
                            <option value="Fairtrade Sourced Ingredient Coconut">Fairtrade Sourced Ingredient Coconut
                            </option>
                            <option value="RAL Quality Candles">RAL Quality Candles</option>
                            <option value="Kehilla Kosher California K">Kehilla Kosher California K</option>
                            <option value="Council of Orthodox Rabbis of Greater Detroit Certification">Council of
                                Orthodox Rabbis of Greater Detroit Certification</option>
                            <option value="Animal Welfare Approved Grassfed">Animal Welfare Approved Grassfed</option>
                            <option value="Certified Wildlife Friendly">Certified Wildlife Friendly</option>
                            <option value="OCIA">OCIA</option>
                            <option
                                value="Organic Certifying Body - International Certification Services, Inc. (ICS), North Dakota, USA">
                                Organic Certifying Body - International Certification Services, Inc. (ICS), North
                                Dakota, USA</option>
                            <option value="Integrity and Sustainability Certified">Integrity and Sustainability
                                Certified</option>
                            <option value="MEHR WEG">MEHR WEG</option>
                            <option value="Kosher Star-K -Parve and Passover">Kosher Star-K -Parve and Passover
                            </option>
                            <option value="Benor">Benor</option>
                            <option value="Fish Wise Certification">Fish Wise Certification</option>
                            <option value="Eco Logo">Eco Logo</option>
                            <option value="GFCO">GFCO</option>
                            <option value="Cradle To Cradle">Cradle To Cradle</option>
                            <option value="USDA Inspection">USDA Inspection</option>
                            <option value="Canadian Eco Logo">Canadian Eco Logo</option>
                            <option value="Mundusvini Silver">Mundusvini Silver</option>
                            <option value="Transport Canada National Safety Mark (NSM)">Transport Canada National
                                Safety Mark (NSM)</option>
                            <option value="Bebat">Bebat</option>
                            <option value="Made in Canada (a)">Made in Canada (a)</option>
                            <option value="GFCP">GFCP</option>
                            <option value="CSA/NCA - Gluten Free">CSA/NCA - Gluten Free</option>
                            <option value="Mom's Choice Award">Mom's Choice Award</option>
                            <option value="BRC Global Standards">BRC Global Standards</option>
                            <option value="Protected Designation of Origin">Protected Designation of Origin</option>
                            <option value="Sustainable Palm Oil RSPO Mixed">Sustainable Palm Oil RSPO Mixed</option>
                            <option value="FairTrade Cotton">FairTrade Cotton</option>
                            <option value="Finnish Heart Symbol">Finnish Heart Symbol</option>
                            <option value="Brewers Association Certified Independent Craft">Brewers Association
                                Certified Independent Craft</option>
                            <option value="Biokreis">Biokreis</option>
                            <option value="Rabbinical Council Of New England">Rabbinical Council Of New England
                            </option>
                            <option value="Belgaqua">Belgaqua</option>
                            <option value="WSDA">WSDA</option>
                            <option value="Midwest Kosher">Midwest Kosher</option>
                            <option value="Bais Din of Crown Heights Vaad HaKashrus Certification">Bais Din of Crown
                                Heights Vaad HaKashrus Certification</option>
                            <option value="Bio Suisse Knospe Umstellung">Bio Suisse Knospe Umstellung</option>
                            <option value="Society of the Plastics Industry (SPI)">Society of the Plastics Industry
                                (SPI)</option>
                            <option value="Eesti Okomark">Eesti Okomark</option>
                            <option value="Carbon Neutral">Carbon Neutral</option>
                            <option value="Triangle K Certification">Triangle K Certification</option>
                            <option value="Safe Quality Food">Safe Quality Food</option>
                            <option value="Stellar Certification Services">Stellar Certification Services</option>
                            <option value="Vaelg Fuldkorn Forst">Vaelg Fuldkorn Forst</option>
                            <option value="Berchtesgadener Land">Berchtesgadener Land</option>
                            <option value="OU Kosher Fish">OU Kosher Fish</option>
                            <option value="GoodWeave">GoodWeave</option>
                            <option value="Whole Grain Council Stamp">Whole Grain Council Stamp</option>
                            <option value="Prepared in Canada">Prepared in Canada</option>
                            <option value="VDS Certificate">VDS Certificate</option>
                            <option value="VDE">VDE</option>
                            <option value="Fairtrade Sourced Ingredient Quinoa">Fairtrade Sourced Ingredient Quinoa
                            </option>
                            <option value="Agri Natura">Agri Natura</option>
                            <option value="Pet to Pet">Pet to Pet</option>
                            <option value="GRASKEURMERK">GRASKEURMERK</option>
                            <option value="V Label Vegetarian">V Label Vegetarian</option>
                            <option value="True Foods Canada Trustmark">True Foods Canada Trustmark</option>
                            <option value="Proderm">Proderm</option>
                            <option value="Gaskeur">Gaskeur</option>
                            <option value="OK Compost Home">OK Compost Home</option>
                            <option value="Central Rabbinical Congress Kosher">Central Rabbinical Congress Kosher
                            </option>
                            <option value="Laendle Qualitaet">Laendle Qualitaet</option>
                            <option value="Green Dot">Green Dot</option>
                            <option value="Forest Stewardship Council Recycled">Forest Stewardship Council Recycled
                            </option>
                            <option value="Kosher Organics">Kosher Organics</option>
                            <option value="SKG 3 star">SKG 3 star</option>
                            <option value="Qualitaet Tirol">Qualitaet Tirol</option>
                            <option value="TOOTHFRIENDLY">TOOTHFRIENDLY</option>
                            <option value="CanadaGAP program certification mark of conformity">CanadaGAP program
                                certification mark of conformity</option>
                            <option value="Vaad Hakashrus of Denver Scroll K Certification">Vaad Hakashrus of Denver
                                Scroll K Certification</option>
                            <option value="Arla Farmer Owned">Arla Farmer Owned</option>
                            <option value="Ecovin">Ecovin</option>
                            <option value="Underwriters laboratory">Underwriters laboratory</option>
                            <option value="Foodland Ontario">Foodland Ontario</option>
                            <option value="Biko Tirol">Biko Tirol</option>
                            <option value="Protected Harvest Certified">Protected Harvest Certified</option>
                            <option value="Guaranteed Irish">Guaranteed Irish</option>
                            <option value="Aliments BIO Prepares au Quebec">Aliments BIO Prepares au Quebec</option>
                            <option value="My Climate">My Climate</option>
                            <option value="KOF K Kosher">KOF K Kosher</option>
                            <option value="Agence Bio">Agence Bio</option>
                            <option value="Max Havelaar">Max Havelaar</option>
                            <option value="Halal Certification Services, CH">Halal Certification Services, CH</option>
                            <option value="Crossed Grain Symbol">Crossed Grain Symbol</option>
                            <option value="Organic Certifying Body – Letis S.A.">Organic Certifying Body – Letis S.A.
                            </option>
                            <option value="OK Compost label by Vincotte">OK Compost label by Vincotte</option>
                            <option value="OK Compost Industrial">OK Compost Industrial</option>
                            <option value="MPS A">MPS A</option>
                            <option value="Canadian Federal Government – Processed Egg Products">Canadian Federal
                                Government – Processed Egg Products</option>
                            <option value="Non GMO Project">Non GMO Project</option>
                            <option value="Forest Stewardship Council Label">Forest Stewardship Council Label</option>
                            <option value="SeaChoice">SeaChoice</option>
                            <option value="Green Seal Certified">Green Seal Certified</option>
                            <option value="Certified WBENC">Certified WBENC</option>
                            <option value="SUS">SUS</option>
                            <option value="WWF Panda Label">WWF Panda Label</option>
                            <option value="NSF Non GMO True North">NSF Non GMO True North</option>
                            <option value="Weight Watchers Endorsed">Weight Watchers Endorsed</option>
                            <option value="SLK Bio">SLK Bio</option>
                            <option value="SOIL Organic Cosmos">SOIL Organic Cosmos</option>
                            <option
                                value="Gluten-free Certified: Allergen Control Group/ National Foundation for Celiac Awareness (NFCA)">
                                Gluten-free Certified: Allergen Control Group/ National Foundation for Celiac Awareness
                                (NFCA)</option>
                            <option value="Finnish Pork Meat Certification System">Finnish Pork Meat Certification
                                System</option>
                            <option value="UNSER Land">UNSER Land</option>
                            <option value="Fairtrade Sourced Ingredient Olive Oil">Fairtrade Sourced Ingredient Olive
                                Oil</option>
                            <option value="Natura-Veal">Natura-Veal</option>
                            <option value="Refined in Canada">Refined in Canada</option>
                            <option value="GMO Marked">GMO Marked</option>
                            <option value="Processed in Canada">Processed in Canada</option>
                            <option value="KIWA">KIWA</option>
                            <option value="Green America Certified Business">Green America Certified Business</option>
                            <option value="Halal Certification Services">Halal Certification Services</option>
                            <option value="Diamond K - Massachusetts Certification">Diamond K - Massachusetts
                                Certification</option>
                            <option value="Water Quality Association (WQA's)- Tested and Certified">Water Quality
                                Association (WQA's)- Tested and Certified</option>
                            <option value="Zero Waste Business Council Certified">Zero Waste Business Council
                                Certified</option>
                            <option value="Imported in bulk and packaged in Canada">Imported in bulk and packaged in
                                Canada</option>
                            <option value="Chicago Rabbinical Council">Chicago Rabbinical Council</option>
                            <option value="Underwriters' Laboratory Certified, Canada \"C\" and U.S. US">Underwriters'
                                Laboratory Certified, Canada \"C\" and U.S. US</option>
                            <option value="Air cleaner performance standard e.g., humidifiers">Air cleaner performance
                                standard e.g., humidifiers</option>
                            <option value="Made in Canada from Domestic and Imported Ingredients">Made in Canada from
                                Domestic and Imported Ingredients</option>
                            <option value="Ethical Tea Partnership">Ethical Tea Partnership</option>
                            <option value="Federal Communications Commission (U.S.)">Federal Communications Commission
                                (U.S.)</option>
                            <option value="Eco Kreis">Eco Kreis</option>
                            <option
                                value="Organic Certifying Body – Trans Canada Organic Certification Services (TCO), Saskatchewan, Canada">
                                Organic Certifying Body – Trans Canada Organic Certification Services (TCO),
                                Saskatchewan, Canada</option>
                            <option value="Real California Cheese">Real California Cheese</option>
                            <option value="International Taste & Quality (iTQi) Superior Taste Award">International
                                Taste & Quality (iTQi) Superior Taste Award</option>
                            <option value="OKOTEST">OKOTEST</option>
                            <option value="Nyckelhalet">Nyckelhalet</option>
                            <option value="Health Check">Health Check</option>
                            <option value="Dansk IP Kvalitet">Dansk IP Kvalitet</option>
                            <option value="SCS Sustainably Grown">SCS Sustainably Grown</option>
                            <option value="Kosher Grand Rabbinate of Quebec Parve">Kosher Grand Rabbinate of Quebec
                                Parve</option>
                            <option value="MCIA Organic">MCIA Organic</option>
                            <option value="RSB – Roundtable on Sustainable Biomaterials">RSB – Roundtable on
                                Sustainable Biomaterials</option>
                            <option value="Aliments Prepares au Quebec">Aliments Prepares au Quebec</option>
                            <option value="Blue Angel">Blue Angel</option>
                            <option value="Organic Cotton">Organic Cotton</option>
                            <option value="Better Cotton Initiative">Better Cotton Initiative</option>
                            <option value="Schweizer Allergie Gütesiegel">Schweizer Allergie Gütesiegel</option>
                            <option value="Bio-LABEL Baden-Württemberg">Bio-LABEL Baden-Württemberg</option>
                            <option value="CCA Gluten Free">CCA Gluten Free</option>
                            <option value="Kosher COR Dairy">Kosher COR Dairy</option>
                            <option value="ISEAL Alliance">ISEAL Alliance</option>
                            <option value="GMP ISO 22716">GMP ISO 22716</option>
                            <option value="Canadian Federal Government – Dairy Product Grade">Canadian Federal
                                Government – Dairy Product Grade</option>
                            <option value="Dolphin Safe">Dolphin Safe</option>
                            <option value="Falken">Falken</option>
                            <option value="Fairtrade Sourced Ingredient Honey">Fairtrade Sourced Ingredient Honey
                            </option>
                            <option value="Seedling">Seedling</option>
                            <option value="Terra Vitis">Terra Vitis</option>
                            <option value="United Egg Producers Certified">United Egg Producers Certified</option>
                            <option value="PEFC">PEFC</option>
                            <option value="STAR K Kosher">STAR K Kosher</option>
                            <option value="KVBG Approved">KVBG Approved</option>
                            <option value="Kosher Western Kosher (WK)">Kosher Western Kosher (WK)</option>
                            <option value="Bird Friendly Coffee Smithsonian Certification">Bird Friendly Coffee
                                Smithsonian Certification</option>
                            <option value="Earthsure">Earthsure</option>
                            <option value="Canadian Certified Compostable">Canadian Certified Compostable</option>
                            <option value="Whole grains 50 percent Stamp">Whole grains 50 percent Stamp</option>
                            <option value="True Source Certified">True Source Certified</option>
                            <option value="Rainforest Alliance">Rainforest Alliance</option>
                            <option value="Kosher Chicago Rabbinical Council (CRC) Pareve">Kosher Chicago Rabbinical
                                Council (CRC) Pareve</option>
                            <option value="Halal Islamic Food and Nutrition Council of Canada (IFANCC)">Halal Islamic
                                Food and Nutrition Council of Canada (IFANCC)</option>
                            <option value="Halal Plus">Halal Plus</option>
                            <option value="Climate Neutral">Climate Neutral</option>
                        </select>
                    </div>
                </div>
                    {{-- Third Party Accreditation Symbol on Product Package Code --}}


                    {{-- Total Count --}}
                    <div class="form-group row">
                        <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Total
                            Count</label>
                        <div class="col-xxl-9">
                            <input type="text" class="form-control"
                                name="MPItem[0][Visible][Adhesive Tapes][count]" />
                        </div>
                    </div>
                    {{-- Total Count --}}

                    {{-- Warranty Text --}}
                    <div class="form-group row">
                        <label class="col-xxl-3 col-from-label fs-13 font-weight-bold"
                            style="color:#002f36;">Warranty Text</label>
                        <div class="col-xxl-9">
                            <input type="text" class="form-control"
                                name="MPItem[0][Visible][Adhesive Tapes][warrantyText]" />
                        </div>
                    </div>
                    {{-- Warranty Text --}}

                    {{-- Warranty URL --}}
                    <div class="form-group row">
                        <label class="col-xxl-3 col-from-label fs-13 font-weight-bold"
                            style="color:#002f36;">Warranty URL</label>
                        <div class="col-xxl-9">
                            <input type="text" class="form-control"
                                name="MPItem[0][Visible][Adhesive Tapes][warrantyURL]" />
                        </div>
                    </div>
                    {{-- Warranty URL --}}









                    {{-- <label class="col-xxl-3 col-from-label fs-13 font-weight-bold">Frequency Response Range</label> --}}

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
