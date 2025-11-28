@extends('layouts.app')

@section('title', 'My Calendar - La Dolce Vita')

@section('content')
    <section>
        <div class="cs_height_140 cs_height_lg_80"></div>
        <div class="container">
            <div class="cs_profile_wrapper">
                <div class="row cs_gap_y_30">
                    {{-- Sidebar --}}
                    <div class="col-lg-3">
                        <x-user-sidebar active="calendar" />
                    </div>

                    {{-- Main Content --}}
                    <div class="col-lg-9">
                        <div class="cs_dashboard_content_wrapper">
                            {{-- Calendar Header --}}
                            <div class="cs_dashboard_header mb-4">
                                <h2 class="cs_fs_39 cs_semibold mb-2" data-aos="fade-down" style="color: #D4AF37;">
                                    My Events Calendar
                                </h2>
                                <p class="cs_fs_18" style="color: #999;">View and manage your upcoming events</p>
                            </div>

                            {{-- Calendar Content --}}
                            <div class="cs_calendar_wrapper cs_radius_20 p-4" style="background: #1a1a1a;">
                                <div id="calendar"></div>
                            </div>

                            {{-- Event Details Modal --}}
                            <div id="eventModal" class="event-modal">
                                <div class="event-modal-content">
                                    <button class="event-modal-close" onclick="closeEventModal()">&times;</button>
                                    <h3 id="modalEventTitle" class="modal-title"></h3>
                                    <div class="modal-details">
                                        <p class="modal-detail-item">
                                            <i class="fa-regular fa-calendar"></i>
                                            <strong>Date:</strong>
                                            <span id="modalEventDate"></span>
                                        </p>
                                        <p class="modal-detail-item">
                                            <i class="fa-regular fa-clock"></i>
                                            <strong>Time:</strong>
                                            <span id="modalEventTime"></span>
                                        </p>
                                        <p class="modal-detail-item">
                                            <i class="fa-solid fa-location-dot"></i>
                                            <strong>Venue:</strong>
                                            <span id="modalEventVenue"></span>
                                        </p>
                                        <p class="modal-detail-item">
                                            <i class="fa-solid fa-info-circle"></i>
                                            <strong>Status:</strong>
                                            <span id="modalEventStatus" class="status-badge"></span>
                                        </p>
                                    </div>
                                    <a id="modalEventLink" href="#"
                                        class="cs_btn cs_style_1 cs_primary_bg cs_fs_16 cs_white_color cs_radius_20 text-capitalize mt-3">
                                        <span>View Details</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="cs_height_140 cs_height_lg_80"></div>
    </section>
@endsection

