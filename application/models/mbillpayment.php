<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed'); 
 
class Mbillpayment extends CI_Model{
	
	function __construct(){
        parent::__construct();
		$this->dbautodebet = $this->load->database('dbautodebet', TRUE);
		$this->dwh = $this->load->database('dwh', TRUE);
		$this->load->library('Idconverter');
		$this->load->library('enc');
    }
	
	public function mGetBiller(){
		$this->dbautodebet->SELECT("ta.S_KODE_APP,ta.N_STATUS,ta.S_USERUPDATE,ta.S_LASTUPDATE,pa.Nama_App");
		$this->dbautodebet->from("TS_APP ta");
		$this->dbautodebet->join("[DB_EPAYMENT].[dbo].[Parm_App] pa","pa.kode_app = ta.S_KODE_APP");
		$this->dbautodebet->where("ta.N_STATUS",1);
		$this->dbautodebet->order_by("ta.S_KODE_APP","asc");
		$query = $this->dbautodebet->get();
		return $query->result();
	}
	
	public function mgetArea(){
		$this->dbautodebet->SELECT("TKA.S_KODE_AREA");
		$this->dbautodebet->from("TM_KODE_AREA TKA");
		$this->dbautodebet->where("TKA.N_STATUS",1);
		$this->dbautodebet->order_by("TKA.S_KODE_AREA","asc");
		$query = $this->dbautodebet->get();
		return $query->result();
	}
	
