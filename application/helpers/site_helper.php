<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** ইংরেজি সংখ্যা → বাংলা সংখ্যা */
if ( ! function_exists('bn'))
{
    function bn($s)
    {
        return strtr((string) $s, array('0' => '০', '1' => '১', '2' => '২', '3' => '৩', '4' => '৪',
                                        '5' => '৫', '6' => '৬', '7' => '৭', '8' => '৮', '9' => '৯'));
    }
}

/**
 * ডাটাবেসের লিংক → আসল URL।
 *  about.html#team → /about#team ,  index.html → / ,  https://... বা tel:/mailto: অপরিবর্তিত
 */
if ( ! function_exists('site_link'))
{
    function site_link($url)
    {
        $url = trim((string) $url);
        if ($url === '' || $url === '#')
        {
            return '#';
        }
        if (preg_match('#^([a-z][a-z0-9+.-]*:|//|\#)#i', $url))
        {
            return $url;
        }
        $url = preg_replace('/\.html(?=$|[?#])/', '', ltrim($url, '/'));
        if (preg_match('/^index(?=$|[?#])/', $url))
        {
            $url = substr($url, 5);
        }
        return site_url($url);
    }
}

/** মিডিয়ার ফাইল পাথ → assets/ এর নিচের URL */
if ( ! function_exists('media_url'))
{
    function media_url($path)
    {
        return base_url('assets/' . ltrim((string) $path, '/'));
    }
}

/** টাকার অঙ্ক → "৳ ৩.২ কোটি" */
if ( ! function_exists('taka_short'))
{
    function taka_short($v)
    {
        $v = (float) $v;
        if ($v >= 10000000) { return '৳ ' . bn(rtrim(rtrim(number_format($v / 10000000, 1), '0'), '.')) . ' কোটি'; }
        if ($v >= 100000)   { return '৳ ' . bn(rtrim(rtrim(number_format($v / 100000, 1), '0'), '.')) . ' লক্ষ'; }
        return '৳ ' . bn(number_format($v));
    }
}

if ( ! function_exists('is_current'))
{
    function is_current($url)
    {
        $path = trim(parse_url(site_link($url), PHP_URL_PATH) ?: '', '/');
        $base = trim(parse_url(base_url(), PHP_URL_PATH) ?: '', '/');
        if ($base !== '' && strpos($path, $base) === 0) { $path = trim(substr($path, strlen($base)), '/'); }
        $cur = trim(get_instance()->uri->uri_string(), '/');
        return $path === $cur;
    }
}
