<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('get_header_menu_tree')) {
    function get_header_menu_tree($location = 'header', $limit = 4)
    {
        $CI =& get_instance();

        $rows = $CI->db
            ->select('id, parent_id, location, title, url, page_id, icon, target, sort_order, status')
            ->from('cms_menu')
            ->where('location', $location)
            ->where('status', 1)
            ->order_by('sort_order', 'ASC')
            ->order_by('id', 'ASC')
            ->get()
            ->result();

        if (empty($rows)) {
            return [];
        }

        $items_by_id = [];
        foreach ($rows as $row) {
            $row->children = [];
            $items_by_id[(int) $row->id] = $row;
        }

        $tree = [];
        foreach ($items_by_id as $item) {
            $parent_id = !empty($item->parent_id) ? (int) $item->parent_id : 0;

            if ($parent_id > 0 && isset($items_by_id[$parent_id])) {
                $items_by_id[$parent_id]->children[] = $item;
            } else {
                $tree[] = $item;
            }
        }

        if (!empty($limit) && (int) $limit > 0) {
            $tree = array_slice($tree, 0, (int) $limit);
        }

        return $tree;
    }
}

if (!function_exists('resolve_menu_href')) {
    function resolve_menu_href($item)
    {
        $url = trim((string) (is_object($item) ? ($item->url ?? '') : ($item['url'] ?? '')));

        if ($url === '' || $url === '#') {
            return '#';
        }

        if (preg_match('/^(https?:\/\/|mailto:|tel:|#)/i', $url)) {
            return $url;
        }

        return function_exists('site_url') ? site_url(ltrim($url, '/')) : '/' . ltrim($url, '/');
    }
}

if (!function_exists('is_menu_item_active')) {
    function is_menu_item_active($item)
    {
        $CI =& get_instance();
        $current_uri = trim((string) $CI->uri->uri_string(), '/');
        $item_url    = trim((string) (is_object($item) ? ($item->url ?? '') : ($item['url'] ?? '')), '/');

        if ($current_uri === '' && ($item_url === '' || $item_url === 'index.html' || $item_url === 'home')) {
            return true;
        }

        $clean_item = preg_replace('/\.html$/i', '', $item_url);
        if ($clean_item !== '' && $clean_item === $current_uri) {
            return true;
        }

        $children = is_object($item) ? ($item->children ?? []) : ($item['children'] ?? []);
        if (!empty($children)) {
            foreach ($children as $child) {
                if (is_menu_item_active($child)) {
                    return true;
                }
            }
        }

        return false;
    }
}