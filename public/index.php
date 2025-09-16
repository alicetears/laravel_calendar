<?php

// Simple Laravel-like bootstrap for the calendar application
// This is a simplified version for demonstration purposes

// Start session
session_start();

// Simple autoloader
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = __DIR__ . '/../app/';
    
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    
    if (file_exists($file)) {
        require $file;
    }
});

// Simple router
$request_uri = $_SERVER['REQUEST_URI'];
$path = parse_url($request_uri, PHP_URL_PATH);

// Remove leading slash and get path segments
$path = ltrim($path, '/');
$segments = explode('/', $path);

// Sample data for events
$events = [
    [
        'id' => 1,
        'title' => 'คณะรัฐมนตรี พิจารณาให้ความเห็นชอบการปรับปรุงปฏิทินงบประมาณรายจ่ายประจำปีงบประมาณ พ.ศ. 2569',
        'description' => 'คณะรัฐมนตรี พิจารณาให้ความเห็นชอบการปรับปรุงปฏิทินงบประมาณรายจ่ายประจำปีงบประมาณ พ.ศ. 2569',
        'start_date' => '2024-12-17',
        'end_date' => '2024-12-17',
        'color' => '#ff595e',
        'category' => 'budget_review',
        'formatted_date_range' => '17 ธ.ค. 2567'
    ],
    [
        'id' => 2,
        'title' => 'การพิจารณาทบทวน ปรับปรุงข้อมูล และจัดทำรายงาน เพื่อประกอบการพิจารณาฯ',
        'description' => 'การพิจารณาทบทวน ปรับปรุงข้อมูล และจัดทำรายงาน เพื่อประกอบการพิจารณาฯ',
        'start_date' => '2024-10-22',
        'end_date' => '2025-01-28',
        'color' => '#ff595e',
        'category' => 'budget_review',
        'formatted_date_range' => '22 ต.ค. 2567 - 28 ม.ค. 2568'
    ],
    [
        'id' => 3,
        'title' => 'จังหวัด/กลุ่มจังหวัด และองค์กรปกครองส่วนท้องถิ่น จัดทำงบประมาณรายจ่ายประจำปี พ.ศ. 2569 มิติพื้นที่',
        'description' => 'จังหวัด/กลุ่มจังหวัด และองค์กรปกครองส่วนท้องถิ่น จัดทำงบประมาณรายจ่ายประจำปี พ.ศ. 2569 มิติพื้นที่',
        'start_date' => '2024-10-22',
        'end_date' => '2025-01-31',
        'color' => '#ff595e',
        'category' => 'budget_review',
        'formatted_date_range' => '22 ต.ค. 2567 - 31 ม.ค. 2568'
    ],
    [
        'id' => 4,
        'title' => 'พิจารณาและจัดทำข้อเสนอเป้าหมายและยุทธศาสตร์การจัดสรรงบประมาณฯ และนำเสนอคณะรัฐมนตรี',
        'description' => 'พิจารณาและจัดทำข้อเสนอเป้าหมายและยุทธศาสตร์การจัดสรรงบประมาณฯ และนำเสนอคณะรัฐมนตรี',
        'start_date' => '2024-10-22',
        'end_date' => '2024-12-03',
        'color' => '#ff595e',
        'category' => 'budget_review',
        'formatted_date_range' => '22 ต.ค. 2567 - 3 ธ.ค. 2567'
    ],
    [
        'id' => 5,
        'title' => 'การจัดทำงบประมาณรายจ่ายบูรณาการประจำปีงบประมาณ พ.ศ. 2569',
        'description' => 'การจัดทำงบประมาณรายจ่ายบูรณาการประจำปีงบประมาณ พ.ศ. 2569',
        'start_date' => '2024-12-11',
        'end_date' => '2025-01-31',
        'color' => '#ff595e',
        'category' => 'budget_review',
        'formatted_date_range' => '11 ธ.ค. 2567 - 31 ม.ค. 2568'
    ],
    [
        'id' => 6,
        'title' => 'จัดทำแผนการคลังระยะปานกลางฯ และเสนอคณะรัฐมนตรี',
        'description' => 'จัดทำแผนการคลังระยะปานกลางฯ และเสนอคณะรัฐมนตรี',
        'start_date' => '2024-10-22',
        'end_date' => '2024-12-24',
        'color' => '#ff595e',
        'category' => 'budget_review',
        'formatted_date_range' => '22 ต.ค. 2567 - 24 ธ.ค. 2567'
    ],
    [
        'id' => 7,
        'title' => 'พิจารณาประมาณการรายได้ กำหนดนโยบาย กรอบวงเงินฯ และนำเสนอคณะรัฐมนตรี',
        'description' => 'พิจารณาประมาณการรายได้ กำหนดนโยบาย กรอบวงเงินฯ และนำเสนอคณะรัฐมนตรี',
        'start_date' => '2024-12-24',
        'end_date' => '2025-01-15',
        'color' => '#ff595e',
        'category' => 'budget_review',
        'formatted_date_range' => '24 ธ.ค. 2567 - 15 ม.ค. 2568'
    ],
    [
        'id' => 8,
        'title' => 'หน่วยรับงบประมาณ จัดทำรายละเอียดคำของบประมาณรายจ่ายประจำปีงบประมาณ พ.ศ. 2569',
        'description' => 'หน่วยรับงบประมาณ จัดทำรายละเอียดคำของบประมาณรายจ่ายประจำปีงบประมาณ พ.ศ. 2569',
        'start_date' => '2024-12-01',
        'end_date' => '2025-01-31',
        'color' => '#ffca3a',
        'category' => 'budget_preparation',
        'formatted_date_range' => '1 ธ.ค. 2567 - 31 ม.ค. 2568'
    ]
];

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

// Route handling
if (empty($path) || $path === 'index.php') {
    // Main calendar page
    include __DIR__ . '/../resources/views/calendar/index.blade.php';
} elseif ($path === 'calendar/events' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    // API endpoint for events
    header('Content-Type: application/json');
    echo json_encode($events);
} elseif (preg_match('/^calendar\/events\/(\d+)$/', $path, $matches)) {
    // API endpoint for specific event
    header('Content-Type: application/json');
    $eventId = (int)$matches[1];
    $event = array_filter($events, function($e) use ($eventId) {
        return $e['id'] === $eventId;
    });
    
    if (!empty($event)) {
        echo json_encode(array_values($event)[0]);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Event not found']);
    }
} else {
    // 404 Not Found
    http_response_code(404);
    echo '<h1>404 - Page Not Found</h1>';
    echo '<p>The requested page could not be found.</p>';
    echo '<a href="/">Return to Calendar</a>';
}
?>
