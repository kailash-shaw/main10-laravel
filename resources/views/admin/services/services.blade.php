@extends('admin.layouts.index')
@section('title')
Dashboard
@endsection
@section('inlineCss')


@endsection


@section('pageHeading')
Service Details
@endsection

@section('breadcrumb')
<ol class="breadcrumb float-sm-right">
    <li class="breadcrumb-item"><a href="{{ route('adminDashboard')}}">Home</a></li>
    <li class="breadcrumb-item active">Service</li>
</ol>
@endsection


@section('mainContent')
<!-- Small boxes (Stat box) -->
<div class="row">
    <!-- left column -->
    <div class="col-md-12">
        <!-- jquery validation -->
        <div class="card card-primary">
            <div class="card-header">
                {{-- <h3 class="card-title">Quick Example <small>jQuery Validation</small></h3> --}}
            </div>
            <!-- /.card-header -->
            <!-- form start -->
            <form id="quickForm" action="{{ route('updateService',$service->id) }}" method="POST">
                @csrf

                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="first_name">First Name</label>
                                <input readonly disabled type="text" name="first_name" class="form-control"
                                    id="first_name" placeholder="Enter first name"
                                    value="{{ old('first_name',$service->first_name) }}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="last_name">Last Name</label>
                                <input readonly disabled type="text" name="last_name" class="form-control"
                                    id="last_name" placeholder="Enter last name"
                                    value="{{ old('last_name',$service->last_name) }}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Email address</label>
                                <input readonly disabled type="email" name="email" class="form-control"
                                    id="exampleInputEmail1" placeholder="Enter email"
                                    value="{{ old('email',$service->email) }}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="address">Address</label>
                                <input readonly disabled type="text" name="address" class="form-control" id="address"
                                    placeholder="Enter address" value="{{ old('address',$service->address) }}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="zip">Postal Pincode</label>
                                <input readonly disabled type="text" name="zip" class="form-control" id="zip"
                                    placeholder="Enter Postal Pincode" value="{{ old('zip',$service->zip) }}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="landmark">Landmark</label>
                                <input readonly disabled type="text" name="landmark" class="form-control" id="landmark"
                                    placeholder="" value="{{ old('landmark',$service->landmark) }}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="service">Service Name </label>
                                <input readonly disabled type="text" name="service" class="form-control" id="service"
                                    placeholder="" value="{{ old('service',$service->service) }}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="service_code">Service Code </label>
                                <input readonly disabled type="text" name="service_code" class="form-control"
                                    id="service_code" placeholder=""
                                    value="{{ old('service_code',$service->service_code) }}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="visit_date">Visit Date</label>
                                <input type="date" name="visit_date" class="form-control" id="visit_date" placeholder=""
                                    value="{{ old('visit_date',date('Y-m-d',strtotime($service->visit_time))) }}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="visit_time">Visit Time </label>
                                <input type="time" name="visit_time" class="form-control" id="visit_time" placeholder=""
                                    value="{{ old('visit_time',date('H:m',strtotime($service->visit_time))) }}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="status">Service Status</label>
                                <select class="form-control" id="status" name="status">
                                    <option value="pending" {{$service->status=='pending'?'selected':''  }}>Pending
                                    </option>
                                    <option value="progress" {{$service->status=='progress'?'selected':''  }}>Progress
                                    </option>
                                    <option value="closed" {{$service->status=='closed'?'selected':''  }}>Closed
                                    </option>
                                    <option value="success" {{$service->status=='success'?'selected':''  }}>Success
                                    </option>

                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="zip">Problem Image</label><br>

                                <img src="{{ ($service->service_image==null||$service->service_image=='')?asset('AdminLTE/sample-profile.png'):asset('uploads/service_image/original',$service->service_image) }}"
                                    alt="{{ ($service->service_image==null||$service->service_image=='')?asset('AdminLTE/sample-profile.png'):asset('uploads/service_image/original',$service->service_image) }}"
                                    srcset="" width="200" class="img img-rounded">
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /.card-body -->
                <div class="card-footer">
                    <a href="{{route('adminDashboard') }}" class="btn btn-primary btn-dark">Back</a>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
            </form>
        </div>
        <!-- /.card -->
    </div>
    <!--/.col (left) -->
    <!-- right column -->
    <div class="col-md-6">

    </div>
    <!--/.col (right) -->
</div>
<!-- /.row -->
@endsection

@section('footerInlineJs')
<!-- jquery-validation -->
{{-- <script src="{{ asset('AdminLTE') }}/plugins/jquery-validation/jquery.validate.min.js"></script>
<script src="{{ asset('AdminLTE') }}/plugins/jquery-validation/additional-methods.min.js"></script> --}}

<script>
    // $( function () {
    //     $.validator.setDefaults( {
    //         submitHandler: function () {
    //             alert( "Form successful submitted!" );
    //         }
    //     } );
    //     $( '#quickForm' ).validate( {
    //         rules: {
    //             email: {
    //                 required: true,
    //                 email: true,
    //             },
    //             password: {
    //                 required: true,
    //                 minlength: 5
    //             },
    //             terms: {
    //                 required: true
    //             },
    //         },
    //         messages: {
    //             email: {
    //                 required: "Please enter a email address",
    //                 email: "Please enter a valid email address"
    //             },
    //             password: {
    //                 required: "Please provide a password",
    //                 minlength: "Your password must be at least 5 characters long"
    //             },
    //             terms: "Please accept our terms"
    //         },
    //         errorElement: 'span',
    //         errorPlacement: function ( error, element ) {
    //             error.addClass( 'invalid-feedback' );
    //             element.closest( '.form-group' ).append( error );
    //         },
    //         highlight: function ( element, errorClass, validClass ) {
    //             $( element ).addClass( 'is-invalid' );
    //         },
    //         unhighlight: function ( element, errorClass, validClass ) {
    //             $( element ).removeClass( 'is-invalid' );
    //         }
    //     } );
    // } );

</script>
@endsection
