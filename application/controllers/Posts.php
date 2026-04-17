<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Posts extends CI_Controller {

    public function __construct() {
        parent::__construct();

        //load model
        $this->load->model('M_posts');

        //load library form validasi
        $this->load->library('form_validation');
    }
	
	public function index()
	{
		$page = $this->input->get('page') ?? 1;
		$per_page = 5;
		$offset = ($page - 1) * $per_page;

		// ambil data
		$posts = $this->M_posts->get_limit($per_page, $offset);
		$total = $this->M_posts->count_all();

		$data = array();

		foreach ($posts->result() as $row) {
			$data[] = array(
				'id' => (int)$row->id,
				// 'image' => $row->image,
				'image' => base_url('uploads/'.$row->image),
				'title' => $row->title,
				'content' => $row->content,
				'created_at' => $row->created_at,
				'updated_at' => $row->updated_at,
			);
		}

		$last_page = ceil($total / $per_page);

		$response = array(
			'success' => true,
			'message' => 'List Data Posts',
			'data' => array(
				'current_page' => (int)$page,
				'data' => $data,
				'first_page_url' => base_url('api/posts?page=1'),
				'last_page' => (int)$last_page,
				'last_page_url' => base_url('api/posts?page='.$last_page),
				'next_page_url' => $page < $last_page ? base_url('api/posts?page='.($page+1)) : null,
				'prev_page_url' => $page > 1 ? base_url('api/posts?page='.($page-1)) : null,
				'per_page' => (int)$per_page,
				'total' => (int)$total
			)
		);

		header('Content-Type: application/json');
		echo json_encode($response);
	}

    /**
     * Get All Data
     */
    public function index0()
    {
        $posts = $this->M_posts->get_all();

        $response = array();

        foreach($posts->result() as $hasil) {

            $response[] = array(
                'image' => $hasil->image,
                'title' => $hasil->title,         
                'content' => $hasil->content         
            );

        }
        
        header('Content-Type: application/json');
        echo json_encode(
            array(
                'success' => true,
                'message' => 'Get All Data Posts',
                'data'    => $response  
            )
        );

    }

    /**
     * Simpan Data
     */
    public function simpan()
    {
        //set validasi
        $this->form_validation->set_rules('nama_siswa','Nama Siswa','required');
        $this->form_validation->set_rules('alamat','Alamat Siswa','required');

        if($this->form_validation->run() == TRUE){

            $data = array(
                'nama_siswa' => $this->input->post("nama_siswa"),
                'alamat'     => $this->input->post("alamat"),
            );

            $simpan = $this->M_siswa->simpan_siswa($data);

            if($simpan) {

                header('Content-Type: application/json');
                echo json_encode(
                    array(
                        'success' => true,
                        'message' => 'Data Berhasil Disimpan!'
                    )
                );

            } else {

                header('Content-Type: application/json');
                echo json_encode(
                    array(
                        'success' => false,
                        'message' => 'Data Gagal Disimpan!'
                    )
                );
            }

        }else{

            header('Content-Type: application/json');
            echo json_encode(
                array(
                    'success'    => false,
                    'message'    => validation_errors()
                )
            );

        }

    }

}
