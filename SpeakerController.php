<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Speaker;

class SpeakerController extends Controller
{
    public function index(Request $request)
    {
        $query = Speaker::query();

        if ($request->has('q')) {
            $q = $request->q;
            $query->where('name', 'like', "%$q%")
                  ->orWhere('email', 'like', "%$q%");
        }

        $speakers = $query->get();
        return view('speakers.index', ['speakers' => $speakers, 'q' => $request->q]);
    }

    public function create()
    {
        return view('speakers.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:speakers,email',
            'bio' => 'nullable|string'
        ]);

        Speaker::create([
            'name' => $request->name,
            'email' => $request->email,
            'bio' => $request->bio
        ]);

        return redirect()->route('speakers.index');
    }

    public function edit(Speaker $speaker)
    {
        return view('speakers.form', ['speaker' => $speaker]);
    }

    public function update(Request $request, Speaker $speaker)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:speakers,email,' . $speaker->id,
            'bio' => 'nullable|string'
        ]);

        $speaker->name = $request->name;
        $speaker->email = $request->email;
        $speaker->bio = $request->bio;
        $speaker->save();

        return redirect()->route('speakers.index');
    }

    public function destroy(Speaker $speaker)
    {
        $speaker->delete();
        return redirect()->route('speakers.index');
    }
}
