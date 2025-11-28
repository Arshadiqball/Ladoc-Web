@php
    $messages = [
        'invites' => [
            'icon' => 'fa-envelope',
            'title' => 'No Invites Yet',
            'message' => 'You don\'t have any invitations at the moment. Check back later!'
        ],
        'requests' => [
            'icon' => 'fa-calendar-check',
            'title' => 'No Event Requests',
            'message' => 'You haven\'t signed up for any events yet. Browse events to get started!'
        ]
    ];

    $content = $messages[$type] ?? $messages['invites'];
@endphp

<div class="cs_empty_state text-center">
    <i class="fa-regular {{ $content['icon'] }} cs_fs_72 cs_primary_color cs_mb_20"></i>
    <h3 class="cs_fs_32 cs_semibold cs_white_color cs_mb_10">{{ $content['title'] }}</h3>
    <p class="cs_fs_18 cs_gray_color mb-4">{{ $content['message'] }}</p>

    @if($type === 'requests')
        <a href="{{ route('events.index') }}" class="cs_btn cs_style_1 cs_primary_bg cs_white_color cs_radius_20">
            <span>Browse Events</span>
            <span class="cs_btn_arrow"><i class="fa-solid fa-arrow-right"></i></span>
        </a>
    @endif
</div>

<style>
    .cs_empty_state {
        padding: 80px 20px;
        background: rgba(26, 26, 26, 0.5);
        border: 1px solid rgba(212, 175, 55, 0.2);
        border-radius: 20px;
    }

    .cs_empty_state i {
        opacity: 0.5;
        display: block;
    }
</style>
