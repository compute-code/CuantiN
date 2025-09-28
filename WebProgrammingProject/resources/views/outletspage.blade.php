@extends('CuantiNMain')
@section('Content')
<link href="{{asset('cssfiles/bootstrap.css')}}" rel="stylesheet" type="text/css" >
<div style="margin:auto;width:80%;margin-top:2%;position:relative;min-height:733px;">
<div style="width:50%;display:inline-block;vertical-align:top;padding-right:1%;">
<h2 style="text-align:left;font-weight:400;width:50%;padding-bottom:2%;">Outlet</h2>
    @if (isset($outlets))
        @php
        $a=1;
        @endphp
        <div class="container" style="display:block;">
        @foreach($outlets as $outlet)
            <div class="row">
            @php
            $formatted=$outlet->address;
            $outletid=$outlet->id;
            $route="/editoutlet/".$outletid;
            $createdat=$outlet->created_at->format('Y-m-d');
            @endphp
            <div class="d-flex p-2 list-group-item col align-items-center" style="border-right:0;"><div>{{$a}}.  {{$formatted}}</div></div>
            <div class="list-group-item col" style="text-align: right;border-left:0;">Created at: {{$createdat}} <a class="btn btn-danger" href=<?php print("$route")?> >Edit</a></div>
            </div>
            @php
            $a=$a+1;
            @endphp
        @endforeach
        </div>
    @endif
</div>
<div class="border-left" style="width:40%;display:inline-block;position:relative;padding-left:1%;">
<h2 style="text-align:left;font-weight:400;width:50%;padding-bottom:2%;">Add Outlet</h2>
<div class="container" style="background-color:#363737;color:white;border-radius:2%;margin-bottom:3%;padding-bottom:3%;padding-top:3%;">

    <div style="margin:auto;width:90%;margin-top:10px;"> 
    <form action="/createoutlet/" method="post" >
    @csrf
    <label for="address">Address</label><br>
    <input class="form-control" type="textarea" style="padding-bottom:2%" id="address" name="address"><br>
    <label for="city">City </label><br>
    <input class="form-control" type="text" style="padding-bottom:2%" id="city" name="city"><br>
    <label for="openingtime">Opening Time:</label><br>
    <input class="form-control" type="time" style="margin-bottom:2%;" name="openingtime"></input><br>
    <label for="closingtime">Closing Time:</label><br>
    <input class="form-control" type="time" style="margin-bottom:2%;" name="closingtime"> </input><br>
    <?php if($errors->any()){
        print("<div style=\"border-radius:5px;overflow:hidden;margin-bottom:2%;\">");
        print("<div class=\"list-group\">");
        foreach($errors->all() as $error){
            print("<li class=\"list-group-item-danger\" style=\"padding-left:2%;border-style:none;\">$error</li>");
        }
        print("</div>");
        print("</div>");
    }
    if(null!==Session::get('success')){
        $successmessage=Session::get('success');
        print("<div style=\"border-radius:5px;overflow:hidden;margin-bottom:2%;\">");
        print("<div class=\"list-group\">");
        print("<li class=\"list-group-item-success\" style=\"padding-left:2%;border-style:none;\">$successmessage</li>");
        print("</div>");
        print("</div>");
    }
    ?>
    <button class="btn btn-danger">Add Outlet</button>
</div>
</form>
</div>
</div>
</div>
@endsection