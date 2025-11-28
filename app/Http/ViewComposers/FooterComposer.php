<?php

namespace App\Http\ViewComposers;

use App\Services\ContactInfoService;
use Illuminate\View\View;

class FooterComposer
{
    protected $contactService;

    public function __construct(ContactInfoService $contactService)
    {
        $this->contactService = $contactService;
    }

    public function compose(View $view)
    {
        $contactInfo = $this->contactService->getContactInfo();
        $view->with('contactInfo', $contactInfo);
    }
}
