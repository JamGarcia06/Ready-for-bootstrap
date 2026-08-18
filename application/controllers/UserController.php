<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class UserController extends CI_Controller {

	public function __construct()
	{
		parent::__construct();

		$this->load->helper('url');
		$this->load->library('session');

		$this->load->model('UserModel');
		$this->load->model('FoodModel');
		$this->load->model('ReservationModel');
	}


	public function index()
	{
	    $data['foods'] = $this->FoodModel->getData();

	    $data['admin'] = $this->db->get('admin_acc')->row();

	    $this->load->view('userPage', $data);
	}

	public function login()
	{
		$email = $this->input->post('email');
		$password = $this->input->post('password');

		$user = $this->UserModel->login($email, $password);


		if($user)
		{
			$session_data = [
				'user_id' => $user->id,
				'email' => $user->email,
				'is_user_logged_in' => TRUE
			];

			$this->session->set_userdata($session_data);

			redirect('UserController/index');

		}
		else
		{
			$data['error'] = "Invalid login";
			$this->load->view('userLogin', $data);
		}
	}


	public function logout()
{
    $this->session->sess_destroy();

    redirect('UserController/login');
}

		public function reserve($food_id)
		{
	    if(!$this->session->userdata('is_user_logged_in'))
	    {
	        redirect('UserController/index');
	    }

	    $data['foods'] = $this->FoodModel->getData();
	    $data['food'] = $this->FoodModel->getFood($food_id);

	    $data['admin'] = $this->db->get('admin_acc')->row();

	    $this->load->view('userPage', $data);
	}


	public function saveReservation()
{
    if(!$this->session->userdata('is_user_logged_in'))
    {
        redirect('UserController/index');
    }

    $food_id = $this->input->post('food_id');
    $quantity = $this->input->post('quantity');

   
    $food = $this->FoodModel->getFood($food_id);

  
    if(!$food)
    {
        show_error('Food not found.');
    }

  
    if($quantity <= 0)
    {
        show_error('Invalid quantity.');
    }

    
    if($quantity > $food->quantity)
    {
        echo "<h2>Reservation Failed</h2>";
        echo "<p>Only " . $food->quantity . " " . $food->food_name . " available.</p>";
        echo "<br>";
        echo "<a href='" . base_url('index.php/UserController/reserve/'.$food_id) . "'>Go Back</a>";
        exit;
    }

   
    $data = [
        'user_id' => $this->session->userdata('user_id'),
        'food_id' => $food_id,
        'quantity' => $quantity,
        'status' => 'Pending',
        'reservation_time' => date('Y-m-d H:i:s')
    ];

    if($this->ReservationModel->insertData($data))
    {
        redirect('UserController/myReservations');
    }
    else
    {
        show_error('Error saving reservation');
    }
}


	public function myReservations()
	{
		if(!$this->session->userdata('is_user_logged_in'))
		{
			redirect('UserController/index');
		}


		$user_id = $this->session->userdata('user_id');

		$data['reservations'] =
		$this->ReservationModel->getUserReservations($user_id);

		$this->load->view('myReservations', $data);
	}

}
?>