@extends('CuantiNMain')
<link rel="stylesheet" href="{{asset('cssfiles/loginpage.css')}}">
@section('Content')
<div style="position:relative;padding-bottom:1px;padding-top:1px">
<img style="position:absolute;width:100%;z-index:-1;height:100%;" src="{{asset('images/BackgroundImage.jpg')}}" alt="Backdrop">
<link rel="stylesheet" href="{{asset('cssfiles/bootstrap.css')}}">
<div class="LoginMenu" style="margin-bottom:10.5%;margin-top:10%">
    <h2 style="text-align:left; padding-inline-start:5%;margin-block-start:0;margin-block-end:0;vertical-align:center;padding-top:3%;padding-bottom:3%;">Login</h2>
    <?php 
    if(isset($failed)){
    echo "<ul style=\"color:#8B0000;width:95%,padding-inline-start:5%;padding-top:5px;background-color:orangered;\"><li>Invalid Credentials</li></ul>";
    }?>
    <form action="/Login" method="POST">
    @csrf
    <ul style="list-style:none;width:100%;padding-inline-start:5%;border-top:3px solid;border-color:lightgrey;padding-top:10px">
    <li style="text-align:left;padding-top:10px;">Username:<br></li>
    <li><input style="width: 90%;border-radius:5px;border-width:1px;height:3%;" type="text" id="UserName" name="UserName" default="Enter Username"></input></li>
    <li style="text-align:left;padding-top:10px;">Password:<br></li>
    <li><input style="width:90%;border-radius:5px;border-width:1px;height:3%" type="password" id="Password" name="Password" default="Enter Password" width></input></li>
    <br>
    <li style="text-align:left;padding-left:1.25em;"><input class="form-check-input" type="checkbox" id="remember" name="rememberme" value="yes"><label class="form-check-label" for="remember">Remember Me?</label></li>
    <li><input class="btn btn-danger" type="submit" id="submit" name="submit" value="Login"></li>
    <li style="margin-top:10px"> Don't have an account yet? Register <a href="/Register" style="text-decoration:underline;">here</a></li>
</ul>

</form>
</div>
</div>
@endsection

