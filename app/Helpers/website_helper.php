<?php

use App\Models\WebsiteSettingModel;

if (!function_exists('website_setting')) {

    function website_setting($key = null)
    {
        static $setting = null;

        if ($setting === null) {
            $model = new WebsiteSettingModel();
            $setting = $model->first();
        }

        if ($key === null) {
            return $setting;
        }


        return $setting[$key] ?? null;
    }
}

if (!function_exists('website_name')) {

    function website_name()
    {
        return website_setting('school_name');
    }
}

if (!function_exists('website_logo')) {

    function website_logo()
    {
        return base_url('uploads/website/logo/' . website_setting('logo'));
    }
}

if (!function_exists('website_favicon')) {

    function website_favicon()
    {
        return base_url('uploads/website/favicon/' . website_setting('favicon'));
    }
}

if (!function_exists('website_email')) {

    function website_email()
    {
        return website_setting('email');
    }
}

if (!function_exists('website_phone')) {

    function website_phone()
    {
        return website_setting('phone');
    }
}

if (!function_exists('website_address')) {

    function website_address()
    {
        return website_setting('address');
    }
}

if (!function_exists('website_test')) {

    function website_test()
    {
        return 'Helper OK';
    }
}

use App\Models\MenuModel;

if (!function_exists('main_menus')) {

    function main_menus()
    {
        static $menus = null;

        if ($menus === null) {

            $model = new MenuModel();

            $menus = $model->getMainMenus();
        }

        return $menus;
    }
}

if (!function_exists('child_menus')) {

    function child_menus($parentId)
    {
        $model = new MenuModel();

        return $model->getChildMenus($parentId);
    }
}
