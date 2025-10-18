<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed'); 
 
class Mauthorized_billpayment extends CI_Model{
	
	function __construct(){
        parent::__construct();
		$this->dbautodebet = $this->load->database('dbautodebet', TRUE);
		$this->dbuser = $this->load->database('dbuser', TRUE);
		$this->dbsms = $this->load->database('dbsms', TRUE);
    }
	
	public function mgetStatusNasabah(){
		$N_KODE_STATUS = array('1','3','5');
		$this->dbautodebet->SELECT("*");
		$this->dbautodebet->from("TM_STATUS_NASABAH TSN");
		$this->dbautodebet->where_in("N_KODE_STATUS",$N_KODE_STATUS);
		$query = $this->dbautodebet->get();
		return $query->result();
	}
	
	public function mdata_authorized_edit_20151210(){
		$PERIODE_INPUTAN_AWAL = $this->input->post('PERIODE_INPUTAN_AWAL');
		$explodePERIODE_INPUTAN_AWAL = explode("-",$PERIODE_INPUTAN_AWAL);
		//$PERIODE_INPUTAN_AWAL2 = $explodePERIODE_INPUTAN_AWAL[2].$explodePERIODE_INPUTAN_AWAL[1].$explodePERIODE_INPUTAN_AWAL[0];
		$PERIODE_INPUTAN_AWAL2 = $explodePERIODE_INPUTAN_AWAL[2].'-'.$explodePERIODE_INPUTAN_AWAL[1].'-'.$explodePERIODE_INPUTAN_AWAL[0];
		
		$PERIODE_INPUTAN_AKHIR = $this->input->post('PERIODE_INPUTAN_AKHIR');
		$explodePERIODE_INPUTAN_AKHIR= explode("-",$PERIODE_INPUTAN_AKHIR);
		//$PERIODE_INPUTAN_AKHIR2 = $explodePERIODE_INPUTAN_AKHIR[2].$explodePERIODE_INPUTAN_AKHIR[1].$explodePERIODE_INPUTAN_AKHIR[0];
		$PERIODE_INPUTAN_AKHIR2 = $explodePERIODE_INPUTAN_AKHIR[2].'-'.$explodePERIODE_INPUTAN_AKHIR[1].'-'.$explodePERIODE_INPUTAN_AKHIR[0];
		
		$STATUS = $this->input->post('STATUS');
		
		$this->dbautodebet->SELECT("
		TNS.N_IDX_KODE_APP,
		TNS.S_NOREK,
		TNS.S_NAMA,
		TNS.S_KODE_APP,
		TNS.S_IDPEL,
		TNS.S_NEXTPROCESSDATE,
		TNS.S_HPNOTIF,
		TNS.N_STSRECORD,
		TSM.S_KETERANGAN,
		TSM.S_ALIAS,
		PA.NAMA_APP,
		THTM.S_NOREK_UPDATE,
		THTM.S_KODE_APP_UPDATE,
		PA2.NAMA_APP as NAMA_APP2,
		THTM.S_NEXTPROCESSDATE_UPDATE,
		THTM.S_HPNOTIF_UPDATE
		
		");
		$this->dbautodebet->from("TM_NASABAH TNS");
		$this->dbautodebet->join("TH_TM_NASABAH THTM","THTM.N_IDX_KODE_APP = TNS.N_IDX_KODE_APP");
		$this->dbautodebet->join("[DB_EPAYMENT].[dbo].[Parm_App] PA","PA.kode_app = TNS.S_KODE_APP");
		$this->dbautodebet->join("[DB_EPAYMENT].[dbo].[Parm_App] PA2","PA2.kode_app = THTM.S_KODE_APP_UPDATE");
		$this->dbautodebet->join("TM_STATUS_NASABAH TSM","TSM.N_KODE_STATUS = TNS.N_STSRECORD");
		$this->dbautodebet->where("TNS.D_LASTUPDATE >=",$PERIODE_INPUTAN_AWAL2.' 00:00:00');
		$this->dbautodebet->where("TNS.D_LASTUPDATE <=",$PERIODE_INPUTAN_AKHIR2.' 23:59:59');
		$this->dbautodebet->where("TNS.N_STSRECORD",$STATUS);
		$this->dbautodebet->order_by("THTM.N_ID_HISTORY","DESC");
		//$this->dbautodebet->limit('1');
		$query = $this->dbautodebet->get();
		return $query->result();
	}
	
	public function mdata_authorized_input(){
		// Tambahan untuk validasi hanya bisa Approval data yang diinput di cabang dimana Nasabah didaftarkan
		$S_CABANG = $this->session->userdata('BRANCHBSMI_ID');	
		
		$PERIODE_INPUTAN_AWAL = $this->input->post('PERIODE_INPUTAN_AWAL');
		$explodePERIODE_INPUTAN_AWAL = explode("-",$PERIODE_INPUTAN_AWAL);
		//$PERIODE_INPUTAN_AWAL2 = $explodePERIODE_INPUTAN_AWAL[2].$explodePERIODE_INPUTAN_AWAL[1].$explodePERIODE_INPUTAN_AWAL[0];
		$PERIODE_INPUTAN_AWAL2 = $explodePERIODE_INPUTAN_AWAL[2].$explodePERIODE_INPUTAN_AWAL[1].$explodePERIODE_INPUTAN_AWAL[0];
		
		$PERIODE_INPUTAN_AKHIR = $this->input->post('PERIODE_INPUTAN_AKHIR');
		$explodePERIODE_INPUTAN_AKHIR= explode("-",$PERIODE_INPUTAN_AKHIR);
		//$PERIODE_INPUTAN_AKHIR2 = $explodePERIODE_INPUTAN_AKHIR[2].$explodePERIODE_INPUTAN_AKHIR[1].$explodePERIODE_INPUTAN_AKHIR[0];
		$PERIODE_INPUTAN_AKHIR2 = $explodePERIODE_INPUTAN_AKHIR[2].$explodePERIODE_INPUTAN_AKHIR[1].$explodePERIODE_INPUTAN_AKHIR[0];
		
		$STATUS = $this->input->post('STATUS');
		//print_r($STATUS);die;
		$this->dbautodebet->SELECT("
		TNS.N_IDX_KODE_APP,
		TNS.S_NOREK,
		TNS.S_NAMA,
		TNS.S_KODE_APP,
		TNS.S_IDPEL,
		TNS.S_NEXTPROCESSDATE,
		TNS.S_HPNOTIF,
		TNS.N_STSRECORD,
		TSM.S_KETERANGAN,
		TSM.S_ALIAS,
		PA.NAMA_APP
		");
		$this->dbautodebet->from("TM_NASABAH TNS");
		$this->dbautodebet->join("[DB_EPAYMENT].[dbo].[Parm_App] PA","PA.kode_app = TNS.S_KODE_APP");
		$this->dbautodebet->join("TM_STATUS_NASABAH TSM","TSM.N_KODE_STATUS = TNS.N_STSRECORD");
		$this->dbautodebet->where("TNS.S_TGLINPUT >=",$PERIODE_INPUTAN_AWAL2);
		$this->dbautodebet->where("TNS.S_TGLINPUT <=",$PERIODE_INPUTAN_AKHIR2);
		$this->dbautodebet->where("TNS.N_STSRECORD",$STATUS);
		$this->dbautodebet->where("TNS.S_CABANG",$S_CABANG);
		$query = $this->dbautodebet->get();
		return $query->result();
	}
	
	public function mdata_authorized(){	
		$S_CABANG = $this->session->userdata('BRANCHBSMI_ID');	
		$PERIODE_INPUTAN_AWAL = $this->input->post('PERIODE_INPUTAN_AWAL');
		$explodePERIODE_INPUTAN_AWAL = explode("-",$PERIODE_INPUTAN_AWAL);
		//$PERIODE_INPUTAN_AWAL2 = $explodePERIODE_INPUTAN_AWAL[2].$explodePERIODE_INPUTAN_AWAL[1].$explodePERIODE_INPUTAN_AWAL[0];
		$PERIODE_INPUTAN_AWAL2 = $explodePERIODE_INPUTAN_AWAL[2].'-'.$explodePERIODE_INPUTAN_AWAL[1].'-'.$explodePERIODE_INPUTAN_AWAL[0];
		
		$PERIODE_INPUTAN_AKHIR = $this->input->post('PERIODE_INPUTAN_AKHIR');
		$explodePERIODE_INPUTAN_AKHIR= explode("-",$PERIODE_INPUTAN_AKHIR);
		//$PERIODE_INPUTAN_AKHIR2 = $explodePERIODE_INPUTAN_AKHIR[2].$explodePERIODE_INPUTAN_AKHIR[1].$explodePERIODE_INPUTAN_AKHIR[0];
		$PERIODE_INPUTAN_AKHIR2 = $explodePERIODE_INPUTAN_AKHIR[2].'-'.$explodePERIODE_INPUTAN_AKHIR[1].'-'.$explodePERIODE_INPUTAN_AKHIR[0];
		
		$STATUS = $this->input->post('STATUS');
		
		$this->dbautodebet->SELECT("
		TNS.N_IDX_KODE_APP,
		TNS.S_NOREK,
		TNS.S_NAMA,
		TNS.S_KODE_APP,
		TNS.S_IDPEL,
		TNS.S_NEXTPROCESSDATE,
		TNS.S_HPNOTIF,
		TNS.N_STSRECORD,
		TSM.S_KETERANGAN,
		TSM.S_ALIAS,
		PA.NAMA_APP
		");
		$this->dbautodebet->from("TM_NASABAH TNS");
		$this->dbautodebet->join("[DB_EPAYMENT].[dbo].[Parm_App] PA","PA.kode_app = TNS.S_KODE_APP");
		$this->dbautodebet->join("TM_STATUS_NASABAH TSM","TSM.N_KODE_STATUS = TNS.N_STSRECORD");
		$this->dbautodebet->where("TNS.D_LASTUPDATE >=",$PERIODE_INPUTAN_AWAL2.' 00:00:00');
		$this->dbautodebet->where("TNS.D_LASTUPDATE <=",$PERIODE_INPUTAN_AKHIR2.' 23:59:59');
		$this->dbautodebet->where("TNS.N_STSRECORD",$STATUS);
		$this->dbautodebet->where("TNS.S_CABANG",$S_CABANG);
		$query = $this->dbautodebet->get();
		return $query->result();
	}
	
	public function mdata_authorized_20160307(){
		// 20160301
		$S_CABANG = $this->session->userdata('BRANCHBSMI_ID');
		$PERIODE_INPUTAN_AWAL = $this->input->post('PERIODE_INPUTAN_AWAL');
		$explodePERIODE_INPUTAN_AWAL = explode("-",$PERIODE_INPUTAN_AWAL);
		//$PERIODE_INPUTAN_AWAL2 = $explodePERIODE_INPUTAN_AWAL[2].$explodePERIODE_INPUTAN_AWAL[1].$explodePERIODE_INPUTAN_AWAL[0];
		$PERIODE_INPUTAN_AWAL2 = $explodePERIODE_INPUTAN_AWAL[2].'-'.$explodePERIODE_INPUTAN_AWAL[1].'-'.$explodePERIODE_INPUTAN_AWAL[0];
		
		$PERIODE_INPUTAN_AKHIR = $this->input->post('PERIODE_INPUTAN_AKHIR');
		$explodePERIODE_INPUTAN_AKHIR= explode("-",$PERIODE_INPUTAN_AKHIR);
		//$PERIODE_INPUTAN_AKHIR2 = $explodePERIODE_INPUTAN_AKHIR[2].$explodePERIODE_INPUTAN_AKHIR[1].$explodePERIODE_INPUTAN_AKHIR[0];
		$PERIODE_INPUTAN_AKHIR2 = $explodePERIODE_INPUTAN_AKHIR[2].'-'.$explodePERIODE_INPUTAN_AKHIR[1].'-'.$explodePERIODE_INPUTAN_AKHIR[0];
		
		$STATUS = $this->input->post('STATUS');
		
		$this->dbautodebet->SELECT("
		TNS.N_IDX_KODE_APP,
		TNS.S_NOREK,
		TNS.S_NAMA,
		TNS.S_KODE_APP,
		TNS.S_IDPEL,
		TNS.S_NEXTPROCESSDATE,
		TNS.S_HPNOTIF,
		TNS.N_STSRECORD,
		TSM.S_KETERANGAN,
		TSM.S_ALIAS,
		PA.NAMA_APP
		");
		$this->dbautodebet->from("TM_NASABAH TNS");
		$this->dbautodebet->join("[DB_EPAYMENT].[dbo].[Parm_App] PA","PA.kode_app = TNS.S_KODE_APP");
		$this->dbautodebet->join("TM_STATUS_NASABAH TSM","TSM.N_KODE_STATUS = TNS.N_STSRECORD");
		$this->dbautodebet->where("TNS.D_LASTUPDATE >=",$PERIODE_INPUTAN_AWAL2.' 00:00:00');
		$this->dbautodebet->where("TNS.D_LASTUPDATE <=",$PERIODE_INPUTAN_AKHIR2.' 23:59:59');
		$this->dbautodebet->where("TNS.N_STSRECORD",$STATUS);
		$this->dbautodebet->where("TNS.S_CABANG",$S_CABANG);
		$query = $this->dbautodebet->get();
		return $query->result();
	}
	
	public function mproses_authorized_edit(){
		//$S_NOREK_UPDATE = $this->input->post('S_NOREK_UPDATE');
		$S_KODE_APP_UPDATE = $this->input->post('S_KODE_APP_UPDATE');
		$S_IDPEL = $this->input->post('S_IDPEL');
		$newS_NEXTPROCESSDATE_UPDATE = $this->input->post('newS_NEXTPROCESSDATE_UPDATE');
		//$S_HPNOTIF_UPDATE = $this->input->post('S_HPNOTIF_UPDATE');
		$N_IDX_KODE_APP = $this->input->post('N_IDX_KODE_APP');
		
		$hapus = $this->input->post('hapus');		
				
		$S_KODE_APP = $this->input->post('S_KODE_APP');		
		//$STATUS_AUTHORIZE = $this->input->post('STATUS_AUTHORIZE');		
		//print_r($newS_NEXTPROCESSDATE_UPDATE);die;
		
		$N_STSRECORD_APPROVE = '7';
		$N_STSRECORD_REJECT = '8';
		$S_USERAUTH = $this->session->userdata('USER_ID');
		$S_TGLAUTH = date('Ymd');
		$S_WAKTUAUTH = gmdate("His", time()+60*60*7);
		$S_LASTUPDATEUSER = $this->session->userdata('USER_ID');
		$D_LASTUPDATE = date('Y-m-d h:i:s');
		$banyak		= count($hapus);
		
		// Ditambahkan untuk revisi history pada perubahan data nasabah
		$S_NOREK_UPDATE = $this->input->post('S_NOREK_UPDATE');
		$NAMA_APP2 = $this->input->post('NAMA_APP2');
		$S_HPNOTIF_UPDATE = $this->input->post('S_HPNOTIF_UPDATE');
		$tglDebetUpdate = $this->input->post('tglDebetUpdate');
		$S_NEXTPROCESSDATE_UPDATE = $this->input->post('S_NEXTPROCESSDATE_UPDATE');
		//$explode = explode("-",$tglDebetUpdate);
		//$tgl = substr($tglDebetUpdate,0,2);
		//$bln = substr($tglDebetUpdate,4,5);
		//$thn = substr($tglDebetUpdate,6,4);
		//$newtglDebetUpdate = $tgl.''.$bln.''.$thn;	
		//print_r($tglDebetUpdate);die;
		for($i=0; $i<$banyak; $i++){
			if($hapus[$i] == '1'){
				//echo"ya";die;
				$data = array (
					'N_STSRECORD' => $N_STSRECORD_APPROVE,
					//'S_KODE_APP' => $S_KODE_APP_UPDATE[$i],
					'S_KODE_APP' => $NAMA_APP2[$i],
					'S_NOREK' => $S_NOREK_UPDATE[$i],
					//'S_NEXTPROCESSDATE' => $newS_NEXTPROCESSDATE_UPDATE[$i],
					'S_NEXTPROCESSDATE' => $S_NEXTPROCESSDATE_UPDATE[$i],
					'S_HPNOTIF' => $S_HPNOTIF_UPDATE[$i],
					
					'S_USERAUTH' => $S_USERAUTH,
					'S_TGLAUTH' => $S_TGLAUTH,
					'S_WAKTUAUTH' => $S_WAKTUAUTH,
					
					'S_LASTUPDATEUSER' => $S_LASTUPDATEUSER,
					'D_LASTUPDATE' => $D_LASTUPDATE
				);
				//print_r($data);die;
				$this->dbautodebet->where('N_IDX_KODE_APP',$N_IDX_KODE_APP[$i]);
				$this->dbautodebet->update('TM_NASABAH',$data);
			}else{
				//echo"tidak";die;
				$data = array (
					'N_STSRECORD' => $N_STSRECORD_REJECT,
					
					'S_USERAUTH' => $S_USERAUTH,
					'S_TGLAUTH' => $S_TGLAUTH,
					'S_WAKTUAUTH' => $S_WAKTUAUTH,
					
					'S_LASTUPDATEUSER' => $S_LASTUPDATEUSER,
					'D_LASTUPDATE' => $D_LASTUPDATE
				);
				//print_r($data);die;
				$this->dbautodebet->where('N_IDX_KODE_APP',$N_IDX_KODE_APP[$i]);
				$this->dbautodebet->update('TM_NASABAH',$data);
				
			}
		}
	}
	
	public function mproses_authorized_hapus(){
		$N_IDX_KODE_APP = $this->input->post('N_IDX_KODE_APP');		
		$hapus = $this->input->post('hapus');		
		$S_IDPEL = $this->input->post('S_IDPEL');		
		
		$S_KODE_APP = $this->input->post('S_KODE_APP');		
		$S_NOREK = $this->input->post('S_NOREK');		
		
		$N_STSRECORD_APPROVE = '9';
		$N_STSRECORD_REJECT = '10';
		$S_USERAUTH = $this->session->userdata('USER_ID');
		$S_TGLAUTH = date('Ymd');
		$S_WAKTUAUTH = gmdate("His", time()+60*60*7);
		$S_LASTUPDATEUSER = $this->session->userdata('USER_ID');
		$D_LASTUPDATE = date('Y-m-d h:i:s');
		//print_r($hapus);die;
		$banyak		= count($hapus);
		for($i=0; $i<$banyak; $i++){
			if($hapus[$i] == '1'){
				$this->dbautodebet->trans_begin();
				
				$this->db->query("
					INSERT INTO [DB_AUTODEBET_BP].[dbo].TM_HAPUS_NASABAH(
					N_IDX_KODE_APP,
					S_KODE_APP,
					S_KODE_APP_UPDATE,
					S_IDPEL,
					S_NOREK,
					
					S_NOREK_UPDATE,
					S_NAMA,
					S_NEXTPROCESSDATE,
					S_HPNOTIF,
					S_HPNOTIF_UPDATE,
					
					N_STSRECORD,
					S_CABANG,
					S_USERINPUT,
					S_TGLINPUT,
					S_WAKTUINPUT,
					
					S_USERAUTH,
					S_TGLAUTH,
					S_WAKTUAUTH,
					S_LASTUPDATEUSER,
					D_LASTUPDATE,
					
					S_KETERANGAN
					)
					
					SELECT
					N_IDX_KODE_APP,
					S_KODE_APP,
					S_KODE_APP_UPDATE,
					S_IDPEL,
					S_NOREK,
					
					S_NOREK_UPDATE,
					S_NAMA,
					S_NEXTPROCESSDATE,
					S_HPNOTIF,
					S_HPNOTIF_UPDATE,
					
					9,
					S_CABANG,
					S_USERINPUT,
					S_TGLINPUT,
					S_WAKTUINPUT,
					
					S_USERAUTH,
					S_TGLAUTH,
					S_WAKTUAUTH,
					S_LASTUPDATEUSER,
					'".$D_LASTUPDATE."',
					
					S_KETERANGAN
					
					FROM
					[DB_AUTODEBET_BP].[dbo].TM_NASABAH
					
					WHERE
					
					N_IDX_KODE_APP ='".$N_IDX_KODE_APP[$i]."'
					
				");
				
				$this->db->query("delete from [DB_AUTODEBET_BP].[dbo].TM_NASABAH WHERE N_IDX_KODE_APP ='".$N_IDX_KODE_APP[$i]."'");
				
				if ($this->db->trans_status() === FALSE){
					$this->db->trans_rollback();
				}
				else
				{
					$this->db->trans_commit();
				}
				
			}else{
				$data = array (
					//'S_IDPEL' => $S_IDPEL[$i],
					'N_STSRECORD' => $N_STSRECORD_REJECT,
					'S_USERAUTH' => $S_USERAUTH,
					'S_TGLAUTH' => $S_TGLAUTH,
					'S_WAKTUAUTH' => $S_WAKTUAUTH,
					
					'S_LASTUPDATEUSER' => $S_LASTUPDATEUSER,
					'D_LASTUPDATE' => $D_LASTUPDATE
				);
				//print_r($data);die;
				$this->dbautodebet->where('N_IDX_KODE_APP',$N_IDX_KODE_APP[$i]);
				//$this->dbautodebet->where('S_IDPEL',$S_IDPEL[$i]);
				//$this->dbautodebet->where('S_NOREK',$S_NOREK[$i]);
				$this->dbautodebet->update('TM_NASABAH',$data);
			}
		}
	}
	
	public function mproses_authorized_hapus_20160218(){
		$N_IDX_KODE_APP = $this->input->post('N_IDX_KODE_APP');		
		$hapus = $this->input->post('hapus');		
		$S_IDPEL = $this->input->post('S_IDPEL');		
		
		$S_KODE_APP = $this->input->post('S_KODE_APP');		
		$S_NOREK = $this->input->post('S_NOREK');		
		
		$N_STSRECORD_APPROVE = '9';
		$N_STSRECORD_REJECT = '10';
		$S_USERAUTH = $this->session->userdata('USER_ID');
		$S_TGLAUTH = date('Ymd');
		$S_WAKTUAUTH = gmdate("His", time()+60*60*7);
		$S_LASTUPDATEUSER = $this->session->userdata('USER_ID');
		$D_LASTUPDATE = date('Y-m-d h:i:s');
		//print_r($S_IDPEL);die;
		$banyak		= count($hapus);
		for($i=0; $i<$banyak; $i++){
			if($hapus[$i] == '1'){
				$data = array (
					//'S_IDPEL' => $S_IDPEL[$i],
					'N_STSRECORD' => $N_STSRECORD_APPROVE,
					'S_USERAUTH' => $S_USERAUTH,
					'S_TGLAUTH' => $S_TGLAUTH,
					'S_WAKTUAUTH' => $S_WAKTUAUTH,
					
					'S_LASTUPDATEUSER' => $S_LASTUPDATEUSER,
					'D_LASTUPDATE' => $D_LASTUPDATE
				);
				//print_r($data);die;
				$this->dbautodebet->where('N_IDX_KODE_APP',$N_IDX_KODE_APP[$i]);
				//$this->dbautodebet->where('S_IDPEL',$S_IDPEL[$i]);
				//$this->dbautodebet->where('S_NOREK',$S_NOREK[$i]);
				$this->dbautodebet->update('TM_NASABAH',$data);
			}else{
				$data = array (
					//'S_IDPEL' => $S_IDPEL[$i],
					'N_STSRECORD' => $N_STSRECORD_REJECT,
					'S_USERAUTH' => $S_USERAUTH,
					'S_TGLAUTH' => $S_TGLAUTH,
					'S_WAKTUAUTH' => $S_WAKTUAUTH,
					
					'S_LASTUPDATEUSER' => $S_LASTUPDATEUSER,
					'D_LASTUPDATE' => $D_LASTUPDATE
				);
				//print_r($data);die;
				$this->dbautodebet->where('N_IDX_KODE_APP',$N_IDX_KODE_APP[$i]);
				//$this->dbautodebet->where('S_IDPEL',$S_IDPEL[$i]);
				//$this->dbautodebet->where('S_NOREK',$S_NOREK[$i]);
				$this->dbautodebet->update('TM_NASABAH',$data);
			}
		}
	}

	public function mproses_authorized_input(){
		//echo"nyampe";die;
		$hapus = $this->input->post('hapus');		
		
		$S_IDPEL = $this->input->post('S_IDPEL');		
		//$hideS_IDPEL = substr($S_IDPEL,0,3);		
		
		$S_KODE_APP = $this->input->post('S_KODE_APP');		
		$S_NOREK = $this->input->post('S_NOREK');		
		$S_NO_TELP = $this->input->post('S_NO_TELP');		
		$S_USERKEY = $this->input->post('S_USERKEY');		
		
		$N_STSRECORD_APPROVE = '2';
		$N_STSRECORD_REJECT = '11';
		$S_USERAUTH = $this->session->userdata('USER_ID');
		$S_TGLAUTH = date('Ymd');
		$S_WAKTUAUTH = gmdate("His", time()+60*60*7);
		$S_LASTUPDATEUSER = $this->session->userdata('USER_ID');
		$D_LASTUPDATE = date('Y-m-d h:i:s');
		
		$banyak		= count($hapus);
		// Parameter untuk buat sms notfikasi jika pendaftaran di approval
		$S_RESPONSECODE = "00";
		//$S_TRANS_ID = "1111";
		$S_MTI = "0200";
		$BIT3 = "182000";
		$BIT4 = "000000000500";
		$BIT7 = date('Ymd');
		$BIT12 = date('his');
		$BIT13 = date('md');
		$BIT15 = date('md');
		$BIT18 = "6010";
		$BIT32 = "506";
		$BIT49 = "333";
		$N_STATUS_DATA = "1";
		$S_YEAR = date('Y');
		$S_MONTH = date('m');
		$S_TGL_TRANS = date('Ymd');
		$S_TIME_TRANS = gmdate("His", time()+60*60*7);
		// end Parameter untuk buat sms notfikasi jika pendaftaran di approval
		
		for($i=0; $i<$banyak; $i++){
		//echo"ke sini";die;
			if($hapus[$i] == '1'){
				//$this->dbautodebet->trans_start();
			
				$data = array (
					'N_STSRECORD' => $N_STSRECORD_APPROVE,
					'S_USERAUTH' => $S_USERAUTH,
					'S_TGLAUTH' => $S_TGLAUTH,
					'S_WAKTUAUTH' => $S_WAKTUAUTH,
					
					'S_LASTUPDATEUSER' => $S_LASTUPDATEUSER,
					'D_LASTUPDATE' => $D_LASTUPDATE
				);
				$this->dbautodebet->where('S_IDPEL',$S_IDPEL[$i]);
				$this->dbautodebet->where('S_NOREK',$S_NOREK[$i]);
				$this->dbautodebet->update('TM_NASABAH',$data);
				
				// Jika pendaftaran di Approval maka generate sms pemberitahuan untuk dikirimkan 
				$this->dbautodebet->select("*");
				$this->dbautodebet->from("TS_SMS");
				$this->dbautodebet->where("S_JENIS_SMS","APPROVAL_DAFTAR");
				$query = $this->dbautodebet->get();
				foreach ($query->result() as $list){
				   $S_JENIS_SMS = $list->S_JENIS_SMS;
				   $S_KATA1 = $list->S_KATA1;
				   $S_KATA2 = $list->S_KATA2;
				   $S_KATA3 = $list->S_KATA3;
				   $S_KATA4 = $list->S_KATA4;  
				}
				
				$insertSMS = array(
					//'S_IDPEL'=>$S_IDPEL[$i],
					'S_TRANS_ID'=>$S_IDPEL[$i],
					'S_USERKEY'=>$S_USERKEY[$i],
					'S_NO_TELP'=>$S_NO_TELP[$i],
					//'S_RESPONSECODE'=>$S_RESPONSECODE,
					//'S_MESSAGE'=>$S_KATA1." ".$S_KATA2." ".$S_KATA3." ".$S_KATA4." "." xxx".substr($S_IDPEL[$i],-3),
					'S_MESSAGE'=>$S_KATA1." ".$S_KATA2." ".$S_KATA3." ".$S_KATA4." ".$S_IDPEL[$i],
					//'S_TRANS_ID'=>$S_TRANS_ID,
					'S_MTI'=>$S_MTI,
					'BIT3'=>$BIT3,
					'BIT4'=>$BIT4,
					'BIT7'=>$BIT7,
					'BIT12'=>$BIT12,
					'BIT13'=>$BIT13,
					'BIT15'=>$BIT15,
					'BIT18'=>$BIT18,
					'BIT32'=>$BIT32,
					//'BIT48'=>$S_KATA1." ".$S_KATA2." ".$S_KATA3." ".$S_KATA4." "." xxx".substr($S_IDPEL[$i],-3),
					'BIT48'=>$S_KATA1." ".$S_KATA2." ".$S_KATA3." ".$S_KATA4." ".$S_IDPEL[$i],
					'BIT49'=>$BIT49,
					'N_STATUS_DATA'=>$N_STATUS_DATA,
					//'S_YEAR'=>$S_YEAR,
					//'S_MONTH'=>$S_MONTH,
					'S_TGL_TRANS'=>$S_MONTH,
					'S_TIME_TRANS'=>$S_MONTH
					
				);
				$this->dbsms->insert("TT_SMS",$insertSMS);
				//print_r($insertSMS);die;
				//$this->db->trans_complete();
			}else{
				$this->dbautodebet->trans_begin();
				
				$this->db->query("
					INSERT INTO [DB_AUTODEBET_BP].[dbo].TM_HAPUS_NASABAH(
					N_IDX_KODE_APP,
					S_KODE_APP,
					S_KODE_APP_UPDATE,
					S_IDPEL,
					S_NOREK,
					
					S_NOREK_UPDATE,
					S_NAMA,
					S_NEXTPROCESSDATE,
					S_HPNOTIF,
					S_HPNOTIF_UPDATE,
					
					N_STSRECORD,
					S_CABANG,
					S_USERINPUT,
					S_TGLINPUT,
					S_WAKTUINPUT,
					
					S_USERAUTH,
					S_TGLAUTH,
					S_WAKTUAUTH,
					S_LASTUPDATEUSER,
					D_LASTUPDATE,
					
					S_KETERANGAN
					)
					
					SELECT
					N_IDX_KODE_APP,
					S_KODE_APP,
					S_KODE_APP_UPDATE,
					S_IDPEL,
					S_NOREK,
					
					S_NOREK_UPDATE,
					S_NAMA,
					S_NEXTPROCESSDATE,
					S_HPNOTIF,
					S_HPNOTIF_UPDATE,
					
					9,
					S_CABANG,
					S_USERINPUT,
					S_TGLINPUT,
					S_WAKTUINPUT,
					
					S_USERAUTH,
					S_TGLAUTH,
					S_WAKTUAUTH,
					S_LASTUPDATEUSER,
					'".$D_LASTUPDATE."',
					
					S_KETERANGAN
					
					FROM
					[DB_AUTODEBET_BP].[dbo].TM_NASABAH
					
					WHERE
					
					S_IDPEL ='".$S_IDPEL[$i]."'
					
				");
				
				$this->db->query("delete from [DB_AUTODEBET_BP].[dbo].TM_NASABAH WHERE S_IDPEL ='".$S_IDPEL[$i]."'");
				
				if ($this->db->trans_status() === FALSE){
					$this->db->trans_rollback();
				}
				else
				{
					$this->db->trans_commit();
				}
			/*
				//echo"ke sini2";die;
				$data = array (
					'N_STSRECORD' => $N_STSRECORD_REJECT,
					'S_USERAUTH' => $S_USERAUTH,
					'S_TGLAUTH' => $S_TGLAUTH,
					'S_WAKTUAUTH' => $S_WAKTUAUTH,
					'S_IDPEL' => $S_IDPEL[$i]."011",
					
					'S_LASTUPDATEUSER' => $S_LASTUPDATEUSER,
					'D_LASTUPDATE' => $D_LASTUPDATE
				);
				$this->dbautodebet->where('S_IDPEL',$S_IDPEL[$i]);
				$this->dbautodebet->where('S_NOREK',$S_NOREK[$i]);
				$this->dbautodebet->update('TM_NASABAH',$data);
			*/
			}
		}
	}
	
	public function mgetCabang(){
		$this->dbuser->SELECT("*");
		$this->dbuser->from("tbl_mst_branchbsmi tmb");
		$query = $this->dbuser->get();
		return $query->result();
	}
	
	public function mload_cabang($BRANCHBSMI_IDX){
		$this->dbuser->SELECT("BRANCHBSMI_NAME");
		$this->dbuser->from("tbl_mst_branchbsmi");
		$this->dbuser->where("BRANCHBSMI_ID",$BRANCHBSMI_IDX);
		$query = $this->dbuser->get();
		return $query->result();
	}
	
	public function mload_cabang2($BRANCHBSMI_IDX){
		$this->dbuser->SELECT("BRANCHBSMI_NAME");
		$this->dbuser->from("tbl_mst_branchbsmi");
		$this->dbuser->where("BRANCHBSMI_ID",$BRANCHBSMI_IDX);
		$query = $this->dbuser->get();
		return $query->result();
	}
	
	public function mdata_report_cabang(){
		$BRANCHBSMI_IDX = $this->input->post('BRANCHBSMI_IDX');
		$PERIODE_INPUTAN_AWAL = $this->input->post('PERIODE_INPUTAN_AWAL');
		$explodePERIODE_INPUTAN_AWAL = explode("-",$PERIODE_INPUTAN_AWAL);
		$PERIODE_INPUTAN_AWAL2 = $explodePERIODE_INPUTAN_AWAL[2].$explodePERIODE_INPUTAN_AWAL[1].$explodePERIODE_INPUTAN_AWAL[0];
		
		$PERIODE_INPUTAN_AKHIR = $this->input->post('PERIODE_INPUTAN_AKHIR');
		$explodePERIODE_INPUTAN_AKHIR= explode("-",$PERIODE_INPUTAN_AKHIR);
		$PERIODE_INPUTAN_AKHIR2 = $explodePERIODE_INPUTAN_AKHIR[2].$explodePERIODE_INPUTAN_AKHIR[1].$explodePERIODE_INPUTAN_AKHIR[0];

		$this->dbautodebet->SELECT("
		TMN.S_TGLINPUT,
		TMN.S_NOREK,
		TMN.S_NAMA,
		PA.Nama_App,
		TTT.S_IDPEL,
		TTT.S_TGLPROSES,
		TTT.S_RRN,
		CASE 
		WHEN TTT.S_RESPONSECODE ='00' THEN 'SUKSES'
		ELSE 'GAGAL'
		END AS STATUSNYA
		");
		$this->dbautodebet->from("TT_TRANSAUTODEBET TTT");
		$this->dbautodebet->join("TM_NASABAH TMN","TMN.S_IDPEL = TTT.S_IDPEL");
		$this->dbautodebet->join("[DB_EPAYMENT].[dbo].[Parm_App] PA","PA.kode_app =TTT.S_KODE_APP");
		
		$this->dbautodebet->where("TMN.S_CABANG",$BRANCHBSMI_IDX);
		$this->dbautodebet->where("TTT.S_TGLPROSES >=",$PERIODE_INPUTAN_AWAL2);
		$this->dbautodebet->where("TTT.S_TGLPROSES <=",$PERIODE_INPUTAN_AKHIR2);
		$query = $this->dbautodebet->get();
		return $query->result();
	}
	
	public function mdata_report_inputan(){
		//$STATUS = array('1','5');
		// Diubah 20151105
		//$STATUS = array('2','3','4');
		$STATUS = array('2','3','4','5');
		$NO_IN_STATUS = array('99');
		//$STATUS = array('1','2','3','4');
		$BRANCHBSMI_IDX = $this->input->post('BRANCHBSMI_IDX');
		$PERIODE_INPUTAN_AWAL = $this->input->post('PERIODE_INPUTAN_AWAL');
		$explodePERIODE_INPUTAN_AWAL = explode("-",$PERIODE_INPUTAN_AWAL);
		$PERIODE_INPUTAN_AWAL2 = $explodePERIODE_INPUTAN_AWAL[2].$explodePERIODE_INPUTAN_AWAL[1].$explodePERIODE_INPUTAN_AWAL[0];
		
		$PERIODE_INPUTAN_AKHIR = $this->input->post('PERIODE_INPUTAN_AKHIR');
		$explodePERIODE_INPUTAN_AKHIR= explode("-",$PERIODE_INPUTAN_AKHIR);
		$PERIODE_INPUTAN_AKHIR2 = $explodePERIODE_INPUTAN_AKHIR[2].$explodePERIODE_INPUTAN_AKHIR[1].$explodePERIODE_INPUTAN_AKHIR[0];
		
		//$STATUS = $this->input->post('STATUS');
		
		$this->dbautodebet->SELECT("
		TNS.N_IDX_KODE_APP,
		TNS.S_NOREK,
		TNS.S_NAMA,
		TNS.S_KODE_APP,
		TNS.S_IDPEL,
		TNS.S_NEXTPROCESSDATE,
		TNS.N_STSRECORD,
		TNS.S_TGLINPUT,
		TNS.S_HPNOTIF,
		TNS.S_CABANG,
		TNS.D_LASTUPDATE,
		TSM.S_KETERANGAN,
		TSM.S_ALIAS,
		TSM.N_KODE_STATUS,
		PA.NAMA_APP
		");
		$this->dbautodebet->from("TM_NASABAH TNS");
		$this->dbautodebet->join("[DB_EPAYMENT].[dbo].[Parm_App] PA","PA.kode_app = TNS.S_KODE_APP");
		$this->dbautodebet->join("TM_STATUS_NASABAH TSM","TSM.N_KODE_STATUS = TNS.N_STSRECORD");
		$this->dbautodebet->where("TNS.S_CABANG",$BRANCHBSMI_IDX);
		$this->dbautodebet->where("TNS.S_TGLINPUT >=",$PERIODE_INPUTAN_AWAL2);
		$this->dbautodebet->where("TNS.S_TGLINPUT <=",$PERIODE_INPUTAN_AKHIR2);
		$this->dbautodebet->where_not_in("TNS.N_STSRECORD",$NO_IN_STATUS);
		$query = $this->dbautodebet->get();
		//print_r($query);
		return $query->result();
	}
	
	public function mdata_report_inputan_deleted(){
		//$STATUS = array('1','5');
		// Diubah 20151105
		//$STATUS = array('2','3','4');
		$STATUS = array('2','3','4','5');
		$NO_IN_STATUS = array('99');
		//$STATUS = array('1','2','3','4');
		$BRANCHBSMI_IDX = $this->input->post('BRANCHBSMI_IDX');
		$PERIODE_INPUTAN_AWAL = $this->input->post('PERIODE_INPUTAN_AWAL');
		$explodePERIODE_INPUTAN_AWAL = explode("-",$PERIODE_INPUTAN_AWAL);
		$PERIODE_INPUTAN_AWAL2 = $explodePERIODE_INPUTAN_AWAL[2].$explodePERIODE_INPUTAN_AWAL[1].$explodePERIODE_INPUTAN_AWAL[0];
		
		$PERIODE_INPUTAN_AKHIR = $this->input->post('PERIODE_INPUTAN_AKHIR');
		$explodePERIODE_INPUTAN_AKHIR= explode("-",$PERIODE_INPUTAN_AKHIR);
		$PERIODE_INPUTAN_AKHIR2 = $explodePERIODE_INPUTAN_AKHIR[2].$explodePERIODE_INPUTAN_AKHIR[1].$explodePERIODE_INPUTAN_AKHIR[0];
		
		//$STATUS = $this->input->post('STATUS');
		
		$this->dbautodebet->SELECT("
		TNS.N_IDX_KODE_APP,
		TNS.S_NOREK,
		TNS.S_NAMA,
		TNS.S_KODE_APP,
		TNS.S_IDPEL,
		TNS.S_NEXTPROCESSDATE,
		TNS.N_STSRECORD,
		TNS.S_TGLINPUT,
		TNS.S_HPNOTIF,
		TNS.S_CABANG,
		TNS.D_LASTUPDATE,
		TSM.S_KETERANGAN,
		TSM.S_ALIAS,
		TSM.N_KODE_STATUS,
		PA.NAMA_APP
		");
		$this->dbautodebet->from("TM_HAPUS_NASABAH TNS");
		$this->dbautodebet->join("[DB_EPAYMENT].[dbo].[Parm_App] PA","PA.kode_app = TNS.S_KODE_APP");
		$this->dbautodebet->join("TM_STATUS_NASABAH TSM","TSM.N_KODE_STATUS = TNS.N_STSRECORD");
		$this->dbautodebet->where("TNS.S_CABANG",$BRANCHBSMI_IDX);
		$this->dbautodebet->where("TNS.S_TGLINPUT >=",$PERIODE_INPUTAN_AWAL2);
		$this->dbautodebet->where("TNS.S_TGLINPUT <=",$PERIODE_INPUTAN_AKHIR2);
		$this->dbautodebet->where_not_in("TNS.N_STSRECORD",$NO_IN_STATUS);
		$query = $this->dbautodebet->get();
		//print_r($query);
		return $query->result();
	}
	
	public function mdownload_report_cabang($BRANCHBSMI_IDX,$PERIODE_INPUTAN_AWAL,$PERIODE_INPUTAN_AKHIR){
		//$BRANCHBSMI_IDX = $this->input->post('BRANCHBSMI_IDX');
		//$PERIODE_INPUTAN_AWAL = $this->input->post('PERIODE_INPUTAN_AWAL');
		$explodePERIODE_INPUTAN_AWAL = explode("-",$PERIODE_INPUTAN_AWAL);
		$PERIODE_INPUTAN_AWAL2 = $explodePERIODE_INPUTAN_AWAL[2].$explodePERIODE_INPUTAN_AWAL[1].$explodePERIODE_INPUTAN_AWAL[0];
		
		//$PERIODE_INPUTAN_AKHIR = $this->input->post('PERIODE_INPUTAN_AKHIR');
		$explodePERIODE_INPUTAN_AKHIR= explode("-",$PERIODE_INPUTAN_AKHIR);
		$PERIODE_INPUTAN_AKHIR2 = $explodePERIODE_INPUTAN_AKHIR[2].$explodePERIODE_INPUTAN_AKHIR[1].$explodePERIODE_INPUTAN_AKHIR[0];
		
		//$STATUS = $this->input->post('STATUS');
		
		$this->dbautodebet->SELECT("
		TMN.S_TGLINPUT,
		TMN.S_NOREK,
		TMN.S_NAMA,
		PA.Nama_App,
		TTT.S_IDPEL,
		TTT.S_TGLPROSES,
		TTT.S_RRN,
		CASE 
		WHEN TTT.S_RESPONSECODE ='00' THEN 'SUKSES'
		ELSE 'GAGAL'
		END AS STATUSNYA
		");
		$this->dbautodebet->from("TT_TRANSAUTODEBET TTT");
		$this->dbautodebet->join("TM_NASABAH TMN","TMN.S_IDPEL = TTT.S_IDPEL");
		$this->dbautodebet->join("[DB_EPAYMENT].[dbo].[Parm_App] PA","PA.kode_app =TTT.S_KODE_APP");
		
		$this->dbautodebet->where("TMN.S_CABANG",$BRANCHBSMI_IDX);
		$this->dbautodebet->where("TTT.S_TGLPROSES >=",$PERIODE_INPUTAN_AWAL2);
		$this->dbautodebet->where("TTT.S_TGLPROSES <=",$PERIODE_INPUTAN_AKHIR2);
		$query = $this->dbautodebet->get();
		return $query->result();
	}
	
	public function mdownload_report_inputan($BRANCHBSMI_IDX,$PERIODE_INPUTAN_AWAL,$PERIODE_INPUTAN_AKHIR){
		//$STATUS = array('2','3','4');
		// Diubah 20151105
		$STATUS = array('2','3','4','5');
		//$STATUS = array('1','5');
		//$STATUS = array('1','2','3','4');
		//$BRANCHBSMI_IDX = $this->input->post('BRANCHBSMI_IDX');
		//$PERIODE_INPUTAN_AWAL = $this->input->post('PERIODE_INPUTAN_AWAL');
		$explodePERIODE_INPUTAN_AWAL = explode("-",$PERIODE_INPUTAN_AWAL);
		$PERIODE_INPUTAN_AWAL2 = $explodePERIODE_INPUTAN_AWAL[2].$explodePERIODE_INPUTAN_AWAL[1].$explodePERIODE_INPUTAN_AWAL[0];
		
		//$PERIODE_INPUTAN_AKHIR = $this->input->post('PERIODE_INPUTAN_AKHIR');
		$explodePERIODE_INPUTAN_AKHIR= explode("-",$PERIODE_INPUTAN_AKHIR);
		$PERIODE_INPUTAN_AKHIR2 = $explodePERIODE_INPUTAN_AKHIR[2].$explodePERIODE_INPUTAN_AKHIR[1].$explodePERIODE_INPUTAN_AKHIR[0];
		
		//$STATUS = $this->input->post('STATUS');
		
		$this->dbautodebet->SELECT("
		TNS.N_IDX_KODE_APP,
		TNS.S_NOREK,
		TNS.S_NAMA,
		TNS.S_KODE_APP,
		TNS.S_IDPEL,
		TNS.S_NEXTPROCESSDATE,
		TNS.N_STSRECORD,
		TNS.S_TGLINPUT,
		TNS.S_HPNOTIF,
		TNS.S_CABANG,
		TNS.D_LASTUPDATE,
		TSM.S_ALIAS,
		PA.NAMA_APP
		");
		$this->dbautodebet->from("TM_NASABAH TNS");
		$this->dbautodebet->join("[DB_EPAYMENT].[dbo].[Parm_App] PA","PA.kode_app = TNS.S_KODE_APP");
		$this->dbautodebet->join("TM_STATUS_NASABAH TSM","TSM.N_KODE_STATUS = TNS.N_STSRECORD");
		$this->dbautodebet->where("TNS.S_CABANG",$BRANCHBSMI_IDX);
		$this->dbautodebet->where("TNS.S_TGLINPUT >=",$PERIODE_INPUTAN_AWAL2);
		$this->dbautodebet->where("TNS.S_TGLINPUT <=",$PERIODE_INPUTAN_AKHIR2);
		//$this->dbautodebet->where_in("TNS.N_STSRECORD",$STATUS);
		$query = $this->dbautodebet->get();
		return $query->result();
	}
	
	public function mdownload_report_inputan_deleted($BRANCHBSMI_IDX,$PERIODE_INPUTAN_AWAL,$PERIODE_INPUTAN_AKHIR){
		//$STATUS = array('2','3','4');
		// Diubah 20151105
		$STATUS = array('2','3','4','5');
		//$STATUS = array('1','5');
		//$STATUS = array('1','2','3','4');
		//$BRANCHBSMI_IDX = $this->input->post('BRANCHBSMI_IDX');
		//$PERIODE_INPUTAN_AWAL = $this->input->post('PERIODE_INPUTAN_AWAL');
		$explodePERIODE_INPUTAN_AWAL = explode("-",$PERIODE_INPUTAN_AWAL);
		$PERIODE_INPUTAN_AWAL2 = $explodePERIODE_INPUTAN_AWAL[2].$explodePERIODE_INPUTAN_AWAL[1].$explodePERIODE_INPUTAN_AWAL[0];
		
		//$PERIODE_INPUTAN_AKHIR = $this->input->post('PERIODE_INPUTAN_AKHIR');
		$explodePERIODE_INPUTAN_AKHIR= explode("-",$PERIODE_INPUTAN_AKHIR);
		$PERIODE_INPUTAN_AKHIR2 = $explodePERIODE_INPUTAN_AKHIR[2].$explodePERIODE_INPUTAN_AKHIR[1].$explodePERIODE_INPUTAN_AKHIR[0];
		
		//$STATUS = $this->input->post('STATUS');
		
		$this->dbautodebet->SELECT("
		TNS.N_IDX_KODE_APP,
		TNS.S_NOREK,
		TNS.S_NAMA,
		TNS.S_KODE_APP,
		TNS.S_IDPEL,
		TNS.S_NEXTPROCESSDATE,
		TNS.N_STSRECORD,
		TNS.S_TGLINPUT,
		TNS.S_HPNOTIF,
		TNS.S_CABANG,
		TNS.D_LASTUPDATE,
		TSM.S_ALIAS,
		PA.NAMA_APP
		");
		$this->dbautodebet->from("TM_HAPUS_NASABAH TNS");
		$this->dbautodebet->join("[DB_EPAYMENT].[dbo].[Parm_App] PA","PA.kode_app = TNS.S_KODE_APP");
		$this->dbautodebet->join("TM_STATUS_NASABAH TSM","TSM.N_KODE_STATUS = TNS.N_STSRECORD");
		$this->dbautodebet->where("TNS.S_CABANG",$BRANCHBSMI_IDX);
		$this->dbautodebet->where("TNS.S_TGLINPUT >=",$PERIODE_INPUTAN_AWAL2);
		$this->dbautodebet->where("TNS.S_TGLINPUT <=",$PERIODE_INPUTAN_AKHIR2);
		//$this->dbautodebet->where_in("TNS.N_STSRECORD",$STATUS);
		$query = $this->dbautodebet->get();
		return $query->result();
	}
	
	public function mdata_report_nasabah(){
		$S_CABANG = $this->session->userdata('BRANCHBSMI_ID');	
		$arrayN_STSRECORD = array('1','5','6');
		$ID_PELANGGAN = $this->input->post('ID_PELANGGAN');
		$PERIODE_INPUTAN_AWAL = $this->input->post('PERIODE_INPUTAN_AWAL');
		$explodePERIODE_INPUTAN_AWAL = explode("-",$PERIODE_INPUTAN_AWAL);
		$PERIODE_INPUTAN_AWAL2 = $explodePERIODE_INPUTAN_AWAL[2].$explodePERIODE_INPUTAN_AWAL[1].$explodePERIODE_INPUTAN_AWAL[0];
		
		$PERIODE_INPUTAN_AKHIR = $this->input->post('PERIODE_INPUTAN_AKHIR');
		$explodePERIODE_INPUTAN_AKHIR= explode("-",$PERIODE_INPUTAN_AKHIR);
		$PERIODE_INPUTAN_AKHIR2 = $explodePERIODE_INPUTAN_AKHIR[2].$explodePERIODE_INPUTAN_AKHIR[1].$explodePERIODE_INPUTAN_AKHIR[0];
		
		$this->dbautodebet->SELECT("
		TTT.S_TGLPROSES,
		TTT.S_RESPONSECODE,
		CASE WHEN TTT.S_RESPONSECODE ='00' THEN 'SUKSES'
		ELSE 'GAGAL'
		END AS STATUSNYA,
		TNS.N_IDX_KODE_APP,
		TNS.S_NOREK,
		TNS.S_NAMA,
		TNS.S_KODE_APP,
		TNS.S_IDPEL,
		TNS.S_NEXTPROCESSDATE,
		TNS.N_STSRECORD,
		TNS.S_TGLINPUT,
		TNS.S_HPNOTIF,
		TNS.S_CABANG,
		TSM.S_KETERANGAN,
		PA.NAMA_APP,
		TMB.BRANCHBSMI_NAME,
		TTT.N_AMOUNT,
		TTT.S_RRN
		");
		$this->dbautodebet->from("TM_NASABAH TNS");
		$this->dbautodebet->join("[DB_EPAYMENT].[dbo].[Parm_App] PA","PA.kode_app = TNS.S_KODE_APP");
		$this->dbautodebet->join("[USERMASTER].[dbo].[tbl_mst_branchbsmi] TMB","TMB.BRANCHBSMI_ID = TNS.S_CABANG");
		$this->dbautodebet->join("TM_STATUS_NASABAH TSM","TSM.N_KODE_STATUS = TNS.N_STSRECORD");
		$this->dbautodebet->join("TT_TRANSAUTODEBET TTT","TTT.S_IDPEL = TNS.S_IDPEL");
		$this->dbautodebet->where_not_in('N_STSRECORD', $arrayN_STSRECORD);
		$this->dbautodebet->where("TNS.S_IDPEL",$ID_PELANGGAN);
		$this->dbautodebet->where("TNS.S_CABANG",$S_CABANG);
		$this->dbautodebet->where("TTT.S_TGLPROSES >=",$PERIODE_INPUTAN_AWAL2);
		$this->dbautodebet->where("TTT.S_TGLPROSES <=",$PERIODE_INPUTAN_AKHIR2);
		$query = $this->dbautodebet->get();
		return $query->result();
	}
	
	public function mpdf_report_nasabah($N_IDX_KODE_APP,$S_RESPONSECODE){
		$arrayN_STSRECORD = array('1','5','6');
		
		$this->dbautodebet->SELECT("
		TTT.S_TGLPROSES,
		TNS.N_IDX_KODE_APP,
		TNS.S_NOREK,
		TNS.S_NAMA,
		TNS.S_KODE_APP,
		TNS.S_IDPEL,
		TNS.S_NEXTPROCESSDATE,
		TNS.N_STSRECORD,
		TNS.S_TGLINPUT,
		TNS.S_HPNOTIF,
		TNS.S_CABANG,
		TSM.S_KETERANGAN,
		PA.NAMA_APP,
		TMB.BRANCHBSMI_NAME,
		TTT.N_AMOUNT,
		TTT.S_RRN
		");
		$this->dbautodebet->from("TM_NASABAH TNS");
		$this->dbautodebet->join("[DB_EPAYMENT].[dbo].[Parm_App] PA","PA.kode_app = TNS.S_KODE_APP");
		$this->dbautodebet->join("[USERMASTER].[dbo].[tbl_mst_branchbsmi] TMB","TMB.BRANCHBSMI_ID = TNS.S_CABANG");
		$this->dbautodebet->join("TM_STATUS_NASABAH TSM","TSM.N_KODE_STATUS = TNS.N_STSRECORD");
		$this->dbautodebet->join("TT_TRANSAUTODEBET TTT","TTT.S_IDPEL = TNS.S_IDPEL");
		$this->dbautodebet->where_not_in('N_STSRECORD', $arrayN_STSRECORD);
		$this->dbautodebet->where("TNS.N_IDX_KODE_APP",$N_IDX_KODE_APP);
		$this->dbautodebet->where("TTT.S_RESPONSECODE",$S_RESPONSECODE);
		$query = $this->dbautodebet->get();
		return $query->result();
	}
	
	public function mdata_gagal_debet(){
		$PERIODE_INPUTAN_AWAL = $this->input->post('PERIODE_INPUTAN_AWAL');
		$BRANCHBSMI_IDX = $this->input->post('BRANCHBSMI_IDX');
		$GAGAL_DEBET = $this->input->post('GAGAL_DEBET');
		$S_RESPONSECODE = array('00');
		$newPeriodDate = explode(" ",$PERIODE_INPUTAN_AWAL);
		
		if($newPeriodDate[0] == "January"){
			$month = "01";
		}else if($newPeriodDate[0] == "February"){
			$month = "02";
		}else if($newPeriodDate[0] == "March"){
			$month = "03";
		}else if($newPeriodDate[0] == "April"){
			$month = "04";
		}else if($newPeriodDate[0] == "May"){
			$month = "05";
		}else if($newPeriodDate[0] == "June"){
			$month = "06";
		}else if($newPeriodDate[0] == "July"){
			$month = "07";
		}else if($newPeriodDate[0] == "August"){
			$month = "08";
		}else if($newPeriodDate[0] == "September"){
			$month = "09";
		}else if($newPeriodDate[0] == "October"){
			$month = "10";
		}else if($newPeriodDate[0] == "November"){
			$month = "11";
		}else{
			$month = "12";
		}
		
		$S_PERIODE = $newPeriodDate[1].$month;
		
		//print_r($S_PERIODE);die;
			$this->dbautodebet->SELECT("
			TMN.S_TGLINPUT,
			TMN.S_NOREK,
			TMN.S_NAMA,
			PA.Nama_App,
			TTT.S_IDPEL,
			count(TTT.S_IDPEL) as jumlah,
			TMN.S_CABANG
			");
			$this->dbautodebet->from("TT_TRANSAUTODEBET TTT");
			$this->dbautodebet->join("TM_NASABAH TMN","TMN.S_IDPEL = TTT.S_IDPEL");
			$this->dbautodebet->join("[DB_EPAYMENT].[dbo].[Parm_App] PA","PA.kode_app =TTT.S_KODE_APP");
			
			$this->dbautodebet->where("TMN.S_CABANG",$BRANCHBSMI_IDX);
			$this->dbautodebet->where_not_in("TTT.S_RESPONSECODE",$S_RESPONSECODE);
			$this->dbautodebet->where("SUBSTRING(TTT.S_PERIODE,0,7)",$S_PERIODE);
			$this->dbautodebet->group_by("
			TMN.S_TGLINPUT,
			TMN.S_NOREK,
			TMN.S_NAMA,
			PA.Nama_App,
			TTT.S_IDPEL,
			TMN.S_CABANG
			");
			if($GAGAL_DEBET == '1'){
				$this->dbautodebet->having("count (TTT.S_IDPEL) >= $GAGAL_DEBET");
			}else{
				$this->dbautodebet->having("count (TTT.S_IDPEL) >= $GAGAL_DEBET");
			}
			$query = $this->dbautodebet->get();
			return $query->result();
	}
	
	public function mdownload_group_report_gagal_debet($BRANCHBSMI_IDX,$S_RESPONSECODE,$S_PERIODE,$GAGAL_DEBET){

		//print_r($S_PERIODE);die;
			$this->dbautodebet->SELECT("
			TMN.S_TGLINPUT,
			TMN.S_NOREK,
			TMN.S_NAMA,
			PA.Nama_App,
			TTT.S_IDPEL,
			count(TTT.S_IDPEL) as jumlah,
			TMN.S_CABANG
			");
			$this->dbautodebet->from("TT_TRANSAUTODEBET TTT");
			$this->dbautodebet->join("TM_NASABAH TMN","TMN.S_IDPEL = TTT.S_IDPEL");
			$this->dbautodebet->join("[DB_EPAYMENT].[dbo].[Parm_App] PA","PA.kode_app =TTT.S_KODE_APP");
			
			$this->dbautodebet->where("TMN.S_CABANG",$BRANCHBSMI_IDX);
			$this->dbautodebet->where_not_in("TTT.S_RESPONSECODE",$S_RESPONSECODE);
			$this->dbautodebet->where("SUBSTRING(TTT.S_PERIODE,0,7)",$S_PERIODE);
			$this->dbautodebet->group_by("
			TMN.S_TGLINPUT,
			TMN.S_NOREK,
			TMN.S_NAMA,
			PA.Nama_App,
			TTT.S_IDPEL,
			TMN.S_CABANG
			");
			$this->dbautodebet->having("count (TTT.S_IDPEL) >= $GAGAL_DEBET");
			$query = $this->dbautodebet->get();
			return $query->result();
	}
	
	public function mdownload_report_gagal_debet($BRANCHBSMI_IDX){

		$this->dbautodebet->SELECT("
		TMN.S_TGLINPUT,
		TMN.S_NOREK,
		TMN.S_NAMA,
		PA.Nama_App,
		TTT.S_IDPEL,
		TTT.S_TGLPROSES,
		TTT.S_RRN,
		CASE 
		WHEN TTT.S_RESPONSECODE ='00' THEN 'SUKSES'
		ELSE 'GAGAL'
		END AS STATUSNYA
		");
		$this->dbautodebet->from("TT_TRANSAUTODEBET TTT");
		$this->dbautodebet->join("TM_NASABAH TMN","TMN.S_IDPEL = TTT.S_IDPEL");
		$this->dbautodebet->join("[DB_EPAYMENT].[dbo].[Parm_App] PA","PA.kode_app =TTT.S_KODE_APP");
		
		$this->dbautodebet->where("TMN.S_CABANG",$BRANCHBSMI_IDX);
		$this->dbautodebet->where("TTT.S_RESPONSECODE",'99');
		$query = $this->dbautodebet->get();
		return $query->result();
	}
/************************************************** Daniel 20151118 ***************************************************************************/	
	public function mdetail_gagal_debet($decodeS_IDPEL,$decodeS_CABANG,$decodeS_PERIODE,$decodeGAGAL_DEBET){
		$PERIODE_INPUTAN_AWAL = $this->input->post('PERIODE_INPUTAN_AWAL');
		$BRANCHBSMI_IDX = $this->input->post('BRANCHBSMI_IDX');
		//$gagal_debet = $this->input->post('gagal_debet');
		$S_RESPONSECODE = array('00');
		
		//print_r($decodeGAGAL_DEBET);die;
			$this->dbautodebet->SELECT("
			TMN.S_TGLINPUT,
			TMN.S_NOREK,
			TMN.S_NAMA,
			PA.Nama_App,
			TTT.S_IDPEL,
			TTT.S_TGLPROSES,
			TTT.S_RRN,
			CASE 
			WHEN TTT.S_RESPONSECODE ='00' THEN 'SUKSES'
			ELSE 'GAGAL'
			END AS STATUSNYA
			");
			$this->dbautodebet->from("TT_TRANSAUTODEBET TTT");
			$this->dbautodebet->join("TM_NASABAH TMN","TMN.S_IDPEL = TTT.S_IDPEL");
			$this->dbautodebet->join("[DB_EPAYMENT].[dbo].[Parm_App] PA","PA.kode_app =TTT.S_KODE_APP");
			
			$this->dbautodebet->where("TMN.S_CABANG",$decodeS_CABANG);
			$this->dbautodebet->where("TMN.S_IDPEL",$decodeS_IDPEL);
			$this->dbautodebet->where_not_in("TTT.S_RESPONSECODE",$S_RESPONSECODE);
			$this->dbautodebet->where("SUBSTRING(TTT.S_PERIODE,0,7)",$decodeS_PERIODE);
			$this->dbautodebet->order_by("TTT.S_TGLPROSES","asc");
			$this->dbautodebet->limit($decodeGAGAL_DEBET);
			$query = $this->dbautodebet->get();
			return $query->result();
	}
	
	public function mdownload_detail_report_gagal_debet($S_IDPEL,$S_CABANG,$S_PERIODE){
		$S_RESPONSECODE = array('51');
		$this->dbautodebet->SELECT("
			TMN.S_TGLINPUT,
			TMN.S_NOREK,
			TMN.S_NAMA,
			PA.Nama_App,
			TTT.S_IDPEL,
			TTT.S_TGLPROSES,
			TTT.S_RRN,
			CASE 
			WHEN TTT.S_RESPONSECODE ='00' THEN 'SUKSES'
			ELSE 'GAGAL'
			END AS STATUSNYA
			");
			$this->dbautodebet->from("TT_TRANSAUTODEBET TTT");
			$this->dbautodebet->join("TM_NASABAH TMN","TMN.S_IDPEL = TTT.S_IDPEL");
			$this->dbautodebet->join("[DB_EPAYMENT].[dbo].[Parm_App] PA","PA.kode_app =TTT.S_KODE_APP");
			
			$this->dbautodebet->where("TMN.S_CABANG",$S_CABANG);
			$this->dbautodebet->where("TMN.S_IDPEL",$S_IDPEL);
			$this->dbautodebet->where_in("TTT.S_RESPONSECODE",$S_RESPONSECODE);
			$this->dbautodebet->where("SUBSTRING(TTT.S_PERIODE,0,7)",$S_PERIODE);
			$this->dbautodebet->order_by("TTT.S_TGLPROSES","asc");
			$query = $this->dbautodebet->get();
			return $query->result();
	}
/************************************************** End Daniel 20151118 ***************************************************************************/
	public function mdata_authorized_edit(){
		// 20160301
		$S_CABANG = $this->session->userdata('BRANCHBSMI_ID');
		$PERIODE_INPUTAN_AWAL = $this->input->post('PERIODE_INPUTAN_AWAL');
		$explodePERIODE_INPUTAN_AWAL = explode("-",$PERIODE_INPUTAN_AWAL);
		//$PERIODE_INPUTAN_AWAL2 = $explodePERIODE_INPUTAN_AWAL[2].$explodePERIODE_INPUTAN_AWAL[1].$explodePERIODE_INPUTAN_AWAL[0];
		$PERIODE_INPUTAN_AWAL2 = $explodePERIODE_INPUTAN_AWAL[2].'-'.$explodePERIODE_INPUTAN_AWAL[1].'-'.$explodePERIODE_INPUTAN_AWAL[0];
		
		$PERIODE_INPUTAN_AKHIR = $this->input->post('PERIODE_INPUTAN_AKHIR');
		$explodePERIODE_INPUTAN_AKHIR= explode("-",$PERIODE_INPUTAN_AKHIR);
		//$PERIODE_INPUTAN_AKHIR2 = $explodePERIODE_INPUTAN_AKHIR[2].$explodePERIODE_INPUTAN_AKHIR[1].$explodePERIODE_INPUTAN_AKHIR[0];
		$PERIODE_INPUTAN_AKHIR2 = $explodePERIODE_INPUTAN_AKHIR[2].'-'.$explodePERIODE_INPUTAN_AKHIR[1].'-'.$explodePERIODE_INPUTAN_AKHIR[0];
		
		$STATUS = $this->input->post('STATUS');
		
		$this->dbautodebet->SELECT("
		TNS.N_IDX_KODE_APP,
		TNS.S_NOREK,
		TNS.S_NAMA,
		TNS.S_KODE_APP,
		TNS.S_IDPEL,
		TNS.S_NEXTPROCESSDATE,
		TNS.S_HPNOTIF,
		TNS.N_STSRECORD,
		TSM.S_KETERANGAN,
		TSM.S_ALIAS,
		PA.NAMA_APP
		
		");
		$this->dbautodebet->from("TM_NASABAH TNS");
		//$this->dbautodebet->join("TH_TM_NASABAH THTM","THTM.N_IDX_KODE_APP = TNS.N_IDX_KODE_APP");
		$this->dbautodebet->join("[DB_EPAYMENT].[dbo].[Parm_App] PA","PA.kode_app = TNS.S_KODE_APP");
		//$this->dbautodebet->join("[DB_EPAYMENT].[dbo].[Parm_App] PA2","PA2.kode_app = THTM.S_KODE_APP_UPDATE");
		$this->dbautodebet->join("TM_STATUS_NASABAH TSM","TSM.N_KODE_STATUS = TNS.N_STSRECORD");
		$this->dbautodebet->where("TNS.D_LASTUPDATE >=",$PERIODE_INPUTAN_AWAL2.' 00:00:00');
		$this->dbautodebet->where("TNS.D_LASTUPDATE <=",$PERIODE_INPUTAN_AKHIR2.' 23:59:59');
		$this->dbautodebet->where("TNS.N_STSRECORD",$STATUS);
		$this->dbautodebet->where("TNS.S_CABANG",$S_CABANG);
		//$this->dbautodebet->order_by("THTM.N_ID_HISTORY","DESC");
		//$this->dbautodebet->limit('1');
		$query = $this->dbautodebet->get();
		return $query->result();
	}
/*************************** Tambahan berdasarkan email dengan subject Re: Penambahan Switching Autodebet Billpayment pada Ip 10.20.81.131  ************************/
	public function mshow_report_sms(){
		$PERIODE_INPUTAN_AWAL = $this->input->post('PERIODE_INPUTAN_AWAL');
		$explodePERIODE_INPUTAN_AWAL = explode("-",$PERIODE_INPUTAN_AWAL);
		//$PERIODE_INPUTAN_AWAL2 = $explodePERIODE_INPUTAN_AWAL[2].$explodePERIODE_INPUTAN_AWAL[1].$explodePERIODE_INPUTAN_AWAL[0];
		$PERIODE_INPUTAN_AWAL2 = $explodePERIODE_INPUTAN_AWAL[2].$explodePERIODE_INPUTAN_AWAL[1].$explodePERIODE_INPUTAN_AWAL[0];
		
		$PERIODE_INPUTAN_AKHIR = $this->input->post('PERIODE_INPUTAN_AKHIR');
		$explodePERIODE_INPUTAN_AKHIR= explode("-",$PERIODE_INPUTAN_AKHIR);
		//$PERIODE_INPUTAN_AKHIR2 = $explodePERIODE_INPUTAN_AKHIR[2].$explodePERIODE_INPUTAN_AKHIR[1].$explodePERIODE_INPUTAN_AKHIR[0];
		$PERIODE_INPUTAN_AKHIR2 = $explodePERIODE_INPUTAN_AKHIR[2].$explodePERIODE_INPUTAN_AKHIR[1].$explodePERIODE_INPUTAN_AKHIR[0];
		
		$STATUS_SMS = $this->input->post('STATUS_SMS');
		//print_r($STATUS);die;
		$this->dbsms->SELECT("
		*
		");
		$this->dbsms->from("[DB_SMS].[dbo].[TT_SMS] TTS");
		$this->dbsms->where("TTS.BIT7 >=",$PERIODE_INPUTAN_AWAL2);
		$this->dbsms->where("TTS.BIT7 <=",$PERIODE_INPUTAN_AKHIR2);
		$this->dbsms->where("TTS.BIT39",$STATUS_SMS);
		/*if($STATUS_SMS == '00'){
			$this->dbsms->where("TTS.BIT39",$STATUS_SMS);
		}else{
			$this->dbsms->where("TTS.BIT39 !=",$STATUS_SMS);
		}*/
		$query = $this->dbsms->get();
		return $query->result();
	}
	
	public function mexcel_report_sms($PERIODE_INPUTAN_AWAL,$PERIODE_INPUTAN_AKHIR,$STATUS_SMS){
		//$uri = $this->uri->segment_array();
		$getPERIODE_INPUTAN_AWAL =$PERIODE_INPUTAN_AWAL;
		//print_r($PERIODE_INPUTAN_AWAL);die;
		$explodePERIODE_INPUTAN_AWAL = explode("-",$getPERIODE_INPUTAN_AWAL);
		//$PERIODE_INPUTAN_AWAL2 = $explodePERIODE_INPUTAN_AWAL[2].$explodePERIODE_INPUTAN_AWAL[1].$explodePERIODE_INPUTAN_AWAL[0];
		$PERIODE_INPUTAN_AWAL2 = $explodePERIODE_INPUTAN_AWAL[2].$explodePERIODE_INPUTAN_AWAL[1].$explodePERIODE_INPUTAN_AWAL[0];
		
		$getPERIODE_INPUTAN_AKHIR = $PERIODE_INPUTAN_AKHIR;
		$explodePERIODE_INPUTAN_AKHIR= explode("-",$getPERIODE_INPUTAN_AKHIR);
		//$PERIODE_INPUTAN_AKHIR2 = $explodePERIODE_INPUTAN_AKHIR[2].$explodePERIODE_INPUTAN_AKHIR[1].$explodePERIODE_INPUTAN_AKHIR[0];
		$PERIODE_INPUTAN_AKHIR2 = $explodePERIODE_INPUTAN_AKHIR[2].$explodePERIODE_INPUTAN_AKHIR[1].$explodePERIODE_INPUTAN_AKHIR[0];
		
		$getSTATUS_SMS = $STATUS_SMS;
		//print_r($getPERIODE_INPUTAN_AWAL);die;
		$this->dbsms->SELECT("
		*
		");
		$this->dbsms->from("[DB_SMS].[dbo].[TT_SMS] TTS");
		$this->dbsms->where("TTS.BIT7 >=",$PERIODE_INPUTAN_AWAL2);
		$this->dbsms->where("TTS.BIT7 <=",$PERIODE_INPUTAN_AKHIR2);
		$this->dbsms->where("TTS.BIT39",$getSTATUS_SMS);
		/*if($STATUS_SMS == '00'){
			$this->dbsms->where("TTS.BIT39",$STATUS_SMS);
		}else{
			$this->dbsms->where("TTS.BIT39 !=",$STATUS_SMS);
		}*/
		$query = $this->dbsms->get();
		return $query->result();
	}
/*************************** End Tambahan berdasarkan email dengan subject Re: Penambahan Switching Autodebet Billpayment pada Ip 10.20.81.131  ************************/
}
?>