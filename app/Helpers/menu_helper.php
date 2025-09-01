<?php

if (!function_exists('set_active')) {
    function set_active($uris)
    {
        $current_url = service('uri')->getPath();
        if (is_array($uris)) {
            foreach ($uris as $uri) {
                if (strpos($current_url, $uri) !== false) {
                    return 'active';
                }
            }
        } else {
            if (strpos($current_url, $uris) !== false) {
                return 'active';
            }
        }
        return '';
    }
}

if (!function_exists('set_open')) {
    function set_open($uris)
    {
        $current_url = service('uri')->getPath();
        if (is_array($uris)) {
            foreach ($uris as $uri) {
                if (strpos($current_url, $uri) !== false) {
                    return 'menu-is-opening menu-open';
                }
            }
        } else {
            if (strpos($current_url, $uris) !== false) {
                return 'menu-open';
            }
        }
        return '';
    }
}
