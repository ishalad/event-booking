<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $cacheKey = 'events_' . md5(json_encode($request->all()));

        $events = Cache::remember($cacheKey, 60, function () use ($request) {

            $query = Event::with('tickets');

            if ($request->search) {
                $query->searchByTitle($request->search);
            }

            if ($request->date) {
                $query->filterByDate($request->date);
            }

            if ($request->location) {
                $query->where('location', $request->location);
            }

            return $query->paginate(10);
        });

        return response()->json($events);
    }

    public function show($id)
    {
        $event = Event::with('tickets')->findOrFail($id);
        return response()->json($event);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required',
            'date' => 'required|date',
            'location' => 'required|string',
        ]);

        $event = Event::create([
            ...$request->only(['title', 'description', 'date', 'location']),
            'created_by' => auth()->id(),
        ]);
        Cache::flush();

        return response()->json($event, 201);
    }

    public function update(Request $request, $id)
    {
        $event = Event::findOrFail($id);

        $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'sometimes',
            'date' => 'sometimes|date',
            'location' => 'sometimes|string',
        ]);

        $event->update($request->all());
        Cache::flush();

        return response()->json($event);
    }

    public function destroy($id)
    {
        Event::findOrFail($id)->delete();
        Cache::flush();
        
        return response()->json(['message' => 'Deleted']);
    }
    
}
