<?php

namespace App\Http\Controllers;

// app/Http/Controllers/EventController.php

use App\Models\Event;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    
    public function index()
    {
        $events = Event::with('category', 'creator')
                       ->where('status', 'active')
                       ->paginate(12);
        
        return view('events.index', compact('events'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('events.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'start_date' => 'required|date|after:now',
            'end_date' => 'required|date|after:start_date',
            'place' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'is_free' => 'boolean',
            'capacity' => 'required|integer|min:1',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('events', 'public');
        }

        $validated['created_by'] = auth()->id();

        Event::create($validated);

        return redirect()->route('events.index')
                        ->with('success', 'Event created successfully.');
    }

    public function show(Event $event)
    {
        $event->load('category', 'creator', 'registrations.user');
        $remainingSpots = $event->getRemainingSpots();
        $isRegistered = auth()->check() && $event->isUserRegistered(auth()->id());
        
        return view('events.show', compact('event', 'remainingSpots', 'isRegistered'));
    }

    public function edit(Event $event)
    {
        $categories = Category::all();
        return view('events.edit', compact('event', 'categories'));
    }

    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'place' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'is_free' => 'boolean',
            'capacity' => 'required|integer|min:1',
            'category_id' => 'required|exists:categories,id',
            'status' => 'required|in:active,archived',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($event->image) {
                Storage::disk('public')->delete($event->image);
            }
            $validated['image'] = $request->file('image')->store('events', 'public');
        }

        $event->update($validated);

        return redirect()->route('events.show', $event)
                        ->with('success', 'Event updated successfully.');
    }

    public function destroy(Event $event)
    {
        if ($event->image) {
            Storage::disk('public')->delete($event->image);
        }

        $event->delete();

        return redirect()->route('events.index')
                        ->with('success', 'Event deleted successfully.');
    }
}
