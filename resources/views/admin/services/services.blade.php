@extends('admin.layouts.index')
@section('title')
Dashboard
@endsection
@section('inlineCss')
<style>
    /* Style the Image Used to Trigger the Modal */
    #myImg {
        border-radius: 5px;
        cursor: pointer;
        transition: 0.3s;
    }

    #myImg:hover {
        opacity: 0.7;
    }

    /* The Modal (background) */
    .modal {
        display: none;
        /* Hidden by default */
        position: fixed;
        /* Stay in place */
        z-index: 1;
        /* Sit on top */
        padding-top: 100px;
        /* Location of the box */
        left: 0;
        top: 0;
        width: 100%;
        /* Full width */
        height: 100%;
        /* Full height */
        overflow: auto;
        /* Enable scroll if needed */
        background-color: rgb(0, 0, 0);
        /* Fallback color */
        background-color: rgba(0, 0, 0, 0.9);
        /* Black w/ opacity */
    }

    /* Modal Content (Image) */
    .modal-content {
        margin: auto;
        display: block;
        width: 80%;
        max-width: 700px;
    }

    /* Caption of Modal Image (Image Text) - Same Width as the Image */
    #caption {
        margin: auto;
        display: block;
        width: 80%;
        max-width: 700px;
        text-align: center;
        color: #ccc;
        padding: 10px 0;
        height: 150px;
    }

    /* Add Animation - Zoom in the Modal */
    .modal-content,
    #caption {
        animation-name: zoom;
        animation-duration: 0.6s;
    }

    @keyframes zoom {
        from {
            transform: scale(0)
        }

        to {
            transform: scale(1)
        }
    }

    /* The Close Button */
    .close {
        position: absolute;
        top: 15px;
        right: 35px;
        color: #f1f1f1;
        font-size: 40px;
        font-weight: bold;
        transition: 0.3s;
    }

    .close:hover,
    .close:focus {
        color: #bbb;
        text-decoration: none;
        cursor: pointer;
    }

    /* 100% Image Width on Smaller Screens */
    @media only screen and (max-width: 700px) {
        .modal-content {
            width: 100%;
        }
    }

</style>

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
                                <label for="zip">Problem Images:</label><br>

                                <ul class="list-group list-group-horizontal">

                                    @forelse ($service->serviceFiles as $key=>$image )
                                    <li class="list-group-item"><img onclick="openModal('{{ $key }}')" id="{{ $key }}"
                                            src="{{ ($image->image==null||$image->image=='')?asset('AdminLTE/sample-profile.png'):asset('uploads/service_image/original',$image->image) }}"
                                            alt="{{ ($image->image==null||$image->image=='')?asset('AdminLTE/sample-profile.png'):asset('uploads/service_image/original',$image->image) }}"
                                            srcset="" width="100" class="img img-rounded"></li>
                                    @empty
                                    <li class="list-group-item"><img onclick="openModal('1')" id="1"
                                            src="{{ asset('AdminLTE/sample-profile.png') }}"
                                            alt="{{ asset('AdminLTE/sample-profile.png') }}" srcset="" width="100"
                                            class="img img-rounded"></li>
                                    @endforelse

                                </ul>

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


            <!-- Trigger the Modal -->

            <!-- The Modal -->
            <div id="myModal" class="modal">

                <!-- The Close Button -->
                <span class="close">&times;</span>

                <!-- Modal Content (The Image) -->
                <img class="modal-content" id="img01">

                <!-- Modal Caption (Image Text) -->
                <div id="caption"></div>
            </div>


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
    function openModal( params ) {
        // alert( params );
        // Get the modal
        var modal = document.getElementById( "myModal" );

        // Get the image and insert it inside the modal - use its "alt" text as a caption
        var img = document.getElementById( params );
        var modalImg = document.getElementById( "img01" );
        var captionText = document.getElementById( "caption" );
        img.onclick = function () {
            modal.style.display = "block";
            modalImg.src = this.src;
            captionText.innerHTML = this.alt;
        }

        // Get the <span> element that closes the modal
        var span = document.getElementsByClassName( "close" )[ 0 ];

        // When the user clicks on <span> (x), close the modal
        span.onclick = function () {
            modal.style.display = "none";
        }
    }

</script>
@endsection
