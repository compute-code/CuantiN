<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="{{asset('/cssfiles/MainMenu.css')}}">
</head>

<body style="margin:0px;">
    
    <div class="NavigationBar"><ul class="MainLayout"><li style="padding-inline-start:5%;font-size:20px">CuantiN </li>
        <li> <a href="/home">Home </a> </li>
        <li> <a href="/menu">Menu </a></li>
        <li> <a href="/outlets">Outlets</a> </li> 
        <?php if(null !== Session::get('status')){
            if(Session::get('status')==2){
                print("<li> <a href=\"/createmenu\">Add Menu</a></li>");
                print("<li> <a href=\"/createoutlet\">Add Outlet</a></li>");
            }
            print("<li><a href=\"/bookings\">Bookings</a></li>");
        }?>
        <?php if(Session::get('Login')==1){
         print("<li style='padding-right:0;padding-inline-end:0;'><a href=\"profile\">Profile</a> |</li>");
        }?>
        
        <li style='padding-right:0;'><?php if(null!==Session::get('Login')){
            if(Session::get('Login')==1){
            echo "<b><a href=\"logout\">Logout</a></b>";
            }}
            else{
            echo "<b><a href=\"/Login\">Login</a></b></li>";
            }
        ?></ul>
    </div>
    <div style="width:100%">
    @yield('Content')
    <div class="footer">
    <ul><li><b>About Us</b><li>
        <li>CuantiN is dedicated to providing the best<br>
        dining experience with our diverse menu and welcoming outlets.</li>
    </ul>
    <ul><li><b>Contact</b><li>
        <li>Email: info@cuantin.com</li><br>
        <li>Phone: (123)456-7890</li>
    </ul>
    <ul><li><b>Follow Us</b></li>
    <li style="display:inline;">Facebook Twitter Instagram</li>
</ul>
</div>
</div>
</body>
</html>