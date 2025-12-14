<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if ($this->session->userdata('role') != 'mahasiswa') {
            redirect('auth');
        }
        $this->load->model('m_data');
    }

    public function index() {
        $data['user'] = $this->session->userdata('nama_user');
        $data['periode'] = $this->db->get_where('periode_kuisioner', ['status_periode' => 'aktif'])->result();
        $this->load->view('mahasiswa/dashboard', $data);
    }

    // 1. FUNGSI ISI/EDIT (Bisa ubah jawaban)
    public function isi_kuesioner($id_periode_url = null)
    {
        $nim = $this->session->userdata('nim'); 
        
        // Cek ID Periode
        if($id_periode_url){
            $periode = $this->db->get_where('periode_kuisioner', ['id_periode' => $id_periode_url])->row();
        } else {
            $periode = $this->db->get_where('periode_kuisioner', ['status_periode' => 'aktif'])->row();
        }
        
        if(!$periode){
            echo "Kuesioner tidak ditemukan."; return;
        }

        // Ambil Pertanyaan
        $pertanyaan = $this->db->get_where('pertanyaan_periode_kuisioner', 
                                         ['id_periode_kuisioner' => $periode->id_periode])->result();
                                         
        $data['periode'] = $periode;
        $data['list_pertanyaan'] = [];

        foreach($pertanyaan as $p){
            $detail_p = $this->db->get_where('pertanyaan', ['id_pertanyaan' => $p->id_pertanyaan])->row();
            $opsi = $this->db->get_where('pilihan_jawaban_pertanyaan', ['id_pertanyaan' => $p->id_pertanyaan])->result();

            $data['list_pertanyaan'][] = [
                'id' => $p->id_pertanyaan,
                'teks' => $detail_p->pertanyaan,
                'opsi' => $opsi
            ];
        }

        // AMBIL JAWABAN LAMA (Agar tercentang otomatis di form edit)
        $jawaban_lama = $this->db->get_where('jawaban', [
            'nim' => $nim,
            'id_periode' => $periode->id_periode
        ])->result();

        $data['existing_answers'] = [];
        foreach($jawaban_lama as $j){
            $data['existing_answers'][$j->id_pertanyaan] = $j->id_pilihan_jawaban_pertanyaan;
        }

        // Load View Form (Bisa Edit)
        $this->load->view('mahasiswa/form_kuesioner', $data);
    }

    // 2. FUNGSI LIHAT JAWABAN (Hanya Baca / Read Only) -- INI YANG BARU
    public function lihat_jawaban($id_periode_url)
    {
        $nim = $this->session->userdata('nim'); 
        
        $periode = $this->db->get_where('periode_kuisioner', ['id_periode' => $id_periode_url])->row();
        if(!$periode){ echo "Data tidak ditemukan"; return; }

        // Ambil Pertanyaan
        $pertanyaan = $this->db->get_where('pertanyaan_periode_kuisioner', 
                                         ['id_periode_kuisioner' => $periode->id_periode])->result();
                                         
        $data['periode'] = $periode;
        $data['list_pertanyaan'] = [];

        foreach($pertanyaan as $p){
            $detail_p = $this->db->get_where('pertanyaan', ['id_pertanyaan' => $p->id_pertanyaan])->row();
            // Kita butuh deskripsi jawaban yang dipilih mahasiswa saja
            // Join ke tabel jawaban
            $jawaban = $this->db->select('pil.deskripsi_pilihan')
                                ->from('jawaban j')
                                ->join('pilihan_jawaban_pertanyaan pil', 'j.id_pilihan_jawaban_pertanyaan = pil.id_pilihan_jawaban')
                                ->where([
                                    'j.nim' => $nim,
                                    'j.id_periode' => $periode->id_periode,
                                    'j.id_pertanyaan' => $p->id_pertanyaan
                                ])
                                ->get()->row();

            $data['list_pertanyaan'][] = [
                'teks' => $detail_p->pertanyaan,
                'jawaban_mhs' => ($jawaban) ? $jawaban->deskripsi_pilihan : '<span class="text-danger">Belum dijawab</span>'
            ];
        }

        // Load View Khusus Lihat (Read Only)
        $this->load->view('mahasiswa/lihat_jawaban', $data);
    }

    public function simpan_kuesioner(){
        $nim = $this->session->userdata('nim');
        $id_periode = $this->input->post('id_periode');
        $jawaban_input = $this->input->post('jawaban'); 

        if(empty($jawaban_input)){
            echo "<script>alert('Mohon isi semua jawaban!'); window.history.back();</script>";
            return;
        }

        // Reset jawaban lama
        $this->db->where(['nim' => $nim, 'id_periode' => $id_periode])->delete('jawaban');

        // Simpan baru
        $data_batch = [];
        foreach($jawaban_input as $id_tanya => $id_pilih){
            $data_batch[] = [
                'nim' => $nim,
                'id_periode' => $id_periode,
                'id_pertanyaan' => $id_tanya,
                'id_pilihan_jawaban_pertanyaan' => $id_pilih
            ];
        }

        if(count($data_batch) > 0){
            $this->db->insert_batch('jawaban', $data_batch);
        }

        redirect('mahasiswa');
    }
}