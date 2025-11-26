@extends('backend.layouts.app')

@section('content')
<style>
    label{color:#232f3e !important;}
    .amazon-menu{min-height: auto;border-bottom: solid 1px #ccc;padding-bottom: 0 !important;overflow: hidden ;}
    .amazon-menu ul li a{font-size: 14px !important;color: #232f3e!important;letter-spacing: 0.9px;line-height: 20px!important;padding-bottom: 15px!important;padding-left: 15px!important;padding-right: 15px!important;border-radius: 0 !important;}
    .amazon-menu ul li a.active {font-weight: 700!important;border-bottom:5px solid #008296 !important;}
</style>
    @php
        // CoreComponentRepository::instantiateShopRepository();
        // CoreComponentRepository::initializeCache();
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
                        <a class="nav-link active" id="general-tab" href="#general" data-toggle="tab" data-target="#general"
                            type="button" role="tab" aria-controls="general" aria-selected="true">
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
                        <a class="nav-link" id="product_details-tab" href="#product_details" data-toggle="tab"
                            data-target="#product_details" type="button" role="tab" aria-controls="product_details"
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
                        <a class="nav-link" id="safety_compliance-tab" href="#safety_compliance" data-toggle="tab"
                            data-target="#safety_compliance" type="button" role="tab" aria-controls="safety_compliance"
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

                <div class="col-12" id="amazon_errors"></div>                
                <div class="col-12" id="form-container">                    
                    @include('backend.product.products.Wallmart.Partials.liston.speaker_amplifier_stand_full') 
                    {{-- 
                    @include('backend.product.products.Amazon_Partials.microphone_stand')
                    @include('backend.product.products.Amazon_Partials.microphone_stand_full')
                    @include('backend.product.products.Amazon_Partials.speaker_amplifier_stand')
                    @include('backend.product.products.Amazon_Partials.adhesive_tapes_full')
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
      
        $(document).on('submit', '#wallmartFormSubmit', function (e) {
                e.preventDefault();  
                submitwallmartDraft(this);            
            });

function submitwallmartDraft(form) {
    const formData = new FormData(form);
    $.ajax({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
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
                    li.textContent = `${issue.message} (Code: ${issue.code}, Severity: ${issue.severity})`;
                    ul.appendChild(li);
                });
                container.appendChild(ul);
            } else { container.textContent = "✅ No issues found"; }

            if (response.status == 'ACCEPTED') { container.textContent = response; } 
            else { console.warn('Unexpected response:', response); }
        },
        error: function(xhr) {
            console.error('AJAX error:', xhr.responseText);
        }
    });

    return false;
}
    </script>
    {{-- @include('partials.product.product_temp_data') --}}
@endsection
