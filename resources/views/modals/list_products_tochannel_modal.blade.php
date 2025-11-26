<div id="list-product-tochannel" class="modal fade">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content">
            <form class="" id="bulklist_products" action="" method="GET">
                @csrf
                <input type="hidden" name="productids" id="productids"/>
                <div class="modal-header">
                    <h4 class="modal-title h6" id="listheader">{{ translate('List Products to Channels') }}</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                </div>
                <div class="modal-body">
                    @foreach ($channels as $channel)
                        <div class="col p-0">
                            <div class="form-group d-block align-self-center">
                                <label class="aiz-checkbox">
                                    <input type="checkbox" class="check-one" name="channels[]"
                                        value="{{ $channel->id }}">
                                    <span class="aiz-square-check"></span>
                                </label>
                                <label
                                    class="col-md-3 col-from-label mb-0">{{ translate($channel->channel_name) }}</label>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="modal-footer text-right">
                    <div class="col-12 p-0">
                        <div class="row">
                            <div class="col-3"><button type="button" class="btn btn-link mt-2" data-dismiss="modal">{{ translate('Cancel') }}</button></div>
                            <div class="col"><button type="button" class="btn btn-link mt-2" onclick="addasdraftlistingchannels(this)">{{ translate('Add As Draft Now') }}</button></div>
                        </div>
                    </div>
                </div>
            </form>

        </div>
    </div>
</div>
