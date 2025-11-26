@extends('backend.layouts.app')

@section('content')
@php
        CoreComponentRepository::instantiateShopRepository();
        CoreComponentRepository::initializeCache();

    @endphp

    <div class="aiz-titlebar text-left mt-2 mb-3">
        <div class="row align-items-center">
            <div class="col-auto">
                <h1 class="h3">{{ translate('All products') }}</h1>
            </div>
        </div>
    </div>
    <br>

    <div class="card">
        <form class="" id="sort_products" action="" method="GET">
            <div class="card-header row gutters-5">
                <div class="col">
                    <h5 class="mb-md-0 h6">{{ translate('All Product') }}</h5>
                </div>
                       


            </div>

            <div class="card-body">
                <table class="table aiz-table mb-0">
                    <thead>
                        <tr>
                            <th style="width: 5%;">Action</th>
                            <th style="width: 40%;">{{ translate('Product Name') }}</th>
                            <th style="width: 15%;">{{ translate('SKU') }}</th>
                            <th style="width: 20%;">{{ translate('Product Image') }}</th>
                            <th style="width: 20%;">{{ translate('Listed On') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $key => $product)
                         @php $channelListed = $product->acceptedChannelListing; @endphp
                            <tr>
                                <td>
                                    <div class="dropdown mb-2 mb-md-0">
                                        <button class="btn border dropdown-toggle" type="button" data-toggle="dropdown">
                                            {{ translate('List On') }}
                                        </button>
                                        <div class="dropdown-menu dropdown-menu-right col-1">
                                            @php  
                                                $listedChannels = $product->acceptedChannelListing->pluck('marketplace')->toArray(); 
                                                $allChannels = ['Amazon', 'Walmart', 'eBay', 'Shopify'];
                                            @endphp
                                            
                                            @foreach($allChannels as $channel)
                                                @if (!in_array($channel, $listedChannels))
                                                    <button class="dropdown-item confirm-alert" onclick="listOnChannel({{ $product->id }}, '{{ $channel }}')">
                                                        <img src="{{ static_asset('assets/img/channels/' . strtolower($channel) . '.png') }}" alt="{{ $channel }}" style="max-width:30px; max-height:30px; border:1px solid #ccc; border-radius:5px;" />
                                                        &nbsp;
                                                        <b>{{ $channel }}</b>
                                                    </button>
                                                @endif
                                            @endforeach                                            
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $product->title }}</td>
                                <td>{{ $product->sku }}</td>
                                <td>Product Image</td>
                                <td>
                                    @php $channelListed = $product->acceptedChannelListing; @endphp
                                    @foreach ($channelListed as $channel)
                                        <img src="{{ static_asset('assets/img/channels/' . strtolower($channel->marketplace) . '.png') }}"
                                            style="max-width:30px; max-height:30px; border:solid 1px #ccc; border-radius:5px;" />
                                    @endforeach
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="aiz-pagination">
                    {{ $products->appends(request()->input())->links() }}
                </div>
            </div>
        </form>
    </div>
@endsection

@section('modal')
    <!-- Delete modal -->
    @include('modals.list_products_tochannel_modal')
    @include('modals.delete_modal')
    <!-- Bulk Delete modal -->
    @include('modals.bulk_delete_modal')
@endsection


@section('script')
    <script type="text/javascript">
        $(document).on("change", ".check-all", function() {
            if (this.checked) {
                // Iterate each checkbox
                $('.check-one:checkbox').each(function() {
                    this.checked = true;
                });
            } else {
                $('.check-one:checkbox').each(function() {
                    this.checked = false;
                });
            }
        });

        function listOnChannel(productId,channel){
                 $.ajax({
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                url: "{{ route('list-product-onchannel') }}",
                type: 'POST',                
                data: { 
                    productid: productId,
                    channel: channel
                },
                success: function(response) {
                    if(response.redirect_url){ window.location.href = response.redirect_url;}                    
                }
            });
            }
    </script>
@endsection
