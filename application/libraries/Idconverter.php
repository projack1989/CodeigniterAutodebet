<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Idconverter{
	
	public function __construct(){
        $CI =& get_instance();
    }
	
	function convertTelkom($S_IDPEL,$BILLER,$KODE_AREA,$NMR_TELEPON){
        $CI =& get_instance();
		
		$KODE_AREA = $CI->input->post('KODE_AREA');
		$NMR_TELEPON = $CI->input->post('NMR_TELEPON');
		$countNmrTelepon = strlen($NMR_TELEPON);
		//echo"aaa";
		//print_r($countNmrTelepon);die;
		if($countNmrTelepon == 6){
			$ID_PELANGGAN = "0".$KODE_AREA."000".$NMR_TELEPON;
		}else if($countNmrTelepon == 7){
			$ID_PELANGGAN = "0".$KODE_AREA."00".$NMR_TELEPON;
		}else if($countNmrTelepon == 8){
			$ID_PELANGGAN = "0".$KODE_AREA."0".$NMR_TELEPON;
		}else{
			$ID_PELANGGAN = "0".$KODE_AREA.$NMR_TELEPON;
		}
		
		return $ID_PELANGGAN;
		
    }
	
}