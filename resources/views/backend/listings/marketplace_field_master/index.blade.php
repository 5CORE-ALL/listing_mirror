@extends('backend.layouts.app')

@section('content')

<div class="aiz-titlebar text-left mt-2 mb-3">
    {{-- @can('add_digital_product') --}}
		<div class="text-md-right">
			<a href="{{ route('marketplace.fieldsmaster.create') }}" class="btn btn-circle btn-info">
				<span>{{translate('Add New MarketPlace Credentials')}}</span>
			</a>
		</div>
    {{-- @endcan --}}
</div>


<div class="card">
    <div class="card-header row gutters-5">
        <div class="col text-center text-md-left">
            <h5 class="mb-md-0 h6">{{ translate('Fields Master') }}</h5>
        </div>
        <div class="col-md-4">
            <form class="" id="sort_digital_products" action="" method="GET">
                <div class="input-group input-group-sm">
                    <input type="text" class="form-control" id="search" name="search"@isset($sort_search) value="{{ $sort_search }}" @endisset placeholder="{{ translate('Type name & Enter') }}">
                </div>
            </form>
        </div>
    </div>
    <div class="card-body">
        <table class="table aiz-table mb-0">
            <thead>
                <tr>
                    <th data-breakpoints="lg">#</th>
                    <th width="30%">{{translate('Field Name')}}</th>
                    <th data-breakpoints="lg">{{translate('Type')}}</th>
                    <th data-breakpoints="lg">{{translate('Validation')}}</th>
                    <th data-breakpoints="lg">{{translate('Status')}}</th>
                    <th data-breakpoints="lg">{{translate('Published')}}</th>
                    <th data-breakpoints="lg">{{translate('Actions')}}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($field_master as $key => $field)
                    <tr>
                        <td>{{ ($key+1) + ($field_master->currentPage() - 1)*$field_master->perPage() }}</td>
                        {{-- {{ route('product', $product->slug) }} --}}
                        <td><a href="#" class="text-muted" target="_blank"><b>{{ $field->field_name }}</b></a></td>
                        <td><a href="#" class="text-muted" target="_blank"><b>{{ $field->type }}</b></a></td>
                        <td><a href="#" class="text-muted" target="_blank"><b>{{ $field->validation }}</b></a></td>
                        <td>{{ $field->created_at->format('d-m-Y')  }}</td>
                        <td>
                            @if($field->status == 1)
                            {{ __('Active') }}
                            @else
                            {{ __('Inactive') }}
                            @endif
                        </td>

                        <td class="text-right">

                            <a class="btn btn-soft-primary btn-icon btn-circle btn-sm" href="{{route('marketplace.fieldsmaster.view', ['id'=>$field->id, 'lang'=>env('DEFAULT_LANGUAGE')] )}}" title="{{ translate('View') }}">
                                    <i class="las la-eye"></i>
                            </a>
                            <a class="btn btn-soft-primary btn-icon btn-circle btn-sm" href="{{route('marketplace.fieldsmaster.edit', ['id'=>$field->id, 'lang'=>env('DEFAULT_LANGUAGE')] )}}" title="{{ translate('Edit') }}">
                                    <i class="las la-edit"></i>
                            </a>
                            <a class="btn btn-soft-primary btn-icon btn-circle btn-sm" href="{{route('marketplace.fieldsmaster.destroy', ['id'=>$field->id, 'lang'=>env('DEFAULT_LANGUAGE')] )}}" title="{{ translate('Delete') }}">
                                    <i class="las la-trash"></i>
                            </a>

                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="aiz-pagination">
            {{ $field_master->appends(request()->input())->links() }}
        </div>
    </div>
</div>


@endsection
