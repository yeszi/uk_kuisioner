<?php
class Pimpinan extends CI_Controller {
    public function __construct(){
        parent::__construct();
        if($this->session->userdata('role') != 'pimpinan') redirect('auth');
    }

    public function index(){
        // QUERY COMPLEX: Menghitung total jawaban per pertanyaan per periode [cite: 13, 17]
        // "Summary pengisian berisi total tiap jawaban..."
        $query = "SELECT p.pertanyaan, pil.deskripsi_pilihan, count(j.id_jawaban) as total 
                  FROM jawaban j 
                  JOIN pertanyaan p ON j.id_pertanyaan = p.id_pertanyaan
                  JOIN pilihan_jawaban_pertanyaan pil ON j.id_pilihan_jawaban_pertanyaan = pil.id_pilihan_jawaban
                  GROUP BY j.id_pertanyaan, j.id_pilihan_jawaban_pertanyaan";
                  
        $data['summary'] = $this->db->query($query)->result();
        $this->load->view('pimpinan/dashboard', $data);
    }
}