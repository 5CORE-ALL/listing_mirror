@extends('backend.layouts.app')

@section('content')
    <style>
        label {
            color: #232f3e !important;
        }

        .amazon-menu {
            min-height: auto;
            border-bottom: solid 1px #ccc;
            padding-bottom: 0 !important;
            overflow: hidden;
        }

        .amazon-menu ul li a {
            font-size: 14px !important;
            color: #232f3e !important;
            letter-spacing: 0.9px;
            line-height: 20px !important;
            padding-bottom: 15px !important;
            padding-left: 15px !important;
            padding-right: 15px !important;
            border-radius: 0 !important;
        }

        .amazon-menu ul li a.active {
            font-weight: 700 !important;
            border-bottom: 5px solid #008296 !important;
        }
    </style>
    @php
        CoreComponentRepository::instantiateShopRepository();
        CoreComponentRepository::initializeCache();
    @endphp

    <div class="page-content">
        <div class="aiz-titlebar text-left mt-2 pb-2 px-3 px-md-2rem border-bottom border-gray">
            <div class="row align-items-center">
                <div class="col">
                    <h1 class="h3">{{ translate('Add New Product') }}</h1>
                </div>
                <div class="col">

                </div>
                <div class="col text-right">
                    <a class="btn btn-xs btn-soft-primary" href="javascript:void(0);" onclick="clearTempdata()">
                        {{ translate('Clear Tempdata') }}
                    </a>
                </div>

            </div>
        </div>

        <div class="col-12">

            {{-- MENU ITEMS --}}
            <div class="col-12">
                <!-- page side nav -->
                <div class="page-side-nav c-scrollbar-light px-3 py-2 col-12 h-auto w-100 text-center amazon-menu">
                    <ul class="nav nav-tabs d-inline-flex border-0 mx-auto" role="tablist" aria-orientation="horizontal">
                        <!-- General -->
                        <li class="nav-item">
                            <a class="nav-link active" id="general-tab" href="#general" data-toggle="tab"
                                data-target="#general" type="button" role="tab" aria-controls="general"
                                aria-selected="true">
                                {{ translate('Basic Information') }}
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" id="description-tab" href="#description" data-toggle="tab"
                                data-target="#description" type="button" role="tab" aria-controls="description"
                                aria-selected="true">
                                {{ translate('Description') }}
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" id="product_details-tab" href="#product_details" data-toggle="tab"
                                data-target="#product_details" type="button" role="tab" aria-controls="product_details"
                                aria-selected="true">
                                {{ translate('Product Details') }}
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" id="offer-tab" href="#offer" data-toggle="tab" data-target="#offer"
                                type="button" role="tab" aria-controls="offer" aria-selected="true">
                                {{ translate('Offer') }}
                            </a>
                        </li>



                        <li class="nav-item">
                            <a class="nav-link" id="safety_compliance-tab" href="#safety_compliance" data-toggle="tab"
                                data-target="#safety_compliance" type="button" role="tab"
                                aria-controls="safety_compliance" aria-selected="true">
                                {{ translate('Safety & Compliance') }}
                            </a>
                        </li>

                        {{-- <li class="nav-item">
                        <a class="nav-link" id="general-tab" href="#general" data-toggle="tab" data-target="#general"
                            type="button" role="tab" aria-controls="general" aria-selected="true">
                            {{ translate('Images') }}
                        </a>
                    </li> --}}


                    </ul>
                </div>
            </div>
            {{-- MENU ITEMS --}}

            {{-- TAB ITEMS --}}
            <div class="col-12">
                <!-- tab content -->
                <div class="flex-grow-1 p-sm-3 p-lg-2rem mb-2rem mb-md-0">
                    <!-- Error Meassages -->
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="col-12" id="ebay_errors"></div>
                    <div class="col-12" id="form-container">
                        @include('backend.product.products.Temu.Partials.drum_throne_full')
                        {{--
                    @include('backend.product.products.Amazon_Partials.microphone_stand')
                    @include('backend.product.products.Amazon_Partials.microphone_stand_full')
                    @include('backend.product.products.Amazon_Partials.adhesive_tapes_full')
                    @include('backend.product.products.Amazon_Partials.speaker_amplifier_stand')
                    @include('backend.product.products.Amazon_Partials.speaker_amplifier_stand_full')
                    @include('backend.product.products.Amazon_Partials.stool_seating_full')
                    --}}

                    </div>
                </div>
            </div>
            {{-- TAB ITEMS --}}

        </div>
    </div>

@endsection

@section('script')
    <script type="text/javascript">

    $(document).on('input', '#product_name', function(e) {
        const productName = $(this).val();
        axios.post("{{ route('liston.temu.getattributes') }}", {
            productName: productName
        }, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/json',
                 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            }
        })
        .then(response => {
            console.log('Attribute Template:', response.data);
            // TODO: Populate form fields or cache the result
        })
        .catch(error => {
            console.error('Error fetching attributes:', error.response?.data || error.message);
        });


    });

    </script>
    @include('partials.product.product_temp_data')
@endsection
