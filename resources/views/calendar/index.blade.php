<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ปฏิทินงบประมาณรายจ่ายประจำปีงบประมาณ พ.ศ. 2569</title>
    <link href="{{ asset('css/calendar.css') }}" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>
    <div class="container">
        <div class="part-head">
            <h3>ปฏิทินงบประมาณรายจ่ายประจำปีงบประมาณ พ.ศ. 2569 (ฉบับปรับปรุง) มติ ครม. ๑๘ มีนาคม ๒๕๖๘</h3>
            <p class="C3-Color">หมายเหตุ ตามรัฐธรรมนูญแห่งราชอาณาจักรไทย พุทธศักราช 2560
- สภาผู้แทนราษฎรมีเวลาพิจารณาให้แล้วเสร็จภายใน 105 วัน วัน นับตั้งแต่วันที่ร่างพระราชบัญญัติฯ มาถึงสภาผู้แทนราษฎร
- วุฒิสภามีเวลาพิจารณาให้ความเห็นชอบหรือไม่ให้ความเห็นชอบภายใน 20 วันนับตั้งแต่วันที่ร่างพระราชบัญญัติฯ นั้น มาถึงวุฒิสภา</p>
            <hr class="C2-BOcolor">
        </div>
        
        <div class="box-btn">
            <a href="#" class="C4-BGcolor">ดาวน์โหลด</a>
            <a class="C4-BGcolor sharedEmbed">แชร์</a>
        </div>
        
        <div class="part-status">
            <div class="box-status">
                @foreach($categories as $key => $category)
                    <div data-color="{{ $category['color'] }}">
                        <span style="background: {{ $category['color'] }};"></span>{{ $category['name'] }}
                    </div>
                @endforeach
            </div>
        </div>

        <div class="calendar-container">
            <!-- Left Sidebar -->
            <div class="sidebar">
                <h2>รายการกิจกรรม</h2>
                <div id="sidebar-events">
                    @foreach($events as $index => $event)
                        <div class="event-item" data-event-id="{{ $event->id }}">
                            <div class="event-number">{{ $index + 1 }}</div>
                            <div class="event-date">{{ $event->formatted_date_range }}</div>
                            <div class="event-description">{{ $event->description }}</div>
                            <div class="read-more" data-event-id="{{ $event->id }}">อ่านต่อ...</div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Main Timeline Area -->
            <div class="timeline-area">
                <div class="timeline-header">
                    <table class="timeline-table">
                        <tr>
                            @php
                                $yearGroups = [];
                                $currentYear = null;
                                $yearCount = 0;
                                
                                foreach ($timelineData['months'] as $month) {
                                    if ($currentYear !== $month['year']) {
                                        if ($currentYear !== null) {
                                            $yearGroups[] = [
                                                'year' => $currentYear,
                                                'buddhist_year' => $currentYear + 543,
                                                'count' => $yearCount
                                            ];
                                        }
                                        $currentYear = $month['year'];
                                        $yearCount = 1;
                                    } else {
                                        $yearCount++;
                                    }
                                }
                                
                                // Add the last year group
                                if ($currentYear !== null) {
                                    $yearGroups[] = [
                                        'year' => $currentYear,
                                        'buddhist_year' => $currentYear + 543,
                                        'count' => $yearCount
                                    ];
                                }
                            @endphp
                            
                            @foreach($yearGroups as $yearGroup)
                                <td class="year-header" colspan="{{ $yearGroup['count'] }}">{{ $yearGroup['buddhist_year'] }}</td>
                            @endforeach
                        </tr>
                        <tr>
                            @foreach($timelineData['months'] as $month)
                                <td class="month-cell">
                                    <div class="month-label">{{ $month['thai_month'] }}</div>
                                </td>
                            @endforeach
                        </tr>
                    </table>
                </div>

                <div class="timeline-grid" 
                     data-start-date="{{ $timelineData['start_date'] }}" 
                     data-end-date="{{ $timelineData['end_date'] }}">
                    <div class="grid-line"></div>
                    <div id="timeline-events">
                        @foreach($events as $index => $event)
                            <div class="event-bar" 
                                 data-startdate="{{ $event->start_date->format('Y-m-d') }}" 
                                 data-enddate="{{ $event->end_date->format('Y-m-d') }}" 
                                 data-id="{{ $event->id }}" 
                                 data-color="{{ $event->color }}" 
                                 title="{{ $event->description }}" 
                                 style="border-color: {{ $event->color }}; top: {{ $index * 80 + 10 }}px;">
                                <div class="event-content">
                                    <div class="event-date" style="color: {{ $event->color }};">{{ $event->formatted_date_range }}</div>
                                    <div class="event-description">{{ $event->title }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Popup -->
    <div class="popup_gantt_chart">
        <div class="box">
            <span class="close_popup_gantt_chart">&times;</span>
            <div class="b-date"></div>
            <div class="b-detail"></div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ asset('js/calendar.js') }}"></script>
</body>
</html>
