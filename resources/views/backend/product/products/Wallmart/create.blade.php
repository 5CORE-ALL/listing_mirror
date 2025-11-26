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
                    <h1 class="h3">{{ translate('Add New Product') }} <b>( WALLMART )</b></h1>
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
                                {{ translate('Required to list') }}
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" id="description-tab" href="#description" data-toggle="tab"
                                data-target="#description" type="button" role="tab" aria-controls="description"
                                aria-selected="true">
                                {{ translate('Required to sell on Walmart website') }}
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" id="inventory-tab" href="#inventory" data-toggle="tab"
                                data-target="#inventory" type="button" role="tab" aria-controls="inventory"
                                aria-selected="true">
                                {{ translate('Inventory') }}
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" id="offer-tab" href="#offer" data-toggle="tab" data-target="#offer"
                                type="button" role="tab" aria-controls="offer" aria-selected="true">
                                {{ translate('Required for the item to be visible on Walmart website') }}
                            </a>
                        </li>



                        <li class="nav-item">
                            <a class="nav-link" id="rtisaboww-tab" href="#rtisaboww" data-toggle="tab"
                                data-target="#rtisaboww" type="button" role="tab" aria-controls="rtisaboww"
                                aria-selected="true">
                                {{ translate('Recommended to improve search and browse on Walmart website') }}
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

                    <div class="col-12" id="wallmart_errors"></div>



                    <div class="col-12" id="form-container2"></div>
                    <div class="col-12" id="form-container">
                        @include('backend.product.products.Wallmart.Partials.guitar picks_full')
                        {{-- 
                        @include('backend.product.products.Wallmart.Partials.bass drum pedals_full')
                        @include('backend.product.products.Wallmart.Partials.instrument power amplifiers_full')
                        @include('backend.product.products.Wallmart.Partials.power cables_full')
                        @include('backend.product.products.Wallmart.Partials.stringed instrument strings_full')
                        @include('backend.product.products.Wallmart.Partials.megaphones_full')
                        @include('backend.product.products.Wallmart.Partials.capos_full')
                        @include('backend.product.products.Wallmart.Partials.audio mixers_full')
                        @include('backend.product.products.Wallmart.Partials.network cables_full')
                        @include('backend.product.products.Wallmart.Partials.music performance benches & stools_full')
                        @include('backend.product.products.Wallmart.Partials.speaker_amplifier_stand_full')
                        @include('backend.product.products.Wallmart.Partials.microphones_full')                        
                        @include('backend.product.products.Wallmart.Partials.adhesive_tapes_full')
                        @include('backend.product.products.Wallmart.Partials.home speakers & subwoofers_full')
                        @include('backend.product.products.Wallmart.Partials.musical instrument stands_full')
                        @include('backend.product.products.Wallmart.Partials.guitar picks_full')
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
        $(document).on('input', '#productName', function(e) {
            e.preventDefault();
            const productName = $(this).val();
            if (!productName) return;
            getProductRecommendations(productName);
        });


        function getProductRecommendations(productName) {
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                type: "POST",
                url: '{{ route('products.wallmart.getrecommendations') }}',
                data: {
                    productName: productName
                },
                success: function(response) {
                    if (response.status == "success") {
                        let html = '<option value="">Select Product Type</option>';
                        response.options.forEach(function(item) {
                            html += `<option value="${item.value}">${item.label}</option>`;
                        });
                        $('#productType').html(html);
                        AIZ.plugins.bootstrapSelect('refresh');
                    }
                },
                error: function(xhr) {
                    console.error('AJAX error:', xhr.responseText);
                }
            });
            return false;
        }


        $(document).on('change', '#productType', function(e) {
            e.preventDefault();
            const productType = $(this).val();        

                document.querySelectorAll('[name*="Network Cables"]').forEach(el => {
                    el.name = el.name.replace('Network Cables', productType);
                });
         
            if (!productType) return;
            getProductSchema(productType);
        });


        function getProductSchema(productType) {
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                type: "POST",
                url: "{{ route('products.wallmart.getProductSchema2') }}",
                data: {
                    productType: productType
                },
                success: function(response) {
                    if (response.status === 'success') {
                        $('#dRftitbvoWw').html(response.visible);
                        $('#dRtisaboWw').html(response.searchable);
                    } else {
                        console.warn('Unexpected response:', response);
                    }
                },
                error: function(xhr) {
                    console.error('AJAX error:', xhr.responseText);
                }
            });
            return false;
        }

        $(document).on('submit', '#wallmartFormSubmit', function(e) {
            e.preventDefault();
            submitwallmartDraft(this);
        });

        function submitwallmartDraft(form) {
            const formData = new FormData(form);
            const errors = [];
    
    // Validate number fields
form.querySelectorAll('input').forEach(input => {
    const type = input.getAttribute('type');
    if (type !== 'number' && type !== 'integer') return;

    let rawValue = input.value.trim();
    const name = input.name;
    const isRequired = input.hasAttribute('required');

    // Skip optional fields if empty
    if (!isRequired && rawValue === '') return;

    // Clean value: remove non-numeric characters except dot and minus
    rawValue = rawValue.replace(/[^0-9.\-]/g, '');
    rawValue = rawValue.replace(/[^0-9.\-]/g, '').replace(/(W|Ohm)/gi, '');

    const value = parseFloat(rawValue);
    const min = parseFloat(input.getAttribute('min')) || 0;

    if (isNaN(value)) {
        errors.push(`${name} must be a valid number`);
    } else if (value < min) {
        errors.push(`${name} must be at least ${min}`);
    }
});



    // Show validation errors before AJAX
    if (errors.length > 0) {
        const container = document.getElementById("wallmart_errors");
        container.innerHTML = "";
        const ul = document.createElement("ul");
        errors.forEach(msg => {
            const li = document.createElement("li");
            li.textContent = msg;
            ul.appendChild(li);
        });
        container.appendChild(ul);
        return false;
    }

    
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                type: "POST",
                url: form.action,
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    console.log(response);
                    const container = document.getElementById("wallmart_errors");
                    container.innerHTML = "";
                    if (response.issues && response.issues.length > 0) {
                        const ul = document.createElement("ul");
                        response.issues.forEach(issue => {
                            const li = document.createElement("li");
                            li.textContent =
                                `${issue.message} (Code: ${issue.code}, Severity: ${issue.severity})`;
                            ul.appendChild(li);
                        });
                        container.appendChild(ul);
                    } else {
                        container.textContent = "✅ No issues found";
                    }

                    if (response.status == 'ACCEPTED') {
                        container.textContent = response;
                    } else {
                        console.warn('Unexpected response:', response);
                    }
                },
                error: function(xhr) {
                    console.error('AJAX error:', xhr.responseText);
                }
            });

            return false;
        }

    

        const MAX_BULLETS = 10;

        function reindexBulletPoints(prefix) {
            const BULLET_NAME_PREFIX = 'MPItem[0][Visible][' + prefix + '][keyFeatures]';
            const container = document.getElementById('bulletpoint_container');
            const wrappers = container.querySelectorAll('.bullet-wrapper');

            wrappers.forEach((wrapper, i) => {
                const textarea = wrapper.querySelector('textarea');
                const index = i + 2; // Start from Bullet Point 2
                textarea.name = `${BULLET_NAME_PREFIX}[]`;
            });

            updateBulletPointButtons(wrappers.length);
        }

        function addmorebulletpoint(prefix) {
            const container = document.getElementById('bulletpoint_container');
            const currentCount = container.querySelectorAll('.bullet-wrapper').length;

            if (currentCount >= MAX_BULLETS) return;

            const wrapper = document.createElement('div');
            wrapper.className = 'bullet-wrapper';

            const textarea = document.createElement('textarea');
            textarea.className = 'form-control bullet_point my-1';
            textarea.required = true;
            textarea.rows = 3;
            textarea.placeholder = `Key Feature ${currentCount + 1}`;

            wrapper.appendChild(textarea);
            container.appendChild(wrapper);

            reindexBulletPoints(prefix);
        }


        function removelastbulletpoint() {
            const container = document.getElementById('bulletpoint_container');
            const wrappers = container.querySelectorAll('.bullet-wrapper');

            if (wrappers.length > 2) {
                container.removeChild(wrappers[wrappers.length - 1]);
                reindexBulletPoints();
            }
        }

        function updateBulletPointButtons(count) {
            $("#addmorebulletpoint").toggle(count < MAX_BULLETS);
            $("#removelastbulletpoint").toggle(count > 2);
        }

        $(document).on('click', '#addmorebulletpoint', function(e) {
            e.preventDefault();
            var prefix = $("#productType").val();
            addmorebulletpoint(prefix);
        });

        $(document).on('click', '#removelastbulletpoint', function(e) {
            e.preventDefault();
            removelastbulletpoint();
        });


        document.addEventListener('DOMContentLoaded', () => {
            const container = document.getElementById('bulletpoint_container');
            const textareas = Array.from(container.querySelectorAll('textarea'));

            // Keep only the first 2
            const initialTwo = textareas.slice(0, 2);
            container.innerHTML = ''; // Clear all

            initialTwo.forEach((textarea) => {
                const wrapper = document.createElement('div');
                wrapper.className = 'bullet-wrapper';
                wrapper.appendChild(textarea);
                container.appendChild(wrapper);
            });

            reindexBulletPoints();
        });
    </script>
    @include('partials.product.product_temp_data')
@endsection
