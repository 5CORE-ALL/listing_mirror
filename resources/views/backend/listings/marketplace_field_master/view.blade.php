@extends('backend.layouts.app')

@section('content')
    <div class="page-content mx-0">
        <div class="aiz-titlebar text-left mt-2 mb-3">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1 class="h3">{{ translate('View MarketPlace Credentials') }}</h1>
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

            <div class="row gutters-5">
                <div class="col-lg-12">

                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0 h6">{{ translate('General') }}</h5>
                        </div>

                        <div class="card-body">

  <div class="form-group row">
                                <label class="col-lg-2 col-from-label">{{ translate('MarketPlace Field Name') }} <span class="text-danger">*</span></label>
                                <div class="col-lg-8">
                                    <input type="text" class="form-control" name="field_name"
                                        placeholder="{{ translate('MarketPlace Field Name') }}" required value="{{ $field_master->field_name }}">
                                </div>
                            </div>

                             <div class="form-group row">
                                <label class="col-lg-2 col-from-label">{{ translate('Field Type') }} <span class="text-danger">*</span></label>
                                <div class="col-lg-8">
                                    <input type="text" class="form-control" name="type"
                                        placeholder="{{ translate('Field Type') }}" required value="{{ $field_master->type }}">
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-lg-2 col-from-label">{{ translate('Field Validation') }} </label>
                                <div class="col-lg-8">
                                    <input type="text" class="form-control" name="validation"
                                        placeholder="{{ translate('Field Validation') }}" value="{{ $field_master->validation }}">
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-lg-2 col-from-label">{{ translate('Status') }}</label>
                                <div class="col-lg-8">
                                    <select class="form-control aiz-selectpicker" name="status">
                                        <option value="1" @selected($field_master->status==1)>{{ translate('Active') }}</option>
                                        <option value="0" @selected($field_master->status==0)>{{ translate('Inactive') }}</option>
                                    </select>
                                </div>
                            </div>
                        </div>


                    </div>
                </div>
            </div>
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
