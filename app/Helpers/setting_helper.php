<?php

if (!function_exists('get_setting')) {
    /**
     * Fetch a setting value by its key.
     * Use static caching to avoid multiple DB hits for the same key.
     */
    function get_setting(string $key, $default = '')
    {
        static $settings = null;

        if ($settings === null) {
            $db = \Config\Database::connect();
            $query = $db->table('settings')->get();
            $results = $query->getResultArray();
            
            $settings = [];
            foreach ($results as $row) {
                $settings[$row['setting_key']] = $row['setting_value'];
            }
        }

        $value = $settings[$key] ?? '';
        return ($value === '' && $default !== '') ? $default : $value;
    }
}

if (!function_exists('img_seo')) {
    /**
     * Generate SEO-friendly alt and title attributes for images.
     */
    function img_seo(string $title = '', string $category = '')
    {
        if (get_setting('enable_image_seo') !== '1') {
            return 'alt="' . esc($title) . '" title="' . esc($title) . '"';
        }

        $siteName = get_setting('site_name', 'PULAGAM');
        $altTemplate = get_setting('image_alt_template', '{title} | {site_name}');
        $titleTemplate = get_setting('image_title_template', '{title}');

        $alt = str_replace(['{title}', '{site_name}', '{category}'], [$title, $siteName, $category], $altTemplate);
        $imgTitle = str_replace(['{title}', '{site_name}', '{category}'], [$title, $siteName, $category], $titleTemplate);

        return 'alt="' . esc($alt) . '" title="' . esc($imgTitle) . '"';
    }
}
if (!function_exists('time_ago')) {
    function time_ago($timestamp)
    {
        $time = strtotime($timestamp);
        $time_diff = time() - $time;

        if ($time_diff < 1) return 'Just now';

        $condition = [
            12 * 30 * 24 * 60 * 60 => 'year',
            30 * 24 * 60 * 60      => 'month',
            24 * 60 * 60           => 'day',
            60 * 60                => 'hour',
            60                     => 'minute',
            1                      => 'second'
        ];

        foreach ($condition as $secs => $str) {
            $d = $time_diff / $secs;
            if ($d >= 1) {
                $t = round($d);
                return $t . ' ' . $str . ($t > 1 ? 's' : '') . ' ago';
            }
        }
    }
}
