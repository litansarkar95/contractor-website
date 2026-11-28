<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('dashboard_model');
    }
    public function index()
{
  
    $data = array(
    );
       $data['title']  = 'Dashboard';
       $data['active'] = 'dashboard' ;
       $year = (int) $this->input->get('year', TRUE);
        if ($year < 2020 || $year > 2035) {
            $year = 2026;
        }

        $summary = $this->dashboard_model->get_summary_counts();

        $data['title']             = 'Dashboard';
        $data['active']            = 'dashboard';
        $data['selected_year']     = $year;
        $data['pending_quotations']= $summary['pending_quotations'];
        $data['unread_messages']   = $summary['unread_messages'];
        $data['active_staff']      = $summary['active_staff'];
        $data['quoted_value']      = $summary['quoted_value'];
        $data['monthly_stats']     = $this->dashboard_model->get_monthly_quotations($year);
        $data['service_breakdown'] = $this->dashboard_model->get_service_breakdown();
        $data['recent_quotations'] = $this->dashboard_model->get_recent_quotations(5);
        $data['recent_messages']   = $this->dashboard_model->get_recent_messages(5);
   
    $this->render('admin/dashboard', $data);
}
}
