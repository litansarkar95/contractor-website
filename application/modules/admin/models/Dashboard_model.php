<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard_model extends CI_Model
{
    public function get_summary_counts()
    {
        $summary = [
            'pending_quotations' => 0,
            'unread_messages'    => 0,
            'active_staff'       => 0,
            'quoted_value'       => 0.00,
        ];

        if ($this->db->table_exists('quotations')) {
            $summary['pending_quotations'] = (int) $this->db
                ->where_in('status', ['pending', 'reviewing'])
                ->count_all_results('quotations');

            $row = $this->db
                ->select('COALESCE(SUM(quoted_amount), 0) AS total_quoted', FALSE)
                ->where('quoted_amount IS NOT NULL', NULL, FALSE)
                ->where('status !=', 'rejected')
                ->get('quotations')
                ->row();
            $summary['quoted_value'] = $row ? (float) $row->total_quoted : 0.00;
        }

        if ($this->db->table_exists('contact_messages')) {
            $summary['unread_messages'] = (int) $this->db
                ->where('status', 'unread')
                ->count_all_results('contact_messages');
        }

        if ($this->db->table_exists('staff')) {
            $summary['active_staff'] = (int) $this->db
                ->where('deleted_at IS NULL', NULL, FALSE)
                ->count_all_results('staff');
        }

        return $summary;
    }

    public function get_monthly_quotations($year = 2026)
    {
        if (!$this->db->table_exists('quotations')) {
            return [];
        }

        return $this->db
            ->select('MONTH(created_at) AS month_no, COUNT(*) AS total_count, COALESCE(SUM(quoted_amount), 0) AS total_amount', FALSE)
            ->where('YEAR(created_at)', (int) $year)
            ->group_by('MONTH(created_at)')
            ->order_by('month_no', 'ASC')
            ->get('quotations')
            ->result();
    }

    public function get_service_breakdown()
    {
        if (!$this->db->table_exists('quotations')) {
            return [];
        }

        $rows = $this->db
            ->select('service_type, COUNT(*) AS total')
            ->where('service_type IS NOT NULL', NULL, FALSE)
            ->where('service_type !=', '')
            ->group_by('service_type')
            ->order_by('total', 'DESC')
            ->limit(5)
            ->get('quotations')
            ->result();

        $grand_total = 0;
        foreach ($rows as $r) {
            $grand_total += (int) $r->total;
        }

        foreach ($rows as $r) {
            $r->percent = $grand_total > 0 ? round(((int) $r->total / $grand_total) * 100) : 0;
        }

        return $rows;
    }

    public function get_recent_quotations($limit = 5)
    {
        if (!$this->db->table_exists('quotations')) {
            return [];
        }

        return $this->db
            ->order_by('id', 'DESC')
            ->limit((int) $limit)
            ->get('quotations')
            ->result();
    }

    public function get_recent_messages($limit = 5)
    {
        if (!$this->db->table_exists('contact_messages')) {
            return [];
        }

        return $this->db
            ->order_by('id', 'DESC')
            ->limit((int) $limit)
            ->get('contact_messages')
            ->result();
    }
}