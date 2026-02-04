<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Coffeeshop extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('m_coffeeshop'); //  m_coffeeshop
        $this->load->library('form_validation');
        $this->load->library('upload');
		$this->load->helper('auth');

		
    }

	public function index()
    {
        $data = array(
            'title' => 'Data Coffee Shop',
            'coffee_shops' => $this->m_coffeeshop->get_all_coffee_shops(),
            'isi' => 'coffeeshop/v_list',
            'is_admin' => is_admin()
        );
        $this->load->view('layout/v_wrapper', $data, FALSE);
    }


    private function _get_menu_options()
    {
        return [
            'minuman_coffee' => 'Minuman Coffee',
            'minuman_non_coffee' => 'Minuman Non Coffee',
            'makanan_ringan' => 'Makanan Ringan',
            'makanan_berat' => 'Makanan Berat'
        ];
    }

    public function add(){
		if (!is_admin()) {
            $this->session->set_flashdata('error', 'Anda tidak memiliki izin untuk menambah data.');
            redirect('coffeeshop');
        }

    $this->form_validation->set_rules('nama_coffee_shop', 'Nama Coffee Shop', 'required');
    $this->form_validation->set_rules('alamat', 'Alamat Coffee Shop', 'required');
    $this->form_validation->set_rules('nomor_telepon', 'Nomor Telepon', 'required');
    $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
    $this->form_validation->set_rules('jam_operasional', 'Jam Operasional', 'required');
    $this->form_validation->set_rules('pemilik_coffee_shop', 'Nama Pemilik', 'required');
    $this->form_validation->set_rules('menu[]', 'Menu Tersedia', 'required');
    $this->form_validation->set_rules('latitude', 'Latitude', 'required|numeric');
    $this->form_validation->set_rules('longitude', 'Longitude', 'required|numeric');

    if ($this->form_validation->run() == FALSE) {
        $data = array(
            'title' => 'Input data Coffee Shop',
            'menu_options' => $this->_get_menu_options(),
            'isi' => 'coffeeshop/v_add',
        );
        $this->load->view('layout/v_wrapper', $data, FALSE);
    } else {
        $config['upload_path'] = './uploads/';
        $config['allowed_types'] = 'jpg|jpeg|png|gif';
        $config['max_size'] = 2048;
        $this->upload->initialize($config);

        $gambar = null;
        if ($this->upload->do_upload('gambar')) {
            $upload_data = $this->upload->data();
            $gambar = $upload_data['file_name'];
        }

        $menu_dipilih = $this->input->post('menu');
        $menu_string = is_array($menu_dipilih) ? implode(',', $menu_dipilih) : '';

        $data = array(
            'nama_coffee_shop' => $this->input->post('nama_coffee_shop'),
            'jam_operasional' => $this->input->post('jam_operasional'),
            'pemilik_coffee_shop' => $this->input->post('pemilik_coffee_shop'),
            'nomor_telepon' => $this->input->post('nomor_telepon'),
            'email' => $this->input->post('email'),
            'warna' => $this->input->post('warna'),
            'denah_geojson' => $this->input->post('denah_geojson'),
            'alamat' => $this->input->post('alamat'),
            'menu' => $menu_string,
            'gambar' => $gambar,
            'latitude' => $this->input->post('latitude'),
            'longitude' => $this->input->post('longitude')
        );

        $this->m_coffeeshop->add_coffee_shop($data);
        $this->session->set_flashdata('pesan', 'Data berhasil ditambahkan!');
        redirect('coffeeshop');
    }
	}

    public function edit($id){
		// Hanya admin yang bisa mengedit data
        if (!is_admin()) {
            $this->session->set_flashdata('error', 'Anda tidak memiliki izin untuk mengedit data.');
            redirect('coffeeshop');
        }
		
    $this->form_validation->set_rules('nama_coffee_shop', 'Nama Coffee Shop', 'required');
    $this->form_validation->set_rules('menu[]', 'Menu Tersedia', 'required');
    $this->form_validation->set_rules('latitude', 'Latitude', 'required|numeric');
    $this->form_validation->set_rules('longitude', 'Longitude', 'required|numeric');
	

    if ($this->form_validation->run() == FALSE) {
        $coffee_shop = $this->m_coffeeshop->get_coffee_shop($id);
        $data = array(
            'title' => 'Edit data Coffee Shop',
            'coffee_shop' => $coffee_shop,
            'isi' => 'coffeeshop/v_edit'
        );
        $this->load->view('layout/v_wrapper', $data, FALSE);
    } else {
        $config['upload_path'] = './uploads/';
        $config['allowed_types'] = 'jpg|jpeg|png|gif';
        $config['max_size'] = 2048;
        $this->upload->initialize($config);

        $coffee_shop = $this->m_coffeeshop->get_coffee_shop($id);
        $gambar = $coffee_shop->gambar;

        if ($this->upload->do_upload('gambar')) {
            $upload_data = $this->upload->data();
            $gambar = $upload_data['file_name'];

            if ($coffee_shop->gambar) {
                unlink('./uploads/' . $coffee_shop->gambar);
            }
        }

        $menu_dipilih = $this->input->post('menu');
        $menu_string = is_array($menu_dipilih) ? implode(',', $menu_dipilih) : '';

        $data = array(
            'nama_coffee_shop' => $this->input->post('nama_coffee_shop'),
            'jam_operasional' => $this->input->post('jam_operasional'),
            'pemilik_coffee_shop' => $this->input->post('pemilik_coffee_shop'),
            'alamat' => $this->input->post('alamat'),
            'nomor_telepon' => $this->input->post('nomor_telepon'),
            'email' => $this->input->post('email'),
            'warna' => $this->input->post('warna'),
            'menu' => $menu_string,
            'gambar' => $gambar,
			'denah_geojson' => $this->input->post('denah_geojson'),
            'latitude' => $this->input->post('latitude'),
            'longitude' => $this->input->post('longitude')
        );

		if ($this->form_validation->run() == TRUE) {
			// Proses penyimpanan data
			$this->m_coffeeshop->update_coffee_shop($id, $data);
			$this->session->set_flashdata('sukses', 'Data berhasil diperbarui!');
			redirect('coffeeshop'); // Pastikan ini benar
		}
    }
	}

    public function delete($id)
    {
		if (!is_admin()) {
            $this->session->set_flashdata('error', 'Anda tidak memiliki izin untuk menghapus data.');
            redirect('coffeeshop');
        }
        $data['coffee_shop'] = $this->m_coffeeshop->get_coffee_shop($id); // Ganti m_lahan dengan m_coffeeshop

        if (!$data['coffee_shop']) {
            show_error('Coffee shop tidak ditemukan');
        }

        $this->load->view('coffeeshop/v_delete', $data); // Pastikan untuk mengganti view jika diperlukan
    }

    public function hapus($id)
    {
        $coffee_shop = $this->m_coffeeshop->get_coffee_shop($id); // Ganti m_lahan dengan m_coffeeshop

        if (!$coffee_shop) {
            show_error('Coffee shop tidak ditemukan');
        }

        $this->m_coffeeshop->delete_coffee_shop($id); // Ganti m_lahan dengan m_coffeeshop
        $this->session->set_flashdata('pesan', 'Data berhasil dihapus!');
        redirect('coffeeshop'); // Ganti lahan dengan coffeeshop
    }

    public function galeri()
    {
        $data = array(
            'title' => 'Galeri Coffee Shop',
            'gambar' => $this->m_coffeeshop->get_all_gambar(), // Ganti m_lahan dengan m_coffeeshop
            'isi' => 'coffeeshop/v_galeri', // Pastikan untuk mengganti view jika diperlukan
        );
        $this->load->view('layout/v_wrapper', $data, FALSE);
    }
	public function home() {
		$this->load->model('m_coffeeshop'); // Pastikan model dimuat
	
		// Ambil data coffee shops
		$coffee_shops = $this->m_coffeeshop->get_all_coffee_shops();
	
		// Kirim data ke view
		$data['coffee_shops'] = $coffee_shops;
		$data['title'] = 'Peta Lokasi Coffee Shop';
		$this->load->view('v_home', $data);
	}
	
public function detail($id)
{
    // Ambil data coffee shop berdasarkan ID
    $data['coffee_shop'] = $this->m_coffeeshop->get_coffee_shop($id);

    // Cek apakah data coffee shop ditemukan
    if (!$data['coffee_shop']) {
        show_error('Coffee shop tidak ditemukan');
    }

    // Tambahkan judul halaman
    $data['title'] = 'Detail Coffee Shop';
    $data['isi'] = 'coffeeshop/v_detail';

    // Load view dengan data
    $this->load->view('layout/v_wrapper', $data, FALSE);
}
}
