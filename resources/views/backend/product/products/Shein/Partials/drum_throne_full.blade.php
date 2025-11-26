<form id="sheinFormSubmit" action="{{ route('liston.shein.submitListing') }}" method="post" enctype="multipart/form-data">
    @csrf
    <div class="tab-content">
        <div class="tab-pane fade active show" id="general" role="tabpanel" aria-labelledby="general-tab">
            <div class="bg-white">



                {{-- 1 --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;"> Product Name <span class="text-danger">*</span></label>
                    <div class="col-xxl-9"> <input type="text" class="form-control"  name="product_name" id="product_name" placeholder="Example: Sony QuietComfort Noise Cancelling Wireless Headphones" /> </div>
                </div>
                {{-- 1 --}}

                {{-- product Type --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
                        Category <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker" name="category_id" id="category_id"
                            data-live-search="true" required>
                            <option value="">{{ translate('Select Product Type') }}</option>

                                @foreach ($categories as $key=>$category)
                                    <option value="{{ $category['category_id'] }}">{{ $category['category_name'] }}</option>
                                @endforeach
                        </select>
                    </div>
                </div>
                {{-- product Type --}}

                {{-- Level1 --}}
                 <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
                        Category 1<span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker" name="category_id2" id="category_id2"
                            data-live-search="true" required>
                            <option value="">{{ translate('Select Sub Category') }}</option>
                        </select>
                    </div>
                </div>
                {{-- Level1 --}}

                  {{-- Level2 --}}
                 <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
                        Category 2<span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker" name="category_id3" id="category_id3"
                            data-live-search="true" required>
                            <option value="">{{ translate('Select Sub Category') }}</option>
                        </select>
                    </div>
                </div>
                {{-- Level2 --}}

                  {{-- Level3 --}}
                 <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
                        Category 3<span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker" name="category_id4" id="category_id4"
                            data-live-search="true" >
                            <option value="">{{ translate('Select Sub Category') }}</option>
                        </select>
                    </div>
                </div>
                {{-- Level3 --}}





                {{-- SKU --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
                        SKU <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control" name="supplier_code"
                            placeholder="SKU Example: DEMO-SW-BLK-M" />
                    </div>
                </div>
                {{-- SKU --}}




                {{-- brand_code --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
                        Brand <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker" name="brand_code" id="brand_code"
                            data-live-search="true" required>
                            <option value="">{{ translate('Select') }}</option>
                            @foreach ($brands as $brand)
                                <option value="{{$brand['brand_code']}}">{{$brand['brand_name']}}</option>
                            @endforeach
                        </select>
                        <input type="hidden" name="product_type_id" id="product_type_id" />
                    </div>
                </div>
                {{-- brand_code --}}

            </div>
        </div>
        <div class="tab-pane fade" id="description" role="tabpanel" aria-labelledby="description-tab">
            <div class="bg-white">

                {{-- Product Description --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
                        Product Description <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <textarea class="form-control" rows="3" name="description"
                            placeholder="Example: This summer, boots by Jette made from high quality suede leather are real gems. They visually highlight the craftsmanship and fine leather braid positioned at the top of the shaft"
                            required=""></textarea>
                    </div>
                </div>
                {{-- Product Description --}}

                mpn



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
                                    <input type="hidden" name="images[]" value="" class="selected-files">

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
                <div id="attributeForm"></div>
            </div>
        </div>

        <div class="tab-pane fade" id="offer" role="tabpanel" aria-labelledby="offer-tab">
            <div class="bg-white">

                {{-- Item Condition --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
                        Item Condition <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker" name="condition"
                            id="condition_type" data-live-search="true" placeholder="Example: New">
                            <option value="NEW">New</option>
                        </select>
                    </div>
                </div>
                {{-- Item Condition --}}



                {{-- Quantity --}}

                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;"> Quantity <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control " name="quantity" placeholder="152" required="" />
                    </div>
                </div>
                {{-- Quantity --}}

               <hr>
            </div>
        </div>

        {{-- Safety & Compliance --}}
        <div class="tab-pane fade" id="safety_compliance" role="tabpanel"
            aria-labelledby="safety_compliance-tab">
            <div class="bg-white">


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
