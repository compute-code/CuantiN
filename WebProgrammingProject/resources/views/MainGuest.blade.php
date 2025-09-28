@extends('CuantiNMain')

@section('Content')
<div style="min-height:733px;">
    <link href="{{asset('cssfiles/bootstrap.css')}}" rel="stylesheet" type="text/css">
    <div style="margin:2% 20% 0% 20%;font-weight:400;overflow:hidden;font-size:0.8em;">
    <div style="text-align:left;position:relative;">
    <image src="{{asset('images/FoodBackgroundImage.jpg')}}" style="position:absolute;z-index:-1;margin:0;width:100%">
        <div style="text-align:center;">
        <h3 style="color:white;padding-top:5%;font-weight:400">Discover CuantiN</h3>
        <span style="color:white">The modern, authentic, Chinese restaurant. CuantiN started their culinary story back in 1975.</span>
        <br>
        <div style="padding-bottom:5%"><a class="btn btn-danger"  href="/menu" role="button">Explore our menu </a></div>
</div>
</div>
</div> 
<div style="text-align:center;margin:0.5% 20% 0.5% 20%;font-size:0.8em;">
    <h3>About Us</h3>
    Our restaurant offers the finest dining experience with a variety of delicious dishes crafted by our expert chefs. Come and enjoy a meal in our cozy and welcoming atmosphere.
</div>
<div style="text-align:center;margin:0.5% 20% 0% 20%;font-size:0.8em;">
    <h3> Menu Highlights </h3>
    <?php if(isset($menus)){
        foreach($menus as $menu){
            $asset="storage/menuimages/".$menu->image;
            $url=asset($asset);
            print("<div class=\"card\" style=\"width:16em;display:inline-block;\">
            <div style=\"overflow:hidden;height:150px;position:relative\">
            <img class=\"card-img-top\" style=\"height:100%;\" src=\"$url\" alt=\"undisplayed\">
            </div>
            <div class=\"card-body\">
            <h5 class=\"card-title\">$menu->name</h5>
            <p> $menu->menutype</p>
            <p class=\"card-text\">$menu->description</p>
            </div>
            </div>");
        }
        }?>
</div>
<div style="text-align:center;margin:0.5% 20% 0.5% 20%;font-size:0.8em;">
    <h3>Contact Us</h3>
    Phone: (62) 852-18291928<br><br>
    Email: cuantin@restaurant.com<br><br>
    <a class="btn btn-danger" href="/bookings" role="button">Make a Reservation</a>
</div>
</div>
@endsection