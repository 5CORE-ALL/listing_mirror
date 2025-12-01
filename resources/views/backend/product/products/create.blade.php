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

            {{-- MENU ITEMS --}}
            <div class="col-12">
                <!-- page side nav -->
            <div class="page-side-nav c-scrollbar-light px-3 py-2 col-12 h-auto w-100 text-center amazon-menu">
                <ul class="nav nav-tabs d-inline-flex border-0 mx-auto" role="tablist" aria-orientation="horizontal">
                    <!-- General -->
                    <li class="nav-item">
                        <a class="nav-link active" id="general-tab" href="#general" data-toggle="tab" data-target="#general"
                            type="button" role="tab" aria-controls="general" aria-selected="true">
                            {{ translate('Product Identity') }}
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
                            data-target="#safety_compliance" type="button" role="tab" aria-controls="safety_compliance"
                            aria-selected="true">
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

                <div class="col-12" id="amazon_errors"></div>
                <div class="col-12" id="form-container">
                    @include('backend.product.products.Amazon_Partials.item_stand_full')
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
      const MAX_BULLETS = 10;
const MAX_GK = 5;
const MAX_SPECIAL_FEATURES = 5;
const MAX_materials = 14;

function reindexFields(containerId, labelPrefix, inputType, inputNamePrefix) {
    const container = document.getElementById(containerId);
    const children = container.children;

    for (let i = 0; i < children.length; i++) {
        const div = children[i];
        const label = div.querySelector('label');
        const input = div.querySelector('input, textarea');

        if (label) {
            label.innerHTML = `${labelPrefix} ${i + 1} <span class="text-danger">*</span>`;
        }
        if (input) {
            input.name = `${inputNamePrefix}[${i}][value]`;
        }
    }
}

function updateButtons(containerId, maxCount, addBtnId, removeBtnId) {
    const count = document.getElementById(containerId).children.length;
    $(`#${addBtnId}`).toggle(count < maxCount);
    $(`#${removeBtnId}`).toggle(count > 1);
}

function addField(containerId, labelPrefix, inputType, inputNamePrefix, maxCount, inputlist) {
    const container = document.getElementById(containerId);
    if (container.children.length >= maxCount) return;

    const index = container.children.length;

    const div = document.createElement('div');
    div.className = 'form-group row';

    const label = document.createElement('label');
    label.className = 'col-xxl-3 col-form-label fs-13 font-weight-bold';
    label.style.color = '#002f36';
    label.innerHTML = `${labelPrefix} ${index + 1} <span class="text-danger">*</span>`;

    const inputDiv = document.createElement('div');
    inputDiv.className = 'col-xxl-9';

    const input = document.createElement(inputType);
    input.className = 'form-control';
    input.placeholder = 'Example: 2 Year Manufacturer';
    input.required = true;
    input.name = `${inputNamePrefix}[${index}][value]`;
    if (inputlist) input.setAttribute('list', inputlist);

    inputDiv.appendChild(input);
    div.appendChild(label);
    div.appendChild(inputDiv);
    container.appendChild(div);

    updateButtons(containerId, maxCount, `addmore${inputNamePrefix}`, `remove${inputNamePrefix}`);
}

function removeField(containerId, labelPrefix, inputType, inputNamePrefix, maxCount, inputlist) {
    const container = document.getElementById(containerId);
    if (container.children.length > 1) {
        container.removeChild(container.lastChild);
        reindexFields(containerId, labelPrefix, inputType, inputNamePrefix);
        updateButtons(containerId, maxCount, `addmore${inputNamePrefix}`, `remove${inputNamePrefix}`);
    }
}

// Bullet Points
$(document).on('click', '#addmorebulletpoint', () => {
    addField('bulletpoint_container', 'Bullet Point', 'textarea', 'bullet_point', MAX_BULLETS, '');
});
$(document).on('click', '#removelastbulletpoint', () => {
    removeField('bulletpoint_container', 'Bullet Point', 'textarea', 'bullet_point', MAX_BULLETS, '');
});

// Generic Keywords
$(document).on('click', '#addmoregk', (e) => {
    e.preventDefault();
    addField('gk_container', 'Generic Keyword', 'input', 'generic_keyword', MAX_GK, '');
});
$(document).on('click', '#removelastgk', (e) => {
    e.preventDefault();
    removeField('gk_container', 'Generic Keyword', 'input', 'generic_keyword', MAX_GK, '');
});

