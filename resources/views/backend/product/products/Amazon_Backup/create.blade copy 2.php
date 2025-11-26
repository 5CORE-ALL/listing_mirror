@extends('backend.layouts.app')

@section('content')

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
                <div class="col text-right">
                    <a class="btn btn-xs btn-soft-primary" href="javascript:void(0);" onclick="clearTempdata()">
                        {{ translate('Clear Tempdata') }}
                    </a>
                </div>

            </div>
        </div>

        <div class="d-sm-flex">
            <!-- page side nav -->
            <div class="page-side-nav c-scrollbar-light px-3 py-2">
                <ul class="nav nav-tabs flex-sm-column border-0" role="tablist" aria-orientation="vertical">
                    <!-- General -->
                    <li class="nav-item">
                        <a class="nav-link" id="general-tab" href="#general" data-toggle="tab" data-target="#general"
                            type="button" role="tab" aria-controls="general" aria-selected="true">
                            {{ translate('General') }}
                        </a>
                    </li>

                </ul>
            </div>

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
                <div class="w-100">
                    <div class="form-group row">
                        <label class="col-xxl-3 col-from-label fs-13">{{ translate('Product Keyword') }}
                            <span class="text-danger">*</span></label>
                        <div class="col-xxl-9">
                            <input type="text" class="form-control @error('name') is-invalid @enderror"
                                name="amazonkeyword" value="{{ old('amazonkeyword') }}"
                                placeholder="{{ translate('Product Keyword') }}"
                                onchange="findAmazonkeywords($(this).val())" required>
                        </div>
                    </div>

                    <div class="form-group row" id="brand">
                        <label class="col-xxl-3 col-from-label fs-13">{{ translate('Product Type') }}</label>
                        <div class="col-xxl-9">
                            <select class="form-control aiz-selectpicker" name="productType" id="productType"
                                data-live-search="true" onchange="selectProductSchema($(this).val())">
                                <option value="">{{ translate('Select Product Type') }}</option>
                            </select>
                        </div>
                    </div>
                </div>
                <h5 class="mb-3 pb-3 fs-17 fw-700" style="border-bottom: 1px dashed #e4e5eb;">
                    {{ translate('Amazon Data For') }} <span id="productType"></span></h5>
                <div class="w-100">
                    <div class="col-12">
                        <form id="amazonFormSubmit" onsubmit="return submitAmazonDraft(this);"
                            action="{{ route('products.amazon.submitDraft') }}" method="post">
                            @csrf
                            <input type="hidden" name="product_type" id="product_type" />
                            <div class="col-12">
                                <div class="form-group">
                                    <label>SKU</label>
                                    <input type="text" name="sku[0][value]" class="form-control" value="">
                                </div>
                            </div>


                            <div class="col-xxl-12 col-xl-12" id="form-container">
                                @if ($schema)
                                    @foreach ($schema['properties'] as $field => $definition)
                                        @php
                                            $title = $definition['title'] ?? ucfirst(str_replace('_', ' ', $field));
                                            $description = $definition['description'] ?? '';
                                            $examples = $definition['examples'][0] ?? '';
                                            $type = $definition['type'] ?? 'string';
                                            $minItems = $definition['minItems'] ?? 1;
                                            $maxItems = $definition['maxItems'] ?? 1;
                                            $itemsSchema = $definition['items']['properties'] ?? [];
                                            $isRequired = in_array($field, $schema['required'] ?? []);
                                        @endphp

                                        <div class="form-group">
                                            <label for="{{ $field }}">{{ $title }}</label>
                                            @if ($description)
                                                <small class="form-text text-muted">{{ $description }}</small>
                                            @endif

                                            @if ($type === 'array' && isset($itemsSchema['value']))
                                                @for ($i = 0; $i < $maxItems; $i++)
                                                    <div class="input-group mb-2">
                                                        <input type="text"
                                                            name="amazon_attributes[{{ $field }}][{{ $i }}][value]"
                                                            class="form-control"
                                                            placeholder="{{ $itemsSchema['value']['examples'][0] ?? $examples }}"
                                                            minlength="{{ $itemsSchema['value']['minLength'] ?? 0 }}"
                                                            maxlength="{{ $itemsSchema['value']['maxLength'] ?? 200 }}"
                                                            value="{{ old("amazon_attributes.$field.$i.value") }}"
                                                            @if ($isRequired) required @endif>

                                                        @if (isset($itemsSchema['language_tag']))
                                                            <input type="text"
                                                                name="amazon_attributes[{{ $field }}][{{ $i }}][language_tag]"
                                                                class="form-control"
                                                                placeholder="Language Tag (e.g., en-US)"
                                                                value="{{ old("amazon_attributes.$field.$i.language_tag", 'en-US') }}">
                                                        @endif
                                                    </div>
                                                @endfor
                                            @elseif ($type === 'boolean')
                                                <select name="amazon_attributes[{{ $field }}]" class="form-control">
                                                    <option value="true"
                                                        {{ old("amazon_attributes.$field") === 'true' ? 'selected' : '' }}>
                                                        Yes</option>
                                                    <option value="false"
                                                        {{ old("amazon_attributes.$field") === 'false' ? 'selected' : '' }}>
                                                        No</option>
                                                </select>
                                            @elseif ($type === 'string')
                                                <input type="text" name="amazon_attributes[{{ $field }}]"
                                                    class="form-control" placeholder="{{ $examples }}"
                                                    minlength="{{ $definition['minLength'] ?? 0 }}"
                                                    maxlength="{{ $definition['maxLength'] ?? 200 }}"
                                                    value="{{ old("amazon_attributes.$field") }}"
                                                    @if ($isRequired) required @endif>
                                            @else
                                                <input type="text" name="amazon_attributes[{{ $field }}]"
                                                    class="form-control" value="{{ old("amazon_attributes.$field") }}"
                                                    @if ($isRequired) required @endif>
                                            @endif
                                        </div>
                                    @endforeach
                                @endif

                            </div>
                            <button type="submit" name="button" value="submit"
                                class="mx-2 btn btn-success w-230px btn-md rounded-2 fs-14 fw-700 shadow-success action-btn">Submit
                                Listing</button>
                        </form>
                    </div>
                </div>


            </div>
        </div>
    </div>

