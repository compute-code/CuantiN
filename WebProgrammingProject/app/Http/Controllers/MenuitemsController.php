<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\menuitems;
use Illuminate\Support\Facades\Validator;
use App\Models\MenuTypes;
use Closure;
class MenuitemsController extends Controller
{
    function addmenusview(){
        return view('addmenu',["menus"=>menuitems::all()]);
    }
    function addmenu(Request $req){
        $uniquemenus=MenuTypes::select('MenuType')->distinct()->get();
        $validator=Validator::make($req->all(),[
            'type'=>['required',function(String $attribute, mixed $value,Closure $fail)use($uniquemenus){
                $a=0;
                foreach($uniquemenus as $menus){
                    if($value==$menus->MenuType){
                        $a=1;
                    }
                }
                if($a==0){
                    $fail('Menu type must be in database');
                }
            }],
            'name'=>['required','max:255'],
            'image'=>['required','image'],
            'description'=>['required']
        ],[
            'type.required'=>'The item type is required.'
        ])->validate();
        
        $menu=new menuitems;
        $menu->name=$req->name;
        $menu->menutype=$req->type;
        $time=now()->format("y-m-d-h-i-s");
        $imagename=$time.".".$req->image->getClientOriginalExtension();
        $req->image->storeAs('/menuimages',$imagename);
        $menu->image=$imagename;
        $menu->description=$req->description;
        $menu->save();
        return redirect("/createmenu")->with('success','Successful input');
        
    }
    function guestmenu(){
        $menus=menuitems::paginate(6);
        return view('Menuview',['menus'=>$menus]);
    }
    function search(Request $req){
        $search='%'.$req->SearchString.'%';
        $menus=menuitems::where('name','like',$search)->orWhere('description','like',$search)->orWhere('menutype','like',$search)->paginate(6);
        return view('Menuview',['menus'=>$menus]);
    }
    function favoriteitems(){
        $menus=menuitems::inRandomOrder()->limit(3)->get();
        return view('MainGuest',['menus'=>$menus]);
    }
    function editmenuview(String $menuid){
        $menus=menuitems::find($menuid);
        return view("editmenupage",["menus" => $menus]);
    }
    function editmenu(Request $req){
        $currentid=$req->menuid;
        $menu=menuitems::find($currentid);
        $uniquemenus=MenuTypes::select('MenuType')->distinct()->get();
        $validator=Validator::make($req->all(),[
            'type'=>['required',function(String $attribute, mixed $value,Closure $fail)use($uniquemenus){
                $a=0;
                foreach($uniquemenus as $menus){
                    if($value==$menus->MenuType){
                        $a=1;
                    }
                }
                if($a==0){
                    $fail('Menu type must be in database');
                }
            }],
            'name'=>['required','max:255'],
            'image'=>['required','mimes:jpg,jpeg,png'],
            'description'=>['required','max:255']
        ],[
            'type.required'=>'The item type is required.'
        ])->validate();
        $menu->name=$req->name;
        $menu->menutype=$req->type;
        $time=now()->format("y-m-d-h-i-s");
        $imagename=$time.".".$req->image->getClientOriginalExtension();
        $req->image->storeAs('/menuimages',$imagename);
        $menu->image=$imagename;
        $menu->description=$req->description;
        $menu->save();
        return redirect("/editmenu/".$currentid)->with('success','Successful input');

    }
}
