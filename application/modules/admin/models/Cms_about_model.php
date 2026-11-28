<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Cms_about_model extends CI_Model
{
    public function get_about()
    {
        $row = $this->db->where('id', 1)->get('cms_about')->row();
        if (!$row) {
            $this->db->insert('cms_about', [
                'id'          => 1,
                'eyebrow'     => 'Who We Are',
                'heading'     => 'A Trusted IT Services Partner',
                'description' => '',
            ]);
            $row = $this->db->where('id', 1)->get('cms_about')->row();
        }
        return $row;
    }

    public function get_cards($type)
    {
        return $this->db
            ->where('section_type', $type)
            ->order_by('sort_order', 'ASC')
            ->order_by('id', 'ASC')
            ->get('cms_about_cards')
            ->result();
    }

    public function get_expertise()
    {
        return $this->db->order_by('sort_order', 'ASC')->order_by('id', 'ASC')->get('cms_about_expertise')->result();
    }

    public function get_stats()
    {
        return $this->db->order_by('sort_order', 'ASC')->order_by('id', 'ASC')->get('cms_about_stats')->result();
    }

    public function get_tabs()
    {
        return $this->db->order_by('sort_order', 'ASC')->order_by('id', 'ASC')->get('cms_about_tabs')->result();
    }

    public function update_all($about_data, $foundation, $process, $expertise, $stats, $tabs)
    {
        $this->db->trans_begin();

        $this->db->where('id', 1)->update('cms_about', $about_data);

        // Foundation & Process Cards
        $this->db->empty_table('cms_about_cards');
        $cards_batch = [];
        foreach (array_values($foundation) as $i => $c) {
            $cards_batch[] = [
                'section_type' => 'foundation',
                'icon'         => $c['icon'],
                'title'        => $c['title'],
                'description'  => $c['description'],
                'sort_order'   => $i + 1,
            ];
        }
        foreach (array_values($process) as $i => $c) {
            $cards_batch[] = [
                'section_type' => 'process',
                'icon'         => $c['icon'],
                'title'        => $c['title'],
                'description'  => $c['description'],
                'sort_order'   => $i + 1,
            ];
        }
        if (!empty($cards_batch)) {
            $this->db->insert_batch('cms_about_cards', $cards_batch);
        }

        // Expertise
        $this->db->empty_table('cms_about_expertise');
        if (!empty($expertise)) {
            $exp_batch = [];
            foreach (array_values($expertise) as $i => $e) {
                $exp_batch[] = [
                    'icon'           => $e['icon'],
                    'category_title' => $e['category_title'],
                    'tech_chips'     => $e['tech_chips'],
                    'sort_order'     => $i + 1,
                ];
            }
            $this->db->insert_batch('cms_about_expertise', $exp_batch);
        }

        // Stats
        $this->db->empty_table('cms_about_stats');
        if (!empty($stats)) {
            $stat_batch = [];
            foreach (array_values($stats) as $i => $s) {
                $stat_batch[] = [
                    'count_from' => (int) $s['count_from'],
                    'count_to'   => (int) $s['count_to'],
                    'suffix'     => $s['suffix'],
                    'label'      => $s['label'],
                    'sort_order' => $i + 1,
                ];
            }
            $this->db->insert_batch('cms_about_stats', $stat_batch);
        }

        // Tabs
        $this->db->empty_table('cms_about_tabs');
        if (!empty($tabs)) {
            $tab_batch = [];
            foreach (array_values($tabs) as $i => $t) {
                $tab_batch[] = [
                    'tab_title'   => $t['tab_title'],
                    'eyebrow'     => $t['eyebrow'],
                    'heading'     => $t['heading'],
                    'description' => $t['description'],
                    'image_path'  => $t['image_path'],
                    'btn_text'    => $t['btn_text'],
                    'btn_url'     => $t['btn_url'],
                    'sort_order'  => $i + 1,
                ];
            }
            $this->db->insert_batch('cms_about_tabs', $tab_batch);
        }

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return false;
        }

        $this->db->trans_commit();
        return true;
    }
}