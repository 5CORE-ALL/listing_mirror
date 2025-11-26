@extends('backend.layouts.app')

@section('content')

<div class="aiz-titlebar text-left mt-2 mb-3">
    {{-- @can('add_digital_product') --}}
		<div class="text-md-right">
			<a href="{{ route('marketplace.mappings.create') }}" class="btn btn-circle btn-info">
				<span>{{translate('Add New MarketPlace Schema')}}</span>
			</a>
		</div>
    {{-- @endcan --}}
</div>


<div class="card">
    <div class="card-header row gutters-5">
        <div class="col text-center text-md-left">
            <h5 class="mb-md-0 h6">{{ translate('Market Place Schema') }}</h5>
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
                    <th data-breakpoints="lg">{{translate('MarketPlace')}}</th>
                    <th width="30%">{{translate('Schema Name')}}</th>
                    <th width="30%">{{translate('Description')}}</th>
                    <th data-breakpoints="lg">{{translate('Version')}}</th>
                    <th data-breakpoints="lg">{{translate('Type')}}</th>
                    <th data-breakpoints="lg">{{translate('Status')}}</th>
                    <th data-breakpoints="lg">{{translate('Published')}}</th>
                    <th data-breakpoints="lg">{{translate('Actions')}}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($schemas as $key => $schema)
                    <tr>
                        <td>{{ ($key+1) + ($schemas->currentPage() - 1)*$schemas->perPage() }}</td>
                        {{-- {{ route('product', $product->slug) }} --}}
                        <td><a href="#" class="text-muted" target="_blank"><b>{{ $schema->mpname->marketplace_name??'-' }}</b></a></td>
                        <td><a href="#" class="text-muted" target="_blank"><b>{{ $schema->schema_name }}</b></a></td>
                        <td><a href="#" class="text-muted" target="_blank"><b>{{ $schema->description }}</b></a></td>
                        <td><a href="#" class="text-muted" target="_blank"><b>{{ $schema->version }}</b></a></td>
                        <td><a href="#" class="text-muted" target="_blank"><b>{{ $schema->type }}</b></a></td>
                        <td>{{ $schema->created_at->format('d-m-Y')  }}</td>
                        <td>
                            @if($schema->status == 1)
                            {{ __('Active') }}
                            @else
                            {{ __('Inactive') }}
                            @endif
                        </td>

                        <td class="text-right">

                            <a class="btn btn-soft-primary btn-icon btn-circle btn-sm" href="{{route('marketplace.mappings.view', ['id'=>$schema->id, 'lang'=>env('DEFAULT_LANGUAGE')] )}}" title="{{ translate('View') }}">
                                    <i class="las la-eye"></i>
                            </a>
                            <a class="btn btn-soft-primary btn-icon btn-circle btn-sm" href="{{route('marketplace.mappings.edit', ['id'=>$schema->id, 'lang'=>env('DEFAULT_LANGUAGE')] )}}" title="{{ translate('Edit') }}">
                                    <i class="las la-edit"></i>
                            </a>
                            <a class="btn btn-soft-primary btn-icon btn-circle btn-sm" href="{{route('marketplace.mappings.destroy', ['id'=>$schema->id, 'lang'=>env('DEFAULT_LANGUAGE')] )}}" title="{{ translate('Delete') }}">
                                    <i class="las la-trash"></i>
                            </a>

                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="aiz-pagination">
            {{ $schemas->appends(request()->input())->links() }}
        </div>
    </div>
</div>


@endsection
