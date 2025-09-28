<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Outlets;
use Illuminate\Support\Facades\Validator;
use App\Models\Bookings;
use Closure;
use Illuminate\Support\Facades\Session;
class BookingsController extends Controller

{
    //
    function makebooking(Request $req){
        $collector=Outlets::distinct('address')->get();
        $currenttime=now();
        $req->validate([
            'outlet'=>['required',function(string $attribute,mixed $value, Closure $fail) use ($collector){
                $a=0;
                foreach($collector as $collect){
                    if($collect->address==$value){
                    $a=1;
                    }}
                    if($a==0){
                        $fail('Outlet must be in the Database');
                    }}],
        'bookingtime'=>['required','after:'.$currenttime],
        'numberofguests'=>['required','integer','min:1']
                ]);
        $booking=new Bookings;
        $booking->outletchoice=$req->outlet;
        $booking->times=$req->bookingtime;
        $booking->numberofguests=$req->numberofguests;
        $booking->booker=Session::get('user')->MainKey;
        $booking->save();
        return redirect('/bookings')->with("success","Successful input");
    }
    function viewbookings(){
        if(Session::get('status')==2){
        $bookings=Bookings::join('userdetails','booker','=','userdetails.MainKey')->get();
        return view('bookings',['joint'=>$bookings]);
        }
        if(Session::get('status')==1){
            $bookings=Bookings::where('booker',Session::get('user')->MainKey)->join('userdetails','booker','=','userdetails.MainKey')->get();
            return view('bookings',['joint'=>$bookings]);
        }
    }
}
