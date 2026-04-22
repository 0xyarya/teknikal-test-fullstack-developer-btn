<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require APPPATH . '/libraries/BaseController.php';

class Product extends BaseController {

    public function __construct() {
        parent::__construct();
        $this->load->model('Product_model');
    }

    public function index() {
		$cekSession = $this->db->get_where('users', ['username' => $this->session->userdata('username')])->row_array();
        if (!$cekSession) {
			redirect('authentication');
        }
		$data['userData'] = $cekSession;
        $data['products'] = $this->Product_model->get_all();
		$data['active'] = 'Product';

        $this->global['page_title'] = 'Daftar Produk';
		$this->loadViews('product_view', $this->global, $data, NULL, TRUE);
    }

    public function add() {
        $name = $this->input->post('name');
        $price = $this->input->post('price');

        if ($name && $price) {
            $data = [
                'name' => $name,
                'price' => $price
            ];
            $this->Product_model->insert($data);
        }
        redirect('product');
    }

	public function view($id) {
		$data['product'] = $this->Product_model->get_by_id($id);
		
		if (!$data['product']) {
			redirect('product');
		}

		$data['active'] = 'Product';

        $this->global['page_title'] = 'Detail Produk';
		$this->loadViews('product_detail', $this->global, $data, NULL, TRUE);
	}

	public function edit($id) {
		$data['product'] = $this->Product_model->get_by_id($id);
		
		if (!$data['product']) {
			redirect('product');
		}
		$data['active'] = 'Product';

        $this->global['page_title'] = 'Edit Produk';
		$this->loadViews('product_edit', $this->global, $data, NULL, TRUE);
	}

	public function update() {
		$id = $this->input->post('id');
		$data = [
			'name'  => $this->input->post('name'),
			'price' => $this->input->post('price')
		];
		
		$this->Product_model->update($id, $data);
		redirect('product');
	}

    public function delete($id) {
        $this->Product_model->delete($id);
        redirect('product');
    }
}
