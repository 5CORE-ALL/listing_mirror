@extends('backend.layouts.app')

@section('content')
    @php
        CoreComponentRepository::instantiateShopRepository();
        CoreComponentRepository::initializeCache();

    @endphp

    <div class="aiz-titlebar text-left mt-2 mb-3">
        <div class="row align-items-center">
            <div class="col-auto">
                <h1 class="h3">{{ translate('Inventory Report') }}</h1>
            </div>
        </div>
    </div>
    <br>

    <div class="card">
        <div class="card-header row gutters-5">
            <div class="row pt-3">
                <div class="col-xxl-9">
                    <form class="" id="formReport" action="" method="POST">
                        <button type="submit" name="button" value="submit"
                            class="mx-0 btn btn-success w-230px btn-md rounded-2 fs-14 fw-700 shadow-success action-btn"
                            style="background:#138296;border:none;border-radius:0 !important;box-shadow:none !important;">Generate
                            Report</button>
                    </form>
                </div>
            </div>


        </div>

        <div class="card-body">
            <table class="table aiz-table mb-0">
                <thead>
                    <tr>
                        <th style="width: 5%;">Action</th>
                        <th style="width: 40%;">{{ translate('Report ID') }}</th>
                        <th style="width: 15%;">{{ translate('Status') }}</th>                        
                    </tr>
                </thead>
                <tbody>
                    @foreach ($reports as $report)
                        <tr>
                            <td>
                                <button type="button" name="checkStatus" id="checkStatus"
                            class="mx-0 btn btn-success w-230px btn-md rounded-2 fs-14 fw-700 shadow-success action-btn my-2 checkStatus"
                            style="background:#138296;border:none;border-radius:0 !important;box-shadow:none !important;" data-rid="{{$report->reportid}}">Check Status</button>
                            <button type="button" name="FetchReport" value="FetchReport"
                            class="mx-0 btn btn-success w-230px btn-md rounded-2 fs-14 fw-700 shadow-success action-btn my-2 fetchReport"
                            style="background:#138296;border:none;border-radius:0 !important;box-shadow:none !important;" data-rid="{{$report->reportid}}">Fetch Report</button>
                            </td>
                            <td>{{$report->reportid}}</td>
                            <td>{{$report->status}}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        </div>

    </div>
@endsection



@section('script')
    <script type="text/javascript">
        $(document).on('submit', '#formReport', function(e) {
            e.preventDefault();
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                type: "GET",
                url: '{{ route('amazon.generate.inventory.report') }}',
                dataType: 'application/json',
                success: function(response) {
                    $('#form-container').html(response);
                },
                error: function(xhr) {
                    console.error('AJAX error:', xhr.responseText);
                }
            });
        });


        $(document).on('click', '.checkStatus', function(e) {
            e.preventDefault();
            var reportId=$(this).attr('data-rid');
            $.ajax({
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')  },
                type: "POST",
                url: '{{ route('amazon.check.report.status') }}',
                data:{reportid:reportId},
                dataType: 'application/json',
                success: function(response) {
                    $('#form-container').html(response);
                },
                error: function(xhr) {
                    console.error('AJAX error:', xhr.responseText);
                }
            });
        });

        $(document).on('click', '.fetchReport', function(e) {
            e.preventDefault();
            var reportId=$(this).attr('data-rid');
            $.ajax({
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')  },
                type: "POST",
                url: '{{ route('amazon.fetch.report.status') }}',
                data:{reportid:reportId},
                dataType: 'application/json',
                success: function(response) {
                    $('#form-container').html(response);
                },
                error: function(xhr) {
                    console.error('AJAX error:', xhr.responseText);
                }
            });
        });
    </script>
@endsection
