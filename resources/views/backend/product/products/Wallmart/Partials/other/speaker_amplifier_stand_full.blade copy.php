<form id="wallmartFormSubmit" action="{{ route('products.wallmart.submitDraftDirect') }}" method="post"
    enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="MPItemFeedHeader[businessUnit]" value="WALMART_US" />
<input type="hidden" name="MPItemFeedHeader[locale]" value="en" />
<input type="hidden" name="MPItemFeedHeader[version]" value="5.0.20250121-19_24_23-api" />
    <div class="tab-content">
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
                                    name="MPItem[0][Orderable][productIdentifiers][productId][productIdType]"
                                    data-live-search="true" placeholder="Example: UPC">
                                    <option value="">Select</option>
                                    <option value="GTIN">{{ translate('GTIN') }}</option>
                                    <option value="ISBN">{{ translate('ISBN') }}</option>
                                    <option value="UPC" selected>{{ translate('UPC') }}</option>
                                    <option value="EAN">{{ translate('EAN') }} </option>
                                </select>
                            </div>
                            <div class="col-xxl-9 pl-0"><input type="text" class="form-control"
                                    name="MPItem[0][Orderable][productIdentifiers][productId]" /></div>

                        </div>
                    </div>
                </div>
                {{-- Product ID --}}

                {{-- SKU --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">SKU <span
                            class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control" name="MPItem[0][Orderable][sku]" />
                    </div>
                </div>
                {{-- SKU --}}
                <hr>
                <label class="col-xxl-12 p-0 pb-4 col-from-label fs-13 font-weight-bold"> Item info</label>

                {{-- 1 --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Product Name
                        <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control"
                            name="MPItem[0][Visible][Furniture , Miscellaneous Furniture , Speaker Stands][productName]" />
                    </div>
                </div>
                {{-- 1 --}}

                {{-- site Description --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Site
                        Description <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <textarea class="form-control" rows="3"
                            name="MPItem[0][Visible][Furniture , Miscellaneous Furniture , Speaker Stands][shortDescription]" required=""></textarea>
                    </div>
                </div>
                {{-- site Description --}}

                {{-- keyFeatures --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Key
                        Features<span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <textarea class="form-control" rows="3"
                            name="MPItem[0][Visible][Furniture , Miscellaneous Furniture , Speaker Stands][keyFeatures][]" required=""></textarea>
                    </div>
                </div>
                {{-- keyFeatures --}}

                <hr>
                {{-- product Type --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Categorization
                        <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker" data-live-search="true">
                            <option value="" selected>
                                {{ translate('Furniture / Miscellaneous Furniture / Speaker Stands') }}</option>
                        </select>
                    </div>
                </div>
                {{-- product Type --}}
                <hr>
                <label class="col-xxl-12 p-0 pb-4 col-from-label fs-13 font-weight-bold"> Brand info</label>
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Brand name
                        <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control "
                            name="MPItem[0][Visible][Furniture , Miscellaneous Furniture , Speaker Stands][brand]"
                            required="" value="5 CORE" />
                    </div>
                </div>

                <hr>
                <label class="col-xxl-12 p-0 pb-4 col-from-label fs-13 font-weight-bold"> Fulfillment</label>
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Fulfillment
                        options <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker" name="MPItem[0][Orderable][fulfillment]"
                            data-live-search="true">
                            <option value="">Select</option>
                            <option value="seller" selected>{{ translate('Seller Fullfilled') }}</option>
                            <option value="wfs">{{ translate('Wallmart Fullfilled') }}</option>
                        </select>
                    </div>
                </div>
                <hr>
                <label class="col-xxl-12 p-0 pb-4 col-from-label fs-13 font-weight-bold"> Condition</label>
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Type of
                        Condition <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker"
                            name="MPItem[0][Visible][Furniture , Miscellaneous Furniture , Speaker Stands][condition]"
                            data-live-search="true">
                            <option value="">Select</option>
                            <option value="New" selected>New</option>
                        </select>
                    </div>
                </div>
                <hr>
                <label class="col-xxl-12 p-0 pb-4 col-from-label fs-13 font-weight-bold"> Images</label>

                <div class="row">
                    <div class="col-md-3">
                        <div class="input-group d-block" data-toggle="aizuploader" data-type="image"
                            data-multiple="false">
                            <div class="input-group-prepend">
                                <div class="input-group-text bg-soft-secondary font-weight-medium p-0 file-preview1">
                                    <img src="{{ static_asset('assets/img/upload_placeholder.jpg') }}"
                                        class="img-fluid">
                                    {{-- {{ translate('Browse') }} --}}
                                </div>
                            </div>
                            <div class="form-control file-amount d-block w-100 text-center font-weight-bold">
                                {{ translate('MAIN') }}</div>
                            <input type="hidden"
                                name="MPItem[0][Visible][Furniture , Miscellaneous Furniture , Speaker Stands][mainImageUrl]"
                                value="https://uc9dd9097dfd11dd05a846fbcdb4.previews.dropboxusercontent.com/p/thumb/ACxNvQ3hhESsW7O6_12zkc41QADe5NJTsazdrx6sntoyePFiO3O7AMYUZYce62vaIBL-xrttn-2PJvHS2RIuXpCg7mK0BNddpTppsQpCSJFiR-SYO5nuX6ILfuda2EVikntzUHGXE26zizJz8gp6cDb9-uBgqbsB-DHg87WxEhpA8lKXVMOQ4VXrq3xMiuWpO_vwelpBgNEDerqq__SwLgr0V0aOJ18jrw_OvlhAYKxCINEzmqcM7O3KxrgfEEXeXDlctKVAJ2TK5dZR2VJ1qTI1emN3g2jg58TYc4NVKk_96aEpjHIujh0zH2tP_7uGJPYigSfO10-y8Fab2lJ-anaZRYXS1c3rQ-15EHuIhZ_Vaw/p.jpeg" class="selected-files">

                        </div>
                        <div class="file-preview box sm"></div>
                    </div>
                    <div class="col-md-3">
                        <div class="input-group  d-block" data-toggle="aizuploader" data-type="image"
                            data-multiple="true">
                            <div class="input-group-prepend">
                                <div class="input-group-text bg-soft-secondary font-weight-medium p-0">
                                    <img src="{{ static_asset('assets/img/upload_placeholder.jpg') }}"
                                        class="img-fluid">
                                    {{-- {{ translate('Browse') }} --}}
                                </div>
                            </div>
                            <div class="form-control file-amount d-block w-100 text-center font-weight-bold">
                                {{ translate('1') }}</div>
                            <input type="hidden"
                                name="MPItem[0][Visible][Furniture , Miscellaneous Furniture , Speaker Stands][productSecondaryImageURL][]"
                                value="https://uc2b74e2d08385429603e97f9ecf.previews.dropboxusercontent.com/p/thumb/ACx9Acehcme_T5v5inYomEIN7Fyet1zZf5ONRFT2dcJk2G94RaL4sUVPS_AUi1IKFAe675re834C48UQr9uKkKxTDa5Kb9FwpiA8rbtVBqgLRyzDdfUh3KFsfEsm9MD7EcFrBzfRRoexWOQlOxwi61y-O2w6KDD5PFoOzmKZWOaJxYLzHbwBv9kAqGRWa8ku8MbixMpfBIsUwPkGXyJhZS88GDCaN5TPDeoD75rQWnjuSKCDfeKr64xI6CgFynvu6tVKae1-IrMw1odCGY0UsCyiXVBtSAMEycRPcWIhsQfAUNixwSz_lyjWRaZhHbtSiOKF99LLoIe-CyTr0bVxOfWii7GLQujgAftcAMGo0cYXcw/p.jpeg" class="selected-files">
                        </div>
                        <div class="file-preview box sm"></div>
                    </div>


                </div>

            </div>
        </div>
        <div class="tab-pane fade" id="description" role="tabpanel" aria-labelledby="description-tab">
            <div class="bg-white">

                {{-- Selling Price --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;"> Selling
                        Price <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <input type="number" class="form-control" name="MPItem[0][Orderable][price]" />
                    </div>
                </div>
                {{-- Selling Price --}}

                {{-- Shipping Weight (lbs) --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;"> Shipping
                        Weight (lbs) <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <input type="number" class="form-control" name="MPItem[0][Orderable][ShippingWeight]" />
                    </div>
                </div>
                {{-- Shipping Weight (lbs) --}}

                {{-- country of origion --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Country of
                        Origin <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker" name="country_of_origin[0][value]"
                            id="MPItem[0][Visible][Furniture , Miscellaneous Furniture , Speaker Stands][country_of_origin_substantial_transformation]"
                            data-live-search="true" placeholder="Example: China">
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



            </div>
        </div>
        <div class="tab-pane fade" id="product_details" role="tabpanel" aria-labelledby="product_details-tab">
            <div class="bg-white">
                <label class="col-xxl-12 p-0 pb-4 col-from-label fs-13 font-weight-bold"> Inventory</label>


                {{-- Fulfillment Center ID --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Fulfillment
                        Center ID <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker" name="MPItem[0][Orderable][fulfillmentCenterID]"
                            data-live-search="true">
                            <option value="">Select</option>
                            <option value="10002812648" selected>10002812648</option>
                        </select>
                    </div>
                </div>
                {{-- Fulfillment Center ID --}}

                {{-- Inventory Quantity --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Inventory
                        Quantity <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <input type="number" class="form-control" name="MPItem[0][Orderable][quantity]" />
                    </div>
                </div>
                {{-- Inventory Quantity --}}
            </div>
        </div>

        <div class="tab-pane fade" id="offer" role="tabpanel" aria-labelledby="offer-tab">
            <div class="bg-white">

                <label class="col-xxl-12 p-0 pb-4 col-from-label fs-13 font-weight-bold"> Required for the item to be
                    visible on Walmart website</label>

                {{-- Is Prop 65 Warning Required --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Is Prop 65
                        Warning Required</label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker"
                            name="MPItem[0][Visible][Furniture , Miscellaneous Furniture , Speaker Stands][isProp65WarningRequired]"
                            data-live-search="true">
                            <option value="">Select</option>
                            <option value="Yes" selected>Yes</option>
                            <option value="No" selected>No</option>
                        </select>
                    </div>
                </div>
                {{-- Is Prop 65 Warning Required --}}


                {{-- Assembled Product Depth --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Assembled
                        Product Depth <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <div class="row">
                            <div class="col-xxl-9 pl-0"><input type="text" class="form-control"
                                    name="MPItem[0][Visible][Furniture , Miscellaneous Furniture , Speaker Stands][assembledProductLength][measure]"
                                    placeholder="Measure" /></div>
                            <div class="col-xxl-3 pr-0">
                                <select class="form-control aiz-selectpicker"
                                    name="MPItem[0][Visible][Furniture , Miscellaneous Furniture , Speaker Stands][assembledProductLength][unit]"
                                    data-live-search="true" placeholder="Example: UPC">
                                    <option value="">Select</option>
                                    <option value="in" selected>{{ translate('in') }}</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Assembled Product Depth --}}

                {{-- Assembled Product Height --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Assembled
                        Product Height <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <div class="row">
                            <div class="col-xxl-9 pl-0"><input type="text" class="form-control"
                                    name="MPItem[0][Visible][Furniture , Miscellaneous Furniture , Speaker Stands][assembledProductHeight][measure]"
                                    placeholder="Measure" /></div>
                            <div class="col-xxl-3 pr-0">
                                <select class="form-control aiz-selectpicker"
                                    name="MPItem[0][Visible][Furniture , Miscellaneous Furniture , Speaker Stands][assembledProductHeight][unit]"
                                    data-live-search="true" placeholder="Example: UPC">
                                    <option value="">Select</option>
                                    <option value="in" selected>{{ translate('in') }}</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Assembled Product Height --}}

                {{-- Assembled Product Weight --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Assembled
                        Product Weight <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <div class="row">
                            <div class="col-xxl-9 pl-0"><input type="text" class="form-control"
                                    name="MPItem[0][Visible][Furniture , Miscellaneous Furniture , Speaker Stands][assembledProductWeight][measure]"
                                    placeholder="Measure" /></div>
                            <div class="col-xxl-3 pr-0">
                                <select class="form-control aiz-selectpicker"
                                    name="MPItem[0][Visible][Furniture , Miscellaneous Furniture , Speaker Stands][assembledProductWeight][unit]"
                                    data-live-search="true" placeholder="Example: UPC">
                                    <option value="">Select</option>
                                    <option value="lb" selected>{{ translate('lb') }}</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Assembled Product Weight --}}

                {{-- Assembled Product Width --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Assembled
                        Product Width <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <div class="row">
                            <div class="col-xxl-9 pl-0"><input type="text" class="form-control"
                                    name="MPItem[0][Visible][Furniture , Miscellaneous Furniture , Speaker Stands][assembledProductWidth][measure]"
                                    placeholder="Measure" /></div>
                            <div class="col-xxl-3 pr-0">
                                <select class="form-control aiz-selectpicker"
                                    name="MPItem[0][Visible][Furniture , Miscellaneous Furniture , Speaker Stands][assembledProductWidth][unit]"
                                    data-live-search="true" placeholder="Example: UPC">
                                    <option value="">Select</option>
                                    <option value="lb" selected>{{ translate('lb') }}</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Assembled Product Width --}}



                {{-- Color --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;"> Color
                        <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control "
                            name="MPItem[0][Visible][Furniture , Miscellaneous Furniture , Speaker Stands][color]" required="" />
                    </div>
                </div>
                {{-- Color --}}

                {{-- Has Written Warranty --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Has Written
                        Warranty <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker"
                            name="MPItem[0][Visible][Furniture , Miscellaneous Furniture , Speaker Stands][has_written_warranty]"
                            data-live-search="true" placeholder="Example: UPC">
                            <option value="">Select</option>
                            <option value="No">No</option>
                            <option value="Yes - Warranty Text">Yes - Warranty Text</option>
                            <option value="Yes - Warranty URL">Yes - Warranty URL</option>
                        </select>
                    </div>
                </div>
                {{-- Has Written Warranty --}}

                {{-- Material --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold"
                        style="color:#002f36;">Material</label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control "
                            name="MPItem[0][Visible][Furniture , Miscellaneous Furniture , Speaker Stands][material]" />
                    </div>
                </div>
                {{-- Material --}}

                {{-- Net Content --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Net Content
                        <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <div class="row">

                            <div class="col-xxl-3 pr-0">
                                <select class="form-control aiz-selectpicker"
                                    name="MPItem[0][Visible][Furniture , Miscellaneous Furniture , Speaker Stands][netContent][productNetContentUnit]"
                                    data-live-search="true">
                                    <option value="Case">Case</option>
                                    <option value="Centiliter">Centiliter</option>
                                    <option value="Centimeter">Centimeter</option>
                                    <option value="Count">Count</option>
                                    <option value="Cubic Foot">Cubic Foot</option>
                                    <option value="Each">Each</option>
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
                            <div class="col-xxl-9 pl-0"><input type="text" class="form-control"
                                    name="MPItem[0][Visible][Furniture , Miscellaneous Furniture , Speaker Stands][netContent][productNetContent]" />
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Net Content --}}

                {{-- Small Parts Warning Code --}}
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">Small Parts
                        Warning Code <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <select class="form-control aiz-selectpicker"
                            name="MPItem[0][Visible][Furniture , Miscellaneous Furniture , Speaker Stands][smallPartsWarnings]"
                            data-live-search="true" multiple>
                            <option value="No Warning Applicable">No Warning Applicable</option>
                            <option value="1 - Choking hazard is a small ball">1 - Choking hazard is a small ball
                            </option>
                            <option value="2 - Choking hazard contains small ball">2 - Choking hazard contains small
                                ball</option>
                            <option value="3 - Choking hazard contains small parts">3 - Choking hazard contains small
                                parts</option>
                            <option value="4 - Choking hazard balloon">4 - Choking hazard balloon</option>
                            <option value="5 - Choking hazard is a marble">5 - Choking hazard is a marble</option>
                            <option value="6 - Choking hazard contains a marble">6 - Choking hazard contains a marble
                            </option>
                        </select>
                    </div>
                </div>
                {{-- Small Parts Warning Code --}}
            </div>
        </div>

        {{-- Safety & Compliance --}}
        <div class="tab-pane fade" id="safety_compliance" role="tabpanel" aria-labelledby="safety_compliance-tab">
            <div class="bg-white"></div>
        </div>
         {{-- Safety & Compliance --}}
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
