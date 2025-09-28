@extends('CuantiNMain')
@section('Content')

<link href="{{asset('cssfiles/bootstrap.css')}}" type="text/css" rel="stylesheet">
<div style="width:80%;position:relative;margin:auto;border-radius:2%;padding-left:5%;padding-top:2%;margin-top:2%">
<h3>User Profile</h3>
<div class="form-control" style="width:100%;position:relative;margin:auto;border-radius:2%;padding-left:5%;padding-top:2%;margin-top:2%;min-height:700px">
<div style="display:inline-block;width:100%;min-height:500px;position:relative;">
<div style="display:inline-block;width:30%;height:100%;min-height:100%;margin-top:5%;margin-bottom:5%;border-style:solid;border-width:1px;border-color:#ECECEC" >
<img src="{{asset('images/emptyprofilepicture.jpg')}}" style="width:100%;height:100%;" alt="cannot display profile">
</div>
    <div style="display:inline-block;width:50%;border-style:solid;border-width:1px;border-color:#ECECEC">
    <b>Name:</b><?php 
    if(isset($profile)){
    print($profile->name);}
    ?><br>
    <b>Email:</b><?php 
    if(isset($profile)){
    print($profile->email);}
    ?><br>
    <b>Phone Number:</b><?php 
    if(isset($profile)){
    print($profile->phonenumber);}
    ?><br>
    <b>Joined At:</b><?php 
    if(isset($profile)){
    print($profile->joined_at);}
    ?><br>
</div>
</div>
</div>
</div>
@endsection