$(document).ready(function() {
    // Set up CSRF token for AJAX requests
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // Initialize calendar
    initializeCalendar();
    
    // Share functionality
    initializeShareFunctionality();
    
    // Popup functionality
    initializePopupFunctionality();
    
    // Read more functionality
    initializeReadMoreFunctionality();
});

function initializeCalendar() {
    // Calculate timeline positions for events
    calculateTimelinePositions();
    
    // Handle window resize
    $(window).resize(function() {
        calculateTimelinePositions();
    });
}

function calculateTimelinePositions() {
    const timelineContainer = $('.timeline-grid');
    const timelineWidth = timelineContainer.width();
    
    // Get timeline period from data attributes
    const startDateStr = timelineContainer.data('start-date');
    const endDateStr = timelineContainer.data('end-date');
    
    if (!startDateStr || !endDateStr) {
        console.warn('Timeline dates not found, using default period');
        // Fallback to default period
        const startDate = new Date('2024-10-01');
        const endDate = new Date('2025-09-30');
        const totalDays = Math.ceil((endDate - startDate) / (1000 * 60 * 60 * 24));
        const pixelsPerDay = timelineWidth / totalDays;
        
        $('.event-bar').each(function() {
            const $this = $(this);
            const eventStartDateStr = $this.data('startdate');
            const eventEndDateStr = $this.data('enddate');
            
            if (eventStartDateStr && eventEndDateStr) {
                const eventStartDate = new Date(eventStartDateStr);
                const eventEndDate = new Date(eventEndDateStr);
                
                const daysFromStart = Math.ceil((eventStartDate - startDate) / (1000 * 60 * 60 * 24));
                const eventDuration = Math.ceil((eventEndDate - eventStartDate) / (1000 * 60 * 60 * 24)) + 1;
                
                const leftPosition = Math.max(0, daysFromStart * pixelsPerDay);
                const eventWidth = Math.max(150, eventDuration * pixelsPerDay);
                
                $this.css({
                    'left': `${leftPosition}px`,
                    'width': `${eventWidth}px`
                });
            }
        });
        return;
    }
    
    // Use dynamic timeline period
    const startDate = new Date(startDateStr);
    const endDate = new Date(endDateStr);
    const totalDays = Math.ceil((endDate - startDate) / (1000 * 60 * 60 * 24));
    
    // Calculate pixels per day
    const pixelsPerDay = timelineWidth / totalDays;
    
    $('.event-bar').each(function() {
        const $this = $(this);
        const eventStartDateStr = $this.data('startdate');
        const eventEndDateStr = $this.data('enddate');
        
        if (eventStartDateStr && eventEndDateStr) {
            const eventStartDate = new Date(eventStartDateStr);
            const eventEndDate = new Date(eventEndDateStr);
            
            // Calculate position from timeline start
            const daysFromStart = Math.ceil((eventStartDate - startDate) / (1000 * 60 * 60 * 24));
            const eventDuration = Math.ceil((eventEndDate - eventStartDate) / (1000 * 60 * 60 * 24)) + 1;
            
            // Calculate position and width
            const leftPosition = Math.max(0, daysFromStart * pixelsPerDay);
            const eventWidth = Math.max(150, eventDuration * pixelsPerDay);
            
            // Apply styles
            $this.css({
                'left': `${leftPosition}px`,
                'width': `${eventWidth}px`
            });
            
            // Add hover effect
            $this.hover(
                function() {
                    $(this).addClass('active');
                },
                function() {
                    $(this).removeClass('active');
                }
            );
        }
    });
}

function initializeShareFunctionality() {
    // Share button click
    $('.sharedEmbed').click(function() {
        $('#divShared').slideToggle();
    });
    
    // Close share panel
    $('.closeShared').click(function() {
        $('#divShared').slideUp();
    });
    
    // Copy link functionality
    $('#btnCopyLink').click(function() {
        const linkInput = $('#txtLink');
        linkInput.select();
        document.execCommand('copy');
        
        // Show feedback
        const originalText = $(this).text();
        $(this).text('คัดลอกแล้ว!');
        setTimeout(() => {
            $(this).text(originalText);
        }, 2000);
    });
}

