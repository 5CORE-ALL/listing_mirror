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
                        <h5 class="mb-0 h6">{{ translate('Product Type to Get Schema for Validation') }}</h5>
                    </div>

                    <div class="card-body">

                        <form class="form form-horizontal mar-top" id="getproductschema" action="{{ route('amazon.getproductschema') }}" method="GET">
                            @csrf
                            <div class="form-group row">
                                <label
                                    class="col-lg-4 col-from-label pr-0 mb-0 align-self-center">{{ translate('Enter Product Type ( Get Schema for Product Type for Validation )') }}
                                    <span class="text-danger">*</span>
                                    {!! __('<br> <b class="text-danger">The schema will be saved to DataBase for next request upload.</b>') !!}
                                </label>
                                <div class="col-lg-8">
                                    <input type="text" class="form-control" name="productType" id="productType"
                                        placeholder="{{ translate('Enter Product Type ( Get Schema for Product Type for Validation )') }}"
                                        required>
                                </div>
                            </div>
                            <hr>

                            <div class="col-12 mt-2">
                                <div class="text-center mx-auto mb-1"> <button type="submit" name="button" id="getproductschemaBtn"
                                        class="btn btn-primary action-btn">{{ translate('Get Schema') }}</button></div>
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
    </script>
@endsection
