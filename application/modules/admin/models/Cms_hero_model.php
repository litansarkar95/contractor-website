<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cms_hero_model extends CI_Model
{
    private $slides_table = 'cms_hero_slides';
    private $cards_table  = 'cms_hero_cards';

  public function count_filtered_hero() {
       
        $this->db->from('cms_hero_slides');
        return $this->db->count_all_results();
    }

    public function get_hero( $limit, $start) {
 
       $this->db->select('h.*');
        $this->db->from('cms_hero_slides as h');
        $this->db->order_by('h.sort_order', 'ASC');
      
        $this->db->limit($limit, $start);

        $query = $this->db->get();
        return $query->result();
    }
  public function count_hero_card() {
       
        $this->db->from('cms_hero_cards');
        return $this->db->count_all_results();
    }

    public function get_hero_card( $limit, $start) {
 
       $this->db->select('h.*');
        $this->db->from('cms_hero_cards as h');
        $this->db->order_by('h.sort_order', 'ASC');
      
        $this->db->limit($limit, $start);

        $query = $this->db->get();
        return $query->result();
    }
    public function get_all_slides()
    {
        return $this->db
            ->from($this->slides_table)
            ->order_by('sort_order', 'ASC')
            ->order_by('id', 'ASC')
            ->get()
            ->result();
    }

    public function get_slide($id)
    {
        return $this->db
            ->where('id', (int) $id)
            ->get($this->slides_table)
            ->row();
    }
public function get_card_by_id($id)
    {
        return $this->db->where('id', (int) $id)->get('cms_hero_cards')->row();
    }
    public function insert_slide($data)
    {
        $this->db->insert($this->slides_table, $data);
        $insert_id = (int) $this->db->insert_id();
        if ($insert_id > 0) {
            $this->log_audit('create', 'cms_hero_slide', $insert_id, null, $data);
        }
        return $insert_id;
    }

    public function update_slide($id, $data)
    {
        $old = $this->get_slide($id);
        $ok  = $this->db->where('id', (int) $id)->update("cms_hero_slides", $data);
        if ($ok && $old) {
            $this->log_audit('update', 'cms_hero_slide', (int) $id, (array) $old, $data);
        }
        return $ok;
    }

    public function delete_slide($id)
    {
        $old = $this->get_slide($id);
        $ok  = $this->db->where('id', (int) $id)->delete($this->slides_table);
        if ($ok && $old) {
            $this->log_audit('delete', 'cms_hero_slide', (int) $id, (array) $old, null);
        }
        return $ok;
    }

    /* ==================== CARDS ==================== */

    public function get_all_cards()
    {
        return $this->db
            ->from($this->cards_table)
            ->order_by('sort_order', 'ASC')
            ->order_by('id', 'ASC')
            ->get()
            ->result();
    }

    public function get_card($id)
    {
        return $this->db
            ->where('id', (int) $id)
            ->get($this->cards_table)
            ->row();
    }

    public function insert_card($data)
    {
        $this->db->insert($this->cards_table, $data);
        $insert_id = (int) $this->db->insert_id();
        if ($insert_id > 0) {
            $this->log_audit('create', 'cms_hero_card', $insert_id, null, $data);
        }
        return $insert_id;
    }

    public function update_card($id, $data)
    {
        $old = $this->get_card($id);
        $ok  = $this->db->where('id', (int) $id)->update($this->cards_table, $data);
        if ($ok && $old) {
            $this->log_audit('update', 'cms_hero_card', (int) $id, (array) $old, $data);
        }
        return $ok;
    }

    public function delete_card($id)
    {
        $old = $this->get_card($id);
        $ok  = $this->db->where('id', (int) $id)->delete($this->cards_table);
        if ($ok && $old) {
            $this->log_audit('delete', 'cms_hero_card', (int) $id, (array) $old, null);
        }
        return $ok;
    }

    /* ==================== AUDIT LOG ==================== */

    private function log_audit($action, $entity_type, $entity_id, $old_values, $new_values)
    {
        if (!$this->db->table_exists('audit_logs')) {
            return;
        }

        $user_id = $this->session ? (int) $this->session->userdata('user_id') : 0;

        $this->db->insert('audit_logs', [
            'user_id'     => $user_id ?: null,
            'action'      => $action,
            'entity_type' => $entity_type,
            'entity_id'   => (int) $entity_id,
            'old_values'  => $old_values !== null ? json_encode($old_values, JSON_UNESCAPED_UNICODE) : null,
            'new_values'  => $new_values !== null ? json_encode($new_values, JSON_UNESCAPED_UNICODE) : null,
            'ip_address'  => $this->input->ip_address(),
            'user_agent'  => substr((string) $this->input->user_agent(), 0, 255),
            'created_at'  => date('Y-m-d H:i:s'),
        ]);
    }
}