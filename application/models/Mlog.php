<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed'); 
 
class Mlog extends CI_Model{
	
	function __construct(){
        parent::__construct();		
    }
	
	public function msaveLog($aktivitas,$status){
		$date = date('Ymd');
		// mengatasi-perbedaan-waktu-php-server-dengan-lokal
		// http://adhit.net/2012/05/mengatasi-perbedaan-waktu-php-server-dengan-lokal/
		$time = gmdate("His", time()+60*60*7);
		$USER_ID 	=	$this->session->userdata('USER_ID');
		
		$controller = $this->uri->segment(1);
		$function = $this->uri->segment(2);
		$getUrl = $controller.'/'.$function;
		
		$USER_ID =  $this->session->userdata('USER_ID');
		$correct_ip_address = $_SERVER['REMOTE_ADDR']; 
		
		$log=array(
		'aktivitas'=>$aktivitas,
		'status'=>$status
		);
		$encode_log = json_encode($log);
		
		$data = array(
			'S_URL'=>$getUrl,
			'S_KETERANGAN'=>$encode_log,
			'S_IP_ADDRESS'=>$correct_ip_address,
			'S_CREATED_ON'=>$date.$time,
			'S_CREATED_BY'=>$USER_ID
		);
		//print_r($data);die;
		if($this->db->insert('TD_LOG',$data)){
			return true;
		}else{
			return false;
		}
	}
}
?>