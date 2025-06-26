<?php

use App\Models\WebsiteContent;


function getSettingsData($id, $field) {
    return WebsiteContent::where('id', $id)->first()->$field;
}

function getSettingsList($key, $theme_id, $limit = null, $orderDirection = 'asc') {
    // $query = WebsiteContent::where('link_key', $key);
    // dd($key, $theme_id, $limit, $orderDirection);
    $query = WebsiteContent::where('link_key', $key)->where('theme_id', $theme_id);
    
    if ($orderDirection) {
        $query->orderBy('id', $orderDirection);
    }
    if ($limit) {
        $query->limit($limit);
    }
    return $query->get();
}
