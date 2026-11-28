<?php

use App\Models\SMFAQ;
use App\Models\WebMenu;
use App\Models\Setting;
function webMenu()
{
    return WebMenu::with('subMenu')->orderBy('sort', 'asc')->where('parent_id', 0)->where('status', 1)->get();
}

function faqs()
{
    return SMFAQ::where('status', 1)->get();
}

function getSettings($key){

    return Setting::where('key',$key)->first()->value;
}
