<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEventRequest;
use App\Http\Requests\UpdateEventRequest;
use App\Http\Resources\EventResource;
use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    // GET /api/events?when=upcoming|past
    public function index(Request $request)
    {
        $query = Event::query()->withCount('comments')->with('user');

        match ($request->string('when', 'upcoming')->value()) {
            'past' => $query->past(),
            default => $query->upcoming(),
        };

        $events = $query->paginate($request->integer('limit', 20));

        return EventResource::collection($events);
    }

    public function show(Event $event)
    {
        return new EventResource($event->load('user')->loadCount('comments'));
    }

    // POST /api/events — só admins
    public function store(StoreEventRequest $request)
    {
        $this->authorize('create', Event::class);

        $event = $request->user()->events()->create($request->validated());

        return new EventResource($event->load('user'));
    }

    public function update(UpdateEventRequest $request, Event $event)
    {
        $this->authorize('update', $event);

        $event->update($request->validated());

        return new EventResource($event->load('user'));
    }

    public function destroy(Event $event)
    {
        $this->authorize('delete', $event);

        $event->delete();

        return response()->json(null, 204);
    }
}
