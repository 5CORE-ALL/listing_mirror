@extends('backend.layouts.app')

@section('content')
<style>
    label{color:#232f3e !important;}
    .amazon-menu{min-height: auto;border-bottom: solid 1px #ccc;padding-bottom: 0 !important;overflow: hidden ;}
    .amazon-menu ul li a{font-size: 14px !important;color: #232f3e!important;letter-spacing: 0.9px;line-height: 20px!important;padding-bottom: 15px!important;padding-left: 15px!important;padding-right: 15px!important;border-radius: 0 !important;}
    .amazon-menu ul li a.active {font-weight: 700!important;border-bottom:5px solid #008296 !important;}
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

                <form id="amazonFormSubmit" action="{{ route('liston.ebay2.verify.listing') }}" method="post">
                @csrf
                <div class="form-group row">
                    <label class="col-xxl-3 col-from-label fs-13 font-weight-bold" style="color:#002f36;">
                        SKU <span class="text-danger">*</span></label>
                    <div class="col-xxl-9">
                        <input type="text" class="form-control " name="sku"
                            placeholder="SKU Example: DEMO-SW-BLK-M" />
                    </div>
                </div>
<div class="row pt-3">
        <div class="col-xxl-3">&nbsp;</div>
        <div class="col-xxl-9">
            <button type="submit" name="button" value="submit"
                class="mx-0 btn btn-success w-230px btn-md rounded-2 fs-14 fw-700 shadow-success action-btn"
                style="background:#138296;border:none;border-radius:0 !important;box-shadow:none !important;">Check</button>
        </div>
    </div>
                </form>
        </div>
    </div>

@endsection

@section('script')
    <script type="text/javascript">


  $(document).on('submit', '#amazonFormSubmit', function (e) {
                e.preventDefault();
                submitForm(this);
            });

function submitForm(form) {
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
    @include('partials.product.product_temp_data')
@endsection
