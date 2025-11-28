<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="app-url" content="{{ url('/') }}">
    <title>@yield('title', config('app.name'))</title>

    {{-- Favicon --}}
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/favicon.ico') }}">

    {{-- CSS Files --}}
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">

    <style>
        /* Auth Card Styles */
        .cs_auth_card {
            padding: 40px 30px;
            margin-bottom: 30px;
        }

        .cs_auth_card .cs_heading_line {
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, #D4AF37 0%, rgba(212, 175, 55, 0.3) 100%);
            margin: 0 auto;
        }

        /* Back Button */
        .cs_back_btn {
            width: 45px;
            height: 45px;
            background: rgba(212, 175, 55, 0.1);
            color: #D4AF37;
            border: 1px solid rgba(212, 175, 55, 0.3);
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .cs_back_btn:hover {
            background: #D4AF37;
            color: #1a1a1a;
            transform: translateX(-5px);
        }

        /* Input Wrapper */
        .cs_input_wrapper {
            position: relative;
        }

        .cs_input_icon {
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(212, 175, 55, 0.7);
            font-size: 16px;
            pointer-events: none;
        }

        .cs_input_wrapper .cs_form_field {
            padding-left: 45px;
            padding-right: 45px;
        }

        .cs_input_toggle {
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(212, 175, 55, 0.7);
            font-size: 16px;
            cursor: pointer;
            transition: color 0.3s ease;
            z-index: 10;
        }

        .cs_input_toggle:hover {
            color: #D4AF37;
        }

        /* Form Fields */
        .cs_form_field {
            width: 100%;
            padding: 15px 20px;
            background: rgba(46, 46, 46, 0.5);
            border: 1px solid rgba(212, 175, 55, 0.3);
            color: #fff;
            font-size: 15px;
            transition: all 0.3s ease;
        }

        .cs_form_field:focus {
            outline: none;
            border-color: #D4AF37;
            background: rgba(46, 46, 46, 0.7);
            box-shadow: 0 0 20px rgba(212, 175, 55, 0.2);
        }

        .cs_form_field::placeholder {
            color: rgba(255, 255, 255, 0.4);
        }

        /* Buttons */
        .cs_btn.cs_primary_bg {
            padding: 15px 30px;
            transition: all 0.3s ease;
        }

        .cs_btn.cs_primary_bg:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(212, 175, 55, 0.4);
        }

        /* Alert Messages */
        .alert {
            border-radius: 10px;
            border: none;
            padding: 15px 20px;
        }

        .alert-success {
            background: rgba(40, 167, 69, 0.2);
            color: #28a745;
            border: 1px solid rgba(40, 167, 69, 0.3);
        }

        .alert-danger {
            background: rgba(220, 53, 69, 0.2);
            color: #dc3545;
            border: 1px solid rgba(220, 53, 69, 0.3);
        }

        .alert ul {
            padding-left: 20px;
        }

        .alert .btn-close {
            filter: brightness(0) invert(1);
        }

        /* OTP Input Boxes */
        .cs_otp_inputs {
            margin: 20px 0;
        }

        .cs_otp_box {
            width: 70px;
            height: 70px;
            font-size: 24px;
            font-weight: 600;
            text-align: center;
            border: 2px solid rgba(212, 175, 55, 0.3);
            background: rgba(46, 46, 46, 0.5);
            color: #fff;
            transition: all 0.3s ease;
            border-radius: 10px;
        }

        .cs_otp_box:focus {
            outline: none;
            border-color: #D4AF37;
            background: rgba(46, 46, 46, 0.7);
            box-shadow: 0 0 15px rgba(212, 175, 55, 0.3);
        }

        /* Success Icon */
        .cs_success_icon {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: rgba(212, 175, 55, 0.1);
            border: 3px solid rgba(212, 175, 55, 0.3);
            animation: successPulse 2s infinite;
        }

        .cs_success_icon i {
            font-size: 60px;
            color: #D4AF37;
        }

        @keyframes successPulse {

            0%,
            100% {
                box-shadow: 0 0 0 0 rgba(212, 175, 55, 0.4);
            }

            50% {
                box-shadow: 0 0 0 15px rgba(212, 175, 55, 0);
            }
        }

        /* Responsive */
        @media (max-width: 575px) {
            .cs_auth_card {
                padding: 30px 20px;
            }

            .cs_otp_box {
                width: 60px;
                height: 60px;
                font-size: 20px;
            }

            .cs_success_icon {
                width: 80px;
                height: 80px;
            }

            .cs_success_icon i {
                font-size: 45px;
            }
        }

        /* Link Styles */
        .cs_primary_color.cs_semibold {
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .cs_primary_color.cs_semibold:hover {
            text-decoration: underline;
            opacity: 0.8;
        }

        /* Text Muted */
        .text-muted {
            color: rgba(255, 255, 255, 0.6) !important;
        }

        .gold-text {
            color: #D4AF37;
        }
    </style>
    @stack('styles')
</head>

<body>
    {{-- Header --}}
    <x-header />

    {{-- Main Content --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    <x-footer />

    {{-- JS Files --}}
    <script src="{{ asset('assets/js/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>

    @stack('scripts')
</body>

</html>