@endsection

@section('script')
   
    <script type="text/javascript">
       
        function unwrapValue(val) {
            try {
                // Try to parse JSON if it's a stringified object
                const parsed = JSON.parse(val);
                if (parsed && typeof parsed === 'object' && 'value' in parsed && Object.keys(parsed).length === 1) {
                    return parsed.value;
                }
            } catch (e) {
                // Not JSON, return as-is
            }
            return val;
        }

        function buildCleanPayload(form) {
            const raw = $(form).serializeArray();
            const payload = {};

            raw.forEach(({
                name,
                value
            }) => {
                const path = name.replace(/\]/g, '').split('[');
                let ref = payload;

                for (let i = 0; i < path.length; i++) {
                    const key = path[i];
                    const nextKey = path[i + 1];

                    if (i === path.length - 1) {
                        // Final key: assign unwrapped value
                        ref[key] = unwrapValue(value);
                    } else {
                        // Create nested object or array if needed
                        if (!ref[key]) {
                            ref[key] = /^\d+$/.test(nextKey) ? [] : {};
                        }
                        ref = ref[key];
                    }
                }
            });

            return payload;
        }


        function submitAmazonDraft(form) {
            const payload = buildCleanPayload(form);
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                type: "POST",
                url: form.action, // safer than hardcoding route
                contentType: "application/json",
                data: JSON.stringify(payload),

                success: function(response) {
                    console.log(response);
                    const container = document.getElementById("amazon_errors");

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
                    if (response.status === 'success') {
                        // You can add success UI feedback here
                    } else {
                        console.warn('Unexpected response:', response);
                    }
                },
                error: function(xhr) {
                    console.error('AJAX error:', xhr.responseText);
                }
            });

            return false; // prevent default form submission
        }



        function findAmazonkeywords(keyword) {
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                type: "POST",
                url: '{{ route('products.amazon.findkeyword') }}',
                data: {
                    keyword: keyword
                },
                success: function(response) {
                    if (response.status === 'success') {
                        let html = '<option value="">Select Product Type</option>';
                        response.options.forEach(function(item) {
                            html += `<option value="${item.value}">${item.label}</option>`;
                        });
                        $('#productType').html(html);
                        AIZ.plugins.bootstrapSelect('refresh');
                    } else {
                        console.warn('Unexpected response:', response);
                    }
                },
                error: function(xhr) {
                    console.error('AJAX error:', xhr.responseText);
                }
            });
        }

        function selectProductSchema(productType) {
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                type: "POST",
                url: '{{ route('products.amazon.getProductSchema') }}',
                data: {
                    productType: productType
                },
                success: function(response) {
                    //           const container = document.getElementById('form-container');
                    // container.innerHTML = '';
                    document.getElementById('product_type').value = productType;
                    const schemaProps = response.schema.properties;
                    console.log(schemaProps);
                    const payload = response.payload;
                    const conditions = response.schema.allOf || [];

                    // const activeFields = new Set(Object.keys(schemaProps));

                    // // Evaluate all conditions
                    // conditions.forEach(rule => {
                    //     if (rule.if && rule.then?.required) {
                    //         if (evaluateCondition(rule.if, payload)) {
                    //             rule.then.required.forEach(field => activeFields.add(field));
                    //         }
                    //     }
                    // });

                    // // Render only active fields
                    // for (const fieldKey of activeFields) {
                    //     const fieldDef = schemaProps[fieldKey];

                    //     if (
                    //         fieldDef.type === 'array' &&
                    //         fieldDef.items?.type === 'object' &&
                    //         typeof fieldDef.items.properties === 'object'
                    //     ) {
                    //         renderComplexArrayField(fieldKey, fieldDef, payload[fieldKey], container);
                    //     }
                    // }


                    if (response.status === 'success') {
                        //  document.body.appendChild();
                    } else {
                        console.warn('Unexpected response:', response);
                    }

                    const container = document.getElementById('form-container');
                    container.innerHTML = ''; // Clear previous content

                    const formdata = response.formdata;

                    formdata.forEach(field => {
                        const wrapper = document.createElement('div');
                        wrapper.className = 'form-group';

                        const label = document.createElement('label');
                        label.textContent = field.label;

                        let input;

                        if (field.type === 'select' && Array.isArray(field.options)) {
                            input = document.createElement('select');
                            input.name = field.name;
                            input.className = 'form-control';

                            field.options.forEach(option => {
                                const opt = document.createElement('option');
                                opt.value = option.value;
                                opt.textContent = option.value || option
                                    .value; // ✅ Use label if available
                                if (option.value === field.value) {
                                    opt.selected = true;
                                }
                                input.appendChild(opt);
                            });
                        } else {
                            input = document.createElement('input');
                            input.type = 'text';
                            input.name = field.name;
                            input.value = field.value;
                            input.className = 'form-control';
                        }

                        wrapper.appendChild(label);
                        wrapper.appendChild(input);
                        container.appendChild(wrapper);
                    });

                },
                error: function(xhr) {
                    console.error('AJAX error:', xhr.responseText);
                }
            });
        }

        function evaluateCondition(condition, payload) {
            if (!condition || typeof condition !== 'object') return false;

            // Check required fields
            if (Array.isArray(condition.required)) {
                for (const field of condition.required) {
                    if (!payload[field] || payload[field] === '') return false;
                }
            }

            // Check enum values (nested)
            if (condition.properties) {
                for (const field in condition.properties) {
                    const prop = condition.properties[field];

                    if (prop.contains?.properties?.value?.enum) {
                        const expectedEnum = prop.contains.properties.value.enum;
                        const actualValue = payload[field]?.[0]?.value ?? payload[field]?.value;

                        if (!expectedEnum.includes(actualValue)) return false;
                    }
                }
            }

            return true;
        }


        function createFormFromSchema(fieldMeta = {}, payload = {}, diagnostics = []) {
            const form = document.createElement('form');
            const issueMap = {};

            // Map diagnostics to fields
            diagnostics.forEach(issue => {
                const field = issue.field;
                if (!issueMap[field]) issueMap[field] = [];
                issueMap[field].push(issue.message);
            });

            for (const key in fieldMeta) {
                const meta = fieldMeta[key];
                const label = document.createElement('label');
                label.textContent = meta.label || key;
                label.title = meta.description || '';
                form.appendChild(label);

                let input;
                const value = payload[key];

                switch (meta.type) {
                    case 'string':
                        input = document.createElement('input');
                        input.type = 'text';
                        input.value = value ?? '';
                        break;
                    case 'number':
                    case 'integer':
                        input = document.createElement('input');
                        input.type = 'number';
                        input.value = value ?? 0;
                        break;
                    case 'boolean':
                        input = document.createElement('input');
                        input.type = 'checkbox';
                        input.checked = value ?? false;
                        break;
                    case 'array':
                        input = document.createElement('textarea');
                        input.value = JSON.stringify(value ?? []);
                        break;
                    case 'object':
                        input = document.createElement('textarea');
                        input.value = JSON.stringify(value ?? {});
                        break;
                    default:
                        input = document.createElement('input');
                        input.value = value ?? '';
                }

                input.name = key;

                // Highlight issues
                if (issueMap[key]) {
                    input.style.border = '2px solid red';
                    input.title += '\n' + issueMap[key].join('\n');
                }

                // Add required indicator
                if (meta.required) {
                    label.textContent += ' *';
                }

                form.appendChild(input);
                form.appendChild(document.createElement('br'));
            }

            return form;
        }

        function renderAllComplexArrayFields(schemaProps, payload = {}, container) {
            for (const fieldKey in schemaProps) {
                const fieldDef = schemaProps[fieldKey];

                // Only process array-of-object fields
                if (
                    fieldDef.type === 'array' &&
                    fieldDef.items?.type === 'object' &&
                    typeof fieldDef.items.properties === 'object'
                ) {
                    renderComplexArrayField(fieldKey, fieldDef, payload[fieldKey], container);
                }
            }
        }

        function renderComplexArrayField(fieldKey, fieldDef, fieldValue = [], container) {
            const itemsDef = fieldDef.items.properties || {};
            const isEnumField = key => itemsDef[key]?.enum;

            fieldValue = Array.isArray(fieldValue) ? fieldValue : [{}];

            fieldValue.forEach((entry, index) => {
                const group = document.createElement('fieldset');
                group.style.marginBottom = '1em';
                group.style.border = '1px solid #ccc';
                group.style.padding = '0.5em';

                const legend = document.createElement('legend');
                legend.textContent = `${fieldKey} [${index + 1}]`;
                group.appendChild(legend);

                for (const subKey in itemsDef) {
                    const subDef = itemsDef[subKey];
                    const label = document.createElement('label');
                    label.textContent = subDef.title || subKey;
                    label.style.display = 'block';

                    let input;

                    if (isEnumField(subKey)) {
                        input = document.createElement('select');
                        subDef.enum.forEach(opt => {
                            const option = document.createElement('option');
                            option.value = opt;
                            option.textContent = opt;
                            input.appendChild(option);
                        });
                        input.value = entry[subKey] ?? '';
                    } else {
                        input = document.createElement('input');
                        input.type = 'text';
                        input.value = entry[subKey] ?? '';
                    }

                    input.name = `${fieldKey}[${index}][${subKey}]`;

                    // Hide marketplace_id
                    if (subKey === 'marketplace_id') {
                        input.type = 'hidden';
                        input.value = 'ATVPDKIKX0DER'; // default or dynamic
                    }

                    group.appendChild(label);
                    group.appendChild(input);
                }

                container.appendChild(group);
            });

            // Add button to append new entry
            const addBtn = document.createElement('button');
            addBtn.textContent = `Add ${fieldKey}`;
            addBtn.type = 'button';
            addBtn.onclick = () => {
                renderComplexArrayField(fieldKey, fieldDef, [{}], container);
            };
            container.appendChild(addBtn);
        }
    </script>
    @include('partials.product.product_temp_data')    
@endsection
