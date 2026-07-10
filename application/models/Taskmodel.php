
<?php
class Taskmodel extends CI_model{
    public function common_fetch($table,$where){
        $this->db->where($where);
        $query = $this->db->get($table);
        return $query->result_array();
    }

    public function common_update($table,$data,$where){
        $this->db->where($where);
        $query = $this->db->update($table,$data);
    }


    public function insert_task($data){
        $this->db->insert('task',$data);
    }

    public function get_tasks(){
        $this->db->where('delete_status',1);
        $query = $this->db->get('task');
        return $query->result_array();
    }

    public function get_edit_task($id){
        $this->db->where('id',base64_decode($id));
        $query = $this->db->get('task');
        return $query->result_array();
    }

    public function edit_task($data,$id){
        $this->db->where('id',$id);
        $this->db->update('task',$data);
    }
}

?>