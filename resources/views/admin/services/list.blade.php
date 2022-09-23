@extends('admin.layouts.index')
@section('title')
Agent List
@endsection
@section('inlineCss')

<!-- DataTables -->
<link rel="stylesheet" href="{{ asset('AdminLTE') }}/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="{{ asset('AdminLTE') }}/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
<link rel="stylesheet" href="{{ asset('AdminLTE') }}/plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
@endsection


@section('pageHeading')
Services
@endsection

@section('breadcrumb')
<ol class="breadcrumb float-sm-right">
    <li class="breadcrumb-item"><a href="{{ route('adminDashboard')}}">Home</a></li>
    <li class="breadcrumb-item active">Service</li>
</ol>
@endsection


@section('mainContent')
@if (Session::has('msg'))
<div class="alert alert-{{ Session::get('color') }}" role="alert">
    {{ Session::get('msg') }}
</div>
@endif
<!-- Small boxes (Stat box) -->
<div class="row">
    <div class="col-12">

        {{-- @dd($userData) --}}
        <div class="card card-primary">
            <div class="card-header">
                {{-- <h3 class="card-title">DataTable with default features</h3> --}}
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <table id="service" class="table table-bordered table-striped">
                    <thead>

                        <tr>
                            <th>SL#</th>
                            <th>Name </th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Address</th>
                            <th>Postal Pincode</th>
                            <th>Service Name</th>
                            <th>Service Code</th>
                            <th>Visit Date/Time</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>

                    </thead>
                    <tbody>
                        @foreach ($services as $key=>$value)
                        <tr>
                            <th>{{ $key+1 }}</th>
                            <th>{{ $value->first_name }} {{ $value->last_name }}</th>
                            <th>{{ $value->email }}</th>
                            <th>{{ $value->phone }}</th>
                            <th>{{ $value->address }}</th>
                            <th>{{ $value->zip }}</th>
                            <th>{{ $value->service }}</th>
                            <th>{{ $value->service_code }}</th>
                            <th>{{ date('d-m-Y H:i:s',strtotime($value->visit_time)) }}</th>
                            <th>{{ $value->status }}</th>
                            <th><a href="{{ route('serviceDetail',['id'=>$value->id]) }}">View</a></th>
                        </tr>
                        @endforeach


                    </tbody>
                    <tfoot>
                        <tr>
                            <th>SL#</th>
                            <th>Name </th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Address</th>
                            <th>Postal Pincode</th>
                            <th>Service Name</th>
                            <th>Service Code</th>
                            <th>Visit Date/Time</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <!-- /.card-body -->
        </div>
        <!-- /.card -->
    </div>
    <!-- /.col -->
</div>
<!-- /.row -->
@endsection

@section('footerInlineJs')
<!-- DataTables  & Plugins -->
<script src="{{ asset('AdminLTE') }}/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="{{ asset('AdminLTE') }}/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="{{ asset('AdminLTE') }}/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="{{ asset('AdminLTE') }}/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="{{ asset('AdminLTE') }}/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="{{ asset('AdminLTE') }}/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="{{ asset('AdminLTE') }}/plugins/jszip/jszip.min.js"></script>
<script src="{{ asset('AdminLTE') }}/plugins/pdfmake/pdfmake.min.js"></script>
<script src="{{ asset('AdminLTE') }}/plugins/pdfmake/vfs_fonts.js"></script>
<script src="{{ asset('AdminLTE') }}/plugins/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="{{ asset('AdminLTE') }}/plugins/datatables-buttons/js/buttons.print.min.js"></script>
<script src="{{ asset('AdminLTE') }}/plugins/datatables-buttons/js/buttons.colVis.min.js"></script>

<script>
    $( function () {
        $( "#service" ).DataTable( {
            "responsive": true,
            "lengthChange": true,
            "autoWidth": false,
            "buttons": [ "copy", "csv", "excel", "pdf", "print", "colvis" ]
        } ).buttons().container().appendTo( '#example1_wrapper .col-md-6:eq(0)' );
    } );

</script>
@endsection