	public function mcari_detail_nasabah($encodeNO_REK_PENDEBETAN){
		$decodeNO_REK_PENDEBETAN = $this->enc->defog($encodeNO_REK_PENDEBETAN);
		$query = $this->dwh->query("
		SELECT top 1
			a.acctno,
			a.BRANCH,
			a.CIFNO AS cif,
			b.CFEADC AS type_hp,
			b.cfeadd AS no_hp,
			b.CFCIF#, rtrim(c.CFNA1)+ rtrim(c.CFNA1A)AS nama,
			rtrim(d.CFNA2)+ ' ' + rtrim(d.CFNA3)+ ' ' + rtrim(d.CFNA4)+ ' ' + rtrim(d.CFNA5)AS alamat,
			c.CFBIRD AS TanggalLahir,
			c.cfmotn AS ibu_kandung,
			e.JDNAME as NamaCabang
		FROM
			DDMAST a
		LEFT JOIN CFCONN b ON a.CIFNO = b.CFCIF#
		AND b.CFEADC = 'HP'
		LEFT JOIN CfMAST c ON a.CIFNO = c.CFCIF#
		LEFT JOIN CFADDR d ON a.CIFNO = d.CFCIF#
		AND d.CFASEQ = 1
		LEFT JOIN JHDATA e ON a.BRANCH = e.JDBR
		WHERE
			a.ACCTNO = '$decodeNO_REK_PENDEBETAN'
		");
		return $query->result();
	}
	
	public function msimpan_pendaftaran(){
		//echo"nyampe";die;
		//$ID_PELANGGAN = $this->input->post('ID_PELANGGAN');
		//$ID_PELANGGAN = preg_replace('/[^A-Za-z0-9\-]/','',$this->input->post('ID_PELANGGAN'));
		$BILLER = $this->input->post('BILLER');
		if($BILLER == "T002"){
			$ID_PELANGGAN = preg_replace('/\s+/','',$this->input->post('ID_PELANGGAN'));
		}else if($BILLER =="T005"){
			$KODE_AREA = $this->input->post('KODE_AREA');
			$NMR_TELEPON = $this->input->post('NMR_TELEPON');
			$countNmrTelepon = strlen($NMR_TELEPON);
			
			if($countNmrTelepon == 6){
				$ID_PELANGGAN = "0".$KODE_AREA."000".$NMR_TELEPON;
			}else if($countNmrTelepon == 7){
				$ID_PELANGGAN = "0".$KODE_AREA."00".$NMR_TELEPON;
			}else if($countNmrTelepon == 8){
				$ID_PELANGGAN = "0".$KODE_AREA."0".$NMR_TELEPON;
			}else{
				$ID_PELANGGAN = "0".$KODE_AREA.$NMR_TELEPON;
			}
		}else if($BILLER =="T020"){
			$ID_PELANGGAN = preg_replace('/\s+/','',$this->input->post('idTelkomsel'));
		}else if($BILLER =="T021"){
			$ID_PELANGGAN = preg_replace('/\s+/','',$this->input->post('idXl'));
		}else if($BILLER =="T022"){
			$ID_PELANGGAN_INDIEHOME = preg_replace('/\s+/','',$this->input->post('ID_PELANGGAN'));
			$ID_PELANGGAN = "0".$ID_PELANGGAN_INDIEHOME;
		}else{
			$ID_PELANGGAN_TRANSVISION = preg_replace('/\s+/','',$this->input->post('ID_PELANGGAN'));
			$ID_PELANGGAN = "0".$ID_PELANGGAN_TRANSVISION;
		}
		
		$NO_REK_PENDEBETAN = $this->input->post('NO_REK_PENDEBETAN');
		$NAMA_NASABAH = $this->input->post('NAMA_NASABAH');
		
		$NO_HP_SMS_NOTIF = $this->input->post('NO_HP_SMS_NOTIF');
		$cekNoTelp = substr($NO_HP_SMS_NOTIF,0,1);
		
		if($cekNoTelp =='0'){
			$NoTelpValid = preg_replace('/0/','62',$NO_HP_SMS_NOTIF,1);
		}else{
			$NoTelpValid = preg_replace('/6/','6',$NO_HP_SMS_NOTIF,1);
		}
		
		//print_r($NoTelpValid);die;
		
		$TANGGAL_DEBET = $this->input->post('TANGGAL_DEBET');
		
		$explodeTANGGAL_DEBET = explode("-",$TANGGAL_DEBET);
		$getNewTANNGAL_DEBET = $explodeTANGGAL_DEBET[2].$explodeTANGGAL_DEBET[1].$explodeTANGGAL_DEBET[0];
		//print_r($getNewTANNGAL_DEBET);die;
		$N_STSRECORD = '1';
		$S_TGLINPUT = date('Ymd');
		
		$S_USERINPUT = $this->session->userdata('USER_ID');
		$S_CABANG = $this->session->userdata('BRANCHBSMI_ID');
		$S_WAKTUINPUT = gmdate("His", time()+60*60*7);
		
		//$banyak		= count($BILLER);
		//for($i=0; $i<$banyak; $i++){
			$data = array (
				'S_IDPEL' => $ID_PELANGGAN,
				'S_KODE_APP' => $BILLER,
				'S_NOREK' => $NO_REK_PENDEBETAN,
				'S_NAMA' => $NAMA_NASABAH,
				'S_NEXTPROCESSDATE' => $getNewTANNGAL_DEBET,
				
				'S_HPNOTIF' => $NoTelpValid,
				'N_STSRECORD' => $N_STSRECORD,
				'S_USERINPUT' => $S_USERINPUT,
				'S_TGLINPUT' => $S_TGLINPUT,
				'S_WAKTUINPUT' => $S_WAKTUINPUT,
				'S_CABANG' => $S_CABANG,
			);
			//print_r($data);die;
			$this->dbautodebet->insert('TM_NASABAH',$data);
		//}
	}
	
	public function mproses_edit_billpayment(){
		$arrayN_STSRECORD = array('5','6');
		$S_IDPEL = $this->input->post('S_IDPEL');
		$ID_PELANGGAN = $this->input->post('ID_PELANGGAN');
		$BILLER = $this->input->post('BILLER');
		$KODE_AREA = $this->input->post('KODE_AREA');
		$NMR_TELEPON = $this->input->post('NMR_TELEPON');
		$BRANCHBSMI_ID = $this->session->userdata('BRANCHBSMI_ID');
		if($BILLER == "T005"){
			$newIdPel = $this->idconverter->convertTelkom($S_IDPEL,$BILLER,$KODE_AREA,$NMR_TELEPON);
		}else if($BILLER =="T020"){
			$newIdPel = preg_replace('/\s+/','',$this->input->post('idTelkomsel'));
		}else if($BILLER =="T021"){
			$newIdPel = preg_replace('/\s+/','',$this->input->post('idXl'));	
			//print_r($newIdPel);
		}else if($BILLER == "T022"){
			$ID_PELANGGAN_INDIEHOME = preg_replace('/\s+/','',$this->input->post('ID_PELANGGAN'));
			$newIdPel = "0".$ID_PELANGGAN_INDIEHOME;
		}else if($BILLER == "T023"){
		//}else{
			$ID_PELANGGAN_TRANSVISION = preg_replace('/\s+/','',$this->input->post('ID_PELANGGAN'));
			$newIdPel = "0".$ID_PELANGGAN_TRANSVISION;
		}else{
			$newIdPel = $ID_PELANGGAN;
		}
		
		$this->dbautodebet->select('
		TMN.N_IDX_KODE_APP,
		PA.Nama_App,
		TMN.S_KODE_APP,
		
		TMN.S_NOREK,
		
		TMN.S_IDPEL,
		TMN.S_NAMA,
		TMN.S_NEXTPROCESSDATE,
		TMN.S_HPNOTIF,
		
		TMN.N_STSRECORD,
		TMN.S_CABANG,
		TMN.S_USERINPUT,
		TMN.S_TGLINPUT,
		TMN.S_WAKTUINPUT,
		TMN.S_USERAUTH,
		TMN.S_TGLAUTH,
		TMN.S_WAKTUAUTH,
		TMN.S_LASTUPDATEUSER,
		TMN.D_LASTUPDATE,
		TMN.S_KETERANGAN
		');
		$this->dbautodebet->from('TM_NASABAH TMN');
		$this->dbautodebet->join('TS_APP TSA','TSA.S_KODE_APP = TMN.S_KODE_APP');
		$this->dbautodebet->join('[DB_EPAYMENT].[dbo].[Parm_App] PA','PA.kode_app = TSA.S_KODE_APP');
		$this->dbautodebet->where('TMN.S_IDPEL',$newIdPel);
		$this->dbautodebet->where('TMN.S_KODE_APP',$BILLER);
		$this->dbautodebet->where('TMN.S_CABANG',$BRANCHBSMI_ID);
		$this->dbautodebet->where_not_in('TMN.N_STSRECORD', $arrayN_STSRECORD);
		$query = $this->dbautodebet->get();
		if($query->num_rows() == 0){
             return false;
        }else{
			return $query->result();		
			return true;
		}
	}
	
	public function msimpan_edit_billpayment_20151106(){
		// ID_PELANGGAN as Primary Key
		$ID_PELANGGAN = $this->input->post('ID_PELANGGAN');
		$NO_REK_PENDEBETAN = $this->input->post('NO_REK_PENDEBETAN');
		$BILLER = $this->input->post('BILLER');
		$TANGGAL_DEBET = $this->input->post('TANGGAL_DEBET');
		$explodeTANGGAL_DEBET = explode("/",$TANGGAL_DEBET);
		
		$getNewTANNGAL_DEBET = $explodeTANGGAL_DEBET[2].$explodeTANGGAL_DEBET[0].$explodeTANGGAL_DEBET[1];
		$NO_HP_SMS_NOTIF = $this->input->post('NO_HP_SMS_NOTIF');
		$S_USERINPUT = $this->session->userdata('USER_ID');
		$S_TGLINPUT = date('Y-m-d h:i:s');
		$N_STSRECORD = '3';
		
		//print_r($BILLER );die;
		$data = array (
				'S_KODE_APP_UPDATE' => $BILLER,
				'S_NOREK_UPDATE' => $NO_REK_PENDEBETAN,
				'S_NEXTPROCESSDATE_UPDATE' => $getNewTANNGAL_DEBET,
				
				'S_HPNOTIF_UPDATE' => $NO_HP_SMS_NOTIF,
				'N_STSRECORD' => $N_STSRECORD,
				'S_LASTUPDATEUSER' => $S_USERINPUT,
				'D_LASTUPDATE' => $S_TGLINPUT
			);
			//print_r($data);die;
			$this->dbautodebet->where('S_IDPEL',$ID_PELANGGAN);
			$this->dbautodebet->update('TM_NASABAH',$data);
	}
/*****************************************************************************************************************************************************/
	// Perubahan logic pada function msimpan_edit_billpayment agar history perubahan di tabel tm_nasabah ada historynya
	// 20151106
/*****************************************************************************************************************************************************/
	public function msimpan_edit_billpayment(){
		$N_IDX_KODE_APP = $this->input->post('N_IDX_KODE_APP');
		$BILLER = $this->input->post('BILLER');
		$ID_PELANGGAN = $this->input->post('ID_PELANGGAN');
		$NO_REK_PENDEBETAN = $this->input->post('NO_REK_PENDEBETAN');
		$TANGGAL_DEBET = $this->input->post('TANGGAL_DEBET');
		
		$explodeTANGGAL_DEBET = explode("-",$TANGGAL_DEBET);
		
		$getNewTANNGAL_DEBET = $explodeTANGGAL_DEBET[2].$explodeTANGGAL_DEBET[1].$explodeTANGGAL_DEBET[0];
		//print_r($TANGGAL_DEBET);
		//print_r($getNewTANNGAL_DEBET);die;
		$NO_HP_SMS_NOTIF = $this->input->post('NO_HP_SMS_NOTIF');
		$N_STSRECORD = '3';
		$D_LASTUPDATE  = date('Y-m-d h:i:s');
		$S_LASTUPDATEUSER = $this->session->userdata('USER_ID');
		
		$update = array(
			'N_STSRECORD'=>$N_STSRECORD,
			'D_LASTUPDATE'=>$D_LASTUPDATE,
			'S_LASTUPDATEUSER'=>$S_LASTUPDATEUSER
		);
		$this->dbautodebet->where('N_IDX_KODE_APP',$N_IDX_KODE_APP);
		$this->dbautodebet->update('TM_NASABAH',$update);
		
		$this->dbautodebet->select("*");
		$this->dbautodebet->from("TM_NASABAH");
		$this->dbautodebet->where("N_IDX_KODE_APP",$N_IDX_KODE_APP);
		$query = $this->dbautodebet->get();
		
		foreach ($query->result() as $row){
		   //$S_KODE_APP =  $row->S_KODE_APP;
		   //$S_IDPEL = $row->S_IDPEL;
		   //$S_NOREK =  $row->S_NOREK;
		   $S_NAMA =  $row->S_NAMA;
		   $S_NEXTPROCESSDATE =  $row->S_NEXTPROCESSDATE;
		   $S_HPNOTIF =  $row->S_HPNOTIF;
		   //$N_STSRECORD =  $row->N_STSRECORD;
		   $S_CABANG =  $row->S_CABANG;
		   $S_USERINPUT =  $row->S_USERINPUT;
		   $S_TGLINPUT =  $row->S_TGLINPUT;
		   $S_WAKTUINPUT =  $row->S_WAKTUINPUT;
		   $S_USERAUTH =  $row->S_USERAUTH;
		   $S_TGLAUTH =  $row->S_TGLAUTH;
		   $S_WAKTUAUTH =  $row->S_WAKTUAUTH;
		   $S_LASTUPDATEUSER =  $row->S_LASTUPDATEUSER;
		   $D_LASTUPDATE =  $row->D_LASTUPDATE;
		   $S_KETERANGAN =  $row->S_KETERANGAN;
		   
		   //echo $S_NOREK;die;
		   // Insert untuk history perubahan
		   $data = array (
				'N_IDX_KODE_APP' => $N_IDX_KODE_APP,
				'S_KODE_APP_UPDATE' => $BILLER,
				'S_IDPEL' => $ID_PELANGGAN,
				
				'S_NOREK_UPDATE' => $NO_REK_PENDEBETAN,
				'S_NAMA' => $S_NAMA,
				'S_NEXTPROCESSDATE_UPDATE' => $getNewTANNGAL_DEBET,
				'S_HPNOTIF_UPDATE' => $NO_HP_SMS_NOTIF,
				'N_STSRECORD' => $N_STSRECORD,
				'S_CABANG' => $S_CABANG,
				'S_USERINPUT' => $S_USERINPUT,
				'S_TGLINPUT' => $S_TGLINPUT,
				'S_WAKTUINPUT' => $S_WAKTUINPUT,
				'S_USERAUTH' => $S_USERAUTH,
				'S_TGLAUTH' => $S_TGLAUTH,
				'S_WAKTUAUTH' => $S_WAKTUAUTH,
				'S_LASTUPDATEUSER' => $S_LASTUPDATEUSER,
				'D_LASTUPDATE' => $D_LASTUPDATE,
				'S_KETERANGAN' => $S_KETERANGAN,
			);
			//print_r($data);die;
			$this->dbautodebet->insert('TH_TM_NASABAH',$data);
		   
		}
	}
	
	
	
	
	
	
	
	public function msimpan_edit_billpayment_20150812(){
		$ID_PELANGGAN = $this->input->post('ID_PELANGGAN');
		$ID_PELANGGAN_AWAL = $this->input->post('ID_PELANGGAN_AWAL');
		$BILLER = $this->input->post('BILLER');
		$NO_REK_PENDEBETAN = $this->input->post('NO_REK_PENDEBETAN');
		$NAMA_NASABAH = $this->input->post('NAMA_NASABAH');
		$NO_HP_SMS_NOTIF = $this->input->post('NO_HP_SMS_NOTIF');
		
		$TANGGAL_DEBET = $this->input->post('TANGGAL_DEBET');
		$explodeTANGGAL_DEBET = explode("/",$TANGGAL_DEBET);
		$getNewTANNGAL_DEBET = $explodeTANGGAL_DEBET[2].$explodeTANGGAL_DEBET[0].$explodeTANGGAL_DEBET[1];
		$N_STSRECORD = '2';
		$S_TGLINPUT = date('Y-m-d h:i:s');
		
		$S_USERINPUT = $this->session->userdata('USER_ID');
		//print_r($BILLER );die;
		$data = array (
				'S_IDPEL' => $ID_PELANGGAN,
				//'S_KODE_APP' => $BILLER,
				'S_NOREK' => $NO_REK_PENDEBETAN,
				'S_NAMA' => $NAMA_NASABAH,
				'S_NEXTPROCESSDATE' => $getNewTANNGAL_DEBET,
				
				'S_HPNOTIF' => $NO_HP_SMS_NOTIF,
				'N_STSRECORD' => $N_STSRECORD,
				'S_LASTUPDATEUSER' => $S_USERINPUT,
				'N_STSRECORD' => '3',
				'D_LASTUPDATE' => $S_TGLINPUT
			);
			//print_r($data);die;
			$this->dbautodebet->where('S_IDPEL',$ID_PELANGGAN_AWAL);
			$this->dbautodebet->where('S_KODE_APP',$BILLER);
			$this->dbautodebet->update('TM_NASABAH',$data);
	}
	
	public function mproses_hapus_billpayment(){
		//echo"mproses_hapus_billpayment";die;
		$arrayN_STSRECORD = array('5','6');
		$S_IDPEL = $this->input->post('S_IDPEL');
		$ID_PELANGGAN = $this->input->post('ID_PELANGGAN');
		$BILLER = $this->input->post('BILLER');
		$KODE_AREA = $this->input->post('KODE_AREA');
		$NMR_TELEPON = $this->input->post('NMR_TELEPON');
		$BRANCHBSMI_ID = $this->session->userdata('BRANCHBSMI_ID');
		//print_r($BILLER);die;
		
		if($BILLER == "T002"){
			$ID_PELANGGAN_PLN = preg_replace('/\s+/','',$this->input->post('ID_PELANGGAN'));
			$newIdPel = $ID_PELANGGAN_PLN;
		}else if($BILLER == "T005"){
			$newIdPel = $this->idconverter->convertTelkom($S_IDPEL,$BILLER,$KODE_AREA,$NMR_TELEPON);
		}else if($BILLER =="T020"){
			$newIdPel = preg_replace('/\s+/','',$this->input->post('idTelkomsel'));
		}else if($BILLER =="T021"){
			$newIdPel = preg_replace('/\s+/','',$this->input->post('idXl'));	
			//print_r($newIdPel);
		}else if($BILLER == "T022"){
			$ID_PELANGGAN_INDIEHOME = preg_replace('/\s+/','',$this->input->post('ID_PELANGGAN'));
			$newIdPel = "0".$ID_PELANGGAN_INDIEHOME;
		}else if($BILLER == "T023"){
			$ID_PELANGGAN_TRANSVISION = preg_replace('/\s+/','',$this->input->post('ID_PELANGGAN'));
			$newIdPel = "0".$ID_PELANGGAN_TRANSVISION;
		}else{
			redirect('billpayment/hapus_billpayment');
		}
		
		$this->dbautodebet->select('
		TMN.N_IDX_KODE_APP,
		PA.Nama_App,
		TMN.S_KODE_APP,
		
		TMN.S_NOREK,
		
		TMN.S_IDPEL,
		TMN.S_NAMA,
		TMN.S_NEXTPROCESSDATE,
		TMN.S_HPNOTIF,
		
		TMN.N_STSRECORD,
		TMN.S_CABANG,
		TMN.S_USERINPUT,
		TMN.S_TGLINPUT,
		TMN.S_WAKTUINPUT,
		TMN.S_USERAUTH,
		TMN.S_TGLAUTH,
		TMN.S_WAKTUAUTH,
		TMN.S_LASTUPDATEUSER,
		TMN.D_LASTUPDATE,
		TMN.S_KETERANGAN
		');
		$this->dbautodebet->from('TM_NASABAH TMN');
		$this->dbautodebet->join('TS_APP TSA','TSA.S_KODE_APP = TMN.S_KODE_APP');
		$this->dbautodebet->join('[DB_EPAYMENT].[dbo].[Parm_App] PA','PA.kode_app = TSA.S_KODE_APP');
		$this->dbautodebet->where('TMN.S_CABANG',$BRANCHBSMI_ID);
		$this->dbautodebet->where('TMN.S_IDPEL',$newIdPel);
		$this->dbautodebet->where('TMN.S_KODE_APP',$BILLER);
		$this->dbautodebet->where_not_in('TMN.N_STSRECORD', $arrayN_STSRECORD);
		$query = $this->dbautodebet->get();
		if($query->num_rows() == 0){
             return false;
        }else{
			return $query->result();		
			return true;
		}
	}
	
	public function mproses_hapus_billpayment_20160216(){
		$arrayN_STSRECORD = array('5','6');
		$S_IDPEL = $this->input->post('S_IDPEL');
		$BILLER = $this->input->post('BILLER');
		$this->dbautodebet->select('*');
		$this->dbautodebet->from('TM_NASABAH TMN');
		$this->dbautodebet->join('TS_APP TSA','TSA.S_KODE_APP = TMN.S_KODE_APP');
		$this->dbautodebet->join('[DB_EPAYMENT].[dbo].[Parm_App] PA','PA.kode_app = TSA.S_KODE_APP');
		$this->dbautodebet->where('TMN.S_IDPEL',$S_IDPEL);
		$this->dbautodebet->where('TMN.S_KODE_APP',$BILLER);
		$this->dbautodebet->where_not_in('TMN.N_STSRECORD', $arrayN_STSRECORD);
		$query = $this->dbautodebet->get();
		return $query->result();		
	}
	
	public function msimpan_hapus_billpayment_20160218(){
		$N_IDX_KODE_APP = $this->input->post('N_IDX_KODE_APP');
		$S_USERINPUT = $this->session->userdata('USER_ID');
		$D_LASTUPDATE = date('Y-m-d h:i:s');
		$this->dbautodebet->trans_begin();
		
		$query = $this->db->query("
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
			
			5,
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
			
			N_IDX_KODE_APP ='$N_IDX_KODE_APP'
			
		");
		
		if(!$query){
             return false;
        }else{
			$delete = $this->db->query("
				delete from [DB_AUTODEBET_BP].[dbo].TM_NASABAH WHERE N_IDX_KODE_APP ='$N_IDX_KODE_APP'
			");
		}
		
		if ($this->dbautodebet->trans_status() === FALSE){
			$this->dbautodebet->trans_rollback();
			return false;
		}else{
			$this->dbautodebet->trans_commit();
			return true;
		}
	}
	
	public function msimpan_hapus_billpayment(){
		$N_IDX_KODE_APP = $this->input->post('N_IDX_KODE_APP');
		$ID_PELANGGAN = $this->input->post('ID_PELANGGAN');
		$ID_PELANGGAN_AWAL = $this->input->post('ID_PELANGGAN_AWAL');
		$BILLER = $this->input->post('BILLER');
		$NO_REK_PENDEBETAN = $this->input->post('NO_REK_PENDEBETAN');
		$NAMA_NASABAH = $this->input->post('NAMA_NASABAH');
		$NO_HP_SMS_NOTIF = $this->input->post('NO_HP_SMS_NOTIF');
		$S_KETERANGAN = $this->input->post('S_KETERANGAN');
		
		$TANGGAL_DEBET = $this->input->post('TANGGAL_DEBET');
		$explodeTANGGAL_DEBET = explode("/",$TANGGAL_DEBET);
		$getNewTANNGAL_DEBET = $explodeTANGGAL_DEBET[2].$explodeTANGGAL_DEBET[1].$explodeTANGGAL_DEBET[0];
		$N_STSRECORD = '5';
		$S_TGLINPUT = date('Y-m-d h:i:s');
		$S_TGHAPUS = date('Y-m-d h:i:s');
		
		$S_USERINPUT = $this->session->userdata('USER_ID');
		
		$this->dbautodebet->trans_begin();
		
		$data = array (
				'S_IDPEL' => $ID_PELANGGAN,
				'S_NOREK' => $NO_REK_PENDEBETAN,
				'S_NAMA' => $NAMA_NASABAH,
				'S_NEXTPROCESSDATE' => $getNewTANNGAL_DEBET,
				
				'S_HPNOTIF' => $NO_HP_SMS_NOTIF,
				'N_STSRECORD' => $N_STSRECORD,
				'S_LASTUPDATEUSER' => $S_USERINPUT,
				'N_STSRECORD' => '5',
				'S_KETERANGAN' => $S_KETERANGAN,
				'D_LASTUPDATE' => $S_TGLINPUT
			);
			$this->dbautodebet->where('N_IDX_KODE_APP',$N_IDX_KODE_APP);
			//$this->dbautodebet->where('S_KODE_APP',$BILLER);
			$this->dbautodebet->update('TM_NASABAH',$data);
			
		//$this->dbautodebet->where('S_IDPEL',$ID_PELANGGAN_AWAL);
		//$this->dbautodebet->where('S_KODE_APP',$BILLER);
		//$this->dbautodebet->delete('TM_NASABAH'); 
		
		if ($this->dbautodebet->trans_status() === FALSE){
			$this->dbautodebet->trans_rollback();
		}else{
			$this->dbautodebet->trans_commit();
		}

	}
	
	public function msimpan_hapus_billpayment_20160303(){
		$N_IDX_KODE_APP = $this->input->post('N_IDX_KODE_APP');
		$ID_PELANGGAN = $this->input->post('ID_PELANGGAN');
		$ID_PELANGGAN_AWAL = $this->input->post('ID_PELANGGAN_AWAL');
		$BILLER = $this->input->post('BILLER');
		$NO_REK_PENDEBETAN = $this->input->post('NO_REK_PENDEBETAN');
		$NAMA_NASABAH = $this->input->post('NAMA_NASABAH');
		$NO_HP_SMS_NOTIF = $this->input->post('NO_HP_SMS_NOTIF');
		$S_KETERANGAN = $this->input->post('S_KETERANGAN');
		
		$TANGGAL_DEBET = $this->input->post('TANGGAL_DEBET');
		$explodeTANGGAL_DEBET = explode("/",$TANGGAL_DEBET);
		$getNewTANNGAL_DEBET = $explodeTANGGAL_DEBET[2].$explodeTANGGAL_DEBET[1].$explodeTANGGAL_DEBET[0];
		$N_STSRECORD = '5';
		$S_TGLINPUT = date('Y-m-d h:i:s');
		$S_TGHAPUS = date('Y-m-d h:i:s');
		
		$S_USERINPUT = $this->session->userdata('USER_ID');
		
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
			
			N_IDX_KODE_APP ='".$N_IDX_KODE_APP."'
			
		");
		
		$this->db->query("delete from [DB_AUTODEBET_BP].[dbo].TM_NASABAH WHERE N_IDX_KODE_APP ='".$N_IDX_KODE_APP."'");
			
		//$this->dbautodebet->where('S_IDPEL',$ID_PELANGGAN_AWAL);
		//$this->dbautodebet->where('S_KODE_APP',$BILLER);
		//$this->dbautodebet->delete('TM_NASABAH'); 
		
		if ($this->dbautodebet->trans_status() === FALSE){
			$this->dbautodebet->trans_rollback();
		}else{
			$this->dbautodebet->trans_commit();
		}

	}
	
}
?>