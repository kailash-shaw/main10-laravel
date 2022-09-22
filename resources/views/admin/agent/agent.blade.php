@extends('admin.layouts.index')
@section('title')
Dashboard
@endsection
@section('inlineCss')


@endsection


@section('pageHeading')
Agent Details
@endsection

@section('breadcrumb')
<ol class="breadcrumb float-sm-right">
    <li class="breadcrumb-item"><a href="{{ route('adminDashboard')}}">Home</a></li>
    <li class="breadcrumb-item active">Agent</li>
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
            <form id="quickForm" action="{{ route('agent.update',$agent->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="first_name">First Name</label>
                                <input readonly disabled type="text" name="first_name" class="form-control"
                                    id="first_name" placeholder="Enter first name"
                                    value="{{ old('first_name',$agent->first_name) }}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="last_name">Last Name</label>
                                <input readonly disabled type="text" name="last_name" class="form-control"
                                    id="last_name" placeholder="Enter last name"
                                    value="{{ old('last_name',$agent->last_name) }}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Email address</label>
                                <input readonly disabled type="email" name="email" class="form-control"
                                    id="exampleInputEmail1" placeholder="Enter email"
                                    value="{{ old('email',$agent->email) }}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="address">Address</label>
                                <input readonly disabled type="text" name="address" class="form-control" id="address"
                                    placeholder="Enter address" value="{{ old('address',$agent->address) }}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="zip">Postal Pincode</label>
                                <input readonly disabled type="text" name="zip" class="form-control" id="zip"
                                    placeholder="Enter Postal Pincode" value="{{ old('zip',$agent->zip) }}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="payment_status">Payment Status</label>
                                <input readonly disabled type="text" name="payment_status" class="form-control"
                                    id="payment_status" placeholder=""
                                    value="{{ old('payment_status',$agent->payment_status) }}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="payment_amount">Payment Amount</label>
                                <input readonly disabled type="text" name="payment_amount" class="form-control"
                                    id="payment_amount" placeholder=""
                                    value="{{ old('payment_amount',$agent->payment_amount) }}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="agent_status">Agent Status</label>
                                <select class="form-control" id="agent_status" name="status">
                                    <option value="1" {{$agent->status=='1'?'selected':''  }}>Active</option>
                                    <option value="2" {{$agent->status=='2'?'selected':''  }}>Inactive</option>

                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="zip">Profile Image</label><br>

                                <img src="{{ ($agent->profile_image==null||$agent->profile_image=='')?asset('AdminLTE/sample-profile.png'):asset('uploads/profile_image/original',$agent->profile_image) }}"
                                    alt="{{ ($agent->profile_image==null||$agent->profile_image=='')?asset('AdminLTE/sample-profile.png'):asset('uploads/profile_image/original',$agent->profile_image) }}"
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
