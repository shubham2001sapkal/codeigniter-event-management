<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if ( ! function_exists('query_url'))
{
    function query_url($uri = '', $params = array())
    {
        $CI =& get_instance();
        $url = $CI->config->base_url() . $CI->config->item('index_page');

        $segments = array_filter(explode('/', $uri));
        $controller = array_shift($segments);
        $method = array_shift($segments);

        $query_string_params = array();
        if ($controller) {
            $query_string_params['c'] = $controller;
        }
        if ($method) {
            $query_string_params['m'] = $method;
        }

        if (!empty($segments)) {
            if (count($segments) === 1) {
                $query_string_params['id'] = $segments[0];
            } else {
                foreach ($segments as $key => $value) {
                    $query_string_params['p' . $key] = $value;
                }
            }
        }

        if (!empty($params)) {
            $query_string_params = array_merge($query_string_params, $params);
        }

        if (!empty($query_string_params)) {
            $url .= '?' . http_build_query($query_string_params);
        }

        return $url;
    }
}