@push('styles')
    {{-- FullCalendar CDN CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.css" rel="stylesheet">

    <style>
        /* ==================== CALENDAR DARK THEME ==================== */
        #calendar {
            max-width: 100%;
            margin: 0 auto;
            font-family: 'Cerebri Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }

        /* Main Calendar Container */
        .fc {
            background: #1a1a1a;
            color: #e0e0e0;
        }

        /* Toolbar Styling */
        .fc .fc-toolbar {
            background: #0f0f0f;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            border: 1px solid #2a2a2a;
        }

        .fc .fc-toolbar-title {
            font-size: 1.75rem !important;
            font-weight: 600 !important;
            color: #D4AF37 !important;
            text-transform: capitalize;
        }

        /* Button Styling */
        .fc .fc-button {
            background: linear-gradient(135deg, #D4AF37 0%, #B8941F 100%) !important;
            border: none !important;
            color: #1a1a1a !important;
            text-transform: capitalize !important;
            padding: 10px 18px !important;
            font-weight: 600 !important;
            border-radius: 8px !important;
            transition: all 0.3s ease !important;
            box-shadow: 0 2px 8px rgba(212, 175, 55, 0.3);
        }

        .fc .fc-button:hover {
            background: linear-gradient(135deg, #B8941F 0%, #9A7A1A 100%) !important;
            transform: translateY(-2px) !important;
            box-shadow: 0 4px 12px rgba(212, 175, 55, 0.4) !important;
        }

        .fc .fc-button:disabled {
            opacity: 0.4 !important;
            cursor: not-allowed !important;
            transform: none !important;
        }

        .fc .fc-button-active {
            background: linear-gradient(135deg, #B8941F 0%, #9A7A1A 100%) !important;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.3) !important;
        }

        .fc .fc-button-group {
            gap: 8px;
        }

        /* Calendar Grid */
        .fc .fc-scrollgrid {
            border-color: #2a2a2a !important;
            border-radius: 12px;
            overflow: hidden;
        }

        .fc .fc-scrollgrid-section>* {
            border-color: #2a2a2a !important;
        }

        /* Table Headers */
        .fc .fc-col-header {
            background: #0f0f0f !important;
        }

        .fc .fc-col-header-cell {
            background: #0f0f0f !important;
            border-color: #2a2a2a !important;
            padding: 12px 8px !important;
        }

        .fc .fc-col-header-cell-cushion {
            color: #D4AF37 !important;
            font-weight: 600 !important;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }

        /* Day Cells */
        .fc .fc-daygrid-day {
            background: #1a1a1a;
            border-color: #2a2a2a !important;
        }

        .fc .fc-daygrid-day:hover {
            background: #222 !important;
        }

        .fc .fc-daygrid-day-number {
            color: #e0e0e0 !important;
            padding: 8px;
            font-weight: 500;
        }

        /* Today Highlight */
        .fc .fc-day-today {
            background: rgba(212, 175, 55, 0.15) !important;
            position: relative;
        }

        .fc .fc-day-today .fc-daygrid-day-number {
            background: #D4AF37;
            color: #1a1a1a !important;
            border-radius: 50%;
            width: 32px;
            height: 32px;
            display: inline-flex !important;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }

        /* Weekend Days */
        .fc .fc-day-sat,
        .fc .fc-day-sun {
            background: #151515;
        }

        /* Other Month Days */
        .fc .fc-day-other .fc-daygrid-day-number {
            color: #555 !important;
        }

        /* Events Styling */
        .fc-event {
            border: none !important;
            padding: 6px 10px !important;
            margin: 2px 4px !important;
            cursor: pointer !important;
            transition: all 0.3s ease !important;
            border-radius: 6px !important;
            font-weight: 500 !important;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        }

        .fc-event:hover {
            transform: translateY(-2px) scale(1.02) !important;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.5) !important;
            z-index: 10 !important;
        }

        .fc-event-title {
            font-weight: 600 !important;
            font-size: 0.875rem;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .fc-event-time {
            font-size: 0.75rem;
            opacity: 0.9;
        }

        /* Event Type Colors */
        .event-invited {
            background: linear-gradient(135deg, #3788d8 0%, #2c6bb3 100%) !important;
            border-left: 4px solid #2563a8 !important;
        }

        .event-confirmed {
            background: linear-gradient(135deg, #28a745 0%, #208b38 100%) !important;
            border-left: 4px solid #1a6e2c !important;
        }

        .event-pending {
            background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%) !important;
            border-left: 4px solid #c99100 !important;
            color: #1a1a1a !important;
        }

        .event-closed {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%) !important;
            border-left: 4px solid #a71d2a !important;
        }

        .event-fully-booked {
            background: linear-gradient(135deg, #6c757d 0%, #545b62 100%) !important;
            border-left: 4px solid #3d4449 !important;
        }

        /* More Events Link */
        .fc .fc-more-link {
            color: #D4AF37 !important;
            font-weight: 600;
            background: rgba(212, 175, 55, 0.1);
            padding: 4px 8px;
            border-radius: 4px;
        }

        .fc .fc-more-link:hover {
            background: rgba(212, 175, 55, 0.2);
        }

        /* Popover */
        .fc .fc-popover {
            background: #0f0f0f !important;
            border: 1px solid #D4AF37 !important;
            border-radius: 8px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.5);
        }

        .fc .fc-popover-header {
            background: #1a1a1a !important;
            color: #D4AF37 !important;
            border-bottom: 1px solid #2a2a2a;
        }

        .fc .fc-popover-close {
            color: #D4AF37 !important;
            opacity: 0.8;
        }

        .fc .fc-popover-close:hover {
            opacity: 1;
        }

        /* List View Styling */
        .fc-theme-standard .fc-list {
            border-color: #2a2a2a;
        }

        .fc .fc-list-event:hover td {
            background: #222 !important;
        }

        .fc .fc-list-day-cushion {
            background: #0f0f0f !important;
            color: #D4AF37 !important;
        }

        .fc .fc-list-event-time,
        .fc .fc-list-event-title {
            color: #e0e0e0 !important;
        }

        /* Time Grid View */
        .fc .fc-timegrid-slot {
            height: 3em;
            border-color: #2a2a2a !important;
        }

        .fc .fc-timegrid-slot-label {
            color: #999 !important;
            border-color: #2a2a2a !important;
        }

        .fc .fc-timegrid-axis {
            background: #0f0f0f;
        }

        /* ==================== MODAL STYLING ==================== */
        .event-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.85);
            backdrop-filter: blur(8px);
            z-index: 9999;
            align-items: center;
            justify-content: center;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .event-modal-content {
            background: linear-gradient(135deg, #1a1a1a 0%, #0f0f0f 100%);
            padding: 35px;
            border-radius: 20px;
            max-width: 550px;
            width: 90%;
            position: relative;
            border: 1px solid #D4AF37;
            box-shadow: 0 20px 60px rgba(212, 175, 55, 0.3);
            animation: slideUp 0.3s ease;
        }

        @keyframes slideUp {
            from {
                transform: translateY(30px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .event-modal-close {
            position: absolute;
            top: 20px;
            right: 20px;
            border: none;
            background: rgba(212, 175, 55, 0.1);
            color: #D4AF37;
            font-size: 28px;
            cursor: pointer;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .event-modal-close:hover {
            background: #D4AF37;
            color: #1a1a1a;
            transform: rotate(90deg);
        }

        .modal-title {
            color: #D4AF37;
            font-size: 1.75rem;
            font-weight: 700;
            margin-bottom: 25px;
            padding-right: 40px;
        }

        .modal-details {
            margin-bottom: 25px;
        }

        .modal-detail-item {
            color: #e0e0e0;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 1rem;
            padding: 12px;
            background: rgba(212, 175, 55, 0.05);
            border-radius: 8px;
            border-left: 3px solid #D4AF37;
        }

        .modal-detail-item i {
            color: #D4AF37;
            font-size: 1.1rem;
            width: 20px;
            text-align: center;
        }

        .modal-detail-item strong {
            color: #D4AF37;
            min-width: 80px;
        }

        .status-badge {
            padding: 6px 14px !important;
            border-radius: 20px !important;
            font-weight: 600 !important;
            font-size: 0.875rem !important;
            display: inline-block !important;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Loading State */
        .fc .fc-daygrid-day-frame::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(90deg, transparent, rgba(212, 175, 55, 0.1), transparent);
            animation: shimmer 2s infinite;
            pointer-events: none;
        }

        @keyframes shimmer {
            0% {
                transform: translateX(-100%);
            }

            100% {
                transform: translateX(100%);
            }
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .fc .fc-toolbar {
                flex-direction: column !important;
                gap: 12px !important;
                padding: 15px;
            }

            .fc .fc-toolbar-title {
                font-size: 1.25rem !important;
            }

            .fc .fc-button {
                padding: 8px 14px !important;
                font-size: 0.875rem !important;
            }

            .event-modal-content {
                padding: 25px;
                max-width: 95%;
            }

            .modal-title {
                font-size: 1.35rem;
            }

            .modal-detail-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
            }
        }

        /* No Events Message */
        .fc .fc-daygrid-day-events {
            min-height: 40px;
        }

        /* Scrollbar Styling for Popover */
        .fc-popover-body::-webkit-scrollbar {
            width: 6px;
        }

        .fc-popover-body::-webkit-scrollbar-track {
            background: #1a1a1a;
        }

        .fc-popover-body::-webkit-scrollbar-thumb {
            background: #D4AF37;
            border-radius: 3px;
        }

        .fc-popover-body::-webkit-scrollbar-thumb:hover {
            background: #B8941F;
        }



        /* Loading State */
        .calendar-loading {
            position: relative;
        }

        .calendar-loading::after {
            content: 'Loading events...';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: rgba(212, 175, 55, 0.9);
            color: #1a1a1a;
            padding: 15px 30px;
            border-radius: 8px;
            font-weight: 600;
            z-index: 1000;
        }
    </style>
@endpush

@push('scripts')
    {{-- FullCalendar CDN JS --}}
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const calendarEl = document.getElementById('calendar');
            let calendar;

            // Initialize calendar
            calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek'
                },
                buttonText: {
                    today: 'Today',
                    month: 'Month',
                    week: 'Week',
                    day: 'Day',
                    list: 'List'
                },
                height: 'auto',
                navLinks: true,
                editable: false,
                dayMaxEvents: 3,
                eventDisplay: 'block',
                displayEventTime: true,
                displayEventEnd: false,
                eventTimeFormat: {
                    hour: '2-digit',
                    minute: '2-digit',
                    meridiem: 'short'
                },

                // Fetch events from server
                events: function(info, successCallback, failureCallback) {
                    console.log('📅 Fetching events for date range:', info.startStr, 'to', info.endStr);

                    fetch('{{ route('user.calendar.events') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                start: info.startStr,
                                end: info.endStr
                            })
                        })
                        .then(response => {
                            console.log('📡 Response status:', response.status);
                            if (!response.ok) {
                                throw new Error(`HTTP error! status: ${response.status}`);
                            }
                            return response.json();
                        })
                        .then(data => {
                            console.log('✅ Events data received:', data);
                            console.log('📊 Total events:', data.total || data.data?.length || 0);

                            if (data.success && data.data && data.data.length > 0) {
                                const events = data.data.map((event, index) => {
                                    console.log(`🎯 Processing event ${index + 1}:`, {
                                        id: event.id,
                                        title: event.title,
                                        start: event.start,
                                        end: event.end,
                                        status: event.extendedProps?.status
                                    });

                                    return {
                                        id: event.id,
                                        title: event.title,
                                        start: event.start,
                                        end: event.end,
                                        allDay: false,
                                        extendedProps: event.extendedProps || {},
                                        className: getEventClass(event.extendedProps
                                            ?.status),
                                        backgroundColor: getEventColor(event.extendedProps
                                            ?.status),
                                        borderColor: getEventColor(event.extendedProps
                                            ?.status),
                                        textColor: event.extendedProps?.status
                                            ?.toLowerCase().includes('pending') ?
                                            '#1a1a1a' : '#ffffff'
                                    };
                                });

                                console.log('✨ Processed events for calendar:', events.length);
                                console.log('📋 Sample event:', events[0]);

                                successCallback(events);
                            } else {
                                console.warn('⚠️ No events found or invalid data structure');
                                console.log('Response data:', data);
                                successCallback([]);
                            }
                        })
                        .catch(error => {
                            console.error('❌ Error fetching events:', error);
                            console.error('Error details:', error.message, error.stack);
                            successCallback([]);
                        });
                },

                // Event click handler
                eventClick: function(info) {
                    info.jsEvent.preventDefault();
                    showEventModal(info.event);
                },

                // Loading handler
                loading: function(isLoading) {
                    const calendarEl = document.getElementById('calendar');
                    if (isLoading) {
                        console.log('⏳ Loading events...');
                        calendarEl.classList.add('calendar-loading');
                    } else {
                        console.log('✅ Events loaded');
                        calendarEl.classList.remove('calendar-loading');
                    }
                },

                // Event mount
                eventDidMount: function(info) {
                    const props = info.event.extendedProps;
                    info.el.title =
                        `${info.event.title}\n${props.venue || ''}\nStatus: ${props.status || 'Pending'}`;
                },

                // No events content
                noEventsContent: 'No events to display'
            });


            calendar.render();
            console.log('Calendar rendered in dark theme');

            calendar.render();
            console.log('🎨 Calendar rendered in dark theme');

            // Debug: Check if calendar is working
            setTimeout(() => {
                const currentEvents = calendar.getEvents();
                console.log('🔍 Events currently in calendar:', currentEvents.length);

                if (currentEvents.length === 0) {
                    console.warn('⚠️ No events displayed on calendar!');
                    console.log('Try clicking "Today" button or navigating to different months');
                } else {
                    console.log('✅ Events are displayed:', currentEvents.map(e => ({
                        title: e.title,
                        start: e.start,
                        end: e.end
                    })));
                }
            }, 2000);

            // Helper functions
            function getEventClass(status) {
                const statusLower = (status || '').toLowerCase();
                if (statusLower.includes('invite')) return 'event-invited';
                if (statusLower.includes('confirm') || statusLower.includes('approved')) return 'event-confirmed';
                if (statusLower.includes('pending') || statusLower.includes('request')) return 'event-pending';
                if (statusLower.includes('close') || statusLower.includes('cancel')) return 'event-closed';
                if (statusLower.includes('full') || statusLower.includes('booked')) return 'event-fully-booked';
                return 'event-pending';
            }

            function getEventColor(status) {
                const statusLower = (status || '').toLowerCase();
                if (statusLower.includes('invite')) return '#3788d8';
                if (statusLower.includes('confirm') || statusLower.includes('approved')) return '#28a745';
                if (statusLower.includes('pending') || statusLower.includes('request')) return '#ffc107';
                if (statusLower.includes('close') || statusLower.includes('cancel')) return '#dc3545';
                if (statusLower.includes('full') || statusLower.includes('booked')) return '#6c757d';
                return '#D4AF37';
            }

            // Show event modal
            window.showEventModal = function(event) {
                const modal = document.getElementById('eventModal');
                const props = event.extendedProps;

                const eventDate = new Date(event.start);
                const formattedDate = eventDate.toLocaleDateString('en-US', {
                    weekday: 'long',
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                });
                const formattedTime = props.startTime || eventDate.toLocaleTimeString('en-US', {
                    hour: '2-digit',
                    minute: '2-digit'
                });

                document.getElementById('modalEventTitle').textContent = event.title;
                document.getElementById('modalEventDate').textContent = formattedDate;
                document.getElementById('modalEventTime').textContent = formattedTime;
                document.getElementById('modalEventVenue').textContent = props.venue || 'Unknown Venue';

                const statusSpan = document.getElementById('modalEventStatus');
                statusSpan.textContent = props.status || 'Pending';
                statusSpan.style.backgroundColor = getEventColor(props.status);
                statusSpan.style.color = props.status?.toLowerCase().includes('pending') ? '#1a1a1a' :
                    '#ffffff';

                const detailsLink = document.getElementById('modalEventLink');
                if (props.eventId) {
                    detailsLink.href = '{{ url('/event-details') }}/' + props.eventId;
                    detailsLink.style.display = 'inline-block';
                } else {
                    detailsLink.style.display = 'none';
                }

                modal.style.display = 'flex';
            };

            // Close event modal
            window.closeEventModal = function() {
                document.getElementById('eventModal').style.display = 'none';
            };

            // Modal event listeners
            document.getElementById('eventModal').addEventListener('click', function(e) {
                if (e.target === this) closeEventModal();
            });

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') closeEventModal();
            });
        });
    </script>
@endpush
