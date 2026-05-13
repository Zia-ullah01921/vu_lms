<?php

namespace App\Http\Controllers;

use App\Models\lectureup;
use Illuminate\Http\Request;

class lectureupController extends Controller
{
    public function lectureup(){
        $lectureups=lectureup::all();
        return view ('lectureup',compact('lectureups'));
    }

    public function lectureSave(Request $request){
        $validated = $request->validate([
            'title' => 'required|max:255',
            'url' => 'required|url',
        ]);

        $lectureup=new lectureup();
        $lectureup->title=$request->title;
        $lectureup->url=$request->url;
        $lectureup->save();
        return redirect()->route('lectureup');
        
    }
}
