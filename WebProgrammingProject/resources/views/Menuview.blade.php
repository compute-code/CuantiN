@extends('CuantiNMain')
@section('Content')
<link href="{{asset('cssfiles/bootstrap.css')}}" rel="stylesheet" type="text/css">

<div style="position:relative;">
<div style="margin:2% 10% 0% 10%;min-height:733px;">
<form action="/menu" method="post"> 
    @csrf
    <h3> Menu View</h3>
    <div class="input-group mb-3"><input class="form-control" type="text" id="Search" name="SearchString" placeholder="
    Enter Menu Name">
    <div class="input-group-append" >
    <input class="btn btn-outline-secondary" type="submit" id="submission" name="submit" value="Search"></form>
    
</div>

</div>
<div style="display:flex;">
<?php if(isset($menus)){
    $pagination=$menus->links();
        foreach($menus as $menu){
            $asset="storage/menuimages/".$menu->image;
            $url=asset($asset);
            
            print("<div class=\"card\" style=\"width:16em;display:inline-block;\">
            <img class=\"card-img-top\" src=\"$url\" alt=\"undisplayed\">
            <div class=\"card-body\">
            <h5 class=\"card-title\">$menu->name</h5>
            <p> $menu->menutype</p>
            <p class=\"card-text\">$menu->description</p>
            </div>
            </div>");
        }
        
        
print("</div>");
print("<br><br><br><br>");
 print("<div style=\"margin:auto;width:10%;display:flex;justify-content:center;color:orange !important;\">$pagination</div>");}?>
</div>

    </div>
    
<div>

    
    
    
</div>

@endsection