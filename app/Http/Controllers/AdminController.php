<?php

namespace App\Http\Controllers;

use App\Models\Mood;
use App\Models\Category;
use App\Models\MixSession;
use App\Models\SoundEffect;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AdminController extends Controller
{
    public function index()
    {

        return view("admin.index");
    }



    public function addcategoryGet()
    {
        return view('admin.addcategory');
    }

    public function addcategoryPost(Request $request)
    {
        try {
            $validated = $request->validate(['name' => 'string|required']);
            Log::info('Validated Category Data:', $validated);
            Category::create([
                'name' => $validated['name']
            ]);

            return redirect()->back()->with('success', 'Category added successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function mixlist(){
        $mixes=MixSession::with('user')->get();
        return view('admin.mixlist',compact('mixes'));
    }
}

