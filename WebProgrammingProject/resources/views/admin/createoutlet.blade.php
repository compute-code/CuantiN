@extends('CuantiNMain')
@section('Content')
<link href="{{asset('cssfiles/bootstrap.css')}}" rel="stylesheet" type="text/css">
<div>
<div style="width:70%;display:inline-block:border-style:solid;border-color:#ECECEC;position:relative;">
    <div style="width:50%;margin-left:10%;border-style:solid;border-color:#ECECEC;position:relative">
    <h3>Outlets</h3>
    <?php if(isset($outlets)){
        $increment=str(1);
        print("<ul class=\"list-group\">");
        foreach($outlets as $outlet){
        print("<li class=\"list-group-item\">$increment. $outlet<span style=\"text-align:right\"><a href='editoutlet/$increment'></a></span></li>");
        }
    }?>
    </div>
    <div style="width:20%;border-style:solid;border-color:#ECECEC;position:relative;">
        <h3> Add Outlets</h3>
        <div style="margin:auto;width:80%;background-color:#3A3B3C;font-color:white;">
        <form action="/outletaction" method="get">

            Address:
            <textarea style="padding-top:5%;" id="Address" name="Address" rows="4" columns="40">

            City:
            <input style="padding-top:5%;" type="text" id="City" name="City">

            Opening Time:
            <input style="padding-top:5%" type="date" id="OpeningTime" name="OpeningTime">

            Closing Time:
            <input style="padding-top:5%" type="date" id="ClosingTime" name="ClosingTime">
            
            <?php if($errors -> any()){
                if($errors->any()){
                    print("<div class=\"alert alert-danger\"><ul class=\"mb-0\">");
                       foreach($errors->all() as $error){
                        print("<li>$error</li>");
                       } 
                    print("</ul></div>");
                }
            }?>
            <input class="btn btn-danger" type="submit" id="AddOutlet" name="AddOutlet" value="Add Outlet">
</form>
</div>
</div>
</div>
</div>
@endsection