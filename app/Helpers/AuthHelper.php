<?php

if (!function_exists('member')) {
    function member()
    {
        return session('node_user', null);
    }
}
