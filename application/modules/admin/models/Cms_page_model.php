<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Cms_page_model extends CI_Model
{
    private $table = 'cms_pages';
    private $cards_table = 'cms_page_cards';
    private $highlights_table = 'cms_page_highlights';

    public function count_pages()
    {
        return $this->db->from($this->table)->count_all_results();
    }

    public function get_pages($limit, $start)
    {
        $this->db->select('m.*');
        $this->db->from($this->table . ' AS m');
        $this->db->order_by('m.id', 'DESC');
        $this->db->limit($limit, $start);
        return $this->db->get()->result();
    }

    public function get_all_pages()
    {
        return $this->db->order_by('id', 'DESC')->get($this->table)->result();
    }

    public function get_page_by_id($id)
    {
        return $this->db->where('id', (int) $id)->get($this->table)->row();
    }

 

    public function get_cards_by_page_id($page_id)
    {
        return $this->db
            ->where('page_id', (int) $page_id)
            ->where('status', 1)
            ->order_by('sort_order', 'ASC')
            ->order_by('id', 'ASC')
            ->get($this->cards_table)
            ->result();
    }

    public function get_highlights_by_page_id($page_id)
    {
        return $this->db
            ->where('page_id', (int) $page_id)
            ->where('status', 1)
            ->order_by('sort_order', 'ASC')
            ->order_by('id', 'ASC')
            ->get($this->highlights_table)
            ->result();
    }

    public function insert_page($data)
    {
        $ok = $this->db->insert($this->table, $data);
        if (!$ok) {
            $err = $this->db->error();
            log_message('error', 'CMS Page Insert Failed: ' . ($err['message'] ?? 'Unknown DB error'));
            return false;
        }
        $id = (int) $this->db->insert_id();
        return $id > 0 ? $id : true;
    }

    public function update_page($id, $data)
    {
        $ok = $this->db->where('id', (int) $id)->update($this->table, $data);
        if (!$ok) {
            $err = $this->db->error();
            log_message('error', 'CMS Page Update Failed: ' . ($err['message'] ?? 'Unknown DB error'));
            return false;
        }
        return true;
    }

    public function insert_page_with_items($page_data, $cards = [], $highlights = [])
    {
        $this->db->trans_begin();

        $page_id = $this->insert_page($page_data);
        if (!$page_id) {
            $this->db->trans_rollback();
            return false;
        }

        $this->_sync_child_items((int) $page_id, $cards, $highlights);

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return false;
        }

        $this->db->trans_commit();
        return (int) $page_id;
    }

    public function update_page_with_items($id, $page_data, $cards = [], $highlights = [])
    {
        $page_id = (int) $id;
        $this->db->trans_begin();

        $updated = $this->update_page($page_id, $page_data);
        if (!$updated) {
            $this->db->trans_rollback();
            return false;
        }

        $this->_sync_child_items($page_id, $cards, $highlights);

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return false;
        }

        $this->db->trans_commit();
        return true;
    }

    private function _sync_child_items($page_id, $cards, $highlights)
    {
        // Cards sync
        $this->db->where('page_id', $page_id)->delete($this->cards_table);
        if (!empty($cards)) {
            $batch_cards = [];
            foreach (array_values($cards) as $i => $c) {
                $batch_cards[] = [
                    'page_id'     => $page_id,
                    'icon'        => !empty($c['icon']) ? $c['icon'] : 'bi-check2-square',
                    'title'       => $c['title'],
                    'description' => $c['description'] ?? '',
                    'link_url'    => !empty($c['link_url']) ? $c['link_url'] : '',
                    'sort_order'  => $i + 1,
                    'status'      => 1,
                ];
            }
            $this->db->insert_batch($this->cards_table, $batch_cards);
        }

        // Highlights sync
        $this->db->where('page_id', $page_id)->delete($this->highlights_table);
        if (!empty($highlights)) {
            $batch_hl = [];
            foreach (array_values($highlights) as $i => $h) {
                $batch_hl[] = [
                    'page_id'    => $page_id,
                    'icon'       => !empty($h['icon']) ? $h['icon'] : 'bi-check-circle-fill',
                    'point_text' => $h['point_text'],
                    'sort_order' => $i + 1,
                    'status'     => 1,
                ];
            }
            $this->db->insert_batch($this->highlights_table, $batch_hl);
        }
    }

    public function delete_page($id)
    {
        $page_id = (int) $id;
        // FOREIGN KEY CASCADE থাকলে নিচের ২ লাইন অটো কাজ করবে, না থাকলেও নিরাপদ
        $this->db->where('page_id', $page_id)->delete($this->cards_table);
        $this->db->where('page_id', $page_id)->delete($this->highlights_table);
        return $this->db->where('id', $page_id)->delete($this->table);
    }

    public function generate_unique_slug($base_slug, $exclude_id = 0)
    {
        $slug = url_title((string) $base_slug, '-', TRUE);
        if ($slug === '') {
            $slug = 'page';
        }
        $candidate = $slug;
        $counter = 1;
        while ($this->_slug_exists($candidate, $exclude_id)) {
            $candidate = $slug . '-' . $counter;
            $counter++;
        }
        return $candidate;
    }

    private function _slug_exists($slug, $exclude_id = 0)
    {
        $this->db->where('slug', $slug);
        if ((int) $exclude_id > 0) {
            $this->db->where('id !=', (int) $exclude_id);
        }
        return $this->db->count_all_results($this->table) > 0;
    }
}