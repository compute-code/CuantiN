@extends('CuantiNMain')
@section('Content')
<link href="{{asset('cssfiles/bootstrap.css')}}" rel="stylesheet" type="text/css">
<div style="margin:auto;width:70%;margin-top:2%;min-height:733px;">
    <h3>Bookings</h3>
<table class="table">
    <tr>
    <th>ID</th>
    <th>Outlet</th>
    <th>Time</th>
    <th>Guests</th>
    <th>User</th>
</tr>
@foreach($joint as $join)
        <tr>
        <td>{{$join->id}}</td>
        <td>{{$join->outletchoice}}</td>
        <td>{{$join->times}}</td>
        <td>{{$join->numberofguests}}</td>
        <td>{{$join->name}}</td>
</tr>
@endforeach
</table>
<h3>Create Booking</h3>
<div>
<?php if($errors->any()){
        print("<div style=\"border-radius:5px;overflow:hidden;margin-bottom:2%;\">");
        print("<div class=\"list-group\">");
        foreach($errors->all() as $error){
            print("<li class=\"list-group-item-danger\" style=\"padding-left:2%;border-style:none;\">$error</li>");
        }
        print("</div>");
        print("</div>");
    }?>
<?php
    if(null!==Session::get('success')){
        $successmessage=Session::get('success');
        print("<div style=\"border-radius:5px;overflow:hidden;margin-bottom:2%;\">");
        print("<div class=\"list-group\">");
        print("<li class=\"list-group-item-success\" style=\"padding-left:2%;border-style:none;\">$successmessage</li>");
        print("</div>");
        print("</div>");
    }
    ?>
@if(Session::get('status')==1)
<div style="background-color:#363737;color:white;border-radius:2%;margin-bottom:3%;padding-bottom:3%;padding-top:3%;width:40%;">

    <div style="margin:auto;width:90%;margin-top:10px;"> 
    <form action="/addbooking/" method="post" enctype="multipart/form-data" >
    @csrf
    <label for="outletchoice">Outlet Choice</label><br>
    <input class="form-control" type="text" style="padding-bottom:2%" id="outletchoice" name="outlet"><br>
    <label for="time">Time: </label><br>
    <input class="form-control" type="datetime-local" style="padding-bottom:2%" id="time" name="bookingtime"><br>
    <label for="numberofguests">Number of Guests:</label><br>
    <input class="form-control"  type="text" style="margin-bottom:2%;" name="numberofguests" id="numberofguests"><br>
    <br>
    <button class="btn btn-danger">Submit</button>
</div>
</form>
@endif
</div>
</div>
</div>
@endsection