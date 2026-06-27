<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Reports extends Home_Controller {

    public function __construct()
    {
        parent::__construct();
        //check auth
        if (!is_user()) {
            redirect(base_url());
        }
    }


    public function index()
    {
        $data = array();
        $data['page_title'] = 'Reports'; 
        $data['page'] = 'Reports'; 
        $data['currency'] = $this->business->currency_symbol;

        // Eixos dos meses
        $months = [];
        $incomes = [];
        for ($i = 0; $i <= 11; $i++) {
            $months[] = month_show(date("Y-m", strtotime( date('Y-m-01')." -$i months")));
            $incomes[] = 0;
        }
        $data['income_axis'] = $months;
        $data['income_data'] = $incomes;

        // Top serviços
        $services = [];
        $totals = [];
        foreach ($this->admin_model->get_top_selling_services() as $service) {
            $services[] = $service->name;
            $totals[] = $service->total;
        }
        $data['service_axis'] = $services;
        $data['service_data'] = $totals;

        // Renda líquida por ano
        $net_incomes = [];
        $total_net = [];

        $rows = $this->admin_model->get_user_income_by_year();
        if (!empty($rows) && is_array($rows)) {
            foreach ($rows as $row) {
                $year  = isset($row->year) ? $row->year : 'Sem ano';
                $total = isset($row->total) ? (float) $row->total : 0;

                $net_incomes[] = $year;
                $total_net[] = $total;
            }
        }

        $data['net_axis'] = $net_incomes;
        $data['net_data'] = $total_net;

        // Clientes mais agendados
        $customers = $this->admin_model->get_top_customers();
        $data['customers'] = is_array($customers) ? $customers : [];

        // Equipe mais atendida
        $staffs = $this->admin_model->get_top_staffs();
        $data['staffs'] = is_array($staffs) ? $staffs : [];

        // Serviços mais agendados
        $services = [];
        $totals = [];

        $top_services = $this->admin_model->get_top_selling_services();

        if (!empty($top_services) && is_array($top_services)) {
            foreach ($top_services as $service) {
                $name = isset($service->name) && !empty($service->name) ? $service->name : 'Desconhecido';
                $total = isset($service->total) ? (int) $service->total : 0;

                $services[] = $name;
                $totals[] = $total;
            }
        }

        $data['service_axis'] = $services;
        $data['service_data'] = $totals;

        // Carrega view
        $data['main_content'] = $this->load->view('admin/user/reports', $data, TRUE);
        $this->load->view('admin/index', $data);
    }
}