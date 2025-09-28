@extends('CuantiNMain')
@section('Content')
<link href="{{asset('cssfiles/bootstrap.css')}}" rel="stylesheet" type="text/css" >
<div style="margin:auto;width:70%;margin-bottom:2%;margin-top:2%;min-height:733px;">
    <h2 style="margin-bottom:3%">Edit Outlet</h2>
        <?php if($errors->any()){
            print("<div style=\"border-radius:5px;overflow:hidden;margin-bottom:2%;\">");
            print("<div class=\"list-group\">");
            foreach($errors->all() as $error){
                print("<li class=\"list-group-item-danger\" style=\"padding-left:2%;border-style:none;\">$error</li>");
            }
            print("</div>");
            print("</div>");
        }
    ?>
    <form action="/editoutlet" method="post">
        @csrf
        <?php if(isset($outlet)){
            print("
        <label for=\"address\">Address</label><br>
        <input class=\"form-control\" type=\"text\" id=\"address\" name=\"address\" value=\"$outlet->address\"><br>
        <label for=\"city\">City</label><br>
        <input class=\"form-control\" type=\"text\" id=\"city\" name=\"city\" value=\"$outlet->city\"><br>
        <label for=\"openingtime\">Opening Time</label><br>
        <input class=\"form-control\" type=\"time\" id=\"openingtime\" name=\"openingtime\" value=\"$outlet->openingtime\"><br>
        <label for=\"closingtime\">Closing Time</label><br>
        <input class=\"form-control\" type=\"time\" id=\"closingtime\" name=\"closingtime\" value=\"$outlet->closingtime\"><br>
        <button class=\"btn btn-success\">Save Changes</button><br>");
        }?>
    <?php if(isset($outletid)){
        print("<input type=\"hidden\" id=\"outletid\" name=\"outletid\" value=\"$outletid\" >");
    }?>
    </form>
</div> 
@endsection