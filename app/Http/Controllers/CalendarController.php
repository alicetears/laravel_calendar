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

        // Calculate timeline period from events
        $timelineData = $this->calculateTimelinePeriod($events);

        return view('calendar.index', compact('events', 'categories', 'timelineData'));
    }

    /**
     * Calculate timeline period from events
     */
    private function calculateTimelinePeriod($events)
    {
        if ($events->isEmpty()) {
            // Default period if no events
            return [
                'start_date' => '2024-10-01',
                'end_date' => '2025-09-30',
                'start_year' => 2024,
                'end_year' => 2025,
                'months' => $this->generateMonths(2024, 10, 2025, 9)
            ];
        }

        // Find min and max dates from events
        $startDate = $events->min('start_date');
        $endDate = $events->max('end_date');

        // Convert to Carbon instances
        $start = \Carbon\Carbon::parse($startDate);
        $end = \Carbon\Carbon::parse($endDate);

        // Generate months array
        $months = $this->generateMonths($start->year, $start->month, $end->year, $end->month);

        return [
            'start_date' => $start->format('Y-m-d'),
            'end_date' => $end->format('Y-m-d'),
            'start_year' => $start->year,
            'end_year' => $end->year,
            'months' => $months
        ];
    }

    /**
     * Generate months array for timeline
     */
    private function generateMonths($startYear, $startMonth, $endYear, $endMonth)
    {
        $months = [];
        $thaiMonths = [
            1 => 'ม.ค.', 2 => 'ก.พ.', 3 => 'มี.ค.', 4 => 'เม.ย.',
            5 => 'พ.ค.', 6 => 'มิ.ย.', 7 => 'ก.ค.', 8 => 'ส.ค.',
            9 => 'ก.ย.', 10 => 'ต.ค.', 11 => 'พ.ย.', 12 => 'ธ.ค.'
        ];

        $currentYear = $startYear;
        $currentMonth = $startMonth;

        while ($currentYear < $endYear || ($currentYear == $endYear && $currentMonth <= $endMonth)) {
            $months[] = [
                'year' => $currentYear,
                'month' => $currentMonth,
                'thai_month' => $thaiMonths[$currentMonth],
                'buddhist_year' => $currentYear + 543
            ];

            $currentMonth++;
            if ($currentMonth > 12) {
                $currentMonth = 1;
                $currentYear++;
            }
        }

        return $months;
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
