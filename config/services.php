<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],
    'node_api' => [
        'base_url' => env('NODE_API_BASE_URL', 'https://num6ers.com/backend-app/api/'),
        'headers' => [
            'versioncode' => '26',
            'devicetype' => 'android',
        ],
        'api_urls' => [
            'newsletterSubscribe' => '/user/newsletter/subscribe',
            'newsletterList' => '/user/newsletter/list',
            'getContactUs'=> 'user/contact-info/getContactUs',
            'homeEventListing' => 'public/events/home-events-listing',

            'getVenueLists' => 'public/venue/getVenueList',
            'getVenueDetails' => 'public/venue/getVenueDetails',

            'getAllEvents' => 'public/events/getAllEvents',
            'getFeaturedEvents' => 'public/events/getFeaturedEvents',
            'getTrendingEvents' => 'public/events/getTrendingEvents',
            'getEventCategories' => 'public/events/getEventCategories',
            'getEventById' => 'public/events/getEventById',
            'searchEvents' => 'public/events/searchEvents',

            // Blog
            'getPublishedBlogs' => 'public/blogs/getPublishedBlogs',
            'getBlogBySlug' => 'public/blogs/getBlogBySlug',
            'getFeaturedBlogs' => 'public/blogs/getFeaturedBlogs',
            'getBlogCategories' => 'public/blogs/getBlogCategories',

            // Banner
            'getActiveBanners' => 'public/banners/getActiveBanners',

            // Testimonial
            'getTestimonial' => 'public/testimonial/list',

            // CMS Page
            'cmsPageBySlug' => 'public/cms-pages/getPageBySlug',
            'cmsPages' => 'public/cms/pages',
            'contactForm' => 'public/cms-pages/submitFormData',

            // Public Event  (new)
            //'getFeaturedEvents' => 'public/events/getFeaturedEvents',
            //'getTrendingEvents' => 'public/events/getTrendingEvents',
            'getFeaturedAndTrendingEvents' => 'public/events/getFeaturedAndTrendingEvents',

            // Public member endpoints (new)
            'getFeaturedMembers' => 'public/members/getFeaturedMembers',


            'login' => 'user/login',
            'register' => 'user/signup',
            'sendOTP' => 'user/sendOTP',
            'verifyOTP' => 'user/verifyOTP',
            'verifySignupOtp'=> '/user/verifySignupOtp',
            'refresh' => 'auth/refresh',

            // Password reset endpoints
            'forgotPassword' => 'user/forgotPassword',
            'resetPassword' => 'user/resetPassword',

            'deleteAccount' => '/user/deleteAccount',

            'occupationList' => 'admin/occupationList',
            'userSignUp' => 'user/signUp',
            'unRegisterEvent' => 'user/home/unRegisterEvent',
            'restoreUserAccount' => 'user/restoreUserAccount',
            'updateUserDetails' => 'user/updateUserDetails',

            'homeEvent' => 'user/home/home',
            'calendarEvents' => 'user/home/eventsDateRangeBased',
            'signMeUp' => 'user/home/signMeUp',
            'closeEvent' => 'user/event/closeEvent',

            'getEventList' => 'user/event/getEventList',
            'notifyRejectedData' => 'user/home/notifyRejectedData',
            'eventOfferList' => 'user/event/eventOfferList',
            'userUpcomingEvent' => 'user/event/upcomingEvent',
            'venueList' => 'user/venue/venueList',
            'eventDetails' => 'user/event/eventDetails',
            'userEditEvent' => 'user/event/editEvent',
            'userCreateEvent' => 'user/event/createEvent',
            'offerList' => 'user/home/getAllOffer',


            // Invite endpoints
            'invitesList' => 'user/home/invitesList',
            'inviteDetails' => 'user/home/inviteDetails',
            'cancelInvitation' => 'user/home/cancelInvitation',
            'openNotification' => 'user/home/openNotification',
            'pendingInvitationList' => 'user/event/pendingInvitationList',
            'getInvitedMember' => 'user/event/getInvitedMember',

            '//  acceptGuestList' => 'user/venue/acceptGuestList',
            'saveDraftEventList' => 'user/event/saveDraftEventList',
            'dateWiseUpcomingEvent' => 'user/event/dateWiseUpcomingEvent',

            'userRefreshToken' => 'user/refreshToken',

            'readChat' => "user/home/readChat",
            'unReadChat' => "user/home/unReadChatCount",
            'unReadCount' => "user/home/unReadCount",
            'readInbox' => "user/home/readInbox",
            'openNotification' => "user/home/openNotification",
            'cancelInvitation' => "user/home/cancelInvitation",
            'updateIsConsiderNew' => "user/updateIsConsiderNew",

            'cancelEventTemplate' => "user/home/cancelEventTemplate",
            'eventReminderData' => "user/home/eventReminderData",
            'customTemplate' => "user/home/customTemplate",
            'userDetails' => 'user/userDetails',
            'userUpdateProfile' => 'user/updateProfile',
            'userChangePassword' => 'user/changePassword',

            'deleteAccount' => 'user/deleteAccount',
            'contactUs' => 'user/contactUs',
            'updateGeneralAlert' => 'user/updateGeneralAlert',
            'getCategoryList' => 'user/getCategoryList',
            'getDressCodeList' => 'user/getDressCodeList',

            'userSetChatMedia' => 'user/setChatMedia',
            'userHomeInboxList' => 'user/home/inboxList',
            'userHomeShowReviewTemplate' => 'user/home/showReviewTemplate',
            'userHomeEventFullTemplate' => 'user/home/eventFullTemplate',
            'userHomeAddReview' => 'user/home/addReview',
            'userVenueVenueDetails' => 'user/venue/venueDetails',
            'userVenueApprovalList' => 'user/venue/approvalList',
            'userVenueAcceptGuest' => 'user/venue/acceptGuest',
            'userVenueAcceptGuestList' => 'user/venue/acceptGuestList',
            'attendMemberInEvent' => 'user/venue/attendMemberInEvent',

        ],
    ],

];
