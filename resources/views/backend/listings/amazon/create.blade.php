@extends('backend.layouts.app')

@section('content')
    <div class="page-content mx-0">
        <div class="aiz-titlebar text-left mt-2 mb-3">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1 class="h3">{{ translate('Create MarketPlace Product Upload') }}</h1>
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

        <form class="form form-horizontal mar-top" action="{{ route('amazon.store') }}" method="POST"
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
                                    <select class="form-control aiz-selectpicker" name="marketplace" id="marketplace">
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
                                    <select class="form-control aiz-selectpicker" name="schema" id="schema">
                                        <option default>{{ translate('Select') }}</option>
                                        @foreach ($marketplaces as $marketplace)
                                            <option value="{{ $marketplace->id }}">{{ translate($marketplace->marketplace_name) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                        </div>

                    <div class="col-12">
                        <div class="float-right mb-3">
                            <button type="submit" name="button" class="btn btn-primary">{{ translate('Prepare Data') }}</button>
                        </div>
                    </div>

                    </div>


                    <div class="card" id="fielddiv" style="display:enone;">
                        <div class="card-header">
                            <h5 class="mb-0 h6">{{ translate('Fields') }}</h5>
                        </div>
                        <div class="card-body"></div>
                    </div>

                </div>
            </div>
        </form>
    </div>
@endsection
@section('script')
<script type="text/javascript">
$('#marketplace').on('change', function () {
    const marketplace_id = $(this).val();
    const $schemaDropdown = $('#schema');
    $schemaDropdown.empty();

    if (marketplace_id) {
        $.ajax({
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            type: 'POST',
            url: "{{ route('marketplace.mappings.marketplace.id') }}",
            data: { marketplace_id: marketplace_id },
            success: function (response) {
                console.log(response);
                if (response.status && Array.isArray(response.data)) {
                    $schemaDropdown.append('<option value="">Select Schema</option>');
                    response.data.forEach(function (item) {
                        $schemaDropdown.append($('<option>', {value: item.id,text: item.value}));
                    });
                     $('#schema').selectpicker('refresh');

                } else {$schemaDropdown.append('<option value="">No schemas found</option>');}
            },
            error: function (xhr) {
                console.error('AJAX error:', xhr);
                $schemaDropdown.append('<option value="">Error loading schemas</option>');
            }
        });
    }
});


$('#schema').on('change', function () {
    const schema_id = $(this).val();
    const $fieldDiv = $('#fielddiv .card-body');

    if (!schema_id) return;

    $.ajax({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type: 'POST',
        url: "{{ route('marketplace.mappings.schema.items.id') }}",
        data: { schema_id },
        success: function (response) {
            console.log('Schema Fields Response:', response);

            if (response.status && Array.isArray(response.data) && response.data.length > 0) {
                let tableHtml = `
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Type</th>
                                <th>Validation</th>
                            </tr>
                        </thead>
                        <tbody>
                `;

                response.data.forEach((item, index) => {
                    tableHtml += `
                        <tr>
                            <td>${index + 1}</td>
                            <td>${item.id}</td>
                            <td>${item.name}</td>
                            <td>${item.type ?? '-'}</td>
                            <td>${item.validation ?? '-'}</td>
                        </tr>
                    `;
                });

                tableHtml += `</tbody></table>`;
                $fieldDiv.html(tableHtml).show();
            } else {
                $fieldDiv.html('<div class="alert alert-warning">No fields found for this schema.</div>').show();
            }
        },
        error: function (xhr) {
            console.error('AJAX error:', xhr);
            $fieldDiv.html('<div class="alert alert-danger">Failed to load schema fields. Please try again.</div>').show();
        }
    });
});
</script>
@endsection
