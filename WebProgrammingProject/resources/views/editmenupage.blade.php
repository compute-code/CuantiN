@extends('CuantiNMain')
@section('Content')
<link rel="stylesheet" href="{{asset('/cssfiles/bootstrap.css')}}">
<div style="margin:auto;width:80%">
<div><?php
    print("<div class=\"list-group\">");
        foreach($errors->all() as $error){
            print("<li class=\"list-group-item-danger\" style=\"padding-left:2%;border-style:none;\">$error</li>");
        }
        print("</div>");
    if(null!==Session::get('success')){
        $successmessage=Session::get('success');
        print("<div style=\"border-radius:5px;overflow:hidden;margin-bottom:2%;\">");
        print("<div class=\"list-group\">");
        print("<li class=\"list-group-item-success\" style=\"padding-left:2%;border-style:none;\">$successmessage</li>");
        print("</div>");
        print("</div>");
    }?>
    <?php
    if(isset($menus)){
    print("<h3 style=\"margin-top:2%;\">Edit Menu Item</h3>
    <div style=\"margin-top:2%;\">
    <form action=\"/editmenu\" method=\"post\" enctype=\"multipart/form-data\">
    <label for=\"itemtype\">Item Type</label><br>
    <input class=\"form-control\" type=\"text\"  id=\"itemtype\" name=\"type\" value=\"$menus->menutype\"><br>
    <label for=\"name\">Name </label><br>");}?>
    @csrf
    <?php if(isset($menus)){ print("
    <input class=\"form-control\" type=\"text\" id=\"city\" name=\"name\" value=\"$menus->name\"><br>
    <label for=\"description\">Description</label><br>
    <textarea class=\"form-control\" style=\"margin-bottom:2%;\" name=\"description\" rows=\"4\" col=\"40\">$menus->description</textarea>
    <label for=\"image\">Image</label><br>
    <input class=\"form-control btn btn-secondary \"  type=\"file\" style=\"margin-bottom:2%;\" id=\"image\" name=\"image\"> </input><br>
    ");
    }
    ?>
    

    <?php 
    if(isset($menus)){
        $asset="storage/menuimages/".$menus->image;
        $url=asset($asset);
        print("<div style=\"position:relative;display:inline-block;width:200px;padding-bottom:2%;\">");
        print("<img src=\"$url\"  style=\"width:100%\" alt=\"cannot display\">");
        print("</div>");
        print("<input type=\"hidden\" name=\"menuid\" value=\"$menus->id\">");
    }?>
    <br>
    <button class="btn btn-success" style="margin-top;2%;margin-bottom:2%;">Save Changes</button>
    </form>
</div>
</div> 

</div>
@endsection