<?php

namespace App\Http\Controllers;

use App\Models\CalendarEvent;
use Illuminate\Http\Request;

class CalendarController extends Controller
{
    /**
     * Display the calendar page
     */
    public function index()
    {
        $events = CalendarEvent::active()->ordered()->get();
        
        // Group events by category for the legend
        $categories = [
            'budget_review' => [
                'name' => 'การทบทวนและวางแผนงบประมาณ',
                'color' => '#ff595e'
            ],
            'budget_preparation' => [
                'name' => 'การจัดทำงบประมาณ',
                'color' => '#ffca3a'
            ],
            'budget_approval' => [
                'name' => 'การอนุมัติงบประมาณ',
                'color' => '#8ac926'
            ]
        ];

        return view('calendar.index', compact('events', 'categories'));
    }

    /**
     * Get calendar data as JSON for AJAX requests
     */
    public function getEvents()
    {
        $events = CalendarEvent::active()->ordered()->get();
        
        return response()->json($events);
    }

    /**
     * Get a specific event details
     */
    public function getEvent($id)
    {
        $event = CalendarEvent::findOrFail($id);
        
        return response()->json([
            'id' => $event->id,
            'title' => $event->title,
            'description' => $event->description,
            'full_description' => $event->full_description,
            'start_date' => $event->start_date->format('Y-m-d'),
            'end_date' => $event->end_date->format('Y-m-d'),
            'formatted_date_range' => $event->formatted_date_range,
            'color' => $event->color,
            'category' => $event->category,
            'category_name' => $event->category_name,
            'duration' => $event->duration
        ]);
    }

    /**
     * Store a new event
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'full_description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'color' => 'required|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'category' => 'required|in:budget_review,budget_preparation,budget_approval',
            'order' => 'nullable|integer|min:0'
        ]);

        $event = CalendarEvent::create($validated);

        return response()->json([
            'success' => true,
            'event' => $event
        ]);
    }

    /**
     * Update an existing event
     */
    public function update(Request $request, $id)
    {
        $event = CalendarEvent::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'full_description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'color' => 'required|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'category' => 'required|in:budget_review,budget_preparation,budget_approval',
            'order' => 'nullable|integer|min:0'
        ]);

        $event->update($validated);

        return response()->json([
            'success' => true,
            'event' => $event
        ]);
    }

    /**
     * Delete an event
     */
    public function destroy($id)
    {
        $event = CalendarEvent::findOrFail($id);
        $event->delete();

        return response()->json([
            'success' => true
        ]);
    }
}
