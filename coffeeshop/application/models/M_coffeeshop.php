<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_coffeeshop extends CI_Model // Ganti nama kelas menjadi M_coffeeshop
{
    private $table = 'coffee_shops'; // Nama tabel coffee_shops

    public function add_coffee_shop($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function get_all_coffee_shops() {
		// Mengambil semua data dari tabel 'coffee_shops'
		$query = $this->db->get('coffee_shops'); // Ganti 'coffee_shops' dengan nama tabel Anda
	
		// Mengembalikan hasil sebagai array objek
		return $query->result();
	}

    public function get_coffee_shop($id)
    {
        return $this->db->get_where($this->table, ['id' => $id])->row();
    }

    public function update_coffee_shop($id, $data)
    {
        return $this->db->where('id', $id)->update($this->table, $data);
    }

    public function delete_coffee_shop($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete($this->table);
    }

    public function get_menu_options()
    {
        // Ambil kolom menu dari tabel coffee_shops
        $query = $this->db->query("SHOW COLUMNS FROM coffee_shops LIKE 'menu'");
        $row = $query->row();
        
        if ($row) {
            preg_match_all("/'(.*?)'/", $row->Type, $matches);
            return $matches[1]; // Mengembalikan array menu
        }
        
        return []; // Kembalikan array kosong jika kolom tidak ditemukan
    }

    // Ambil semua data gambar dari tabel coffee_shops
    public function get_all_gambar()
    {
        return $this->db->get($this->table)->result(); // Menggunakan $this->table
    }

    // Ambil data berdasarkan ID untuk edit
    public function get_gambar_by_id($id)
    {
        return $this->db->get_where($this->table, array('id' => $id))->row(); // Menggunakan $this->table
    }
}
