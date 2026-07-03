<?php

class HBP_Banner_SVG
{
    public function __construct()
    {
        add_filter('upload_mimes', [$this,'svg_upload']);
    }

    public function svg_upload($mimes)
    {
        $mimes['svg'] = 'image/svg+xml';
        return $mimes;
    }
}