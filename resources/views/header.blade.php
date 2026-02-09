<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Sembark Url Shortner</title>

{{-- FontAwesome Cdn link  --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css" integrity="sha512-5A8nwdMOWrSz20fDsjczgUidUBR8liPYU+WymTZP1lmY9G6Oc7HlZv156XqnsgNUzTyMefFTcsFH/tnJE/+xBg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/js/all.min.js" integrity="sha512-1JkMy1LR9bTo3psH+H4SV5bO2dFylgOy+UJhMus1zF4VEFuZVu5lsi4I6iIndE4N9p01z1554ZDcvMSjMaqCBQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
<script type="text/javascript" src="https://d1mz44slphi9ww.cloudfront.net/assets/js/tinymce.min.js"></script>

<!-- jQuery (required for DataTables) -->

<!-- DataTables JS -->
<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
{{-- Select 2 --}}
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
</head>
<body style="background-color:#FFF7CD;">
    @php
    $title = Auth::check() ? Auth::user()->name : '';
    $role=Auth::check() ? Auth::user()->role : '';
    $userId = Auth::check() ? Auth::user()->id : null;
    @endphp
<div class="header-section">
    <header>
        <div class="container">
         <h5>{{$role}}</h5>
        </div>
        <div class="card shadow p4">
            <div class="row p-4">
                <div class="col-md-6">
                <p><span style="border: 2px solid red;">>URL<</span> Sembark Url Shortner</p>
                <hr style="color: red;">
                </div>
                <div class="col-md-6">       
                        <a href="{{route('logout')}}">Logout</a>                      
                </div>
            </div> 
        </div>   
    </header>
</div>
<section class="dashboard user user-section">
    <div class="block pt-0">
        <div class="container"> 
             <div class="row gw-profile-sidebar">
                 

                 <div class="col-lg-10 col-md-12 col-sm-12 col-xs-12 section--content--container">

                    @yield('content')

                </div>
             </div>
        </div>
    </div>
</section>



