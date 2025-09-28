<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Outlets;
use Illuminate\Support\Facades\Validator;
class OutletsController extends Controller
{
    //
    function addoutlet(Request $req){
        $outlet=new Outlets;
        $validator=Validator::make($req->all(),[
            'address'=>['required','max:255'],
            'city'=>['required','max:50'],
            'openingtime'=>['required'],
            'closingtime'=>['required']
        ],[
            'openingtime.required'=>'The opening time is required.',
            'closingtime.required'=>'The closing time is required.'
        ])->validate();
        $outlet->address=$req->address;
        $outlet->city=$req->city;
        $outlet->openingtime=$req->openingtime;
        $outlet->closingtime=$req->closingtime;
        $outlet->save();
        return redirect('/createoutlet')->with('success','Successful input');
    }
    function outletadminview(){
        $outlet=Outlets::all();
        return view('outletspage',["outlets"=>$outlet]);
    }
    function editoutlet(Request $req){
        $validator=Validator::make($req->all(),[
            'address'=>['required','max:255'],
            'city'=>['required','max:50'],
            'openingtime'=>['required'],
            'closingtime'=>['required'],
            'outletid'=>['required']
        ],[
            'openingtime.required'=>'The opening time is required.',
            'closingtime.required'=>'The closing time is required.'
        ])->validate();
        $outlet=Outlets::find($req->outletid);
        $outlet->address=$req->address;
        $outlet->city=$req->city;
        $outlet->openingtime=$req->openingtime;
        $outlet->closingtime=$req->closingtime;
        $outlet->save();
        return redirect("/createoutlet")->with('success','Successful input');
    }
    function vieweditoutlet(String $outletid){
        $outlet=Outlets::find($outletid);
        return view('editoutlet',['outlet'=>$outlet,'outletid'=>$outletid]);
    }
    function outletview(){
        $outlet=Outlets::all();
        return view('guestoutlet',["outlets"=>$outlet]);
    }
    function search(Request $req){
        $query="%".$req->search."%"; 
        $outlet=Outlets::whereAny(["address","city"],"like",$query)->get();
        return view('guestoutlet',["outlets"=> $outlet]);
    }
}
