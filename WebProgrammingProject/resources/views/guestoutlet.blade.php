@extends('CuantiNMain')
@section('Content')
<link href="{{asset('cssfiles/bootstrap.css')}}" rel="stylesheet" type="text/css">
<div style="margin:auto;width:80%;margin-top:1%;min-height:80vh;position:relative;">
    <h3>Our Outlets</h3>
    <form action="/outlets" method="post">
        @csrf
    <div class="input-group" >
    <input class="form-control" type="text" name="search" id="search" placeholder="Search by address or city">
    <button class="input-group-append btn btn-light" name="submit" id="submit">Search</button>
</div>
</form>
<?php if(isset($outlets)){
    foreach($outlets as $outlet){
        print('<div class="container-xxl border" style="border-radius:10px;margin:0;margin-top:2%;width:100%;padding-left:1%;padding-top:5px;padding-bottom:5px;">');
        print("<h5> $outlet->address </h5>");
        print("<p> $outlet->city</p>");
        print("<b>Opening Time:</b> $outlet->openingtime<br>");
        print("<b>Closing Time:</b> $outlet->closingtime<br>");
        print("</div>");
    }
    print("<br>");
}
?>

</div>
@endsection