// Special Features
$(document).on('click', '#addmorespecial_features', (e) => {
    e.preventDefault();
    addField('special_features_container', 'Special Features', 'input', 'special_feature', MAX_SPECIAL_FEATURES, 'special_featuresi');
});
$(document).on('click', '#removelastspecial_features', (e) => {
    e.preventDefault();
    removeField('special_features_container', 'Special Features', 'input', 'special_feature', MAX_SPECIAL_FEATURES, 'special_featuresi');
});

// Materials
$(document).on('click', '#addmorematerials', (e) => {
    e.preventDefault();
    addField('materials_container', 'Material', 'input', 'material', MAX_materials, 'materialsi');
});
$(document).on('click', '#removelastmaterials', (e) => {
    e.preventDefault();
    removeField('materials_container', 'Material', 'input', 'material', MAX_materials, 'materialsi');
});



            // $(document).on('submit', '#amazonFormSubmit', function (e) {
            //     e.preventDefault();
            //     submitAmazonDraft(this);
            // });


            $(document).on('click', '#saveDraft, #SavenPublish', function (e) {
    e.preventDefault();
      $('#loaderContainer2').show();
    const isDraft = $(this).attr('id') === 'saveDraft';
    $('#onlydraft').val(isDraft ? '1' : '0');
    submitAmazonForm($('#amazonFormSubmit'));
});

       $(document).ready(function () {
    // $('#saveDraft, #SavenPublish').on('click', function (e) {
    //     e.preventDefault(); // Prevent native form submission
    //     const isDraft = $(this).attr('id') === 'saveDraft';
    //     $('#onlydraft').val(isDraft);
    // });

    // Prevent accidental native submission via Enter key or other triggers
    $('#amazonFormSubmit').on('submit', function (e) {
        e.preventDefault();
        // const $form = $('#amazonFormSubmit');
        // console.log("Form Submitted");
        // submitAmazonForm($form); // AJAX submission
    });
});


function submitAmazonForm($form) {
    const formElement = $form[0];
    if (!formElement || !(formElement instanceof HTMLFormElement)) {
        console.error('submitAmazonForm: Expected an HTMLFormElement.');
        return;
    }

    const formData = new FormData(formElement);
    const $errorContainer = $('#amazon_errors');
    const $formContainer = $('#form-container');


    $errorContainer.empty();

    $.ajax({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type: "POST",
        url: "{{ route('products.amazon.submitDraftDirect') }}",
        data: formData,
        processData: false,
        contentType: false,
        success: function (response) {
            console.log(response);
            const result = response?.result ?? response;
          if (Array.isArray(result?.issues) && result.issues.length > 0) {
    const ul = $('<ul class="error-list"></ul>');

    result.issues.forEach(issue => {
        const rawMessage = issue?.message ?? 'Unknown issue';
        const attribute = Array.isArray(issue?.attributeNames) ? issue.attributeNames.join(', ') : 'Unknown';

        // Split message at "for the attribute"
        let displayMessage = rawMessage;
        const splitIndex = rawMessage.indexOf('for the attribute');
        if (splitIndex !== -1) {
            displayMessage = rawMessage.substring(splitIndex + 'for the attribute'.length).trim();
        }

        const li = $('<li class="error-item"></li>').text(`${displayMessage} [${attribute}]`);
        ul.append(li);
    });

    $errorContainer.empty().append(

   `<div class="alert alert-danger" role="alert">
    <div class="col">
        <h4 class="alert-heading">Listing Issues!</h4>
        <p class="mb-0">${ul}</p>
    </div>

</div>`
    );
} else if (result.status === 'ACCEPTED') {
                $('#loaderContainer2').hide();
                $errorContainer.html(`<h3>Listing Submitted Successfully. Listing Submission Id:${result.submissionId}</h3>`);
                $formContainer.hide();

            } else {
                $errorContainer.text('✅ No issues found');
                console.warn('Unexpected response:', response);
                $('#loaderContainer2').hide();
                const result = response?.result ?? response;
                if (result === 'product already exists in draft') {
                    $errorContainer.html(`<div class="alert alert-danger" role="alert">
    <div class="col">
        <h4 class="alert-heading">Error!</h4>
        <p class="mb-0">Product Already Exists in Draft.</p>
    </div>
    <div class="col-12 text-center"><button class="mx-0 btn btn btn-danger" onclick="window.location.reload()">OK</button></div>
</div>`);
                } else if (result === 'drafted') {
                    $errorContainer.html(`<div class="alert alert-success" role="alert">
    <div class="col">
        <h4 class="alert-heading">Success!</h4>
        <p class="mb-0">Product Drafted Successfully.</p>
    </div>
    <div class="col-12 text-center"><button class="mx-0 btn btn btn-success" onclick="window.location.reload()">OK</button></div>
</div>`);
                }
                else{

                }
                $formContainer.hide();
            }
        },
        error: function (xhr) {
            console.error('AJAX error:', xhr.responseText);
            $errorContainer.text('❌ Submission failed. Please try again.');
            $('#loaderContainer2').hide();
        }
    });
}

        function findItemName1(itemname) {
            if (!itemname || itemname.trim().length === 0) return;
            $.ajax({
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                type: "POST",
                url: '{{ route('products.amazon.findkeyword') }}',
                data: { keyword: itemname },
                success: function(response) {
                    if (response.status === 'success') {
                        let html = '<option value="">Select Product Type</option>';
                        response.options.forEach(function(item) { html += `<option value="${item.value}">${item.label}</option>`; });
                        if (!response.options.length) { $('#searchbykeyword').toggle(); }
                        $('#productType').html(html);
                        AIZ.plugins.bootstrapSelect('refresh');
                    } else { console.warn('Unexpected response:', response); }
                },
                error: function(xhr) { console.error('AJAX error:', xhr.responseText);}
            });
        }

