<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kaprodi extends CI_Controller {

    public function __construct(){
        parent::__construct();
        if($this->session->userdata('role') != 'kaprodi') redirect('auth');
        $this->load->model('m_data');
    }

    public function index(){
        $data['periode'] = $this->m_data->get_data('periode_kuisioner')->result();
        $this->load->view('kaprodi/dashboard', $data);
    }

    public function buat_periode(){
        $data = [
            'keterangan' => $this->input->post('keterangan'),
            'status_periode' => 'aktif',
            'id_prodi' => 1
        ];
        $this->m_data->insert_data('periode_kuisioner', $data);
        redirect('kaprodi');
    }

    public function tambah_pertanyaan(){
        $data_p = [
            'pertanyaan' => $this->input->post('pertanyaan'),
            'id_prodi' => 1
        ];
        $id_tanya = $this->m_data->insert_data('pertanyaan', $data_p);

        $opsi = ['Sangat Baik', 'Baik', 'Cukup', 'Kurang'];
        foreach($opsi as $o){
            $this->m_data->insert_data('pilihan_jawaban_pertanyaan', [
                'deskripsi_pilihan' => $o,
                'id_pertanyaan' => $id_tanya
            ]);
        }

        $periode = $this->input->post('id_periode');
        $this->m_data->insert_data('pertanyaan_periode_kuisioner', [
            'id_periode_kuisioner' => $periode,
            'id_pertanyaan' => $id_tanya
        ]);
        redirect('kaprodi');
    }

    // --- BAGIAN YANG DIPERBAIKI ---
    public function summary($id_periode){
        
        // Perbaikan: Pakai 'views' (pakai s), bukan 'view'
        if(!file_exists(APPPATH.'views/kaprodi/summary.php')){
            // Jika masuk sini, berarti file beneran tidak ada
            show_error("<h1>FILE VIEW HILANG!</h1>
            Cek folder: <code>application/views/kaprodi/</code><br>
            Apakah ada file bernama: <code>summary.php</code>?<br>
            <br>
            <b>Tips:</b> Jangan-jangan namanya <code>summary.php.txt</code> atau salah folder.");
            return;
        }

        // Query Database
        $query_str = "SELECT 
                    p.pertanyaan,
                    SUM(CASE WHEN pil.deskripsi_pilihan LIKE '%Sangat Baik%' THEN 1 ELSE 0 END) as sb,
                    SUM(CASE WHEN pil.deskripsi_pilihan LIKE '%Baik%' AND pil.deskripsi_pilihan NOT LIKE '%Sangat%' THEN 1 ELSE 0 END) as b,
                    SUM(CASE WHEN pil.deskripsi_pilihan LIKE '%Cukup%' THEN 1 ELSE 0 END) as c,
                    SUM(CASE WHEN pil.deskripsi_pilihan LIKE '%Kurang%' THEN 1 ELSE 0 END) as k
                  FROM pertanyaan p
                  JOIN pertanyaan_periode_kuisioner ppk ON p.id_pertanyaan = ppk.id_pertanyaan
                  LEFT JOIN jawaban j ON p.id_pertanyaan = j.id_pertanyaan AND j.id_periode = ? 
                  LEFT JOIN pilihan_jawaban_pertanyaan pil ON j.id_pilihan_jawaban_pertanyaan = pil.id_pilihan_jawaban
                  WHERE ppk.id_periode_kuisioner = ?
                  GROUP BY p.id_pertanyaan";

        $query = $this->db->query($query_str, array($id_periode, $id_periode));

        if(!$query){
            $db_error = $this->db->error();
            show_error("<h1>Error Database SQL!</h1>" . $db_error['message']);
            return;
        }

        $data['hasil_kuesioner'] = $query->result_array();
        
        $periode_cek = $this->m_data->get_where('periode_kuisioner', ['id_periode' => $id_periode]);
        $data['periode'] = ($periode_cek->num_rows() > 0) ? $periode_cek->row() : null;
        
        // Cek Tabel Jawaban
        $cek_tabel = $this->db->table_exists('jawaban');
        if($cek_tabel){
            $cek_jawaban = $this->db->query("SELECT COUNT(DISTINCT nim) as total FROM jawaban WHERE id_periode = ?", array($id_periode));
            $data['total_responden'] = $cek_jawaban->row()->total;
        } else {
            $data['total_responden'] = 0;
        }

        $this->load->view('kaprodi/summary', $data);
    }

    public function lihat_responden($id_periode){
        $query = "SELECT DISTINCT m.nim, m.nama_mahasiswa 
                  FROM jawaban j
                  JOIN mahasiswa m ON j.nim = m.nim
                  WHERE j.id_periode = '$id_periode'";
                  
        $data['responden'] = $this->db->query($query)->result();
        $data['info_periode'] = $this->m_data->get_where('periode_kuisioner', ['id_periode' => $id_periode])->row();
        $data['id_periode'] = $id_periode;

        $this->load->view('kaprodi/responden', $data);
    }

    public function detail_jawaban_mahasiswa($id_periode, $nim){
        $this->db->select('p.pertanyaan, pil.deskripsi_pilihan');
        $this->db->from('jawaban j');
        $this->db->join('pertanyaan p', 'p.id_pertanyaan = j.id_pertanyaan');
        $this->db->join('pilihan_jawaban_pertanyaan pil', 'pil.id_pilihan_jawaban = j.id_pilihan_jawaban_pertanyaan');
        $this->db->where(['j.id_periode' => $id_periode, 'j.nim' => $nim]);
        
        $data['detail'] = $this->db->get()->result();
        $data['mahasiswa'] = $this->m_data->get_where('mahasiswa', ['nim' => $nim])->row();
        
        $this->load->view('kaprodi/detail_jawaban', $data);
    }
}