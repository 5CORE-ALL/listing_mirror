@extends('backend.layouts.app')

@section('content')
    <div class="page-content mx-0">
        <div class="aiz-titlebar text-left mt-2 mb-3">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1 class="h3">{{ translate('Add MarketPlace Schema') }}</h1>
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

        <form class="form form-horizontal mar-top" action="{{ route('marketplace.mappings.store') }}" method="POST"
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
                                <label class="col-lg-2 col-from-label">{{ translate('Market Place') }}  <span class="text-danger">*</span></label>
                                <div class="col-lg-8">
                                    <select class="form-control aiz-selectpicker" name="marketplace">
                                        <option default>{{ translate('Select') }}</option>
                                        @foreach ($marketplaces as $marketplace)
                                        <option value="{{ $marketplace->id }}">{{ translate($marketplace->marketplace_name) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-from-label">{{ translate('Schema Name') }} <span class="text-danger">*</span></label>
                                <div class="col-lg-8">
                                    <input type="text" class="form-control" name="schema_name"
                                        placeholder="{{ translate('Schema Name') }}" required>
                                </div>
                            </div>

                             <div class="form-group row">
                                <label class="col-lg-2 col-from-label">{{ translate('Description') }} <span class="text-danger">*</span></label>
                                <div class="col-lg-8">
                                    <input type="text" class="form-control" name="description"
                                        placeholder="{{ translate('Description') }}" required>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-lg-2 col-from-label">{{ translate('version') }} </label>
                                <div class="col-lg-8">
                                    <input type="text" class="form-control" name="version"
                                        placeholder="{{ translate('version') }}" >
                                </div>
                            </div>

                             <div class="form-group row">
                                <label class="col-lg-2 col-from-label">{{ translate('type') }} </label>
                                <div class="col-lg-8">
                                    <input type="text" class="form-control" name="type"
                                        placeholder="{{ translate('type') }}" >
                                </div>
                            </div>

                              <div class="form-group row">
                                <label class="col-lg-2 col-from-label">{{ translate('Fields') }} </label>
                                <div class="col-lg-8">
                                         <select class="form-control aiz-selectpicker" data-live-search="true" data-selected-text-format="count" name="fields[]" id="fields" multiple>
                                            @foreach ($fields as $key => $field)
                                                <option  value="{{ $field->id }}">{{$field->field_name}}</option>
                                            @endforeach
                                        </select>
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
                        <div class="float-right mb-3">
                            <button type="submit" name="button" class="btn btn-primary">{{ translate('Save MarketPlace Schema') }}</button>
                        </div>
                    </div>

                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection
