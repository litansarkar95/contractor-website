<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * মেনু ও মেনু-আইটেম।
 *
 * পাবলিক সাইটের জন্য: get_tree('header')
 * অ্যাডমিনের জন্য   : menus_with_counts(), items_tree($menu_id), item(), save_item() ইত্যাদি
 *
 * নোট: CI3 + স্টোরড প্রসিডিউর (CALL) মিশালে "Commands out of sync" সমস্যা হয়,
 * তাই এখানে sp_get_menu না ডেকে একই ফলাফলের v_menu_items ভিউ ব্যবহার করা হয়েছে।
 */
class Menu_model extends CI_Model
{
    /** শেষ ডাটাবেস এরর থেকে ব্যবহারকারীকে দেখানোর মতো বার্তা */
    protected $last_error = '';

    // =================================================================
    // পাবলিক সাইট
    // =================================================================

    /** সক্রিয় মেনুর ট্রি: [ {id,title,url,icon,item_type,target,children:[...]} ] */
    public function get_tree($menu_slug)
    {
        $rows = $this->db
            ->where('menu_slug', $menu_slug)
            ->order_by('group_order, group_id, depth, sort_order')
            ->get('v_menu_items')->result();

        $tree = array();
        foreach ($rows as $r)
        {
            if ($r->parent_id === NULL)
            {
                $r->children = array();
                $tree[$r->id] = $r;
            }
            elseif (isset($tree[$r->parent_id]))
            {
                $tree[$r->parent_id]->children[] = $r;
            }
        }
        return array_values($tree);
    }

    // =================================================================
    // মেনু (menus)
    // =================================================================

    public function menus_with_counts()
    {
        $sql = "SELECT m.*, COUNT(i.id) AS item_count
                FROM menus m
                LEFT JOIN menu_items i ON i.menu_id = m.id
                GROUP BY m.id
                ORDER BY m.id";
        return $this->db->query($sql)->result();
    }

    public function menu($id)
    {
        return $this->db->where('id', (int) $id)->get('menus')->row();
    }

    /** নতুন হলে $id = 0। সফল হলে id, নইলে FALSE */
    public function save_menu($id, $data)
    {
        if ($id)
        {
            $ok = $this->db->where('id', (int) $id)->update('menus', $data);
            return $this->finish($ok, (int) $id);
        }
        $ok = $this->db->insert('menus', $data);
        return $this->finish($ok, $this->db->insert_id());
    }

    public function delete_menu($id)
    {
        return (bool) $this->finish($this->db->where('id', (int) $id)->delete('menus'), TRUE);
    }

    public function toggle_menu($id)
    {
        $this->db->query('UPDATE menus SET is_active = 1 - is_active WHERE id = ?', array((int) $id));
    }

    // =================================================================
    // আইটেম (menu_items)
    // =================================================================

    /** অ্যাডমিন তালিকা: নিষ্ক্রিয়গুলোসহ, দুই স্তরের ট্রি */
    public function items_tree($menu_id)
    {
        $rows = $this->db
            ->where('menu_id', (int) $menu_id)
            ->order_by('sort_order, id')
            ->get('menu_items')->result();

        $tree = array();
        foreach ($rows as $r)
        {
            if ($r->parent_id === NULL)
            {
                $r->children = array();
                $tree[$r->id] = $r;
            }
        }
        foreach ($rows as $r)
        {
            if ($r->parent_id !== NULL && isset($tree[$r->parent_id]))
            {
                $tree[$r->parent_id]->children[] = $r;
            }
        }
        return array_values($tree);
    }

    public function item($id)
    {
        return $this->db->where('id', (int) $id)->get('menu_items')->row();
    }

    public function has_children($id)
    {
        return $this->db->where('parent_id', (int) $id)->count_all_results('menu_items') > 0;
    }

    /** প্যারেন্ট হিসেবে বেছে নেওয়ার মতো মূল-স্তরের আইটেম */
    public function parent_options($menu_id, $exclude_id = 0)
    {
        $this->db->where('menu_id', (int) $menu_id)->where('parent_id IS NULL', NULL, FALSE);
        if ($exclude_id)
        {
            $this->db->where('id !=', (int) $exclude_id);
        }
        return $this->db->order_by('sort_order, id')->get('menu_items')->result();
    }

    /** একই স্তরে পরের ক্রম নম্বর */
    public function next_sort_order($menu_id, $parent_id)
    {
        $this->db->select_max('sort_order', 'max_order')->where('menu_id', (int) $menu_id);
        if ($parent_id)
        {
            $this->db->where('parent_id', (int) $parent_id);
        }
        else
        {
            $this->db->where('parent_id IS NULL', NULL, FALSE);
        }
        $row = $this->db->get('menu_items')->row();
        return $row ? ((int) $row->max_order + 1) : 1;
    }

    public function save_item($id, $data)
    {
        if ($id)
        {
            $ok = $this->db->where('id', (int) $id)->update('menu_items', $data);
            return $this->finish($ok, (int) $id);
        }
        $ok = $this->db->insert('menu_items', $data);
        return $this->finish($ok, $this->db->insert_id());
    }

    /** সাবমেনুও সাথে মুছে যায় (ডাটাবেসের ON DELETE CASCADE) */
    public function delete_item($id)
    {
        return (bool) $this->finish($this->db->where('id', (int) $id)->delete('menu_items'), TRUE);
    }

    public function toggle_item($id)
    {
        $this->db->query('UPDATE menu_items SET is_active = 1 - is_active WHERE id = ?', array((int) $id));
    }

    /** একই স্তরের ভাইদের মধ্যে উপরে/নিচে সরানো; ক্রম ১..n নতুন করে সাজায় */
    public function move_item($id, $direction)
    {
        $item = $this->item($id);
        if ( ! $item)
        {
            return FALSE;
        }

        $this->db->where('menu_id', (int) $item->menu_id);
        if ($item->parent_id === NULL)
        {
            $this->db->where('parent_id IS NULL', NULL, FALSE);
        }
        else
        {
            $this->db->where('parent_id', (int) $item->parent_id);
        }
        $ids = array();
        foreach ($this->db->select('id')->order_by('sort_order, id')->get('menu_items')->result() as $r)
        {
            $ids[] = (int) $r->id;
        }

        $pos    = array_search((int) $item->id, $ids, TRUE);
        $target = $direction === 'up' ? $pos - 1 : $pos + 1;
        if ($pos === FALSE || $target < 0 || $target >= count($ids))
        {
            return FALSE;   // আগে থেকেই একদম উপরে/নিচে
        }

        $tmp = $ids[$pos]; $ids[$pos] = $ids[$target]; $ids[$target] = $tmp;

        $this->db->trans_start();
        foreach ($ids as $i => $row_id)
        {
            $this->db->where('id', $row_id)->update('menu_items', array('sort_order' => $i + 1));
        }
        $this->db->trans_complete();
        return $this->db->trans_status() !== FALSE;
    }

    // =================================================================
    // এরর
    // =================================================================

    public function last_error()
    {
        return $this->last_error;
    }

    /** সফল হলে $id (বা TRUE) ফেরত; ব্যর্থ হলে বন্ধুত্বপূর্ণ বার্তা রেখে FALSE */
    protected function finish($ok, $id)
    {
        if ($ok)
        {
            $this->last_error = '';
            return $id;
        }

        $err  = $this->db->error();
        $code = isset($err['code']) ? (int) $err['code'] : 0;

        if ($code === 1644)          // আমাদের ট্রিগারের নিজস্ব বার্তা (বাংলায়)
        {
            $this->last_error = $err['message'];
        }
        elseif ($code === 1062)
        {
            $this->last_error = 'এই মান আগে থেকেই আছে।';
        }
        else
        {
            log_message('error', 'Menu_model DB error ' . $code . ': ' . (isset($err['message']) ? $err['message'] : ''));
            $this->last_error = 'ডাটাবেসে সংরক্ষণ করা যায়নি। আবার চেষ্টা করুন।';
        }
        return FALSE;
    }
}
