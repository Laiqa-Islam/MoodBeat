<?php

namespace App\Http\Controllers;

use App\Models\Mood;
use Illuminate\Http\Request;


class MoodController extends Controller
{
    public function index()
    {
        $moods = Mood::all();
        return view('select-mood', compact('moods'));
    }

    public function addmoodGet(){
        return view('admin.addmood');
    }

    public function addmoodPost(Request $request){
        $validated=$request->validate(['name'=>'string|required']);
        Mood::create(['name'=>$validated['name']]);
        return redirect()->back()->with('success', 'Mood added successfully.');
    }

    public function moodlist(){
        $moods = Mood::all();
        return view('admin.moodlist', compact('moods'));
    }
    
    public function editmoodGet($id){
        $mood = Mood::findOrFail($id);
        return view('admin.editmood', compact('mood'));
    }

    public function editmoodPost(Request $request, $id){
        $mood = Mood::findOrFail($id);
        $mood->update($request->all());
        return redirect()->route('moodlist')->with('success', 'Mood updated successfully.');
    }

    public function deletemood($id){
        $mood = Mood::findOrFail($id);
        $mood->delete();
        return redirect()->route('moodlist')->with('success', 'Mood deleted successfully.');
    }
}
