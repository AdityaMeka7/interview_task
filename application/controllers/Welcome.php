<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {
	function __construct(){
		parent::__construct();
		$this->load->model('taskmodel');
	}

	public function index()
	{
		$this->load->view('welcome_message');
	}

	public function view(){
		//echo 'hi';
	
		$data['tasks']  = $this->taskmodel->get_tasks();
		$this->load->view('task',$data);
	}

	public function insert_task(){
		$name  = $this->input->post('name');
		$description = $this->input->post('description');
		$status  = $this->input->post('status');

		if(empty($name)||empty($description)||empty($status)){
			echo json_encode(['success' => false,'message' => 'please fill all required fields']);
		}else{
			$data  = [
				'name' => $name,
				'description' => $description,
				'status' => $status,
				'created_on'	=> date('Y-m-d H:i:s')
			];

			$check = $this->taskmodel->common_fetch('task',['name' => $name,'delete_status' => 1]);

			if(!empty($check)){
				echo json_encode(['success' => false,'message' => 'data inserted already']);
			}else{
			
				$insert  = $this->taskmodel->insert_task($data);

				//echo $this->db->last_query();exit;
				echo json_encode(['success' => true,'message' => 'data inserted successfully']);
			}
		}
	}

	public function edit_task($id){
		//echo base64_decode($id);
		$data['task_data']   = $this->taskmodel->get_edit_task($id);

		$this->load->view('edit_task',$data);
	}

	public function edit_task_data($id){
		$name  = $this->input->post('name');
		$description = $this->input->post('description');
		$status  = $this->input->post('status');

		if(empty($name)||empty($description)||empty($status)){
			echo json_encode(['success' => false,'message' => 'please fill all required fields']);
		}else{
			$data  = [
				'name' => $name,
				'description' => $description,
				'status' => $status,
				'modified_on'	=> date('Y-m-d H:i:s')
			];

			$check = $this->taskmodel->common_fetch('task',['name' => $name,'id!=' => $id]);

			if(!empty($check)){
				echo json_encode(['success' => false,'message' => 'task inserted already']);
			}else{
				$edit  = $this->taskmodel->edit_task($data,$id);
				//echo $this->db->last_query();exit;
				echo json_encode(['success' => true,'message' => 'data updated successfully']);
			}

			
		}
	}

	public function delete_task($id){
		$this->taskmodel->common_update('task',['delete_status' => 0],['id' => $id]);

		return redirect('welcome/view');
	}
	public function test(){
		echo 'hi';
	}
}
