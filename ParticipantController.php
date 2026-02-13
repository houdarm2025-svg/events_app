<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Participant;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ParticipantsExport;

class ParticipantController extends Controller
{
    public function index(Request $request)
    {
        $query = Participant::query();

        if ($request->has('q')) {
            $q = $request->q;
            $query->where('first_name', 'like', "%$q%")
                  ->orWhere('last_name', 'like', "%$q%")
                  ->orWhere('email', 'like', "%$q%");
        }

        $participants = $query->get();
        return view('participants.index', ['participants' => $participants, 'q' => $request->q]);
    }

    public function create()
    {
        return view('participants.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'required|email|unique:participants,email',
            'phone'      => 'nullable|string|max:20'
        ]);

        Participant::create([
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'email'      => $request->email,
            'phone'      => $request->phone
        ]);

        return redirect()->route('participants.index');
    }

    public function edit(Participant $participant)
    {
        return view('participants.form', ['participant' => $participant]);
    }

    public function update(Request $request, Participant $participant)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'required|email|unique:participants,email,' . $participant->id,
            'phone'      => 'nullable|string|max:20'
        ]);

        $participant->first_name = $request->first_name;
        $participant->last_name = $request->last_name;
        $participant->email = $request->email;
        $participant->phone = $request->phone;
        $participant->save();

        return redirect()->route('participants.index');
    }

    public function destroy(Participant $participant)
    {
        $participant->delete();
        return redirect()->route('participants.index');
    }

    public function export()
    {
        $participants = Participant::all()->map(function($p){
            return [
                'Nom' => $p->last_name,
                'Prénom' => $p->first_name,
                'Email' => $p->email,
                'Téléphone' => $p->phone
            ];
        });

        return Excel::download(new ParticipantsExport($participants), 'participants.xlsx');
    }
}
