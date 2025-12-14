<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Cek login
        if ($this->session->userdata('role') != 'admin') {
            redirect('auth');
        }
        $this->load->model('m_data');
    }

    public function index() {
    $data['users'] = $this->m_data->get_data('user')->result();
    
    $this->db->select('prodi.id_prodi, prodi.nama_prodi, fakultas.nama_fakultas');
    $this->db->from('prodi');
    $this->db->join('jurusan', 'jurusan.id_jurusan = prodi.id_jurusan');
    $this->db->join('fakultas', 'fakultas.id_fakultas = jurusan.id_fakultas');
    $data['list_prodi'] = $this->db->get()->result();

    $this->load->view('admin/dashboard', $data);
    }

    public function tambah_user() {
        // 1. SIAPKAN DATA USER
        $data_user = array(
            'nama_user' => $this->input->post('nama'),
            'username'  => $this->input->post('username'),
            'password'  => md5($this->input->post('password')),
            'role'      => $this->input->post('role')
        );

       
        $id_baru = $this->m_data->insert_data('user', $data_user);

        // 3. JIKA ROLE MAHASISWA, INSERT JUGA KE TABEL MAHASISWA
        if($this->input->post('role') == 'mahasiswa') {
            $nim = $this->input->post('nim');
            
            // Cek biar NIM gak kosong (Penting!)
            if(!empty($nim)){
                $data_mhs = array(
                    'nim' => $nim,
                    'nama_mahasiswa' => $this->input->post('nama'), // Samakan dengan nama user
                    'id_user' => $id_baru, // <--- INI KUNCINYA (Relasi)
                    'id_prodi' => $this->input->post('id_prodi')
                );
                $this->m_data->insert_data('mahasiswa', $data_mhs);
            }
        }

        // Redirect kembali
        redirect('admin');
    }

    // --- FITUR EDIT USER ---
    public function edit_user($id) {
        $where = array('id_user' => $id);
        $data['user'] = $this->m_data->get_where('user', $where)->row();
        $this->load->view('admin/edit_user', $data);
    }

    public function update_user() {
        $id = $this->input->post('id_user');
        $nama = $this->input->post('nama');
        $username = $this->input->post('username');
        $role = $this->input->post('role');
        $password = $this->input->post('password');

        $data = array(
            'nama_user' => $nama,
            'username' => $username,
            'role' => $role
        );

        // Cek jika password diisi, maka update password. 
        // Jika kosong, pakai password lama (jangan diubah).
        if (!empty($password)) {
            $data['password'] = md5($password);
        }

        $where = array('id_user' => $id);
        $this->m_data->update_data($where, $data, 'user');
        
        // Redirect kembali ke dashboard
        redirect('admin');
    }

    // --- FITUR HAPUS USER ---
    public function hapus_user($id) {
        $where = array('id_user' => $id);
        
        // Hapus data (Otomatis FK di mahasiswa/prodi akan error jika tidak di-set Cascade, 
        // tapi untuk ujian biasanya hapus user saja cukup atau hapus manual child-nya)
        $this->m_data->delete_data($where, 'user');
        
        redirect('admin');
    }
}