function initializePopupFunctionality() {
    // Close popup when clicking outside
    $('.popup_gantt_chart').click(function(e) {
        if (e.target === this) {
            closePopup();
        }
    });
    
    // Close popup with close button
    $('.close_popup_gantt_chart').click(function() {
        closePopup();
    });
    
    // Close popup with Escape key
    $(document).keyup(function(e) {
        if (e.keyCode === 27) { // Escape key
            closePopup();
        }
    });
}

function initializeReadMoreFunctionality() {
    // Read more button click
    $('.read-more').click(function() {
        const eventId = $(this).data('event-id');
        showEventDetails(eventId);
    });
    
    // Timeline event click
    $('.event-bar').click(function() {
        const eventId = $(this).data('id');
        showEventDetails(eventId);
    });
    
    // Sidebar event click
    $('.event-item').click(function() {
        const eventId = $(this).data('event-id');
        showEventDetails(eventId);
    });
}

function showEventDetails(eventId) {
    // Get event data from the DOM - try multiple selectors
    let $eventElement = $(`.event-bar[data-id="${eventId}"]`);
    if (!$eventElement.length) {
        $eventElement = $(`.event-item[data-event-id="${eventId}"]`);
    }
    
    if ($eventElement.length) {
        let title, dateRange, description;
        
        if ($eventElement.hasClass('event-bar')) {
            // Timeline event
            title = $eventElement.find('.event-description').text();
            dateRange = $eventElement.find('.event-date').text();
            description = $eventElement.attr('title') || title;
        } else {
            // Sidebar event
            title = $eventElement.find('.event-description').text();
            dateRange = $eventElement.find('.event-date').text();
            description = title;
        }
        
        // Populate popup
        $('.popup_gantt_chart .b-date').text(dateRange);
        $('.popup_gantt_chart .b-detail').html(description);
        
        // Show popup
        $('.popup_gantt_chart').fadeIn();
    } else {
        // Fallback: try to fetch from server
        fetchEventDetails(eventId);
    }
}

function fetchEventDetails(eventId) {
    $.ajax({
        url: `/calendar/events/${eventId}`,
        method: 'GET',
        success: function(response) {
            $('.popup_gantt_chart .b-date').text(response.formatted_date_range);
            $('.popup_gantt_chart .b-detail').html(response.full_description || response.description);
            $('.popup_gantt_chart').fadeIn();
        },
        error: function() {
            alert('ไม่สามารถโหลดข้อมูลได้');
        }
    });
}

function closePopup() {
    $('.popup_gantt_chart').fadeOut();
}

// Utility function to format Thai dates
function formatThaiDate(dateString) {
    const date = new Date(dateString);
    const thaiMonths = [
        'ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.',
        'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'
    ];
    
    const day = date.getDate();
    const month = thaiMonths[date.getMonth()];
    const year = date.getFullYear() + 543; // Convert to Buddhist Era
    
    return `${day} ${month} ${year}`;
}

// Animation on scroll
function animateOnScroll() {
    $('.os-animation').each(function() {
        const elementTop = $(this).offset().top;
        const elementBottom = elementTop + $(this).outerHeight();
        const viewportTop = $(window).scrollTop();
        const viewportBottom = viewportTop + $(window).height();
        
        if (elementBottom > viewportTop && elementTop < viewportBottom) {
            $(this).addClass('animated');
        }
    });
}

// Initialize scroll animation
$(window).scroll(animateOnScroll);
animateOnScroll(); // Run once on load

// Mobile responsive adjustments
function adjustForMobile() {
    if ($(window).width() < 768) {
        $('.timeline-grid').addClass('mobile-view');
    } else {
        $('.timeline-grid').removeClass('mobile-view');
    }
}

$(window).resize(adjustForMobile);
adjustForMobile(); // Run once on load

// Export functions for global access
window.calendarFunctions = {
    showEventDetails: showEventDetails,
    closePopup: closePopup,
    formatThaiDate: formatThaiDate
};
