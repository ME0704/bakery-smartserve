<?php

    namespace App\Services;

    use Illuminate\Support\Str;
    use SimpleSoftwareIO\QrCode\Facades\QrCode;
    use Smartisan\Settings\Facades\Settings;
    use Illuminate\Support\Facades\URL;
    use Illuminate\Support\Facades\File;

    class SettingService
    {
        public function list() : array
        {
            $array = [];
            $array = array_merge($array , Settings::group('company')->all());
            $array = array_merge($array , Settings::group('site')->all());
            $array = array_merge($array , Settings::group('theme')->all());
            $array = array_merge($array , Settings::group('otp')->all());
            $array = array_merge($array , Settings::group('social_media')->all());
            $array = array_merge($array , Settings::group('notification')->all());
            return $array = array_merge($array , Settings::group('order_setup')->all());
        }
    }
