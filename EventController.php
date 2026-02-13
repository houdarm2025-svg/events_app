<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Speaker;
use PDF;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ParticipantsExport;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); 
    }

    public function index(Request $request)
    {
        $query = Event::query();

        if ($request->has('q')) {
            $q = $request->q;
            $query->where('title', 'like', "%$q%")
                  ->orWhere('location', 'like', "%$q%");
        }

        $events = $query->with('speakers','participants','user')->get();
        return view('events.index', ['events' => $events, 'q' => $request->q]);
    }

    public function create()
    {
        $this->authorize('create', Event::class); 
        $speakers = Speaker::all();
        return view('events.form', ['speakers' => $speakers]);
    }

    public function store(Request $request)
    {
        $this->authorize('create', Event::class);

        $request->validate([
            'title' => 'required|string|max:255',
            'date' => 'required|date',
            'location' => 'required|string|max:255',
            'speakers' => 'array'
        ]);

        $event = Event::create([
            'title' => $request->title,
            'description' => $request->description,
            'date' => $request->date,
            'location' => $request->location,
            'user_id' => Auth::id(),
            'image' => $request->image ?? null
        ]);

        if ($request->has('speakers')) {
            $event->speakers()->sync($request->speakers);
        }

        return redirect()->route('events.index')->with('success', 'Événement créé');
    }

    public function edit(Event $event)
    {
        $this->authorize('update', $event); 
        $speakers = Speaker::all();
        return view('events.form', ['event' => $event, 'speakers' => $speakers]);
    }

    public function update(Request $request, Event $event)
    {
        $this->authorize('update', $event);

        $request->validate([
            'title' => 'required|string|max:255',
            'date' => 'required|date',
            'location' => 'required|string|max:255',
            'speakers' => 'array'
        ]);

        $event->update([
            'title' => $request->title,
            'description' => $request->description,
            'date' => $request->date,
            'location' => $request->location,
            'image' => $request->image ?? $event->image
        ]);

        $event->speakers()->sync($request->speakers ?? []);

        return redirect()->route('events.index')->with('success', 'Événement mis à jour');
    }


    public function destroy(Event $event)
    {
        $this->authorize('delete', $event); 
        $event->delete();
        return redirect()->route('events.index')->with('success', 'Événement supprimé');
    }

    public function show(Event $event)
    {
        $event->load('speakers','participants','user');
        return view('events.show', ['event' => $event]);
    }

    public function generatePdf(Event $event)
    {
        $event->load('participants','speakers','user');
        $pdf = PDF::loadView('events.pdf', ['event' => $event]);
        return $pdf->download('event-' . $event->id . '.pdf');
    }

    public function exportParticipants(Event $event)
    {
        $event->load('participants'); // préchargement

        $data = $event->participants->map(function($p){
            return [
                'Nom' => $p->last_name,
                'Prénom' => $p->first_name,
                'Email' => $p->email,
                'Téléphone' => $p->phone
            ];
        });

        return Excel::download(new ParticipantsExport($data), 'participants.xlsx');
    }
}
