<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** audit_logs টেবিলে কে কী করল তার রেকর্ড */
class Audit_model extends CI_Model
{
    public function log($user_id, $action, $entity_type = NULL, $entity_id = NULL, $old = NULL, $new = NULL)
    {
        $this->load->library('user_agent');
        $this->db->insert('audit_logs', array(
            'user_id'     => $user_id ? (int) $user_id : NULL,
            'action'      => $action,
            'entity_type' => $entity_type,
            'entity_id'   => $entity_id ? (int) $entity_id : NULL,
            'old_values'  => $old === NULL ? NULL : json_encode($old, JSON_UNESCAPED_UNICODE),
            'new_values'  => $new === NULL ? NULL : json_encode($new, JSON_UNESCAPED_UNICODE),
            'ip_address'  => substr($this->input->ip_address(), 0, 45),
            'user_agent'  => substr((string) $this->input->user_agent(), 0, 255),
        ));
    }
}
