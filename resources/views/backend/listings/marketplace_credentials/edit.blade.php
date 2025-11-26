@extends('backend.layouts.app')

@section('content')
    <div class="page-content mx-0">
        <div class="aiz-titlebar text-left mt-2 mb-3">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1 class="h3">{{ translate('Edit MarketPlace Credentials') }}</h1>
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

        <form class="form form-horizontal mar-top" action="{{ route('marketplace.credentials.update') }}" method="POST"
            enctype="multipart/form-data" id="choice_form">
            <div class="row gutters-5">
                <div class="col-lg-12">
                    @csrf
                    <input type="hidden" name="credential_id" value="{{ $marketplace_credentials->id }}">

                    <div class="card-body">


                            <div class="form-group row">
                                <label class="col-lg-2 col-from-label">{{ translate('Market Place') }}  <span class="text-danger">*</span></label>
                                <div class="col-lg-8">
                                    <select class="form-control aiz-selectpicker" name="marketplace_id">
                                        <option>{{ translate('Select') }}</option>
                                        @foreach ($marketplaces as $marketplace)
                                        <option value="{{ $marketplace->id }}" @selected($marketplace->id==$marketplace_credentials->marketplace_id)>{{ translate($marketplace->marketplace_name) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-from-label">{{ translate('MarketPlace Account ID') }} <span class="text-danger">*</span></label>
                                <div class="col-lg-8">
                                    <input type="text" class="form-control" name="accountid"
                                        placeholder="{{ translate('MarketPlace Account ID') }}" required value="{{ $marketplace_credentials->accountid }}">
                                </div>
                            </div>

                             <div class="form-group row">
                                <label class="col-lg-2 col-from-label">{{ translate('MarketPlace API Key') }} <span class="text-danger">*</span></label>
                                <div class="col-lg-8">
                                    <input type="text" class="form-control" name="lmc_key"
                                        placeholder="{{ translate('MarketPlace API Key') }}" required value="{{ $marketplace_credentials->lmc_key }}">
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-lg-2 col-from-label">{{ translate('MarketPlace API Secret') }} </label>
                                <div class="col-lg-8">
                                    <input type="text" class="form-control" name="lmc_secret"
                                        placeholder="{{ translate('MarketPlace API Secret') }}" value="{{ $marketplace_credentials->lmc_secret }}">
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-lg-2 col-from-label">{{ translate('Status') }}</label>
                                <div class="col-lg-8">
                                    <select class="form-control aiz-selectpicker" name="status">
                                        <option value="1" @selected($marketplace->status==1)>{{ translate('Active') }}</option>
                                        <option value="0" @selected($marketplace->status==0)>{{ translate('Inactive') }}</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                    <div class="col-12">
                        <div class="float-right mb-3">
                            <button type="submit" name="button" class="btn btn-primary">{{ translate('Update MarketPlace Credentials') }}</button>
                        </div>
                    </div>

                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection
