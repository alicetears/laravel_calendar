<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class CalendarEvent extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'full_description',
        'start_date',
        'end_date',
        'color',
        'category',
        'order',
        'is_active'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
    ];

    /**
     * Get the category name in Thai
     */
    public function getCategoryNameAttribute()
    {
        return match($this->category) {
            'budget_review' => 'การทบทวนและวางแผนงบประมาณ',
            'budget_preparation' => 'การจัดทำงบประมาณ',
            'budget_approval' => 'การอนุมัติงบประมาณ',
            default => 'ไม่ระบุ'
        };
    }

    /**
     * Get formatted date range in Thai
     */
    public function getFormattedDateRangeAttribute()
    {
        $start = Carbon::parse($this->start_date);
        $end = Carbon::parse($this->end_date);
        
        $thaiMonths = [
            1 => 'ม.ค.', 2 => 'ก.พ.', 3 => 'มี.ค.', 4 => 'เม.ย.',
            5 => 'พ.ค.', 6 => 'มิ.ย.', 7 => 'ก.ค.', 8 => 'ส.ค.',
            9 => 'ก.ย.', 10 => 'ต.ค.', 11 => 'พ.ย.', 12 => 'ธ.ค.'
        ];

        $startDay = $start->day;
        $startMonth = $thaiMonths[$start->month];
        $startYear = $start->year + 543; // Convert to Buddhist Era

        if ($start->format('Y-m-d') === $end->format('Y-m-d')) {
            return "{$startDay} {$startMonth} {$startYear}";
        }

        $endDay = $end->day;
        $endMonth = $thaiMonths[$end->month];
        $endYear = $end->year + 543;

        return "{$startDay} {$startMonth} {$startYear} - {$endDay} {$endMonth} {$endYear}";
    }

    /**
     * Get the duration in days
     */
    public function getDurationAttribute()
    {
        return Carbon::parse($this->start_date)->diffInDays(Carbon::parse($this->end_date)) + 1;
    }

    /**
     * Scope for active events
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for ordering by order field
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order')->orderBy('start_date');
    }
}
