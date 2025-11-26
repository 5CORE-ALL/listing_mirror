@extends('backend.layouts.app')

@section('content')
    <div class="page-content mx-0">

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
                        <h5 class="mb-0 h6">{{ translate('Upload MarketPlace Products using CSV') }}</h5>
                    </div>

                    <div class="card-body">
                        <form class="form form-horizontal mar-top" action="{{ route('amazon.getproductschema') }}"
                            method="POST" id="getpr2oductschema">
                            @csrf

                            <div class="form-group row">
                                <label
                                    class="col-lg-4 col-from-label pr-0 mb-0 align-self-center">{{ translate('Product Type ( Schema Validation )') }}
                                    <span class="text-danger">*</span>
                                </label>
                                <div class="col-lg-8">
                                    <input type="text" class="form-control" name="productType" id="productType"
                                        placeholder="{{ translate('Product Type ( Schema Validation )')??session('productType') }}"
                                        required readonly value="{{ session('productType') }}">
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-lg-2 col-from-label">{{ translate('Content Type') }}</label>
                                <div class="col-lg-8">
                                    <select class="form-control aiz-selectpicker" name="uploadType" id="uploadType">
                                        <option>{{ translate('Select') }}</option>
                                        <option selected value="csv">{{ translate('CSV Format') }}</option>
                                        <option value="json">{{ translate('JSON Format') }}</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="csvfile" class="col-lg-2 col-from-label">{{ translate('CSV File') }} <span
                                        class="text-danger">*</span></label>
                                <div class="col-lg-8"><input type="file" id="file" class="form-control rounded-0"
                                        placeholder="{{ translate('CSV File') }}" name="csvfile"></div>
                            </div>
                            <div class="col-12">
                                <div class="float-right mb-3">
                                    <button type="submit" name="button"
                                        class="btn btn-primary">{{ translate('Upload File Data') }}</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        </form>
    </div>
@endsection
@section('script')
    <script type="text/javascript">
        $('#uploadType').on('change', function() {
            const type = $(this).val();
            if (type === "json") {
                $('#file').removeAttr("required");
                $("label[for='csvfile']>.text-danger").hide();
                $('#file').prop('disabled', true);
            } else {
                $('#file').attr("required", "required");
                $("label[for='csvfile']>.text-danger").show();
                $('#file').prop('disabled', false);
            }
        });
    </script>
@endsection
