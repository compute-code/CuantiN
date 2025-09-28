@extends('CuantiNMain')
@section('Content')
<link rel="stylesheet" href="{{asset('cssfiles/RegistrationPage.css')}}">
<div style="padding-top:1px;padding-bottom:1px;position:relative;">
    <img style="position:absolute;padding-top:0;height:100%;z-index:-1;width:100%" src="{{asset('images/BackgroundImage.jpg')}}" alt="undisplayable">
    <link rel="stylesheet" href="{{asset('cssfiles/bootstrap.css')}}" type="text/css">
    <div class="RegistrationTab" style="margin-bottom:10%;">
        <h4 style="padding-inline-start:40px;padding-inline-end:5%;padding-top:3%;padding-bottom:1%">Sign Up</h4>
        
        <ul class="ProfileInputStyle">
            <form action="/Register" method="POST">
                @csrf
            <?php 
            if($errors->any() || isset($confirmpassword) ){
            print("<div class=\"alert alert-danger\"><ul class=\"mb-0\">");
            if($errors->any()){
               foreach($errors->all() as $error){
                print("<li>$error</li>");
               } }
            if(isset($confirmpassword)){
                print("<li>Confirm password not equal to password</li>");
            }
            print("</ul></div>");
        }
            ?>

            <li>Name:</li>
            <li><input class="form-control" style="width:50%; height:25px;" type="text" id="name" name="name"></li>
            
            <li>Email: </li>
            
            <li><input class="form-control"style="width:50%;height:25px;" type="text" id="email" name="email"></li>
            <li>Password: </li>
            <li><input class="form-control" style="width:50% ;height:25px;" type="password" id="password" name="password"></li>
            <li>Confirm Password: </li>
            <li><input class="form-control" style="width:50%; height:25px;" type="password" id="confirmpassword" name="confirmpassword"></li>
            <li>Phone Number: </li>
            <li><input class="form-control" style= "width:50% ;height:25px;" type="text" id="phonenumber" name="phonenumber"></li>
            <input style="margin-top:10px;" class="btn btn-danger" type="submit" id="submit" value="Register">
        </form>
        <br>
        Already have an account? Login <a href="/Login" style="text-decoration:underline;">here</a>.

    </ul>
    </div>
        
    
</div>
@endsection
