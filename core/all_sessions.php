<?php
	class sessionFactory{
		
		public $new_randomNum;
		public $current_id;
		
		public $message;
		public $message_array_1 = array();
		
		public $get_lastname;
		
		private $access_imgManager = false;
		private $access_relationshipManager = false;
		private $access_displayMemberManager = false;
		private $access_ranksManager = false;
		private $requestAll_data = false;
		
		private $logged_in = false;
		public $user_id;
		public $username;
		public $su;
		public $admin;
		
		public $values;
		
		//public $page_name;
		public $page_name = array();
		
		function __construct(){
			if(!session_start()){
				session_start();
			}
			$this->check_randomNum();
			$this->check_current_id();
			$this->check_message();
			$this->check_lastname();
			$this->check_imgManager();
			$this->check_All_data();
			$this->check_ranksManager();
			$this->check_relationshipManager();
			$this->check_displayMemberManager();
			$this->check_userLogin();
			$this->check_multiple_values();
			$this->check_returnPage();
		}
		
		public function randomNum(){
			$_SESSION['new_randomNum'] = strtotime(date('Y-m-d H:i:s'));
		}
		
		public function current_id($id){
			$_SESSION['current_id'] = $id;
		}
		
		
		public function message($messages=array()){
			if(!empty($messages)){
				if(is_array($messages)){
					for($i=0; $i<count($messages); $i++){
						$_SESSION['message_'.$i] = $messages[$i]."<br />";
					}
					$_SESSION['multiple_mesages'] = $i;
				}else{
					$_SESSION['message'] = $messages;
					$_SESSION['multiple_mesages'] = "no";
				}
			}else{
			
				/*if(intval(@$_SESSION['multiple_mesages'])){
					for($i=0; $i<=$_SESSION['multiple_mesages']; $i++){
						unset($_SESSION['message_'.$i]);
					}
				}
				unset($_SESSION['multiple_mesages']);
				unset($_SESSION['message']);*/
				
				if(!empty($this->message_array_1)){
					$output = "";
					foreach($this->message_array_1 as $message_array){
						$output .= $message_array;
					}
					return $output;
				}else{
					return $this->message;
				}
			}
		}
		
		public function get_relation($on_lname){
			$_SESSION['this_lname'] = $on_lname;
		}
		
		public function access_imgManager(){
			$_SESSION['access_imgManager'] = true;
			$this->access_imgManager = true;
		}
		public function allow_imgManager(){
			return $this->access_imgManager;
		}
		
		public function access_ranksManager(){
			$_SESSION['access_ranksManager'] = true;
			$this->access_ranksManager = true;
		}
		public function allow_ranksManager(){
			return $this->access_ranksManager;
		}
		
		public function requestAll_data(){
			$_SESSION['requestAll_data'] = true;
			$this->requestAll_data = true;
		}
		public function grantAll_data(){
			return $this->requestAll_data;
		}
		
		public function access_relationshipManager(){
			$_SESSION['access_relationshipManager'] = true;
			$this->access_relationshipManager = true;
		}
		public function allow_relationshipManager(){
			return $this->access_relationshipManager;
		}
		
		public function access_displayMemberManager(){
			$_SESSION['access_displayMemberManager'] = true;
			$this->access_displayMemberManager = true;
		}
		public function allow_displayMemberManager(){
			return $this->access_displayMemberManager;
		}
		
		public function user_login($user_found){
			if($user_found){
				$_SESSION['user_id'] = $user_found->member_id;
				$_SESSION['username'] = $user_found->username;
				$_SESSION['su'] = $user_found->su;
				$_SESSION['admin'] = $user_found->admin;
			}
			$this->logged_in = true;
		}
		public function is_logged_in(){
			return $this->logged_in;
		}
		
		public function multiple_values($values){
			if(is_array($values)){
				$_SESSION['values'] = $values;
			}
		}
		
		public function return_page($page_name){
			$_SESSION['page_name'] = $page_name;
		}
		
		
		public function unset_messages(){
			if(intval(@$_SESSION['multiple_mesages'])){
				for($i=0; $i<=$_SESSION['multiple_mesages']; $i++){
					unset($_SESSION['message_'.$i]);
				}
			}
			unset($_SESSION['multiple_mesages']);
			unset($_SESSION['message']);
			
			if(!empty($this->message_array_1)){
				foreach($this->message_array_1 as $message_array){
					unset($message_array);
				}
			}else{
				unset($this->message);
			}
		}

		
		
		public function logout(){
			session_destroy();
		}
		public function unsetCurr_id(){
			unset($_SESSION['current_id']);
			unset($this->current_id);
		}
		public function unsetNew_randomNum(){
			unset($_SESSION['new_randomNum']);
			unset($this->new_randomNum);
		}
		public function unset_lastname(){
			unset($_SESSION['this_lname']);
			unset($this->get_lastname);
		}
		public function unset_imgManager(){
			unset($_SESSION['access_imgManager']);
			$this->access_imgManager = false;
		}
		public function unset_All_data(){
			unset($_SESSION['requestAll_data']);
			$this->requestAll_data = false;
		}
		public function unset_relationshipManager(){
			unset($_SESSION['access_relationshipManager']);
			$this->access_relationshipManager = false;
		}
		public function unset_displayMemberManager(){
			unset($_SESSION['access_displayMemberManager']);
			$this->access_displayMemberManager = false;
		}
		public function unset_ranksManager(){
			unset($_SESSION['access_ranksManager']);
			$this->access_ranksManager = false;
		}
		
		public function unset_loggedInUser(){
			unset($_SESSION['user_id']);
			unset($_SESSION['username']);
			unset($_SESSION['su']);
			unset($_SESSION['admin']);
			unset($this->user_id);
			unset($this->username);
			unset($this->su);
			unset($this->admin);
			$this->logged_in = false;
		}
		
		public function unset_returnPage(){
			unset($_SESSION['page_name']);
			unset($this->page_name);
		}
		
		public function unset_multipleVals(){
			unset($_SESSION['values']);
			unset($this->values);
		}
		
		
		private function check_randomNum(){
			if(isset($_SESSION['new_randomNum'])){
				$this->new_randomNum = $_SESSION['new_randomNum'];
			}else{
				unset($_SESSION['new_randomNum']);
				unset($this->new_randomNum);
			}
		}
		
		private function check_current_id(){
			if(isset($_SESSION['current_id'])){
				$this->current_id = $_SESSION['current_id'];
			}else{
				unset($_SESSION['current_id']);
				unset($this->current_id);
			}
		}
		
		
		private function check_message(){
			@$multiple_mesages = $_SESSION['multiple_mesages'];
			if(isset($multiple_mesages)){
				if(intval($multiple_mesages)){
					for($i=0; $i<=$multiple_mesages; $i++){
						@$this->message_array_1[] = $_SESSION['message_'.$i];
					}
				}else{
					@$this->message = $_SESSION['message'];
				}
			}else{
				$this->message_array_1[] = "";
				$this->message = "";
			}
		}
		
		private function check_lastname(){
			if(isset($_SESSION['this_lname'])){
				$this->get_lastname = $_SESSION['this_lname'];
			}else{
				unset($_SESSION['this_lname']);
				unset($this->get_lastname);
			}
		}
		
		private function check_imgManager(){
			if(isset($_SESSION['access_imgManager'])){
				$this->access_imgManager = true;
			}else{
				unset($_SESSION['access_imgManager']);
				$this->access_imgManager = false;
			}
		}
		
		private function check_All_data(){
			if(isset($_SESSION['requestAll_data'])){
				$this->requestAll_data = true;
			}else{
				unset($_SESSION['requestAll_data']);
				$this->requestAll_data = false;
			}
		}
		
		private function check_relationshipManager(){
			if(isset($_SESSION['access_relationshipManager'])){
				$this->access_relationshipManager = true;
			}else{
				unset($_SESSION['access_relationshipManager']);
				$this->access_relationshipManager = false;
			}
		}
		
		private function check_displayMemberManager(){
			if(isset($_SESSION['access_displayMemberManager'])){
				$this->access_displayMemberManager = true;
			}else{
				unset($_SESSION['access_displayMemberManager']);
				$this->access_displayMemberManager = false;
			}
		}
		
		private function check_ranksManager(){
			if(isset($_SESSION['access_ranksManager'])){
				$this->access_ranksManager = true;
			}else{
				unset($_SESSION['access_ranksManager']);
				$this->access_ranksManager = false;
			}
		}
		
		private function check_userLogin(){
			if(isset($_SESSION['user_id'], $_SESSION['username'], $_SESSION['su'], $_SESSION['admin'])){
				$this->user_id = $_SESSION['user_id'];
				$this->username = $_SESSION['username'];
				$this->su = $_SESSION['su'];
				$this->admin = $_SESSION['admin'];
				$this->logged_in = true;
			}
		}
		
		private function check_multiple_values(){
			if(isset($_SESSION['values'])){
				$this->values = $_SESSION['values'];
			}else{
				$this->values = "";
			}
		}
		
		private function check_returnPage(){
			if(isset($_SESSION['page_name'])){
				$this->page_name = $_SESSION['page_name'];
			}else{
				unset($_SESSION['page_name']);
				unset($this->page_name);
			}
		}
	}
	$new_session		= new sessionFactory();
	$message			= $new_session->message();
?>