async function findItemName(itemname) {
    $('#loaderContainer').show();
  const trimmed = itemname?.trim();
  if (!trimmed) return;

  try {
    const response = await fetch('{{ route('products.amazon.findkeyword') }}', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
      },
      body: JSON.stringify({ keyword: trimmed })
    });

    const data = await response.json();
    if (data.status === 'success') {
      const $productType = $('#productType');
      const html = [
        '<option value="">Select Product Type</option>',
        ...data.options.map(opt => `<option value="${opt.value}">${opt.label}</option>`)
      ].join('');

      if (!data.options.length) $('#searchbykeyword').toggle();
      $productType.html(html);
      AIZ?.plugins?.bootstrapSelect?.('refresh');
      $('#loaderContainer').hide();
      $productType.focus();
    } else {
      console.warn('Unexpected response:', data);
    }
  } catch (err) {
    console.error('Fetch error:', err);
  }
}

        function findAmazonkeywords(keyword) {
              $('#loaderContainer').show();
            if (!keyword || keyword.trim().length === 0) return;
            $.ajax({
                headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                type: "POST",
                url: '{{ route('products.amazon.findkeyword') }}',
                data: {keyword: keyword},
                success: function(response) {
                    if (response.status === 'success') {
                        let html = '<option value="">Select Product Type</option>';
                        response.options.forEach(function(item) { html += `<option value="${item.value}">${item.label}</option>`; });
                        if (!response.options.length) { $('#searchbykeyword').hide(); }
                        $('#productType').html(html);
                        AIZ.plugins.bootstrapSelect('refresh');
                          $('#loaderContainer').hide();
                    } else { console.warn('Unexpected response:', response); }
                },
                error: function(xhr) { console.error('AJAX error:', xhr.responseText); }
            });
        }




             $(document).on('change', '#productType', function () {
    const productType = $(this).val();
    const productTypeText = $(this).find('option:selected').text();
    const itemName = $('input[name="item_name[0][value]"]').val();


    if (!productType) return;

    $.ajax({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        type: "POST",
        url: '{{ route('products.amazon.getProductSchema') }}',
        data: { productType ,itemName,productTypeText},
        dataType: 'html',
        success: function (response) {
            $('#form-container').html(response);
        },
        error: function (xhr) { console.error('AJAX error:', xhr.responseText); }
    });
});
    </script>
    @include('partials.product.product_temp_data')
@endsection
