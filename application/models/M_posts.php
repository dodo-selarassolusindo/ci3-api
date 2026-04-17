<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_posts extends CI_Model {
	
	public function get_limit($limit, $offset)
	{
		return $this->db->get('posts', $limit, $offset);
	}

	public function count_all()
	{
		return $this->db->count_all('posts');
	}

    /**
     * Get All Data Siswa
     */
    public function get_all()
    {
        $this->db->select("*");
        $this->db->from("posts");
        // $this->db->order_by("id_siswa", "DESC");
        return $this->db->get();
    }

    /**
     * Simpan Data Siswa
     */
    public function simpan_siswa($dara)
    {
        $simpan = $this->db->insert("tbl_siswa", $data);

        if($simpan) {
            return TRUE;
        } else {
            return FALSE;
        }

    }

}
