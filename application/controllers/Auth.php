<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('m_data');
    }

    public function index() {
        // Cek status login
        if($this->session->userdata('status') == 'login'){
            redirect($this->session->userdata('role'));
        }
        $this->load->view('login_view');
    }

    public function login_process() {
        $username = $this->input->post('username');
        $password = md5($this->input->post('password'));
        
        $where = array(
            'username' => $username,
            'password' => $password
        );

        $cek = $this->m_data->get_where('user', $where);

        if($cek->num_rows() > 0) {
            $data = $cek->row();
            
            $sess = array(
                'id_user'   => $data->id_user,
                'nama_user' => $data->nama_user,
                'role'      => $data->role,
                'status'    => 'login'
            );
            
            // Simpan NIM jika mahasiswa
            if($data->role == 'mahasiswa'){
                $mhs = $this->m_data->get_where('mahasiswa', array('id_user' => $data->id_user))->row();
                if($mhs) {
                    $sess['nim'] = $mhs->nim;
                }
            }

            $this->session->set_userdata($sess);
            
            // Redirect sesuai role
            if($data->role == 'admin') redirect('admin');
            elseif($data->role == 'kaprodi') redirect('kaprodi');
            elseif($data->role == 'mahasiswa') redirect('mahasiswa');
            elseif($data->role == 'pimpinan') redirect('pimpinan');
            
        } else {
            redirect('auth?pesan=gagal');
        }
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('auth');
    }
}