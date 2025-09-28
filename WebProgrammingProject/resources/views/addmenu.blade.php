@extends('CuantiNMain')
@section('Content')
<link href="{{asset('cssfiles/bootstrap.css')}}" rel="stylesheet" type="text/css" >
<div style="margin:auto;width:80%;margin-top:2%;position:relative;min-height:733px;">
<div style="width:50%;display:inline-block;vertical-align:top;padding-right:1%;">
<h2 style="text-align:left;font-weight:400;width:50%;padding-bottom:2%;">Menu Items</h2>
<?php 
    if (isset($menus)){
        print('<div class="container" style="display:block;">');
        $a=1;
        foreach($menus as $menu){
            print("<div class=\"row\">");
            $formatted=$menu->name;
            $menuid=$menu->id;
            $route="/editmenu/".$menuid;
            $createdat=$menu->created_at->format('Y-m-d');
            print("<div class=\"list-group-item col\" style=\"border-right:0\">$a. $formatted</div>");
            print("<div class=\"list-group-item col\" style=\"text-align: right;border-left:0;\">Created at: $createdat <a class=\"btn btn-danger\" href=\"$route\">Edit</a></div>");
            print("</div>");
            $a=$a+1;
        }
        print("</div>");
    }
?>
</div>
<div class="border-left" style="width:40%;display:inline-block;position:relative;padding-left:1.5%;">
<h2 style="text-align:left;font-weight:400;width:50%;padding-bottom:2%;">Add Menu Item</h2>
<div class="container" style="background-color:#363737;color:white;border-radius:2%;margin-bottom:3%;padding-bottom:3%;padding-top:3%;">

    <div style="margin:auto;width:90%;margin-top:10px;"> 
    <form action="/addmenu/" method="post" enctype="multipart/form-data" >
    @csrf
    <label for="itemtype">Item Type</label><br>
    <input class="form-control" type="text" style="padding-bottom:2%" id="itemtype" name="type"><br>
    <label for="name">Name </label><br>
    <input class="form-control" type="text" style="padding-bottom:2%" id="city" name="name"><br>
    <label for="description">Description</label><br>
    <textarea class="form-control" style="margin-bottom:2%;" name="description" rows="4" col="40"></textarea>
    <label for="image">Image</label><br>
    <input type="file" style="margin-bottom:2%;" name="image"> </input><br>
    <?php if($errors->any()){
        print("<div style=\"border-radius:5px;overflow:hidden;margin-bottom:2%;\">");
        print("<div class=\"list-group\">");
        foreach($errors->all() as $error){
            print("<li class=\"list-group-item-danger\" style=\"padding-left:2%;border-style:none;\">$error</li>");
        }
        print("</div>");
        print("</div>");
    }
    ?><?php
    if(null!==Session::get('success')){
        $successmessage=Session::get('success');
        print("<div style=\"border-radius:5px;overflow:hidden;margin-bottom:2%;\">");
        print("<div class=\"list-group\">");
        print("<li class=\"list-group-item-success\" style=\"padding-left:2%;border-style:none;\">$successmessage</li>");
        print("</div>");
        print("</div>");
    }
    ?>
    <button class="btn btn-danger">Add Menu</button>
</div>
</form>
</div>
</div>
</div>
@endsection