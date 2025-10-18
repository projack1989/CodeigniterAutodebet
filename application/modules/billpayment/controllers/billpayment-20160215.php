<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Billpayment extends MX_Controller {
	
	function __construct(){
		parent::__construct();
		$this->load->model('mmenu');
		$this->load->model('mbillpayment');
		$this->load->library('form_validation');;
		$this->load->library('template');
		$this->load->helper('dinamis_menu_helper');
		$this->load->library('enc');
		$this->dbautodebet = $this->load->database('dbautodebet', TRUE);
		//if (!$this->input->is_cli_request()) show_error('Direct access is not allowed');
		$this->load->model('mlog');
		// proteksi untuk cek session
		if(! $this->session->userdata('validated')){
            redirect('login');
        }
		
	}
	
	public function index(){
		$data['getMenu'] = $this->mmenu->mgetMenu();
		$data['getBiller'] = $this->mbillpayment->mGetBiller();
		$this->template->load('template', 'daftar_billpayment',$data);
	}
	
	public function cari_detail_nasabah(){
		$data['getMenu'] = $this->mmenu->mgetMenu();
		$KODE_AREA = $this->input->post('KODE_AREA');
		$NMR_TELEPON = $this->input->post('NMR_TELEPON');
		$BILLER = $this->input->post('BILLER');
		$jnsBILLER = $this->input->post('BILLER');
		$ID_PELANGGAN = $this->input->post('ID_PELANGGAN');
		$NO_REK_PENDEBETAN = $this->input->post('NO_REK_PENDEBETAN');
		// cek dulu jumlah angka NO_REK_PENDEBETAN
		$strlenNO_REK_PENDEBETAN = strlen($NO_REK_PENDEBETAN);
		// ini untuk ambil 5 angka dari kiri
		$subStrNoRekPendebetan = substr($NO_REK_PENDEBETAN,0,5);
		
		// jika NO_REK_PENDEBETAN cuma 10 angka maka tambahkan 10000 / 20000 sesuai dengan 5 digit pertama dari NO_REK_PENDEBETAN
		if($strlenNO_REK_PENDEBETAN == '10'){
			if($subStrNoRekPendebetan =='10000'){
				$NO_REK_PENDEBETAN2 = '10000'.$NO_REK_PENDEBETAN;
			}else{
				$NO_REK_PENDEBETAN2 = '20000'.$NO_REK_PENDEBETAN;
			}
		// jika sudah 15 digit maka NO_REK_PENDEBETAN langsung digunakan saja untuk pencarian data
		}else{
			$NO_REK_PENDEBETAN2 = $NO_REK_PENDEBETAN;
		}
		
		
		$submit = $this->input->post("submit");
		//print_r($NO_REK_PENDEBETAN2);die;
		$encodeNO_REK_PENDEBETAN = $this->enc->fogit($NO_REK_PENDEBETAN2);
		
		if($submit == "cari"){
			//echo"cari";die;
			$data['getDataNasabah'] = $this->mbillpayment->mcari_detail_nasabah($encodeNO_REK_PENDEBETAN);
			$data['getBiller'] = $this->mbillpayment->mGetBiller();
			if($data['getDataNasabah'] == NULL){
				/* Catat Log */
				$aktivitas = "Pencarian Data Nasabah dengan No. Rek ".$NO_REK_PENDEBETAN; 
				$status = "Data tidak ditemukan"; 
				$this->mlog->msaveLog($aktivitas,$status);
				/* End Catat Log */
				
				$this->session->set_flashdata('message', 
				'<div class="row-fluid">
								<div class="alert alert-error">
									<button type="button" class="close" data-dismiss="alert">&times;</button>
									<h4>Info</h4>
									Nomor Rekening Tidak Ditemukan</div>
									
							</div>
				');
				redirect('billpayment');
			}else{
				/* Catat Log */
				$aktivitas = "Pencarian Data Nasabah dengan No. Rek ".$NO_REK_PENDEBETAN; 
				$status = "Data No. Rekening ditemukan"; 
				$this->mlog->msaveLog($aktivitas,$status);
				/* End Catat Log */
				
				$this->template->load('template', 'hasil_pencarian_nasabah',$data);
			}
		}else if($submit == "Daftar"){
				// Validasi Biller selain TELKOM (Internet Indiehome dan Transvision)
				if($jnsBILLER == "T022"){
					$Indie = substr($ID_PELANGGAN,0,1);
					if($Indie != 1){
						//echo $Indie;
						//echo"Salah";
						$this->session->set_flashdata('message', 
						'<div class="row-fluid">
										<div class="alert alert-error">
											<button type="button" class="close" data-dismiss="error">&times;</button>
											<h4>Error (Silahkan ulangi lagi)</h4>
											Pendaftaran gagal karena ID Pelanggan tidak valid. Id pelanggan Indiehome yang valid diawali dengan angka 1
											</div>
									</div>
						');
						/* Catat Log */
						$aktivitas = "Pendaftaran Data Nasabah dengan No. Rek ".$NO_REK_PENDEBETAN; 
						$status = "Pendaftaran Indiehome gagal karena ID Pelanggan tidak valid ".$ID_PELANGGAN; 
						$this->mlog->msaveLog($aktivitas,$status);
						/* End Catat Log */
						redirect('billpayment');
						exit;
					}
				}
				if($jnsBILLER == "T023"){
					$Trans = substr($ID_PELANGGAN,0,3);
					if($Trans != 127){
						$this->session->set_flashdata('message', 
						'<div class="row-fluid">
										<div class="alert alert-error">
											<button type="button" class="close" data-dismiss="error">&times;</button>
											<h4>Error (Silahkan ulangi lagi)</h4>
											Pendaftaran gagal karena ID Pelanggan tidak valid. Id pelanggan Transvision yang valid diawali dengan angka 127	
											</div>
									</div>
						');
						/* Catat Log */
						$aktivitas = "Pendaftaran Data Nasabah dengan No. Rek ".$NO_REK_PENDEBETAN; 
						$status = "Pendaftaran Transvision gagal karena ID Pelanggan tidak valid ".$ID_PELANGGAN; 
						$this->mlog->msaveLog($aktivitas,$status);
						/* End Catat Log */
						redirect('billpayment');
						exit;
					}
				}
			//die;
			// End Validasi Biller selain TELKOM (Internet Indiehome dan Transvision)
		
			// VALIDASI JIKA BILLER TELKOM
			if($BILLER =="T005"){
				$this->form_validation->set_rules('NAMA_NASABAH', 'NAMA_NASABAH', 'required');
				$this->form_validation->set_rules('BILLER', 'BILLER', 'required');
				$this->form_validation->set_rules('KODE_AREA', 'KODE_AREA', 'required');
				$this->form_validation->set_rules('NMR_TELEPON', 'NMR_TELEPON', 'required');
				$this->form_validation->set_rules('TANGGAL_DEBET', 'TANGGAL_DEBET', 'required');
				$this->form_validation->set_rules('NO_HP_SMS_NOTIF', 'NO_HP_SMS_NOTIF', 'required');
			// VALIDASI JIKA BILLER NON TELKOM
			}else{
				$this->form_validation->set_rules('ID_PELANGGAN', 'ID_PELANGGAN', 'required');
				$this->form_validation->set_rules('NAMA_NASABAH', 'NAMA_NASABAH', 'required');
				$this->form_validation->set_rules('BILLER', 'BILLER', 'required');
				$this->form_validation->set_rules('TANGGAL_DEBET', 'TANGGAL_DEBET', 'required');
				$this->form_validation->set_rules('NO_HP_SMS_NOTIF', 'NO_HP_SMS_NOTIF', 'required');
			}
			
			if ($this->form_validation->run() == FALSE){
				$this->session->set_flashdata('message', 
				'<div class="row-fluid">
								<div class="alert alert-error">
									<button type="button" class="close" data-dismiss="alert">&times;</button>
									<h4>Error</h4>
									Silahkan Lengkapi semua data</div>
									
							</div>
				');
				/* Catat Log */
				$aktivitas = "Pendaftaran Nasabah dengan No. Rek ".$NO_REK_PENDEBETAN; 
				$status = "Form tidak diisi dengan lengkap"; 
				$this->mlog->msaveLog($aktivitas,$status);
				/* End Catat Log */
				
				redirect('billpayment');
			}else{
				// Cek untuk validasi untuk Biller Telkom
				$this->dbautodebet->SELECT("TKA.S_KODE_AREA");
				$this->dbautodebet->from("[DB_AUTODEBET_BP].[dbo].[TM_KODE_AREA] TKA");
				$this->dbautodebet->where("TKA.S_KODE_AREA",$KODE_AREA);
				$this->dbautodebet->where("TKA.N_STATUS",1);
				$cekKdArea = $this->dbautodebet->get();
				// End cek Biller Telkom
				
				// Cek validasi Biller yang terdaftar
				$this->dbautodebet->SELECT("ta.S_KODE_APP,ta.N_STATUS,ta.S_USERUPDATE,ta.S_LASTUPDATE,pa.Nama_App");
				$this->dbautodebet->from("TS_APP ta");
				$this->dbautodebet->join("[DB_EPAYMENT].[dbo].[Parm_App] pa","pa.kode_app = ta.S_KODE_APP");
				$this->dbautodebet->where("ta.N_STATUS",1);
				$this->dbautodebet->order_by("ta.S_KODE_APP","asc");
				$cekBiller = $this->dbautodebet->get();
				// End Cek validasi Biller yang terdaftar
				
				//echo"cek data";die;
				//$cekPendaftaran = $this->dbautodebet->query("select * from TM_NASABAH where S_KODE_APP='$BILLER' and S_IDPEL='$ID_PELANGGAN' and N_STSRECORD='1'");
				// N_STSRECORD = 11 artinya data sudah di tolak waktu approval pendaftaran jadi bisa didaftarkan ulang
				$cekPendaftaran = $this->dbautodebet->query("select * from TM_NASABAH where S_IDPEL='$ID_PELANGGAN' and N_STSRECORD not in ('9','11')");
				if ($cekPendaftaran->num_rows() > 0){
					$this->session->set_flashdata('message', 
						'<div class="row-fluid">
										<div class="alert alert-error">
											<button type="button" class="close" data-dismiss="error">&times;</button>
											<h4>Error</h4>
											Pendaftaran gagal karena ID Pelanggan sudah terdafar</div>
											
									</div>
						');
					/* Catat Log */
					$aktivitas = "Pendaftaran Data Nasabah dengan No. Rek ".$NO_REK_PENDEBETAN; 
					$status = "Pendaftaran gagal karena ID Pelanggan sudah terdafar"; 
					$this->mlog->msaveLog($aktivitas,$status);
					/* End Catat Log */
					
					redirect('billpayment/');
					exit();
				}else if($cekBiller->num_rows == 0){
					$this->session->set_flashdata('message', 
						'<div class="row-fluid">
										<div class="alert alert-error">
											<button type="button" class="close" data-dismiss="error">&times;</button>
											<h4>Error</h4>
											Pendaftaran gagal karena jenis Biller tidak terdafar</div>
											
									</div>
						');
					/* Catat Log */
					$aktivitas = "Pendaftaran Data Nasabah dengan No. Rek ".$NO_REK_PENDEBETAN; 
					$status = "Fraud, Pendaftaran gagal karena jenis Biller tidak terdafar"; 
					$this->mlog->msaveLog($aktivitas,$status);
					/* End Catat Log */
					
					redirect('billpayment/');
					exit();
				// Bagian ini untuk redirect jika input Biller Telkom salah
				}else if($cekKdArea->num_rows() == 0){
					$this->session->set_flashdata('message', 
						'<div class="row-fluid">
										<div class="alert alert-error">
											<button type="button" class="close" data-dismiss="error">&times;</button>
											<h4>Error</h4>
											Pendaftaran gagal karena Kode Area '.$KODE_AREA.' tidak terdafar. Silahkan ulangi lagi</div>
											
									</div>
						');
					/* Catat Log */
					$aktivitas = "Pendaftaran Data Nasabah dengan No. Rek ".$NO_REK_PENDEBETAN; 
					$status = "Pendaftaran gagal karena Kode Area ".$KODE_AREA." tidak terdafar"; 
					$this->mlog->msaveLog($aktivitas,$status);
					/* End Catat Log */
					
					redirect('billpayment/');
					exit();
				}else{
					$this->mbillpayment->msimpan_pendaftaran();
					$this->session->set_flashdata('message', 
						'<div class="row-fluid">
										<div class="alert alert-success">
											<button type="button" class="close" data-dismiss="alert">&times;</button>
											<h4>Succes</h4>
											Pendaftaran Billpayment Berhasil</div>
											
									</div>
						');
					
					/* Catat Log */
					$aktivitas = "Pendaftaran Data Nasabah dengan No. Rek ".$NO_REK_PENDEBETAN; 
					$status = "Pendaftaran Billpayment Berhasil"; 
					$this->mlog->msaveLog($aktivitas,$status);
					/* End Catat Log */
					
					redirect('billpayment/');
					exit();
				}
			}
		}else{
			$this->session->set_flashdata('message', 
				'<div class="row-fluid">
								<div class="alert alert-error">
									<button type="button" class="close" data-dismiss="alert">&times;</button>
									<h4>Error</h4>
									Data tidak lengkap</div>
									
							</div>
				');
			
			/* Catat Log */
			$aktivitas = "Auto Post cari_detail_nasabah"; 
			$status = "Fraud"; 
			$this->mlog->msaveLog($aktivitas,$status);
			/* End Catat Log */
			
			redirect('billpayment');
			exit();
		}
		
	}
	
	public function edit_billpayment(){
		$data['getMenu'] = $this->mmenu->mgetMenu();
		$data['getBiller'] = $this->mbillpayment->mGetBiller();
		$this->template->load('template', 'edit_billpayment',$data);
	}
	
	public function proses_edit_billpayment(){
		$cari = $this->input->post('cari');
		$BILLER = $this->input->post('BILLER');
		$S_IDPEL = $this->input->post('S_IDPEL');
		//print_r($BILLER);die;
		if($cari == "cari"){
			$data['BILLER'] = $BILLER;
			$data['getMenu'] = $this->mmenu->mgetMenu();
			$data['getBiller'] = $this->mbillpayment->mGetBiller();
			$data['getDataNasabah'] = $this->mbillpayment->mproses_edit_billpayment();
			//print_r($data['getDataNasabah']);die;
			
			if($data['getDataNasabah'] == NULL){
				//echo"";
				/* Catat Log */
				$aktivitas = "Edit Billpayment dengan Id Pelanggan ".$S_IDPEL; 
				$status = "Pencarian Gagal, Id pelanggan tidak ditemukan"; 
				$this->mlog->msaveLog($aktivitas,$status);
				/* End Catat Log */
					
				$this->session->set_flashdata('message', 
				'<div class="row-fluid">
								<div class="alert alert-error">
									<button type="button" class="close" data-dismiss="alert">&times;</button>
									<h4>Alert</h4>
									Data Tidak Ditemukan</div>
									
							</div>
				');
				redirect('billpayment/edit_billpayment');
			}else{
				/* Catat Log */
				$aktivitas = "Edit Billpayment dengan Id Pelanggan ".$S_IDPEL; 
				$status = "Pencarian Berhasil, Id pelanggan ditemukan"; 
				$this->mlog->msaveLog($aktivitas,$status);
				/* End Catat Log */
				$this->template->load('template', 'proses_edit_billpayment',$data);
			}
				
			
			
		}else{
			/* Catat Log */
			$aktivitas = "Auto Post proses_edit_billpayment"; 
			$status = "Fraud"; 
			$this->mlog->msaveLog($aktivitas,$status);
			/* End Catat Log */
			$this->session->set_flashdata('message', 
				'<div class="row-fluid">
								<div class="alert alert-error">
									<button type="button" class="close" data-dismiss="alert">&times;</button>
									<h4>Error</h4>
									Data tidak lengkap</div>
									
							</div>
				');
			redirect('billpayment/edit_billpayment');
		}
	}
	
	public function konfirmasi_edit_billpayment(){
		$data['getMenu'] = $this->mmenu->mgetMenu();
		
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
		
		$submit = $this->input->post('submit');
		
		if($submit == "Edit"){
		
			$data = array (
				'ID_PELANGGAN' => $ID_PELANGGAN,
				'BILLER' => $BILLER,
				'NO_REK_PENDEBETAN' => $NO_REK_PENDEBETAN,
				'NAMA_NASABAH' => $NAMA_NASABAH,
				'getNewTANNGAL_DEBET' => $getNewTANNGAL_DEBET,
				
				'NO_HP_SMS_NOTIF' => $NO_HP_SMS_NOTIF,
				'N_STSRECORD' => $N_STSRECORD,
				'S_LASTUPDATEUSER' => $S_USERINPUT,
				'ID_PELANGGAN_AWAL' => $ID_PELANGGAN_AWAL,
				'D_LASTUPDATE' => $S_TGLINPUT
			);
			
			$this->session->set_flashdata('message', 
				'<div class="row-fluid">
								<div class="alert alert-success">
									<button type="button" class="close" data-dismiss="alert">&times;</button>
									<h4>Konfirmasi</h4>
									Yakin edit data di bawah ini</div>
									
							</div>
				');
			$this->template->load('template', 'konfirmasi_edit_billpayment',$data);
		}else{
			$this->session->set_flashdata('message', 
				'<div class="row-fluid">
								<div class="alert alert-error">
									<button type="button" class="close" data-dismiss="alert">&times;</button>
									<h4>Error</h4>
									Silahkan isi data baru cari</div>
									
							</div>
				');
			redirect('billpayment/edit_billpayment');
		}
	}
	
	public function simpan_edit_billpayment(){
		$submit = $this->input->post('submit');
		$N_IDX_KODE_APP = $this->input->post('N_IDX_KODE_APP');
		
		if($submit == "Edit"){
			$data['getMenu'] = $this->mmenu->mgetMenu();
			$this->mbillpayment->msimpan_edit_billpayment();
			/* Catat Log */
			$aktivitas = "Edit Billpayment dengan N_IDX_KODE_APP ".$N_IDX_KODE_APP; 
			$status = "Edit data berhasil"; 
			$this->mlog->msaveLog($aktivitas,$status);
			/* End Catat Log */
			$this->session->set_flashdata('message', 
				'<div class="row-fluid">
								<div class="alert alert-success">
									<button type="button" class="close" data-dismiss="alert">&times;</button>
									<h4>Success</h4>
									Edit data berhasil</div>
									
							</div>
				');
			redirect('billpayment/edit_billpayment');
		}else{
			/* Catat Log */
			$aktivitas = "Auto Post simpan_edit_billpayment"; 
			$status = "Fraud"; 
			$this->mlog->msaveLog($aktivitas,$status);
			/* End Catat Log */
			$this->session->set_flashdata('message', 
				'<div class="row-fluid">
								<div class="alert alert-error">
									<button type="button" class="close" data-dismiss="alert">&times;</button>
									<h4>Error</h4>
									Data tidak lengkap</div>
									
							</div>
				');
			redirect('billpayment/edit_billpayment');
		}
	}
	
	public function hapus_billpayment(){
		$data['getMenu'] = $this->mmenu->mgetMenu();
		$data['getBiller'] = $this->mbillpayment->mGetBiller();
		$this->template->load('template', 'hapus_billpayment',$data);
	}
	
	public function proses_hapus_billpayment(){
		$cari = $this->input->post('cari');
		$S_IDPEL = $this->input->post('S_IDPEL');
		//echo $S_IDPEL;die;
		if($cari == "cari"){
			$data['getMenu'] = $this->mmenu->mgetMenu();
			$data['getBiller'] = $this->mbillpayment->mGetBiller();
			$data['getDataNasabah'] = $this->mbillpayment->mproses_hapus_billpayment();
			
			if($data['getDataNasabah'] == NULL){
				//echo"";
				
				/* Catat Log */
				$aktivitas = "Proses Hapus Billpayment dengan Id Pelanggan ".$S_IDPEL; 
				$status = "Pencarian Gagal, Id pelanggan tidak ditemukan"; 
				$this->mlog->msaveLog($aktivitas,$status);
				/* End Catat Log */
				
				$this->session->set_flashdata('message', 
				'<div class="row-fluid">
								<div class="alert alert-error">
									<button type="button" class="close" data-dismiss="alert">&times;</button>
									<h4>Alert</h4>
									Data Tidak Ditemukan</div>
									
							</div>
				');
				redirect('billpayment/hapus_billpayment');
			}else{
				/* Catat Log */
				$aktivitas = "Proses  Hapus Billpayment dengan Id Pelanggan ".$S_IDPEL; 
				$status = "Pencarian Sukses, Id pelanggan ditemukan"; 
				$this->mlog->msaveLog($aktivitas,$status);
				/* End Catat Log */
				$this->template->load('template', 'proses_hapus_billpayment',$data);
			}
		}else{
			/* Catat Log */
			$aktivitas = "Auto Post proses_hapus_billpayment"; 
			$status = "Fraud"; 
			$this->mlog->msaveLog($aktivitas,$status);
			/* End Catat Log */
			$this->session->set_flashdata('message', 
				'<div class="row-fluid">
								<div class="alert alert-error">
									<button type="button" class="close" data-dismiss="alert">&times;</button>
									<h4>Error</h4>
									Silahkan isi data baru cari</div>
									
							</div>
				');
			redirect('billpayment/hapus_billpayment');
		}
	}
	
	public function simpan_hapus_billpayment(){
		$submit = $this->input->post('submit');
		$N_IDX_KODE_APP = $this->input->post('N_IDX_KODE_APP');
		
		if($submit == "Hapus"){
			$data['getMenu'] = $this->mmenu->mgetMenu();
			$this->mbillpayment->msimpan_hapus_billpayment();

			/* Catat Log */
			$aktivitas = "Hapus Billpayment dengan N_IDX_KODE_APP ".$N_IDX_KODE_APP; 
			$status = "Hapus Billpayment Sukses"; 
			$this->mlog->msaveLog($aktivitas,$status);
			/* End Catat Log */

			$this->session->set_flashdata('message', 
				'<div class="row-fluid">
								<div class="alert alert-success">
									<button type="button" class="close" data-dismiss="alert">&times;</button>
									<h4>Success</h4>
									Hapus data berhasil</div>
									
							</div>
				');
			redirect('billpayment/hapus_billpayment');
		}else{
			/* Catat Log */
			$aktivitas = "Auto Post simpan_hapus_billpayment"; 
			$status = "Fraud"; 
			$this->mlog->msaveLog($aktivitas,$status);
			/* End Catat Log */
			$this->session->set_flashdata('message', 
				'<div class="row-fluid">
								<div class="alert alert-error">
									<button type="button" class="close" data-dismiss="alert">&times;</button>
									<h4>Error</h4>
									Silahkan isi data baru hapus</div>
									
							</div>
				');
			redirect('billpayment/hapus_billpayment');
		}
	}

	
	
	
	
}

/* End of file Billpayment.php */
