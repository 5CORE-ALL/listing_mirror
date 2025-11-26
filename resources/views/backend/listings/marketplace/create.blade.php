@extends('backend.layouts.app')

@section('content')
    <div class="page-content mx-0">
        <div class="aiz-titlebar text-left mt-2 mb-3">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1 class="h3">{{ translate('Add New MarketPlace') }}</h1>
                </div>
                <div class="col text-right">
                    <a class="btn btn-xs btn-soft-primary" href="javascript:void(0);" onclick="clearTempdata()">
                        {{ translate('Clear Tempdata') }}
                    </a>
                </div>
            </div>
        </div>
        <div class="">
            <!-- Error Meassages -->
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <!-- Data type -->
        <input type="hidden" id="data_type" value="digital">

        <form class="form form-horizontal mar-top" action="{{ route('marketplace.store') }}" method="POST"
            enctype="multipart/form-data" id="choice_form">
            <div class="row gutters-5">
                <div class="col-lg-12">
                    @csrf
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0 h6">{{ translate('General') }}</h5>
                        </div>

                        <div class="card-body">
                            <div class="form-group row">
                                <label class="col-lg-2 col-from-label">{{ translate('Channel Name') }} <span
                                        class="text-danger">*</span></label>
                                <div class="col-lg-8">
                                    <small>You can edit the channel name displayed.</small>
                                    <input type="text" class="form-control" name="channel_name"
                                        placeholder="{{ translate('Channel Name') }}" required>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-from-label">{{ translate('Marketplace') }} <span
                                        class="text-danger">*</span>
                                </label>
                                <div class="col-lg-8">
                                    <small>This section displays which region your Amazon store is being connected
                                        to.</small>
                                    <input type="text" class="form-control" name="marketplace"
                                        placeholder="{{ translate('Marketplace') }}" required>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-lg-2 col-from-label">{{ translate('Connection Status') }} <span
                                        class="text-danger">*</span></label>
                                <div class="col-lg-8">
                                    <small>This displays the status connection between your Amazon store and website</small>
                                    <input type="text" class="form-control" name="conntection_status"
                                        placeholder="{{ translate('Connection Status') }}" required>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-lg-2 col-from-label">{{ translate('Price Sync') }} <span
                                        class="text-danger">*</span></label>
                                <div class="col-lg-8">
                                    <small>Sync the Price on this channel with the Price on your Main Store
                                        Automatically.</small>
                                    <label class="aiz-switch aiz-switch-success mb-0 d-block"><input type="checkbox"
                                            name="price_sync" value="1"><span></span></label>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-lg-2 col-from-label">{{ translate('Use Sale Price') }} <span
                                        class="text-danger">*</span></label>
                                <div class="col-lg-8">
                                    <small>By default, we use Compare-at Price (if available) for Price Sync. This option
                                        allows your to use Price for Price Sync.</small>
                                    <label class="aiz-switch aiz-switch-success mb-0 d-block"><input type="checkbox"
                                            name="use_sale_price" value="1"><span></span></label>
                                </div>
                            </div>


                            <div class="form-group row">
                                <label class="col-lg-2 col-from-label">{{ translate('Currency') }} <span
                                        class="text-danger">*</span></label>
                                <div class="col-lg-8">
                                    <small>Automatically convert the price of listing on this channel if your Main Store and
                                        your channel does not have the same currency.</small>
                                    <label class="aiz-switch aiz-switch-success mb-0 d-block"><input type="checkbox"
                                            name="currency_conversion" value="1"><span></span></label>
                                </div>
                            </div>


                            <div class="form-group row">
                                <label class="col-lg-2 col-from-label">{{ translate('Price Rules') }} <span
                                        class="text-danger">*</span></label>
                                <div class="col-lg-10">
                                    <div class="col-12" style="border:solid 1px #ccc;border-radius:10px;">
                                        <div class="col-12 px-0 py-3">
                                            <small>Automatically adujust the prices of this channel in relation to the
                                                prices on our Main Store.</small>
                                            <div class="row mx-0 mt-2">
                                                <div class="col p-0">
                                                    <div class="form-group row mx-0">
                                                        <label
                                                            class="col-lg-6 p-0 col-from-label align-self-center my-0">{{ translate('Price Adjustment') }}</label>
                                                        <div class="col-lg-6 p-0">
                                                            <select class="form-control aiz-selectpicker"
                                                                name="marketplace_id">
                                                                <option>{{ translate('Select') }}</option>
                                                                <option value="increase" selected>
                                                                    {{ translate('Increase') }}</option>
                                                                <option value="decrease">{{ translate('Decrease') }}
                                                                </option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col">
                                                    <div class="form-group row mx-0">
                                                        <label
                                                            class="col-lg-5 p-0 col-from-label align-self-center my-0">{{ translate('product price by') }}</label>
                                                        <div class="col-lg-7 p-0"><input type="text"
                                                                class="form-control" name="product_price_adjustby"
                                                                value="0"></div>
                                                    </div>
                                                </div>
                                                <div class="col-4">
                                                    <div class="form-group row mx-0">
                                                        <select class="form-control aiz-selectpicker"
                                                            name="adjust_price_bypercent_fixed">
                                                            <option>{{ translate('Select') }}</option>
                                                            <option value="fixedamount" selected>
                                                                {{ translate('Fixed Amount') }}</option>
                                                            <option value="percent">{{ translate('Percent') }}</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row mx-0 mt-2">
                                                <div class="col p-0">
                                                    <div class="form-group row mx-0">
                                                        <label
                                                            class="col-lg-2 p-0 col-from-label align-self-center my-0">{{ translate('Price Adjustment') }}</label>
                                                        <div class="col-lg-3 p-0">
                                                            <select class="form-control aiz-selectpicker"
                                                                name="marketplace_id">
                                                                <option>{{ translate('Select') }}</option>
                                                                <option value="rounding">
                                                                    {{ translate('Rounding') }}</option>
                                                                <option value="norounding" selected>
                                                                    {{ translate('No Rounding') }}
                                                                </option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="form-group row">
                                <label class="col-lg-2 col-from-label">{{ translate('Status') }}</label>
                                <div class="col-lg-8">
                                    <select class="form-control aiz-selectpicker" name="status">
                                        <option value="1" selected>{{ translate('Active') }}</option>
                                        <option value="0">{{ translate('Inactive') }}</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group row">
                                <label class="col-lg-2 p-0 col-from-label align-self-center my-0">&nbsp;</label>
                                <div class="float mb-3">
                                    <button type="submit" name="button"
                                        class="btn btn-primary">{{ translate('Save Channel') }}</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection


@section('script')
    <!-- Treeview js -->
    <script src="{{ static_asset('assets/js/hummingbird-treeview.js') }}"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            $("#treeview").hummingbird();
        });
    </script>
@endsection
