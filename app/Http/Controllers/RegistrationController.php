<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    

    public function store(Event $event)
    {
        $user = auth()->user();

        // Check if already registered
        if ($event->isUserRegistered($user->id)) {
            return redirect()->back()
                           ->with('error', 'You are already registered for this event.');
        }

        // Check if event is full
        if ($event->isFull()) {
            return redirect()->back()
                           ->with('error', 'Sorry, this event is full.');
        }

        Registration::create([
            'user_id' => $user->id,
            'event_id' => $event->id,
        ]);

        return redirect()->back()
                       ->with('success', 'Successfully registered for the event!');
    }

    public function destroy(Event $event)
    {
        $user = auth()->user();

        $registration = Registration::where('user_id', $user->id)
                                   ->where('event_id', $event->id)
                                   ->first();

        if (!$registration) {
            return redirect()->back()
                           ->with('error', 'You are not registered for this event.');
        }

        $registration->delete();

        return redirect()->back()
                       ->with('success', 'Successfully unregistered from the event.');
    }

    public function myRegistrations()
    {
        $user = auth()->user();
        $registrations = $user->registeredEvents()
                             ->with('category', 'creator')
                             ->paginate(10);

        return view('registrations.index', compact('registrations'));
    }

    // Admin: View all registrations
    public function allRegistrations()
    {
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        $registrations = Registration::with('user', 'event')
                                    ->latest()
                                    ->paginate(20);

        return view('registrations.all', compact('registrations'));
    }
}
