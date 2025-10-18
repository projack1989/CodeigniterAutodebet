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
				//echo"daftaR";die;
				$jnsBILLER = $this->input->post('BILLER');
				// Cek Id Pelanggan yg telah dikonversi
				$getNewIdPel = $this->cekIdPelanggan($jnsBILLER,$ID_PELANGGAN);
				//print_r($jnsBILLER);die;
				// Cek validasi Biller yang terdaftar
				$this->dbautodebet->SELECT("ta.S_KODE_APP,ta.N_STATUS,ta.S_USERUPDATE,ta.S_LASTUPDATE,pa.Nama_App");
				$this->dbautodebet->from("TS_APP ta");
				$this->dbautodebet->join("[DB_EPAYMENT].[dbo].[Parm_App] pa","pa.kode_app = ta.S_KODE_APP");
				$this->dbautodebet->where("ta.S_KODE_APP",$jnsBILLER);
				$this->dbautodebet->where("ta.N_STATUS",1);
				$this->dbautodebet->order_by("ta.S_KODE_APP","asc");
				$cekBiller = $this->dbautodebet->get();
				// End Cek validasi Biller
				
				// Cek ID Pelanggan untuk Telkomsel
				$ID_PELANGGAN_TELKOMSEL = preg_replace('/\s+/','',$this->input->post('idTelkomsel'));
				$cekPendaftaranTlkm = $this->dbautodebet->query("select * from TM_NASABAH where S_IDPEL='$ID_PELANGGAN_TELKOMSEL' and N_STSRECORD not in ('9','11')");
				
				// Cek ID Pelanggan untuk XL
				$ID_PELANGGAN_XL = preg_replace('/\s+/','',$this->input->post('idXl'));
				$cekPendaftaranXL = $this->dbautodebet->query("select * from TM_NASABAH where S_IDPEL='$ID_PELANGGAN_XL' and N_STSRECORD not in ('9','11')");
				
				// Cek ID Pelanggan yang sudah terdafar Non Telkomsel dan XL
				$cekPendaftaran = $this->dbautodebet->query("select * from TM_NASABAH where S_IDPEL='$getNewIdPel' and N_STSRECORD not in ('9','11')");
				// End Cek ID Pelanggan yang sudah terdafar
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
				} 
				if($cekBiller->num_rows == 0){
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
				}
				// End Cek validasi Biller yang terdaftar
				//print_r($jnsBILLER);die;
				// Validasi Biller PLN
				if($jnsBILLER == "T002"){
					$this->form_validation->set_rules('ID_PELANGGAN', 'ID_PELANGGAN', 'required');
					$this->form_validation->set_rules('NAMA_NASABAH', 'NAMA_NASABAH', 'required');
					$this->form_validation->set_rules('BILLER', 'BILLER', 'required');
					$this->form_validation->set_rules('TANGGAL_DEBET', 'TANGGAL_DEBET', 'required');
					$this->form_validation->set_rules('NO_HP_SMS_NOTIF', 'NO_HP_SMS_NOTIF', 'required');
					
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
						exit();
					}else{
						$ID_PELANGGAN_PLN = preg_replace('/\s+/','',$this->input->post('ID_PELANGGAN'));
						$this->mbillpayment->msimpan_pendaftaran();
						$this->session->set_flashdata('message', 
							'<div class="row-fluid">
											<div class="alert alert-success">
												<button type="button" class="close" data-dismiss="alert">&times;</button>
												<h4>Succes</h4>
												Pendaftaran Bill Payment berhasil dengan No. Rek '.$NO_REK_PENDEBETAN.' dan ID Pelanggan yang terekam di sistem adalah '.$ID_PELANGGAN_PLN.'</div>
												
										</div>
							');
						
						/* Catat Log */
						$aktivitas = "Pendaftaran Data Nasabah dengan No. Rek ".$NO_REK_PENDEBETAN." dan ID Pelanggan yang terekam di sistem adalah ".$ID_PELANGGAN_PLN; 
						$status = "Pendaftaran Billpayment Berhasil"; 
						$this->mlog->msaveLog($aktivitas,$status);
						/* End Catat Log */
						
						redirect('billpayment/');
						exit();
					}
				// Validasi Biller TELKOM
				}else if($jnsBILLER == "T005"){
					//echo "telkom";
					
					$countNmrTelepon = strlen(trim($NMR_TELEPON));
					
					$KODE_AREA = $this->input->post('KODE_AREA');
					$NMR_TELEPON = $this->input->post('NMR_TELEPON');
					$countNmrTelepon = strlen($NMR_TELEPON);
					
					if($countNmrTelepon == 6){
						$ID_PELANGGAN_TELKOM = "0".$KODE_AREA."000".$NMR_TELEPON;
					}else if($countNmrTelepon == 7){
						$ID_PELANGGAN_TELKOM = "0".$KODE_AREA."00".$NMR_TELEPON;
					}else if($countNmrTelepon == 8){
						$ID_PELANGGAN_TELKOM = "0".$KODE_AREA."0".$NMR_TELEPON;
					}else{
						$ID_PELANGGAN_TELKOM = "0".$KODE_AREA.$NMR_TELEPON;
					}
					//print_r($KODE_AREA);
					//print_r($countNmrTelepon);
					//die;
					
					// Cek untuk validasi untuk Biller Telkom
					$this->dbautodebet->SELECT("TKA.S_KODE_AREA");
					$this->dbautodebet->from("[DB_AUTODEBET_BP].[dbo].[TM_KODE_AREA] TKA");
					$this->dbautodebet->where("TKA.S_KODE_AREA",$KODE_AREA);
					$this->dbautodebet->where("TKA.N_STATUS",1);
					$cekKdArea = $this->dbautodebet->get();
					// End cek Biller Telkom
					
					$this->form_validation->set_rules('NAMA_NASABAH', 'NAMA_NASABAH', 'required');
					$this->form_validation->set_rules('BILLER', 'BILLER', 'required');
					$this->form_validation->set_rules('KODE_AREA', 'KODE_AREA', 'required');
					$this->form_validation->set_rules('NMR_TELEPON', 'NMR_TELEPON', 'required');
					$this->form_validation->set_rules('TANGGAL_DEBET', 'TANGGAL_DEBET', 'required');
					$this->form_validation->set_rules('NO_HP_SMS_NOTIF', 'NO_HP_SMS_NOTIF', 'required');
					
					if($countNmrTelepon <= 5){
						$this->session->set_flashdata('message', 
						'<div class="row-fluid">
										<div class="alert alert-error">
											<button type="button" class="close" data-dismiss="alert">&times;</button>
											<h4>Error</h4>
											Pendaftaran gagal karena format nomor telepon salah. Panjang nomor telepon minimal 6 digit dan Maximal 9 digit</div>
											
									</div>
						');
						/* Catat Log */
						$aktivitas = "Pendaftaran Nasabah dengan No. Rek ".$NO_REK_PENDEBETAN; 
						$status = "Pendaftaran gagal karena format nomor telepon salah. Panjang nomor telepon minimal 6 digit dan Maximal 9 digit"; 
						$this->mlog->msaveLog($aktivitas,$status);
						/* End Catat Log */
						redirect('billpayment');
						exit();
					}else if($countNmrTelepon > 9){
						$this->session->set_flashdata('message', 
						'<div class="row-fluid">
										<div class="alert alert-error">
											<button type="button" class="close" data-dismiss="alert">&times;</button>
											<h4>Error</h4>
											Pendaftaran gagal karena format nomor telepon salah. Panjang nomor telepon minimal 6 digit dan Maximal 9 digit</div>
											
									</div>
						');
						/* Catat Log */
						$aktivitas = "Pendaftaran Nasabah dengan No. Rek ".$NO_REK_PENDEBETAN; 
						$status = "Pendaftaran gagal karena format nomor telepon salah. Panjang nomor telepon minimal 6 digit dan Maximal 9 digit"; 
						$this->mlog->msaveLog($aktivitas,$status);
						/* End Catat Log */
						redirect('billpayment');
						exit();
					}else if ($this->form_validation->run() == FALSE){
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
						exit();
					}else if($cekKdArea->num_rows == 0){
						$this->session->set_flashdata('message', 
							'<div class="row-fluid">
											<div class="alert alert-error">
												<button type="button" class="close" data-dismiss="error">&times;</button>
												<h4>Error</h4>
												Pendaftaran gagal karena Kode Area tidak terdafar</div>
												
										</div>
							');
						/* Catat Log */
						$aktivitas = "Pendaftaran Telkom dengan Data Nasabah No. Rek ".$NO_REK_PENDEBETAN; 
						$status = "Fraud, Pendaftaran gagal karena Kode Area tidak terdafar"; 
						$this->mlog->msaveLog($aktivitas,$status);
						/* End Catat Log */
						
						redirect('billpayment/');
						exit();
					}else{
						//echo"simpan";die;
						$this->mbillpayment->msimpan_pendaftaran();
						$this->session->set_flashdata('message', 
							'<div class="row-fluid">
											<div class="alert alert-success">
												<button type="button" class="close" data-dismiss="alert">&times;</button>
												<h4>Succes</h4>
												Pendaftaran Bill Payment berhasil dengan No. Rek '.$NO_REK_PENDEBETAN.' dan ID Pelanggan yang terekam di sistem adalah '.$ID_PELANGGAN_TELKOM.'</div>
												
										</div>
							');
						
						/* Catat Log */
						$aktivitas = 'Pendaftaran Billpayment Telkom dengan No. Rek '.$NO_REK_PENDEBETAN.' dan ID Pelanggan yang terekam di sistem adalah '.$ID_PELANGGAN_TELKOM.' Berhasil';
						$status = "Pendaftaran Billpayment Berhasil"; 
						$this->mlog->msaveLog($aktivitas,$status);
						/* End Catat Log */
						
						redirect('billpayment/');
						exit();
					}
				// Validasi Biller Telkomsel
				}else if($jnsBILLER == "T020"){
					//echo"T020";die;
					$ID_PELANGGAN = preg_replace('/\s+/','',$this->input->post('idTelkomsel'));
					//$ID_PELANGGAN = $this->input->post('idTelkomsel');
					$this->form_validation->set_rules('NO_REK_PENDEBETAN', 'NO_REK_PENDEBETAN', 'required');
					$this->form_validation->set_rules('NAMA_NASABAH', 'NAMA_NASABAH', 'required');
					$this->form_validation->set_rules('BILLER', 'BILLER', 'required');
					$this->form_validation->set_rules('idTelkomsel', 'idTelkomsel', 'required');
					$this->form_validation->set_rules('TANGGAL_DEBET', 'TANGGAL_DEBET', 'required');
					$this->form_validation->set_rules('NO_HP_SMS_NOTIF', 'NO_HP_SMS_NOTIF', 'required');
					
					$digitAwal = substr($ID_PELANGGAN,0,1);
					//die;
					//print_r($numRowsTelkomsel);die;
					if ($this->form_validation->run() == FALSE){
						//echo"Form tidak diisi lengkap";die;
						$this->session->set_flashdata('message', 
						'<div class="row-fluid">
										<div class="alert alert-error">
											<button type="button" class="close" data-dismiss="alert">&times;</button>
											<h4>Error</h4>
											Silahkan Lengkapi semua data</div>
											
									</div>
						');
						/* Catat Log */
						$aktivitas = "Pendaftaran Biller Telkomsel gagal, Nasabah dengan No. Rek ".$NO_REK_PENDEBETAN; 
						$status = "Form tidak diisi dengan lengkap"; 
						$this->mlog->msaveLog($aktivitas,$status);
						/* End Catat Log */
						redirect('billpayment');
						exit();
					}else if ($cekPendaftaranTlkm->num_rows() > 0){
						$this->session->set_flashdata('message', 
							'<div class="row-fluid">
											<div class="alert alert-error">
												<button type="button" class="close" data-dismiss="error">&times;</button>
												<h4>Error</h4>
												Pendaftaran gagal karena ID Pelanggan sudah terdafar</div>
												
										</div>
							');
						/* Catat Log */
						$aktivitas = "Pendaftaran Biller Telkomsel dengan Data Nasabah dengan No. Rek ".$NO_REK_PENDEBETAN; 
						$status = "Pendaftaran gagal karena ID Pelanggan sudah terdafar"; 
						$this->mlog->msaveLog($aktivitas,$status);
						/* End Catat Log */
						
						redirect('billpayment/');
						exit();			
					}else if($digitAwal == 0){
						//echo"nyamep sini 0";die;
						// Ambil 4 digit pertama 
						$getPrefix = substr($ID_PELANGGAN,0,4);
						$this->db->select("S_KODE_PREFIX");
						$this->db->from("TM_NOMOR_OPERATOR");
						$this->db->where("S_KODE_PREFIX",$getPrefix);
						$this->db->where("N_STATUS",1);
						$get = $this->db->get();
						if ($get->num_rows() == 0){
							echo"tidak lolos validasi";die;
							$this->session->set_flashdata('message', 
							'<div class="row-fluid">
											<div class="alert alert-error">
												<button type="button" class="close" data-dismiss="alert">&times;</button>
												<h4>Error</h4>
												Pendaftaran gagal prefix '.$getPrefix.' untuk pendaftaran Telkomsel tidak valid</div>
												
										</div>
							');
							/* Catat Log */
							$aktivitas = "Pendaftaran Biller Telkomsel gagal, Nasabah dengan No. Rek ".$NO_REK_PENDEBETAN. " prefix ".$getPrefix." tidak valid"; 
							$status = "Pendaftaran Biller Telkomsel gagal"; 
							$this->mlog->msaveLog($aktivitas,$status);
							/* End Catat Log */
							redirect('billpayment');
							exit();
						}else{
							// Jika lolos validasi bisa langsung ke proses simpan
							$this->mbillpayment->msimpan_pendaftaran();
							$this->session->set_flashdata('message', 
								'<div class="row-fluid">
												<div class="alert alert-success">
													<button type="button" class="close" data-dismiss="alert">&times;</button>
													<h4>Succes</h4>
													Pendaftaran Bill Payment berhasil dengan No. Rek '.$NO_REK_PENDEBETAN.' dan ID Pelanggan yang terekam di sistem adalah '.$ID_PELANGGAN.'</div>
													
											</div>
								');
							
							/* Catat Log */
							$aktivitas = "Pendaftaran Data Nasabah dengan No. Rek ".$NO_REK_PENDEBETAN." dan ID Pelanggan yang terekam di sistem adalah ".$ID_PELANGGAN; 
							$status = "Pendaftaran Billpayment Berhasil"; 
							$this->mlog->msaveLog($aktivitas,$status);
							/* End Catat Log */
							
							redirect('billpayment/');
							exit();
						}
					}else if($digitAwal == 6){
						//echo"nyamep sini 6";die;
						// Ambil 4 digit pertama 
						$getPrefix = substr($ID_PELANGGAN,0,5);
						$newPrefix = str_replace("62","0",$getPrefix);
						//print_r($newPrefix);die;
						$this->db->select("S_KODE_PREFIX");
						$this->db->from("TM_NOMOR_OPERATOR");
						$this->db->where("S_KODE_PREFIX",$newPrefix);
						$this->db->where("N_STATUS",1);
						$get = $this->db->get();
						if ($get->num_rows() == 0){
							//echo"Form tidak diisi lengkap";die;
							$this->session->set_flashdata('message', 
							'<div class="row-fluid">
											<div class="alert alert-error">
												<button type="button" class="close" data-dismiss="alert">&times;</button>
												<h4>Error</h4>
												Pendaftaran gagal prefix '.$newPrefix.' untuk pendaftaran Telkomsel tidak valid</div>
												
										</div>
							');
							/* Catat Log */
							$aktivitas = "Pendaftaran Biller Telkomsel gagal, Nasabah dengan No. Rek ".$NO_REK_PENDEBETAN. " prefix ".$newPrefix." tidak valid"; 
							$status = "Pendaftaran Biller Telkomsel gagal"; 
							$this->mlog->msaveLog($aktivitas,$status);
							/* End Catat Log */
							redirect('billpayment');
							exit();
						}else{
							// Jika lolos validasi bisa langsung ke proses simpan
							$this->mbillpayment->msimpan_pendaftaran();
							$this->session->set_flashdata('message', 
								'<div class="row-fluid">
												<div class="alert alert-success">
													<button type="button" class="close" data-dismiss="alert">&times;</button>
													<h4>Succes</h4>
													Pendaftaran Bill Payment berhasil dengan No. Rek '.$NO_REK_PENDEBETAN.' dan ID Pelanggan yang terekam di sistem adalah '.$ID_PELANGGAN.'</div>
													
											</div>
								');
							
							/* Catat Log */
							$aktivitas = "Pendaftaran Data Nasabah dengan No. Rek ".$NO_REK_PENDEBETAN." dan ID Pelanggan yang terekam di sistem adalah ".$ID_PELANGGAN; 
							$status = "Pendaftaran Billpayment Berhasil"; 
							$this->mlog->msaveLog($aktivitas,$status);
							/* End Catat Log */
							
							redirect('billpayment/');
							exit();
						}
					}else{
						//echo"nyamep sini";die;
						//$ID_PELANGGAN_PLN = preg_replace('/\s+/','',$this->input->post('ID_PELANGGAN'));
						$this->mbillpayment->msimpan_pendaftaran();
						$this->session->set_flashdata('message', 
							'<div class="row-fluid">
											<div class="alert alert-success">
												<button type="button" class="close" data-dismiss="alert">&times;</button>
												<h4>Succes</h4>
												Pendaftaran Bill Payment berhasil dengan No. Rek '.$NO_REK_PENDEBETAN.' dan ID Pelanggan yang terekam di sistem adalah '.$ID_PELANGGAN.'</div>
												
										</div>
							');
						
						/* Catat Log */
						$aktivitas = "Pendaftaran Data Nasabah dengan No. Rek ".$NO_REK_PENDEBETAN." dan ID Pelanggan yang terekam di sistem adalah ".$ID_PELANGGAN; 
						$status = "Pendaftaran Billpayment Berhasil"; 
						$this->mlog->msaveLog($aktivitas,$status);
						/* End Catat Log */
						
						redirect('billpayment/');
						exit();
					}
				// Validasi Biller XL
				}else if($jnsBILLER == "T021"){
					//echo"T020";die;
					$ID_PELANGGAN = preg_replace('/\s+/','',$this->input->post('idXl'));
					//$ID_PELANGGAN = $this->input->post('idTelkomsel');
					$this->form_validation->set_rules('NO_REK_PENDEBETAN', 'NO_REK_PENDEBETAN', 'required');
					$this->form_validation->set_rules('NAMA_NASABAH', 'NAMA_NASABAH', 'required');
					$this->form_validation->set_rules('BILLER', 'BILLER', 'required');
					$this->form_validation->set_rules('idXl', 'idXl', 'required');
					$this->form_validation->set_rules('TANGGAL_DEBET', 'TANGGAL_DEBET', 'required');
					$this->form_validation->set_rules('NO_HP_SMS_NOTIF', 'NO_HP_SMS_NOTIF', 'required');
					
					$digitAwal = substr($ID_PELANGGAN,0,1);
					
					// START XL
					if ($this->form_validation->run() == FALSE){
						//echo"Form tidak diisi lengkap";die;
						$this->session->set_flashdata('message', 
						'<div class="row-fluid">
										<div class="alert alert-error">
											<button type="button" class="close" data-dismiss="alert">&times;</button>
											<h4>Error</h4>
											Silahkan Lengkapi semua data</div>
											
									</div>
						');
						/* Catat Log */
						$aktivitas = "Pendaftaran Biller Telkomsel gagal, Nasabah dengan No. Rek ".$NO_REK_PENDEBETAN; 
						$status = "Form tidak diisi dengan lengkap"; 
						$this->mlog->msaveLog($aktivitas,$status);
						/* End Catat Log */
						redirect('billpayment');
						exit();
					}else if ($cekPendaftaranXL->num_rows() > 0){
						$this->session->set_flashdata('message', 
							'<div class="row-fluid">
											<div class="alert alert-error">
												<button type="button" class="close" data-dismiss="error">&times;</button>
												<h4>Error</h4>
												Pendaftaran gagal karena ID Pelanggan sudah terdafar</div>
												
										</div>
							');
						/* Catat Log */
						$aktivitas = "Pendaftaran Biller XL dengan Data Nasabah dengan No. Rek ".$NO_REK_PENDEBETAN; 
						$status = "Pendaftaran gagal karena ID Pelanggan sudah terdafar"; 
						$this->mlog->msaveLog($aktivitas,$status);
						/* End Catat Log */
						
						redirect('billpayment/');
						exit();
					}else if($digitAwal == 0){
						// Ambil 4 digit pertama 
						$getPrefix = substr($ID_PELANGGAN,0,4);
						$this->db->select("S_KODE_PREFIX");
						$this->db->from("TM_NOMOR_OPERATOR");
						$this->db->where("S_KODE_PREFIX",$getPrefix);
						$this->db->where("N_STATUS",1);
						$get = $this->db->get();
						if ($get->num_rows() == 0){
							//echo"Form tidak diisi lengkap";die;
							$this->session->set_flashdata('message', 
							'<div class="row-fluid">
											<div class="alert alert-error">
												<button type="button" class="close" data-dismiss="alert">&times;</button>
												<h4>Error</h4>
												Pendaftaran gagal prefix '.$getPrefix.' untuk pendaftaran XL tidak valid</div>
												
										</div>
							');
							/* Catat Log */
							$aktivitas = "Pendaftaran Biller XL gagal, Nasabah dengan No. Rek ".$NO_REK_PENDEBETAN. " prefix ".$getPrefix." tidak valid"; 
							$status = "Pendaftaran Biller XL gagal"; 
							$this->mlog->msaveLog($aktivitas,$status);
							/* End Catat Log */
							redirect('billpayment');
							exit();
						}else{
							$this->mbillpayment->msimpan_pendaftaran();
							$this->session->set_flashdata('message', 
								'<div class="row-fluid">
												<div class="alert alert-success">
													<button type="button" class="close" data-dismiss="alert">&times;</button>
													<h4>Succes</h4>
													Pendaftaran Bill Payment berhasil dengan No. Rek '.$NO_REK_PENDEBETAN.' dan ID Pelanggan yang terekam di sistem adalah '.$ID_PELANGGAN.'</div>
													
											</div>
								');
							
							/* Catat Log */
							$aktivitas = "Pendaftaran Data Nasabah dengan No. Rek ".$NO_REK_PENDEBETAN." dan ID Pelanggan yang terekam di sistem adalah ".$ID_PELANGGAN; 
							$status = "Pendaftaran Billpayment Berhasil"; 
							$this->mlog->msaveLog($aktivitas,$status);
							/* End Catat Log */
							
							redirect('billpayment/');
							exit();
						}
					}else if($digitAwal == 6){
						// Ambil 4 digit pertama 
						$getPrefix = substr($ID_PELANGGAN,0,5);
						$newPrefix = str_replace("62","0",$getPrefix);
						//print_r($newPrefix);die;
						$this->db->select("S_KODE_PREFIX");
						$this->db->from("TM_NOMOR_OPERATOR");
						$this->db->where("S_KODE_PREFIX",$newPrefix);
						$this->db->where("N_STATUS",1);
						$get = $this->db->get();
						if ($get->num_rows() == 0){
							//echo"Form tidak diisi lengkap";die;
							$this->session->set_flashdata('message', 
							'<div class="row-fluid">
											<div class="alert alert-error">
												<button type="button" class="close" data-dismiss="alert">&times;</button>
												<h4>Error</h4>
												Pendaftaran gagal prefix '.$newPrefix.' untuk pendaftaran XL tidak valid</div>
												
										</div>
							');
							/* Catat Log */
							$aktivitas = "Pendaftaran Biller XL gagal, Nasabah dengan No. Rek ".$NO_REK_PENDEBETAN. " prefix ".$newPrefix." tidak valid"; 
							$status = "Pendaftaran Biller XL gagal"; 
							$this->mlog->msaveLog($aktivitas,$status);
							/* End Catat Log */
							redirect('billpayment');
							exit();
						}else{
							$this->mbillpayment->msimpan_pendaftaran();
							$this->session->set_flashdata('message', 
								'<div class="row-fluid">
												<div class="alert alert-success">
													<button type="button" class="close" data-dismiss="alert">&times;</button>
													<h4>Succes</h4>
													Pendaftaran Bill Payment berhasil dengan No. Rek '.$NO_REK_PENDEBETAN.' dan ID Pelanggan yang terekam di sistem adalah '.$ID_PELANGGAN.'</div>
													
											</div>
								');
							
							/* Catat Log */
							$aktivitas = "Pendaftaran Data Nasabah dengan No. Rek ".$NO_REK_PENDEBETAN." dan ID Pelanggan yang terekam di sistem adalah ".$ID_PELANGGAN; 
							$status = "Pendaftaran Billpayment Berhasil"; 
							$this->mlog->msaveLog($aktivitas,$status);
							/* End Catat Log */
							
							redirect('billpayment/');
							exit();
						}
					}else if($digitAwal != 0){ // Jika awalan nomor telepon bukan 0 dan 6 alias diisi asal
						$this->session->set_flashdata('message', 
						'<div class="row-fluid">
										<div class="alert alert-error">
											<button type="button" class="close" data-dismiss="alert">&times;</button>
											<h4>Error</h4>
											Pendaftaran gagal prefix '.$getPrefix.' untuk pendaftaran XL tidak valid</div>
											
									</div>
						');
						/* Catat Log */
						$aktivitas = "Pendaftaran Biller XL gagal, Nasabah dengan No. Rek ".$NO_REK_PENDEBETAN. " prefix ".$getPrefix." tidak valid"; 
						$status = "Pendaftaran Biller XL gagal"; 
						$this->mlog->msaveLog($aktivitas,$status);
						/* End Catat Log */
						redirect('billpayment');
						exit();
					}else if($digitAwal != 6){ // Jika awalan nomor telepon bukan 0 dan 6 alias diisi asal
						$this->session->set_flashdata('message', 
						'<div class="row-fluid">
										<div class="alert alert-error">
											<button type="button" class="close" data-dismiss="alert">&times;</button>
											<h4>Error</h4>
											Pendaftaran gagal prefix '.$getPrefix.' untuk pendaftaran XL tidak valid</div>
											
									</div>
						');
						/* Catat Log */
						$aktivitas = "Pendaftaran Biller XL gagal, Nasabah dengan No. Rek ".$NO_REK_PENDEBETAN. " prefix ".$getPrefix." tidak valid"; 
						$status = "Pendaftaran Biller XL gagal"; 
						$this->mlog->msaveLog($aktivitas,$status);
						/* End Catat Log */
						redirect('billpayment');
						exit();
					}else{
						//$ID_PELANGGAN_PLN = preg_replace('/\s+/','',$this->input->post('ID_PELANGGAN'));
						$this->mbillpayment->msimpan_pendaftaran();
						$this->session->set_flashdata('message', 
							'<div class="row-fluid">
											<div class="alert alert-success">
												<button type="button" class="close" data-dismiss="alert">&times;</button>
												<h4>Succes</h4>
												Pendaftaran Bill Payment berhasil dengan No. Rek '.$NO_REK_PENDEBETAN.' dan ID Pelanggan yang terekam di sistem adalah '.$ID_PELANGGAN.'</div>
												
										</div>
							');
						
						/* Catat Log */
						$aktivitas = "Pendaftaran Data Nasabah dengan No. Rek ".$NO_REK_PENDEBETAN." dan ID Pelanggan yang terekam di sistem adalah ".$ID_PELANGGAN; 
						$status = "Pendaftaran Billpayment Berhasil"; 
						$this->mlog->msaveLog($aktivitas,$status);
						/* End Catat Log */
						
						redirect('billpayment/');
						exit();
					}
					// END VALIDASI XL
					
				// Validasi Biller Internet Telkom / Indiehome
				}else if($jnsBILLER == "T022"){
					$countIndieHome = strlen($ID_PELANGGAN);
					
					$this->form_validation->set_rules('ID_PELANGGAN', 'ID_PELANGGAN', 'required');
					$this->form_validation->set_rules('NAMA_NASABAH', 'NAMA_NASABAH', 'required');
					$this->form_validation->set_rules('BILLER', 'BILLER', 'required');
					$this->form_validation->set_rules('TANGGAL_DEBET', 'TANGGAL_DEBET', 'required');
					$this->form_validation->set_rules('NO_HP_SMS_NOTIF', 'NO_HP_SMS_NOTIF', 'required');
					
					$Indie = substr($ID_PELANGGAN,0,1);
					//print_r($countIndieHome);die;
					if($countIndieHome != 12){
						$this->session->set_flashdata('message', 
						'<div class="row-fluid">
										<div class="alert alert-error">
											<button type="button" class="close" data-dismiss="alert">&times;</button>
											<h4>Error</h4>
											Pendaftaran Internet Telkom / Indihome gagal karena format Id Pelanggan salah. Panjang Id Pelanggan harus 12 digit</div>
											
									</div>
						');
						/* Catat Log */
						$aktivitas = "Pendaftaran Nasabah dengan No. Rek ".$NO_REK_PENDEBETAN; 
						$status = "Pendaftaran Internet Telkom / Indihome gagal karena format Id Pelanggan salah. Panjang Id Pelanggan harus 12 digit"; 
						$this->mlog->msaveLog($aktivitas,$status);
						/* End Catat Log */
						redirect('billpayment');
						exit();
					}else if ($this->form_validation->run() == FALSE){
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
						exit();	
					}else if($Indie != 1){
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
					}else{
						$ID_PELANGGAN_INDIEHOME = preg_replace('/\s+/','',$this->input->post('ID_PELANGGAN'));
						$VALID_ID_PELANGGAN_INDIEHOME = "0".$ID_PELANGGAN_INDIEHOME;
			
						$this->mbillpayment->msimpan_pendaftaran();
						$this->session->set_flashdata('message', 
							'<div class="row-fluid">
											<div class="alert alert-success">
												<button type="button" class="close" data-dismiss="alert">&times;</button>
												<h4>Succes</h4>
												Pendaftaran Bill Payment berhasil dengan No. Rek '.$NO_REK_PENDEBETAN.' dan ID Pelanggan yang terekam di sistem adalah '.$VALID_ID_PELANGGAN_INDIEHOME.'</div>
										</div>
							');
						
						/* Catat Log */
						$aktivitas = 'Pendaftaran Billpayment Indihome dengan No. Rek '.$NO_REK_PENDEBETAN.' dan ID Pelanggan yang terekam di sistem adalah '.$VALID_ID_PELANGGAN_INDIEHOME.' Berhasil'; 
						$status = "Pendaftaran Billpayment Berhasil"; 
						$this->mlog->msaveLog($aktivitas,$status);
						/* End Catat Log */
						
						redirect('billpayment/');
						exit();
					}
				//}else if($jnsBILLER == "T023"){
				}else{
					$countTransvision = strlen($ID_PELANGGAN);
					
					$this->form_validation->set_rules('ID_PELANGGAN', 'ID_PELANGGAN', 'required');
					$this->form_validation->set_rules('NAMA_NASABAH', 'NAMA_NASABAH', 'required');
					$this->form_validation->set_rules('BILLER', 'BILLER', 'required');
					$this->form_validation->set_rules('TANGGAL_DEBET', 'TANGGAL_DEBET', 'required');
					$this->form_validation->set_rules('NO_HP_SMS_NOTIF', 'NO_HP_SMS_NOTIF', 'required');
					
					$Trans = substr($ID_PELANGGAN,0,3);
					
					if($countTransvision != 12){
						$this->session->set_flashdata('message', 
						'<div class="row-fluid">
										<div class="alert alert-error">
											<button type="button" class="close" data-dismiss="alert">&times;</button>
											<h4>Error</h4>
											Pendaftaran Transvision gagal karena format Id Pelanggan salah. Panjang Id Pelanggan harus 12 digit</div>
											
									</div>
						');
						/* Catat Log */
						$aktivitas = "Pendaftaran Nasabah dengan No. Rek ".$NO_REK_PENDEBETAN; 
						$status = "Pendaftaran Transvision gagal karena format Id Pelanggan salah. Panjang Id Pelanggan harus 12 digit"; 
						$this->mlog->msaveLog($aktivitas,$status);
						/* End Catat Log */
						redirect('billpayment');
						exit();
					}else if ($this->form_validation->run() == FALSE){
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
						exit();	
					}else if($Trans != 127){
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
					}else{
						$ID_PELANGGAN_TRANSVISION = preg_replace('/\s+/','',$this->input->post('ID_PELANGGAN'));
						$VALID_ID_PELANGGAN_TRANSVISION = "0".$ID_PELANGGAN_TRANSVISION;
						
						$this->mbillpayment->msimpan_pendaftaran();
						$this->session->set_flashdata('message', 
							'<div class="row-fluid">
											<div class="alert alert-success">
												<button type="button" class="close" data-dismiss="alert">&times;</button>
												<h4>Succes</h4>
												Pendaftaran Bill Payment berhasil dengan No. Rek '.$NO_REK_PENDEBETAN.' dan ID Pelanggan yang terekam di sistem adalah '.$VALID_ID_PELANGGAN_TRANSVISION.'</div>
										</div>
							');
						
						/* Catat Log */
						$aktivitas = 'Pendaftaran Billpayment Transvision dengan No. Rek '.$NO_REK_PENDEBETAN.' dan ID Pelanggan yang terekam di sistem adalah '.$VALID_ID_PELANGGAN_TRANSVISION.' Berhasil';
						$status = "Pendaftaran Billpayment Berhasil"; 
						$this->mlog->msaveLog($aktivitas,$status);
						/* End Catat Log */
						
						redirect('billpayment/');
						exit();
					}
				}
			}
	}
	
	public function input_role(){
		$this->load->view('input_role');
	}
	
	public function edit_billpayment(){
		$data['getMenu'] = $this->mmenu->mgetMenu();
		$data['getBiller'] = $this->mbillpayment->mGetBiller();
		$data['getArea'] = $this->mbillpayment->mgetArea();
		$this->template->load('template', 'edit_billpayment',$data);
	}
	
	public function proses_edit_billpayment(){
		$cari = $this->input->post('cari');
		$ID_PELANGGAN = $this->input->post('ID_PELANGGAN');
		$BILLER = $this->input->post('BILLER');
		$KODE_AREA = $this->input->post('KODE_AREA');
		$NMR_TELEPON = $this->input->post('NMR_TELEPON');
		
		//print_r($BILLER);die;
		if($cari == "cari"){
			//$data['getDataNasabah'] = $this->mbillpayment->mproses_edit_billpayment();
			$jnsBILLER = $this->input->post('BILLER');
			// Cek validasi Biller yang terdaftar
			$this->dbautodebet->SELECT("ta.S_KODE_APP,ta.N_STATUS,ta.S_USERUPDATE,ta.S_LASTUPDATE,pa.Nama_App");
			$this->dbautodebet->from("TS_APP ta");
			$this->dbautodebet->join("[DB_EPAYMENT].[dbo].[Parm_App] pa","pa.kode_app = ta.S_KODE_APP");
			$this->dbautodebet->where("ta.S_KODE_APP",$jnsBILLER);
			$this->dbautodebet->where("ta.N_STATUS",1);
			$this->dbautodebet->order_by("ta.S_KODE_APP","asc");
			$cekBiller = $this->dbautodebet->get();
			
			/*
			// Cek ID Pelanggan untuk Telkomsel
			$ID_PELANGGAN_TELKOMSEL = preg_replace('/\s+/','',$this->input->post('idTelkomsel'));
			$cekPendaftaranTlkm = $this->dbautodebet->query("select * from TM_NASABAH where S_IDPEL='$ID_PELANGGAN_TELKOMSEL' and N_STSRECORD not in ('9','11')");
			
			// Cek ID Pelanggan untuk XL
			$ID_PELANGGAN_XL = preg_replace('/\s+/','',$this->input->post('idXl'));
			$cekPendaftaranXL = $this->dbautodebet->query("select * from TM_NASABAH where S_IDPEL='$ID_PELANGGAN_XL' and N_STSRECORD not in ('9','11')");
			*/
			if($cekBiller->num_rows == 0){
				$this->session->set_flashdata('message', 
					'<div class="row-fluid">
									<div class="alert alert-error">
										<button type="button" class="close" data-dismiss="error">&times;</button>
										<h4>Error</h4>
										Pencarian gagal karena jenis Biller tidak terdafar</div>
										
								</div>
					');
				/* Catat Log */
				$aktivitas = "Pencarian Data Nasabah dengan No. Rek ".$NO_REK_PENDEBETAN; 
				$status = "Fraud, Pencarian gagal karena jenis Biller tidak terdafar"; 
				$this->mlog->msaveLog($aktivitas,$status);
				/* End Catat Log */
				
				redirect('billpayment/');
				exit();
			}
			// End Cek validasi Jenis Biller
			// Validasi Biller PLN
			if($jnsBILLER == "T002"){
				$this->form_validation->set_rules('ID_PELANGGAN', 'ID_PELANGGAN', 'required');
				$this->form_validation->set_rules('BILLER', 'BILLER', 'required');
				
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
					$aktivitas = "Pencarian PLN Id Pelanggan No. ".$ID_PELANGGAN; 
					$status = "Form tidak diisi dengan lengkap"; 
					$this->mlog->msaveLog($aktivitas,$status);
					/* End Catat Log */
					redirect('billpayment');
					exit();
				}else{
					$data['BILLER'] = $BILLER;
					$data['getMenu'] = $this->mmenu->mgetMenu();
					$data['getDataNasabah'] = $this->mbillpayment->mproses_edit_billpayment();
					$data['count'] = $data['getDataNasabah'];
					if(!$data['count']){
						/* Catat Log */
						$aktivitas = "Pencarian PLN Id Pelanggan No. ".$ID_PELANGGAN;
						$status = "Pencarian PLN Gagal, Id pelanggan tidak ditemukan"; 
						$this->mlog->msaveLog($aktivitas,$status);
						/* End Catat Log */
							
						$this->session->set_flashdata('message', 
						'<div class="row-fluid">
										<div class="alert alert-error">
											<button type="button" class="close" data-dismiss="alert">&times;</button>
											<h4>Alert</h4>
											Pencarian PLN Gagal, Id pelanggan tidak ditemukan</div>
											
									</div>
						');
						redirect('billpayment/edit_billpayment');
					}else{
						//print_r($data['count']);die;
						/* Catat Log */
						$aktivitas = "Pencarian PLN Id Pelanggan No. ".$ID_PELANGGAN;
						$status = "Pencarian PLN Berhasil, Id pelanggan ditemukan"; 
						$this->mlog->msaveLog($aktivitas,$status);
						/* End Catat Log */
						$this->template->load('template', 'proses_edit_billpayment',$data);
					}
				}
			}else if($jnsBILLER == "T005"){ // Validasi Biller TELKOM
					//echo "telkom";
					
					$countNmrTelepon = strlen(trim($NMR_TELEPON));
					
					$KODE_AREA = $this->input->post('KODE_AREA');
					$NMR_TELEPON = $this->input->post('NMR_TELEPON');
					$countNmrTelepon = strlen($NMR_TELEPON);
					
					if($countNmrTelepon == 6){
						$ID_PELANGGAN_TELKOM = "0".$KODE_AREA."000".$NMR_TELEPON;
					}else if($countNmrTelepon == 7){
						$ID_PELANGGAN_TELKOM = "0".$KODE_AREA."00".$NMR_TELEPON;
					}else if($countNmrTelepon == 8){
						$ID_PELANGGAN_TELKOM = "0".$KODE_AREA."0".$NMR_TELEPON;
					}else{
						$ID_PELANGGAN_TELKOM = "0".$KODE_AREA.$NMR_TELEPON;
					}
					
					
					// Cek untuk validasi untuk Biller Telkom
					$this->dbautodebet->SELECT("TKA.S_KODE_AREA");
					$this->dbautodebet->from("[DB_AUTODEBET_BP].[dbo].[TM_KODE_AREA] TKA");
					$this->dbautodebet->where("TKA.S_KODE_AREA",$KODE_AREA);
					$this->dbautodebet->where("TKA.N_STATUS",1);
					$cekKdArea = $this->dbautodebet->get();
					// End cek Biller Telkom
					//print_r($KODE_AREA);
					//print_r($cekKdArea);
					//die;
					$this->form_validation->set_rules('KODE_AREA', 'KODE_AREA', 'required');
					$this->form_validation->set_rules('NMR_TELEPON', 'NMR_TELEPON', 'required');
					
					if($countNmrTelepon < 6){
						$this->session->set_flashdata('message', 
						'<div class="row-fluid">
										<div class="alert alert-error">
											<button type="button" class="close" data-dismiss="alert">&times;</button>
											<h4>Error</h4>
											Pencarian TELKOM Gagal. Panjang nomor telepon minimal 6 digit</div>
											
									</div>
						');
						/* Catat Log */
						$aktivitas = "Pencarian TELKOM Id Pelanggan No. ".$ID_PELANGGAN; 
						$status = "Pencarian TELKOM Gagal. Panjang nomor telepon minimal 6 digit dan Maximal 9 digit"; 
						$this->mlog->msaveLog($aktivitas,$status);
						/* End Catat Log */
						redirect('billpayment');
						exit();
					}else if($countNmrTelepon > 9){
						$this->session->set_flashdata('message', 
						'<div class="row-fluid">
										<div class="alert alert-error">
											<button type="button" class="close" data-dismiss="alert">&times;</button>
											<h4>Error</h4>
											Pencarian TELKOM Gagal. Panjang nomor telepon Maximal 9 digit</div>
											
									</div>
						');
						/* Catat Log */
						$aktivitas = "Pencarian TELKOM Id Pelanggan No. ".$ID_PELANGGAN; 
						$status = "Pencarian TELKOM Gagal. Panjang nomor telepon minimal 6 digit dan Maximal 9 digit"; 
						$this->mlog->msaveLog($aktivitas,$status);
						/* End Catat Log */
						redirect('billpayment');
						exit();
					}else if ($this->form_validation->run() == FALSE){
						$this->session->set_flashdata('message', 
						'<div class="row-fluid">
										<div class="alert alert-error">
											<button type="button" class="close" data-dismiss="alert">&times;</button>
											<h4>Error</h4>
											Silahkan Lengkapi semua data</div>
											
									</div>
						');
						/* Catat Log */
						$aktivitas = "Pencarian TELKOM Id Pelanggan No. ".$ID_PELANGGAN; 
						$status = "Form tidak diisi dengan lengkap"; 
						$this->mlog->msaveLog($aktivitas,$status);
						/* End Catat Log */
						redirect('billpayment');
						exit();
					}else if($cekKdArea->num_rows == 0){
						$this->session->set_flashdata('message', 
							'<div class="row-fluid">
											<div class="alert alert-error">
												<button type="button" class="close" data-dismiss="error">&times;</button>
												<h4>Error</h4>
												Pendaftaran TELKOM gagal karena Kode Area tidak terdafar</div>
												
										</div>
							');
						/* Catat Log */
						$aktivitas = "Pencarian TELKOM Id Pelanggan No. ".$ID_PELANGGAN;
						$status = "Pendaftaran TELKOM  gagal karena Kode Area tidak terdafar"; 
						$this->mlog->msaveLog($aktivitas,$status);
						/* End Catat Log */
						
						redirect('billpayment/');
						exit();
					}else{
						$data['BILLER'] = $BILLER;
						$data['getMenu'] = $this->mmenu->mgetMenu();
						$data['getBiller'] = $this->mbillpayment->mGetBiller();
						$data['getDataNasabah'] = $this->mbillpayment->mproses_edit_billpayment();
						$data['count'] = $data['getDataNasabah'];
						if(!$data['count']){
							/* Catat Log */
							$aktivitas = "Pencarian TELKOM  Id Pelanggan No. ".$ID_PELANGGAN;
							$status = "Pencarian TELKOM  Gagal, Id pelanggan tidak ditemukan"; 
							$this->mlog->msaveLog($aktivitas,$status);
							/* End Catat Log */
								
							$this->session->set_flashdata('message', 
							'<div class="row-fluid">
											<div class="alert alert-error">
												<button type="button" class="close" data-dismiss="alert">&times;</button>
												<h4>Alert</h4>
												Pencarian TELKOM  Gagal, Id pelanggan tidak ditemukan</div>
												
										</div>
							');
							redirect('billpayment/edit_billpayment');
						}else{
							//print_r($data['count']);die;
							/* Catat Log */
							$aktivitas = "Pencarian TELKOM Id Pelanggan No. ".$ID_PELANGGAN;
							$status = "Pencarian TELKOM  Berhasil, Id pelanggan ditemukan"; 
							$this->mlog->msaveLog($aktivitas,$status);
							/* End Catat Log */
							$this->template->load('template', 'proses_edit_billpayment',$data);
						}
					}
				// Validasi Biller Telkomsel
				}else if($jnsBILLER == "T020"){
					//echo"T020";die;
					$ID_PELANGGAN = preg_replace('/\s+/','',$this->input->post('idTelkomsel'));
					//$ID_PELANGGAN = $this->input->post('idTelkomsel');
					$this->form_validation->set_rules('BILLER', 'BILLER', 'required');
					$this->form_validation->set_rules('idTelkomsel', 'idTelkomsel', 'required');
					
					$digitAwal = substr($ID_PELANGGAN,0,1);
					//die;
					//print_r($numRowsTelkomsel);die;
					if ($this->form_validation->run() == FALSE){
						//echo"Form tidak diisi lengkap";die;
						$this->session->set_flashdata('message', 
						'<div class="row-fluid">
										<div class="alert alert-error">
											<button type="button" class="close" data-dismiss="alert">&times;</button>
											<h4>Error</h4>
											Silahkan Lengkapi semua data</div>
											
									</div>
						');
						/* Catat Log */
						$aktivitas = "Pendaftaran Biller Telkomsel gagal, Nasabah dengan No. Rek ".$NO_REK_PENDEBETAN; 
						$status = "Form tidak diisi dengan lengkap"; 
						$this->mlog->msaveLog($aktivitas,$status);
						/* End Catat Log */
						redirect('billpayment');
						exit();
					}else if($digitAwal == 0){
						//echo"nyamep sini 0";die;
						// Ambil 4 digit pertama 
						$getPrefix = substr($ID_PELANGGAN,0,4);
						$this->db->select("S_KODE_PREFIX");
						$this->db->from("TM_NOMOR_OPERATOR");
						$this->db->where("S_KODE_PREFIX",$getPrefix);
						$this->db->where("N_STATUS",1);
						$get = $this->db->get();
						if ($get->num_rows() == 0){
							echo"tidak lolos validasi";die;
							$this->session->set_flashdata('message', 
							'<div class="row-fluid">
											<div class="alert alert-error">
												<button type="button" class="close" data-dismiss="alert">&times;</button>
												<h4>Error</h4>
												Pendaftaran gagal prefix '.$getPrefix.' untuk pendaftaran Telkomsel tidak valid</div>
												
										</div>
							');
							/* Catat Log */
							$aktivitas = "Pendaftaran Biller Telkomsel gagal, Nasabah dengan No. Rek ".$NO_REK_PENDEBETAN. " prefix ".$getPrefix." tidak valid"; 
							$status = "Pendaftaran Biller Telkomsel gagal"; 
							$this->mlog->msaveLog($aktivitas,$status);
							/* End Catat Log */
							redirect('billpayment');
							exit();
						}else{
							$data['BILLER'] = $BILLER;
							$data['getMenu'] = $this->mmenu->mgetMenu();
							$data['getBiller'] = $this->mbillpayment->mGetBiller();
							$data['getDataNasabah'] = $this->mbillpayment->mproses_edit_billpayment();
							$data['count'] = $data['getDataNasabah'];
							if(!$data['count']){
								/* Catat Log */
								$aktivitas = "Pencarian TELKOMSEL  Id Pelanggan No. ".$ID_PELANGGAN;
								$status = "Pencarian TELKOMSEL  Gagal, Id pelanggan tidak ditemukan"; 
								$this->mlog->msaveLog($aktivitas,$status);
								/* End Catat Log */
									
								$this->session->set_flashdata('message', 
								'<div class="row-fluid">
												<div class="alert alert-error">
													<button type="button" class="close" data-dismiss="alert">&times;</button>
													<h4>Alert</h4>
													Pencarian TELKOMSEL  Gagal, Id pelanggan tidak ditemukan</div>
													
											</div>
								');
								redirect('billpayment/edit_billpayment');
							}else{
								//print_r($data['count']);die;
								/* Catat Log */
								$aktivitas = "Pencarian TELKOMSEL Id Pelanggan No. ".$ID_PELANGGAN;
								$status = "Pencarian TELKOMSEL  Berhasil, Id pelanggan ditemukan"; 
								$this->mlog->msaveLog($aktivitas,$status);
								/* End Catat Log */
								$this->template->load('template', 'proses_edit_billpayment',$data);
							}
						}
					}else if($digitAwal == 6){
						//echo"nyamep sini 6";die;
						// Ambil 4 digit pertama 
						$getPrefix = substr($ID_PELANGGAN,0,5);
						$newPrefix = str_replace("62","0",$getPrefix);
						//print_r($newPrefix);die;
						$this->db->select("S_KODE_PREFIX");
						$this->db->from("TM_NOMOR_OPERATOR");
						$this->db->where("S_KODE_PREFIX",$newPrefix);
						$this->db->where("N_STATUS",1);
						$get = $this->db->get();
						if ($get->num_rows() == 0){
							//echo"Form tidak diisi lengkap";die;
							$this->session->set_flashdata('message', 
							'<div class="row-fluid">
											<div class="alert alert-error">
												<button type="button" class="close" data-dismiss="alert">&times;</button>
												<h4>Error</h4>
												Pendaftaran gagal prefix '.$newPrefix.' untuk pendaftaran Telkomsel tidak valid</div>
												
										</div>
							');
							/* Catat Log */
							$aktivitas = "Pendaftaran Biller Telkomsel gagal, Nasabah dengan No. Rek ".$NO_REK_PENDEBETAN. " prefix ".$newPrefix." tidak valid"; 
							$status = "Pendaftaran Biller Telkomsel gagal"; 
							$this->mlog->msaveLog($aktivitas,$status);
							/* End Catat Log */
							redirect('billpayment');
							exit();
						}else{
							$data['BILLER'] = $BILLER;
							$data['getMenu'] = $this->mmenu->mgetMenu();
							$data['getBiller'] = $this->mbillpayment->mGetBiller();
							$data['getDataNasabah'] = $this->mbillpayment->mproses_edit_billpayment();
							$data['count'] = $data['getDataNasabah'];
							if(!$data['count']){
								/* Catat Log */
								$aktivitas = "Pencarian TELKOMSEL  Id Pelanggan No. ".$ID_PELANGGAN;
								$status = "Pencarian TELKOMSEL  Gagal, Id pelanggan tidak ditemukan"; 
								$this->mlog->msaveLog($aktivitas,$status);
								/* End Catat Log */
									
								$this->session->set_flashdata('message', 
								'<div class="row-fluid">
												<div class="alert alert-error">
													<button type="button" class="close" data-dismiss="alert">&times;</button>
													<h4>Alert</h4>
													Pencarian TELKOMSEL  Gagal, Id pelanggan tidak ditemukan</div>
													
											</div>
								');
								redirect('billpayment/edit_billpayment');
							}else{
								//print_r($data['count']);die;
								/* Catat Log */
								$aktivitas = "Pencarian TELKOMSEL Id Pelanggan No. ".$ID_PELANGGAN;
								$status = "Pencarian TELKOMSEL  Berhasil, Id pelanggan ditemukan"; 
								$this->mlog->msaveLog($aktivitas,$status);
								/* End Catat Log */
								$this->template->load('template', 'proses_edit_billpayment',$data);
							}
						}
					}else{
						$data['BILLER'] = $BILLER;
						$data['getMenu'] = $this->mmenu->mgetMenu();
						$data['getBiller'] = $this->mbillpayment->mGetBiller();
						$data['getDataNasabah'] = $this->mbillpayment->mproses_edit_billpayment();
						$data['count'] = $data['getDataNasabah'];
						if(!$data['count']){
							/* Catat Log */
							$aktivitas = "Pencarian TELKOMSEL  Id Pelanggan No. ".$ID_PELANGGAN;
							$status = "Pencarian TELKOMSEL  Gagal, Id pelanggan tidak ditemukan"; 
							$this->mlog->msaveLog($aktivitas,$status);
							/* End Catat Log */
								
							$this->session->set_flashdata('message', 
							'<div class="row-fluid">
											<div class="alert alert-error">
												<button type="button" class="close" data-dismiss="alert">&times;</button>
												<h4>Alert</h4>
												Pencarian TELKOMSEL  Gagal, Id pelanggan tidak ditemukan</div>
												
										</div>
							');
							redirect('billpayment/edit_billpayment');
						}else{
							//print_r($data['count']);die;
							/* Catat Log */
							$aktivitas = "Pencarian TELKOMSEL Id Pelanggan No. ".$ID_PELANGGAN;
							$status = "Pencarian TELKOMSEL  Berhasil, Id pelanggan ditemukan"; 
							$this->mlog->msaveLog($aktivitas,$status);
							/* End Catat Log */
							$this->template->load('template', 'proses_edit_billpayment',$data);
						}
					}
				// Validasi Biller XL
				}else if($jnsBILLER == "T021"){
					//echo"T020";die;
					$ID_PELANGGAN = preg_replace('/\s+/','',$this->input->post('idXl'));
					//$ID_PELANGGAN = $this->input->post('idTelkomsel');
					$this->form_validation->set_rules('BILLER', 'BILLER', 'required');
					$this->form_validation->set_rules('idXl', 'idXl', 'required');
					
					$digitAwal = substr($ID_PELANGGAN,0,1);
					
					// START XL
					if ($this->form_validation->run() == FALSE){
						//echo"Form tidak diisi lengkap";die;
						$this->session->set_flashdata('message', 
						'<div class="row-fluid">
										<div class="alert alert-error">
											<button type="button" class="close" data-dismiss="alert">&times;</button>
											<h4>Error</h4>
											Silahkan Lengkapi semua data</div>
											
									</div>
						');
						/* Catat Log */
						$aktivitas = "Pendaftaran Biller Telkomsel gagal, Nasabah dengan No. Rek ".$NO_REK_PENDEBETAN; 
						$status = "Form tidak diisi dengan lengkap"; 
						$this->mlog->msaveLog($aktivitas,$status);
						/* End Catat Log */
						redirect('billpayment');
						exit();
					}else if($digitAwal == 0){
						// Ambil 4 digit pertama 
						$getPrefix = substr($ID_PELANGGAN,0,4);
						$this->db->select("S_KODE_PREFIX");
						$this->db->from("TM_NOMOR_OPERATOR");
						$this->db->where("S_KODE_PREFIX",$getPrefix);
						$this->db->where("N_STATUS",1);
						$get = $this->db->get();
						if ($get->num_rows() == 0){
							//echo"Form tidak diisi lengkap";die;
							$this->session->set_flashdata('message', 
							'<div class="row-fluid">
											<div class="alert alert-error">
												<button type="button" class="close" data-dismiss="alert">&times;</button>
												<h4>Error</h4>
												Pendaftaran gagal prefix '.$getPrefix.' untuk pendaftaran XL tidak valid</div>
												
										</div>
							');
							/* Catat Log */
							$aktivitas = "Pendaftaran Biller XL gagal, Nasabah dengan No. Rek ".$NO_REK_PENDEBETAN. " prefix ".$getPrefix." tidak valid"; 
							$status = "Pendaftaran Biller XL gagal"; 
							$this->mlog->msaveLog($aktivitas,$status);
							/* End Catat Log */
							redirect('billpayment');
							exit();
						}else{
							$data['BILLER'] = $BILLER;
							$data['getMenu'] = $this->mmenu->mgetMenu();
							$data['getBiller'] = $this->mbillpayment->mGetBiller();
							$data['getDataNasabah'] = $this->mbillpayment->mproses_edit_billpayment();
							$data['count'] = $data['getDataNasabah'];
							if(!$data['count']){
								/* Catat Log */
								$aktivitas = "Pencarian TELKOMSEL  Id Pelanggan No. ".$ID_PELANGGAN;
								$status = "Pencarian TELKOMSEL  Gagal, Id pelanggan tidak ditemukan"; 
								$this->mlog->msaveLog($aktivitas,$status);
								/* End Catat Log */
									
								$this->session->set_flashdata('message', 
								'<div class="row-fluid">
												<div class="alert alert-error">
													<button type="button" class="close" data-dismiss="alert">&times;</button>
													<h4>Alert</h4>
													Pencarian TELKOMSEL  Gagal, Id pelanggan tidak ditemukan</div>
													
											</div>
								');
								redirect('billpayment/edit_billpayment');
							}else{
								//print_r($data['count']);die;
								/* Catat Log */
								$aktivitas = "Pencarian TELKOMSEL Id Pelanggan No. ".$ID_PELANGGAN;
								$status = "Pencarian TELKOMSEL  Berhasil, Id pelanggan ditemukan"; 
								$this->mlog->msaveLog($aktivitas,$status);
								/* End Catat Log */
								$this->template->load('template', 'proses_edit_billpayment',$data);
							}
						}
					}else if($digitAwal == 6){
						// Ambil 4 digit pertama 
						$getPrefix = substr($ID_PELANGGAN,0,5);
						$newPrefix = str_replace("62","0",$getPrefix);
						//print_r($newPrefix);die;
						$this->db->select("S_KODE_PREFIX");
						$this->db->from("TM_NOMOR_OPERATOR");
						$this->db->where("S_KODE_PREFIX",$newPrefix);
						$this->db->where("N_STATUS",1);
						$get = $this->db->get();
						if ($get->num_rows() == 0){
							//echo"Form tidak diisi lengkap";die;
							$this->session->set_flashdata('message', 
							'<div class="row-fluid">
											<div class="alert alert-error">
												<button type="button" class="close" data-dismiss="alert">&times;</button>
												<h4>Error</h4>
												Pendaftaran gagal prefix '.$newPrefix.' untuk pendaftaran XL tidak valid</div>
												
										</div>
							');
							/* Catat Log */
							$aktivitas = "Pendaftaran Biller XL gagal, Nasabah dengan No. Rek ".$NO_REK_PENDEBETAN. " prefix ".$newPrefix." tidak valid"; 
							$status = "Pendaftaran Biller XL gagal"; 
							$this->mlog->msaveLog($aktivitas,$status);
							/* End Catat Log */
							redirect('billpayment');
							exit();
						}else{
							$data['BILLER'] = $BILLER;
							$data['getMenu'] = $this->mmenu->mgetMenu();
							$data['getBiller'] = $this->mbillpayment->mGetBiller();
							$data['getDataNasabah'] = $this->mbillpayment->mproses_edit_billpayment();
							$data['count'] = $data['getDataNasabah'];
							if(!$data['count']){
								/* Catat Log */
								$aktivitas = "Pencarian TELKOMSEL  Id Pelanggan No. ".$ID_PELANGGAN;
								$status = "Pencarian TELKOMSEL  Gagal, Id pelanggan tidak ditemukan"; 
								$this->mlog->msaveLog($aktivitas,$status);
								/* End Catat Log */
									
								$this->session->set_flashdata('message', 
								'<div class="row-fluid">
												<div class="alert alert-error">
													<button type="button" class="close" data-dismiss="alert">&times;</button>
													<h4>Alert</h4>
													Pencarian TELKOMSEL  Gagal, Id pelanggan tidak ditemukan</div>
													
											</div>
								');
								redirect('billpayment/edit_billpayment');
							}else{
								//print_r($data['count']);die;
								/* Catat Log */
								$aktivitas = "Pencarian TELKOMSEL Id Pelanggan No. ".$ID_PELANGGAN;
								$status = "Pencarian TELKOMSEL  Berhasil, Id pelanggan ditemukan"; 
								$this->mlog->msaveLog($aktivitas,$status);
								/* End Catat Log */
								$this->template->load('template', 'proses_edit_billpayment',$data);
							}
						}
					}else if($digitAwal != 0){ // Jika awalan nomor telepon bukan 0 dan 6 alias diisi asal
						$this->session->set_flashdata('message', 
						'<div class="row-fluid">
										<div class="alert alert-error">
											<button type="button" class="close" data-dismiss="alert">&times;</button>
											<h4>Error</h4>
											Pendaftaran gagal prefix '.$getPrefix.' untuk pendaftaran XL tidak valid</div>
											
									</div>
						');
						/* Catat Log */
						$aktivitas = "Pendaftaran Biller XL gagal, Nasabah dengan No. Rek ".$NO_REK_PENDEBETAN. " prefix ".$getPrefix." tidak valid"; 
						$status = "Pendaftaran Biller XL gagal"; 
						$this->mlog->msaveLog($aktivitas,$status);
						/* End Catat Log */
						redirect('billpayment');
						exit();
					}else if($digitAwal != 6){ // Jika awalan nomor telepon bukan 0 dan 6 alias diisi asal
						$this->session->set_flashdata('message', 
						'<div class="row-fluid">
										<div class="alert alert-error">
											<button type="button" class="close" data-dismiss="alert">&times;</button>
											<h4>Error</h4>
											Pendaftaran gagal prefix '.$getPrefix.' untuk pendaftaran XL tidak valid</div>
											
									</div>
						');
						/* Catat Log */
						$aktivitas = "Pendaftaran Biller XL gagal, Nasabah dengan No. Rek ".$NO_REK_PENDEBETAN. " prefix ".$getPrefix." tidak valid"; 
						$status = "Pendaftaran Biller XL gagal"; 
						$this->mlog->msaveLog($aktivitas,$status);
						/* End Catat Log */
						redirect('billpayment');
						exit();
					}else{
						$data['BILLER'] = $BILLER;
						$data['getMenu'] = $this->mmenu->mgetMenu();
						$data['getBiller'] = $this->mbillpayment->mGetBiller();
						$data['getDataNasabah'] = $this->mbillpayment->mproses_edit_billpayment();
						$data['count'] = $data['getDataNasabah'];
						if(!$data['count']){
							/* Catat Log */
							$aktivitas = "Pencarian TELKOMSEL  Id Pelanggan No. ".$ID_PELANGGAN;
							$status = "Pencarian TELKOMSEL  Gagal, Id pelanggan tidak ditemukan"; 
							$this->mlog->msaveLog($aktivitas,$status);
							/* End Catat Log */
								
							$this->session->set_flashdata('message', 
							'<div class="row-fluid">
											<div class="alert alert-error">
												<button type="button" class="close" data-dismiss="alert">&times;</button>
												<h4>Alert</h4>
												Pencarian TELKOMSEL  Gagal, Id pelanggan tidak ditemukan</div>
												
										</div>
							');
							redirect('billpayment/edit_billpayment');
						}else{
							//print_r($data['count']);die;
							/* Catat Log */
							$aktivitas = "Pencarian TELKOMSEL Id Pelanggan No. ".$ID_PELANGGAN;
							$status = "Pencarian TELKOMSEL  Berhasil, Id pelanggan ditemukan"; 
							$this->mlog->msaveLog($aktivitas,$status);
							/* End Catat Log */
							$this->template->load('template', 'proses_edit_billpayment',$data);
						}
					}
					// END VALIDASI XL
			}else if($jnsBILLER == "T022"){ // Validasi Biller Internet Telkom / Indihome
				$countIndieHome = strlen($ID_PELANGGAN);
				
				$this->form_validation->set_rules('ID_PELANGGAN', 'ID_PELANGGAN', 'required');
				
				
				$Indie = substr($ID_PELANGGAN,0,1);
				//print_r($countIndieHome);die;
				if($countIndieHome != 12){
					$this->session->set_flashdata('message', 
					'<div class="row-fluid">
									<div class="alert alert-error">
										<button type="button" class="close" data-dismiss="alert">&times;</button>
										<h4>Error</h4>
										Pencarian Internet Telkom / Indihome gagal. Panjang Id Pelanggan harus 12 digit</div>
										
								</div>
					');
					/* Catat Log */
					$aktivitas = "Pencarian Id Pelanggan No. ".$ID_PELANGGAN;
					$status = "Pencarian Internet Telkom / Indihome gagal. Panjang Id Pelanggan harus 12 digit"; 
					$this->mlog->msaveLog($aktivitas,$status);
					/* End Catat Log */
					redirect('billpayment');
					exit();
				}else if ($this->form_validation->run() == FALSE){
					$this->session->set_flashdata('message', 
					'<div class="row-fluid">
									<div class="alert alert-error">
										<button type="button" class="close" data-dismiss="alert">&times;</button>
										<h4>Error</h4>
										Silahkan Lengkapi semua data</div>
										
								</div>
					');
					/* Catat Log */
					$aktivitas = "Pencarian Internet Telkom / Indihome Id Pelanggan No. ".$ID_PELANGGAN;
					$status = "Form tidak diisi dengan lengkap"; 
					$this->mlog->msaveLog($aktivitas,$status);
					/* End Catat Log */
					redirect('billpayment');
					exit();	
				}else if($Indie != 1){ //Jika Id Indihome tidak diawali angka 1
					//echo $Indie;
					//echo"Salah";
					$this->session->set_flashdata('message', 
					'<div class="row-fluid">
									<div class="alert alert-error">
										<button type="button" class="close" data-dismiss="error">&times;</button>
										<h4>Error (Silahkan ulangi lagi)</h4>
										Pencarian Internet Telkom / Indihome gagal. Id pelanggan Indiehome yang valid diawali dengan angka 1
										</div>
								</div>
					');
					/* Catat Log */
					$aktivitas = "Pencarian Internet Telkom / Indihome Id Pelanggan No. ".$ID_PELANGGAN;
					$status = "Pencarian Internet Telkom / Indihome gagal. Id pelanggan Indiehome yang valid diawali dengan angka 1"; 
					$this->mlog->msaveLog($aktivitas,$status);
					/* End Catat Log */
					redirect('billpayment');
					exit;
				}else{
					$data['BILLER'] = $BILLER;
					$data['getMenu'] = $this->mmenu->mgetMenu();
					$data['getBiller'] = $this->mbillpayment->mGetBiller();
					$data['getDataNasabah'] = $this->mbillpayment->mproses_edit_billpayment();
					$data['count'] = $data['getDataNasabah'];
					if(!$data['count']){
						/* Catat Log */
						$aktivitas = "Pencarian Id Pelanggan No. ".$ID_PELANGGAN;
						$status = "Pencarian Gagal, Id pelanggan tidak ditemukan"; 
						$this->mlog->msaveLog($aktivitas,$status);
						/* End Catat Log */
							
						$this->session->set_flashdata('message', 
						'<div class="row-fluid">
										<div class="alert alert-error">
											<button type="button" class="close" data-dismiss="alert">&times;</button>
											<h4>Alert</h4>
											Pencarian Internet Telkom / Indihome Gagal, Id pelanggan tidak ditemukan</div>
											
									</div>
						');
						redirect('billpayment/edit_billpayment');
					}else{
						//print_r($data['count']);die;
						/* Catat Log */
						$aktivitas = "Pencarian  Internet Telkom / Indihome Id Pelanggan No. ".$ID_PELANGGAN;
						$status = "Pencarian Internet Telkom / Indihome Berhasil, Id pelanggan ditemukan"; 
						$this->mlog->msaveLog($aktivitas,$status);
						/* End Catat Log */
						$this->template->load('template', 'proses_edit_billpayment',$data);
					}
				}
			}else if($jnsBILLER == "T023"){ // Transvision
					$countTransvision = strlen($ID_PELANGGAN);
					
					$this->form_validation->set_rules('ID_PELANGGAN', 'ID_PELANGGAN', 'required');
					
					$Trans = substr($ID_PELANGGAN,0,3);
					
					if($countTransvision != 12){
						$this->session->set_flashdata('message', 
						'<div class="row-fluid">
										<div class="alert alert-error">
											<button type="button" class="close" data-dismiss="alert">&times;</button>
											<h4>Error</h4>
											Pencarian Transvision Gagal. Panjang Id Pelanggan harus 12 digit</div>
											
									</div>
						');
						/* Catat Log */
						$aktivitas = "Pencarian Id Pelanggan No. ".$ID_PELANGGAN;
						$status = "Pencarian Gagal. Panjang Id Pelanggan harus 12 digit"; 
						$this->mlog->msaveLog($aktivitas,$status);
						/* End Catat Log */
						redirect('billpayment');
						exit();
					}else if ($this->form_validation->run() == FALSE){
						$this->session->set_flashdata('message', 
						'<div class="row-fluid">
										<div class="alert alert-error">
											<button type="button" class="close" data-dismiss="alert">&times;</button>
											<h4>Error</h4>
											Silahkan Lengkapi semua data</div>
											
									</div>
						');
						/* Catat Log */
						$aktivitas = "Pencarian Id Pelanggan No. ".$ID_PELANGGAN;
						$status = "Form tidak diisi dengan lengkap"; 
						$this->mlog->msaveLog($aktivitas,$status);
						/* End Catat Log */
						redirect('billpayment');
						exit();	
					}else if($Trans != 127){ // Id pelanggan harus di awali angka 127
					//}else{ // Id pelanggan harus di awali angka 127
						$this->session->set_flashdata('message', 
						'<div class="row-fluid">
										<div class="alert alert-error">
											<button type="button" class="close" data-dismiss="error">&times;</button>
											<h4>Error (Silahkan ulangi lagi)</h4>
											Pencarian Transvision gagal. Id pelanggan Transvision yang valid diawali dengan angka 127	
											</div>
									</div>
						');
						/* Catat Log */
						$aktivitas = "Pencarian Id Pelanggan No. ".$ID_PELANGGAN;
						$status = "Pencarian gagal. Id pelanggan Transvision yang valid diawali dengan angka 127	"; 
						$this->mlog->msaveLog($aktivitas,$status);
						/* End Catat Log */
						redirect('billpayment');
						exit;
					}else{
						$data['BILLER'] = $BILLER;
						$data['getMenu'] = $this->mmenu->mgetMenu();
						$data['getBiller'] = $this->mbillpayment->mGetBiller();
						$data['getDataNasabah'] = $this->mbillpayment->mproses_edit_billpayment();
						$data['count'] = $data['getDataNasabah'];
						if(!$data['count']){
							/* Catat Log */
							$aktivitas = "Pencarian Id Pelanggan No. ".$ID_PELANGGAN;
							$status = "Pencarian Transvision Gagal, Id pelanggan tidak ditemukan"; 
							$this->mlog->msaveLog($aktivitas,$status);
							/* End Catat Log */
								
							$this->session->set_flashdata('message', 
							'<div class="row-fluid">
											<div class="alert alert-error">
												<button type="button" class="close" data-dismiss="alert">&times;</button>
												<h4>Alert</h4>
												Pencarian Gagal, Id pelanggan tidak ditemukan</div>
												
										</div>
							');
							redirect('billpayment/edit_billpayment');
						}else{
							//print_r($data['count']);die;
							/* Catat Log */
							$aktivitas = "Pencarian Id Pelanggan No. ".$ID_PELANGGAN;
							$status = "Pencarian Transvision Berhasil, Id pelanggan ditemukan"; 
							$this->mlog->msaveLog($aktivitas,$status);
							/* End Catat Log */
							$this->template->load('template', 'proses_edit_billpayment',$data);
						}
					}
			}else if($data['getDataNasabah'] == NULL){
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
				$data['BILLER'] = $BILLER;
				$data['getMenu'] = $this->mmenu->mgetMenu();
				$data['getBiller'] = $this->mbillpayment->mGetBiller();
				$data['getDataNasabah'] = $this->mbillpayment->mproses_edit_billpayment();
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
		$data['getArea'] = $this->mbillpayment->mgetArea();
		$this->template->load('template', 'hapus_billpayment',$data);
	}
	
	public function proses_hapus_billpayment(){ //edit_billpayment
		$cari = $this->input->post('cari');
		$ID_PELANGGAN = $this->input->post('ID_PELANGGAN');
		$BILLER = $this->input->post('BILLER');
		$KODE_AREA = $this->input->post('KODE_AREA');
		$NMR_TELEPON = $this->input->post('NMR_TELEPON');
		
		//print_r($BILLER);die;
		if($cari == "cari"){
			
			//$data['getDataNasabah'] = $this->mbillpayment->mproses_hapus_billpayment();
			$jnsBILLER = $this->input->post('BILLER');
			// Cek validasi Biller yang terdaftar
			$this->dbautodebet->SELECT("ta.S_KODE_APP,ta.N_STATUS,ta.S_USERUPDATE,ta.S_LASTUPDATE,pa.Nama_App");
			$this->dbautodebet->from("TS_APP ta");
			$this->dbautodebet->join("[DB_EPAYMENT].[dbo].[Parm_App] pa","pa.kode_app = ta.S_KODE_APP");
			$this->dbautodebet->where("ta.S_KODE_APP",$jnsBILLER);
			$this->dbautodebet->where("ta.N_STATUS",1);
			$this->dbautodebet->order_by("ta.S_KODE_APP","asc");
			$cekBiller = $this->dbautodebet->get();
			if($cekBiller->num_rows == 0){
				$this->session->set_flashdata('message', 
					'<div class="row-fluid">
									<div class="alert alert-error">
										<button type="button" class="close" data-dismiss="error">&times;</button>
										<h4>Error</h4>
										Pencarian gagal karena jenis Biller tidak terdafar</div>
										
								</div>
					');
				/* Catat Log */
				$aktivitas = "Pencarian Data Nasabah dengan No. Rek ".$NO_REK_PENDEBETAN; 
				$status = "Fraud, Pencarian gagal karena jenis Biller tidak terdafar"; 
				$this->mlog->msaveLog($aktivitas,$status);
				/* End Catat Log */
				
				redirect('billpayment/hapus_billpayment');
				exit();
			}
			//print_r($jnsBILLER);die;
			// End Cek validasi Jenis Biller
			// Validasi Biller PLN
			if($jnsBILLER == "T002"){
				//echo"T002";die;
				$this->form_validation->set_rules('ID_PELANGGAN', 'ID_PELANGGAN', 'required');
				$this->form_validation->set_rules('BILLER', 'BILLER', 'required');
				
				if ($this->form_validation->run() == FALSE){
					//echo"validasi gagal";die;
					$this->session->set_flashdata('message', 
					'<div class="row-fluid">
									<div class="alert alert-error">
										<button type="button" class="close" data-dismiss="alert">&times;</button>
										<h4>Error</h4>
										Silahkan Lengkapi semua data</div>
										
								</div>
					');
					/* Catat Log */
					$aktivitas = "Pencarian PLN Id Pelanggan No. ".$ID_PELANGGAN; 
					$status = "Form tidak diisi dengan lengkap"; 
					$this->mlog->msaveLog($aktivitas,$status);
					/* End Catat Log */
					redirect('billpayment/hapus_billpayment');
					exit();
				}else{
					//echo"validasi sukses";die;
					$data['BILLER'] = $BILLER;
					$data['getMenu'] = $this->mmenu->mgetMenu();
					$data['getDataNasabah'] = $this->mbillpayment->mproses_hapus_billpayment();
					$data['count'] = $data['getDataNasabah'];
					//print_r($data['count']);die;
					if(!$data['count']){
						/* Catat Log */
						$aktivitas = "Pencarian PLN Id Pelanggan No. ".$ID_PELANGGAN;
						$status = "Pencarian PLN Gagal, Id pelanggan tidak ditemukan"; 
						$this->mlog->msaveLog($aktivitas,$status);
						/* End Catat Log */
							
						$this->session->set_flashdata('message', 
						'<div class="row-fluid">
										<div class="alert alert-error">
											<button type="button" class="close" data-dismiss="alert">&times;</button>
											<h4>Alert</h4>
											Pencarian PLN Gagal, Id pelanggan tidak ditemukan</div>
											
									</div>
						');
						redirect('billpayment/hapus_billpayment');
					}else{
						//print_r($data['count']);die;
						/* Catat Log */
						$aktivitas = "Pencarian PLN Id Pelanggan No. ".$ID_PELANGGAN;
						$status = "Pencarian PLN Berhasil, Id pelanggan ditemukan"; 
						$this->mlog->msaveLog($aktivitas,$status);
						/* End Catat Log */
						$this->template->load('template', 'proses_hapus_billpayment',$data);
					}
				}
			}else if($jnsBILLER == "T005"){ // Validasi Biller TELKOM
					//echo "telkom";
					
					$countNmrTelepon = strlen(trim($NMR_TELEPON));
					
					$KODE_AREA = $this->input->post('KODE_AREA');
					$NMR_TELEPON = $this->input->post('NMR_TELEPON');
					$countNmrTelepon = strlen($NMR_TELEPON);
					
					if($countNmrTelepon == 6){
						$ID_PELANGGAN_TELKOM = "0".$KODE_AREA."000".$NMR_TELEPON;
					}else if($countNmrTelepon == 7){
						$ID_PELANGGAN_TELKOM = "0".$KODE_AREA."00".$NMR_TELEPON;
					}else if($countNmrTelepon == 8){
						$ID_PELANGGAN_TELKOM = "0".$KODE_AREA."0".$NMR_TELEPON;
					}else{
						$ID_PELANGGAN_TELKOM = "0".$KODE_AREA.$NMR_TELEPON;
					}
					
					
					// Cek untuk validasi untuk Biller Telkom
					$this->dbautodebet->SELECT("TKA.S_KODE_AREA");
					$this->dbautodebet->from("[DB_AUTODEBET_BP].[dbo].[TM_KODE_AREA] TKA");
					$this->dbautodebet->where("TKA.S_KODE_AREA",$KODE_AREA);
					$this->dbautodebet->where("TKA.N_STATUS",1);
					$cekKdArea = $this->dbautodebet->get();
					// End cek Biller Telkom
					//print_r($KODE_AREA);
					//print_r($cekKdArea);
					//die;
					$this->form_validation->set_rules('KODE_AREA', 'KODE_AREA', 'required');
					$this->form_validation->set_rules('NMR_TELEPON', 'NMR_TELEPON', 'required');
					
					if($countNmrTelepon < 6){
						$this->session->set_flashdata('message', 
						'<div class="row-fluid">
										<div class="alert alert-error">
											<button type="button" class="close" data-dismiss="alert">&times;</button>
											<h4>Error</h4>
											Pencarian TELKOM Gagal. Panjang nomor telepon minimal 6 digit</div>
											
									</div>
						');
						/* Catat Log */
						$aktivitas = "Pencarian TELKOM Id Pelanggan No. ".$ID_PELANGGAN; 
						$status = "Pencarian TELKOM Gagal. Panjang nomor telepon minimal 6 digit dan Maximal 9 digit"; 
						$this->mlog->msaveLog($aktivitas,$status);
						/* End Catat Log */
						redirect('billpayment/hapus_billpayment');
						exit();
					}else if($countNmrTelepon > 9){
						$this->session->set_flashdata('message', 
						'<div class="row-fluid">
										<div class="alert alert-error">
											<button type="button" class="close" data-dismiss="alert">&times;</button>
											<h4>Error</h4>
											Pencarian TELKOM Gagal. Panjang nomor telepon Maximal 9 digit</div>
											
									</div>
						');
						/* Catat Log */
						$aktivitas = "Pencarian TELKOM Id Pelanggan No. ".$ID_PELANGGAN; 
						$status = "Pencarian TELKOM Gagal. Panjang nomor telepon minimal 6 digit dan Maximal 9 digit"; 
						$this->mlog->msaveLog($aktivitas,$status);
						/* End Catat Log */
						redirect('billpayment/hapus_billpayment');
						exit();
					}else if ($this->form_validation->run() == FALSE){
						$this->session->set_flashdata('message', 
						'<div class="row-fluid">
										<div class="alert alert-error">
											<button type="button" class="close" data-dismiss="alert">&times;</button>
											<h4>Error</h4>
											Silahkan Lengkapi semua data</div>
											
									</div>
						');
						/* Catat Log */
						$aktivitas = "Pencarian TELKOM Id Pelanggan No. ".$ID_PELANGGAN; 
						$status = "Form tidak diisi dengan lengkap"; 
						$this->mlog->msaveLog($aktivitas,$status);
						/* End Catat Log */
						redirect('billpayment/hapus_billpayment');
						exit();
					}else if($cekKdArea->num_rows == 0){
						$this->session->set_flashdata('message', 
							'<div class="row-fluid">
											<div class="alert alert-error">
												<button type="button" class="close" data-dismiss="error">&times;</button>
												<h4>Error</h4>
												Pendaftaran TELKOM gagal karena Kode Area tidak terdafar</div>
												
										</div>
							');
						/* Catat Log */
						$aktivitas = "Pencarian TELKOM Id Pelanggan No. ".$ID_PELANGGAN;
						$status = "Pendaftaran TELKOM  gagal karena Kode Area tidak terdafar"; 
						$this->mlog->msaveLog($aktivitas,$status);
						/* End Catat Log */
						
						redirect('billpayment/hapus_billpayment');
						exit();
					}else{
						$data['BILLER'] = $BILLER;
						$data['getMenu'] = $this->mmenu->mgetMenu();
						$data['getBiller'] = $this->mbillpayment->mGetBiller();
						$data['getDataNasabah'] = $this->mbillpayment->mproses_hapus_billpayment();
						$data['count'] = $data['getDataNasabah'];
						if(!$data['count']){
							/* Catat Log */
							$aktivitas = "Pencarian TELKOM  Id Pelanggan No. ".$ID_PELANGGAN;
							$status = "Pencarian TELKOM  Gagal, Id pelanggan tidak ditemukan"; 
							$this->mlog->msaveLog($aktivitas,$status);
							/* End Catat Log */
								
							$this->session->set_flashdata('message', 
							'<div class="row-fluid">
											<div class="alert alert-error">
												<button type="button" class="close" data-dismiss="alert">&times;</button>
												<h4>Alert</h4>
												Pencarian TELKOM  Gagal, Id pelanggan tidak ditemukan</div>
												
										</div>
							');
							redirect('billpayment/hapus_billpayment');
						}else{
							//print_r($data['count']);die;
							/* Catat Log */
							$aktivitas = "Pencarian TELKOM Id Pelanggan No. ".$ID_PELANGGAN;
							$status = "Pencarian TELKOM  Berhasil, Id pelanggan ditemukan"; 
							$this->mlog->msaveLog($aktivitas,$status);
							/* End Catat Log */
							$this->template->load('template', 'proses_hapus_billpayment',$data);
						}
					}
							// Validasi Biller Telkomsel
				}else if($jnsBILLER == "T020"){
					//echo"T020";die;
					$ID_PELANGGAN = preg_replace('/\s+/','',$this->input->post('idTelkomsel'));
					//$ID_PELANGGAN = $this->input->post('idTelkomsel');
					$this->form_validation->set_rules('BILLER', 'BILLER', 'required');
					$this->form_validation->set_rules('idTelkomsel', 'idTelkomsel', 'required');
					
					$digitAwal = substr($ID_PELANGGAN,0,1);
					//die;
					//print_r($numRowsTelkomsel);die;
					if ($this->form_validation->run() == FALSE){
						//echo"Form tidak diisi lengkap";die;
						$this->session->set_flashdata('message', 
						'<div class="row-fluid">
										<div class="alert alert-error">
											<button type="button" class="close" data-dismiss="alert">&times;</button>
											<h4>Error</h4>
											Silahkan Lengkapi semua data</div>
											
									</div>
						');
						/* Catat Log */
						$aktivitas = "Pendaftaran Biller Telkomsel gagal, Nasabah dengan No. Rek ".$NO_REK_PENDEBETAN; 
						$status = "Form tidak diisi dengan lengkap"; 
						$this->mlog->msaveLog($aktivitas,$status);
						/* End Catat Log */
						redirect('billpayment');
						exit();
					}else if($digitAwal == 0){
						//echo"nyamep sini 0";die;
						// Ambil 4 digit pertama 
						$getPrefix = substr($ID_PELANGGAN,0,4);
						$this->db->select("S_KODE_PREFIX");
						$this->db->from("TM_NOMOR_OPERATOR");
						$this->db->where("S_KODE_PREFIX",$getPrefix);
						$this->db->where("N_STATUS",1);
						$get = $this->db->get();
						if ($get->num_rows() == 0){
							//echo"tidak lolos validasi";die;
							$this->session->set_flashdata('message', 
							'<div class="row-fluid">
											<div class="alert alert-error">
												<button type="button" class="close" data-dismiss="alert">&times;</button>
												<h4>Error</h4>
												Pendaftaran gagal prefix '.$getPrefix.' untuk pendaftaran Telkomsel tidak valid</div>
												
										</div>
							');
							/* Catat Log */
							$aktivitas = "Pendaftaran Biller Telkomsel gagal, Nasabah dengan No. Rek ".$NO_REK_PENDEBETAN. " prefix ".$getPrefix." tidak valid"; 
							$status = "Pendaftaran Biller Telkomsel gagal"; 
							$this->mlog->msaveLog($aktivitas,$status);
							/* End Catat Log */
							redirect('billpayment');
							exit();
						}else{
							//echo"ada datanya";die;
							$data['BILLER'] = $BILLER;
							$data['getMenu'] = $this->mmenu->mgetMenu();
							$data['getBiller'] = $this->mbillpayment->mGetBiller();
							$data['getDataNasabah'] = $this->mbillpayment->mproses_hapus_billpayment();
							$data['count'] = $data['getDataNasabah'];
							if(!$data['count']){
								/* Catat Log */
								$aktivitas = "Pencarian TELKOM  Id Pelanggan No. ".$ID_PELANGGAN;
								$status = "Pencarian TELKOM  Gagal, Id pelanggan tidak ditemukan"; 
								$this->mlog->msaveLog($aktivitas,$status);
								/* End Catat Log */
									
								$this->session->set_flashdata('message', 
								'<div class="row-fluid">
												<div class="alert alert-error">
													<button type="button" class="close" data-dismiss="alert">&times;</button>
													<h4>Alert</h4>
													Pencarian TELKOM  Gagal, Id pelanggan tidak ditemukan</div>
													
											</div>
								');
								redirect('billpayment/hapus_billpayment');
							}else{
								//print_r($data['count']);die;
								/* Catat Log */
								$aktivitas = "Pencarian TELKOM Id Pelanggan No. ".$ID_PELANGGAN;
								$status = "Pencarian TELKOM  Berhasil, Id pelanggan ditemukan"; 
								$this->mlog->msaveLog($aktivitas,$status);
								/* End Catat Log */
								$this->template->load('template', 'proses_hapus_billpayment',$data);
							}
						}
					}else if($digitAwal == 6){
						//echo"nyamep sini 6";die;
						// Ambil 4 digit pertama 
						$getPrefix = substr($ID_PELANGGAN,0,5);
						$newPrefix = str_replace("62","0",$getPrefix);
						//print_r($newPrefix);die;
						$this->db->select("S_KODE_PREFIX");
						$this->db->from("TM_NOMOR_OPERATOR");
						$this->db->where("S_KODE_PREFIX",$newPrefix);
						$this->db->where("N_STATUS",1);
						$get = $this->db->get();
						if ($get->num_rows() == 0){
							//echo"Form tidak diisi lengkap";die;
							$this->session->set_flashdata('message', 
							'<div class="row-fluid">
											<div class="alert alert-error">
												<button type="button" class="close" data-dismiss="alert">&times;</button>
												<h4>Error</h4>
												Pendaftaran gagal prefix '.$newPrefix.' untuk pendaftaran Telkomsel tidak valid</div>
												
										</div>
							');
							/* Catat Log */
							$aktivitas = "Pendaftaran Biller Telkomsel gagal, Nasabah dengan No. Rek ".$NO_REK_PENDEBETAN. " prefix ".$newPrefix." tidak valid"; 
							$status = "Pendaftaran Biller Telkomsel gagal"; 
							$this->mlog->msaveLog($aktivitas,$status);
							/* End Catat Log */
							redirect('billpayment');
							exit();
						}else{
							$data['BILLER'] = $BILLER;
							$data['getMenu'] = $this->mmenu->mgetMenu();
							$data['getBiller'] = $this->mbillpayment->mGetBiller();
							$data['getDataNasabah'] = $this->mbillpayment->mproses_hapus_billpayment();
							$data['count'] = $data['getDataNasabah'];
							if(!$data['count']){
								/* Catat Log */
								$aktivitas = "Pencarian TELKOM  Id Pelanggan No. ".$ID_PELANGGAN;
								$status = "Pencarian TELKOM  Gagal, Id pelanggan tidak ditemukan"; 
								$this->mlog->msaveLog($aktivitas,$status);
								/* End Catat Log */
									
								$this->session->set_flashdata('message', 
								'<div class="row-fluid">
												<div class="alert alert-error">
													<button type="button" class="close" data-dismiss="alert">&times;</button>
													<h4>Alert</h4>
													Pencarian TELKOM  Gagal, Id pelanggan tidak ditemukan</div>
													
											</div>
								');
								redirect('billpayment/hapus_billpayment');
							}else{
								//print_r($data['count']);die;
								/* Catat Log */
								$aktivitas = "Pencarian TELKOM Id Pelanggan No. ".$ID_PELANGGAN;
								$status = "Pencarian TELKOM  Berhasil, Id pelanggan ditemukan"; 
								$this->mlog->msaveLog($aktivitas,$status);
								/* End Catat Log */
								$this->template->load('template', 'proses_hapus_billpayment',$data);
							}
						}
					}else{
						$data['BILLER'] = $BILLER;
						$data['getMenu'] = $this->mmenu->mgetMenu();
						$data['getBiller'] = $this->mbillpayment->mGetBiller();
						$data['getDataNasabah'] = $this->mbillpayment->mproses_hapus_billpayment();
						$data['count'] = $data['getDataNasabah'];
						if(!$data['count']){
							/* Catat Log */
							$aktivitas = "Pencarian TELKOM  Id Pelanggan No. ".$ID_PELANGGAN;
							$status = "Pencarian TELKOM  Gagal, Id pelanggan tidak ditemukan"; 
							$this->mlog->msaveLog($aktivitas,$status);
							/* End Catat Log */
								
							$this->session->set_flashdata('message', 
							'<div class="row-fluid">
											<div class="alert alert-error">
												<button type="button" class="close" data-dismiss="alert">&times;</button>
												<h4>Alert</h4>
												Pencarian TELKOM  Gagal, Id pelanggan tidak ditemukan</div>
												
										</div>
							');
							redirect('billpayment/hapus_billpayment');
						}else{
							//print_r($data['count']);die;
							/* Catat Log */
							$aktivitas = "Pencarian TELKOM Id Pelanggan No. ".$ID_PELANGGAN;
							$status = "Pencarian TELKOM  Berhasil, Id pelanggan ditemukan"; 
							$this->mlog->msaveLog($aktivitas,$status);
							/* End Catat Log */
							$this->template->load('template', 'proses_hapus_billpayment',$data);
						}
					}
				// Validasi Biller XL
				}else if($jnsBILLER == "T021"){
					//echo"T020";die;
					$ID_PELANGGAN = preg_replace('/\s+/','',$this->input->post('idXl'));
					//$ID_PELANGGAN = $this->input->post('idTelkomsel');
					$this->form_validation->set_rules('BILLER', 'BILLER', 'required');
					$this->form_validation->set_rules('idXl', 'idXl', 'required');
					
					$digitAwal = substr($ID_PELANGGAN,0,1);
					
					// START XL
					if ($this->form_validation->run() == FALSE){
						//echo"Form tidak diisi lengkap";die;
						$this->session->set_flashdata('message', 
						'<div class="row-fluid">
										<div class="alert alert-error">
											<button type="button" class="close" data-dismiss="alert">&times;</button>
											<h4>Error</h4>
											Silahkan Lengkapi semua data</div>
											
									</div>
						');
						/* Catat Log */
						$aktivitas = "Pendaftaran Biller Telkomsel gagal, Nasabah dengan No. Rek ".$NO_REK_PENDEBETAN; 
						$status = "Form tidak diisi dengan lengkap"; 
						$this->mlog->msaveLog($aktivitas,$status);
						/* End Catat Log */
						redirect('billpayment');
						exit();
					}else if($digitAwal == 0){
						// Ambil 4 digit pertama 
						$getPrefix = substr($ID_PELANGGAN,0,4);
						$this->db->select("S_KODE_PREFIX");
						$this->db->from("TM_NOMOR_OPERATOR");
						$this->db->where("S_KODE_PREFIX",$getPrefix);
						$this->db->where("N_STATUS",1);
						$get = $this->db->get();
						if ($get->num_rows() == 0){
							//echo"Form tidak diisi lengkap";die;
							$this->session->set_flashdata('message', 
							'<div class="row-fluid">
											<div class="alert alert-error">
												<button type="button" class="close" data-dismiss="alert">&times;</button>
												<h4>Error</h4>
												Pendaftaran gagal prefix '.$getPrefix.' untuk pendaftaran XL tidak valid</div>
												
										</div>
							');
							/* Catat Log */
							$aktivitas = "Pendaftaran Biller XL gagal, Nasabah dengan No. Rek ".$NO_REK_PENDEBETAN. " prefix ".$getPrefix." tidak valid"; 
							$status = "Pendaftaran Biller XL gagal"; 
							$this->mlog->msaveLog($aktivitas,$status);
							/* End Catat Log */
							redirect('billpayment');
							exit();
						}else{
							$data['BILLER'] = $BILLER;
							$data['getMenu'] = $this->mmenu->mgetMenu();
							$data['getBiller'] = $this->mbillpayment->mGetBiller();
							$data['getDataNasabah'] = $this->mbillpayment->mproses_hapus_billpayment();
							$data['count'] = $data['getDataNasabah'];
							if(!$data['count']){
								/* Catat Log */
								$aktivitas = "Pencarian TELKOM  Id Pelanggan No. ".$ID_PELANGGAN;
								$status = "Pencarian TELKOM  Gagal, Id pelanggan tidak ditemukan"; 
								$this->mlog->msaveLog($aktivitas,$status);
								/* End Catat Log */
									
								$this->session->set_flashdata('message', 
								'<div class="row-fluid">
												<div class="alert alert-error">
													<button type="button" class="close" data-dismiss="alert">&times;</button>
													<h4>Alert</h4>
													Pencarian TELKOM  Gagal, Id pelanggan tidak ditemukan</div>
													
											</div>
								');
								redirect('billpayment/hapus_billpayment');
							}else{
								//print_r($data['count']);die;
								/* Catat Log */
								$aktivitas = "Pencarian TELKOM Id Pelanggan No. ".$ID_PELANGGAN;
								$status = "Pencarian TELKOM  Berhasil, Id pelanggan ditemukan"; 
								$this->mlog->msaveLog($aktivitas,$status);
								/* End Catat Log */
								$this->template->load('template', 'proses_hapus_billpayment',$data);
							}
						}
					}else if($digitAwal == 6){
						// Ambil 4 digit pertama 
						$getPrefix = substr($ID_PELANGGAN,0,5);
						$newPrefix = str_replace("62","0",$getPrefix);
						//print_r($newPrefix);die;
						$this->db->select("S_KODE_PREFIX");
						$this->db->from("TM_NOMOR_OPERATOR");
						$this->db->where("S_KODE_PREFIX",$newPrefix);
						$this->db->where("N_STATUS",1);
						$get = $this->db->get();
						if ($get->num_rows() == 0){
							//echo"Form tidak diisi lengkap";die;
							$this->session->set_flashdata('message', 
							'<div class="row-fluid">
											<div class="alert alert-error">
												<button type="button" class="close" data-dismiss="alert">&times;</button>
												<h4>Error</h4>
												Pendaftaran gagal prefix '.$newPrefix.' untuk pendaftaran XL tidak valid</div>
												
										</div>
							');
							/* Catat Log */
							$aktivitas = "Pendaftaran Biller XL gagal, Nasabah dengan No. Rek ".$NO_REK_PENDEBETAN. " prefix ".$newPrefix." tidak valid"; 
							$status = "Pendaftaran Biller XL gagal"; 
							$this->mlog->msaveLog($aktivitas,$status);
							/* End Catat Log */
							redirect('billpayment');
							exit();
						}else{
							$data['BILLER'] = $BILLER;
							$data['getMenu'] = $this->mmenu->mgetMenu();
							$data['getBiller'] = $this->mbillpayment->mGetBiller();
							$data['getDataNasabah'] = $this->mbillpayment->mproses_hapus_billpayment();
							$data['count'] = $data['getDataNasabah'];
							if(!$data['count']){
								/* Catat Log */
								$aktivitas = "Pencarian TELKOM  Id Pelanggan No. ".$ID_PELANGGAN;
								$status = "Pencarian TELKOM  Gagal, Id pelanggan tidak ditemukan"; 
								$this->mlog->msaveLog($aktivitas,$status);
								/* End Catat Log */
									
								$this->session->set_flashdata('message', 
								'<div class="row-fluid">
												<div class="alert alert-error">
													<button type="button" class="close" data-dismiss="alert">&times;</button>
													<h4>Alert</h4>
													Pencarian TELKOM  Gagal, Id pelanggan tidak ditemukan</div>
													
											</div>
								');
								redirect('billpayment/hapus_billpayment');
							}else{
								//print_r($data['count']);die;
								/* Catat Log */
								$aktivitas = "Pencarian TELKOM Id Pelanggan No. ".$ID_PELANGGAN;
								$status = "Pencarian TELKOM  Berhasil, Id pelanggan ditemukan"; 
								$this->mlog->msaveLog($aktivitas,$status);
								/* End Catat Log */
								$this->template->load('template', 'proses_hapus_billpayment',$data);
							}
						}
					}else if($digitAwal != 0){ // Jika awalan nomor telepon bukan 0 dan 6 alias diisi asal
						$this->session->set_flashdata('message', 
						'<div class="row-fluid">
										<div class="alert alert-error">
											<button type="button" class="close" data-dismiss="alert">&times;</button>
											<h4>Error</h4>
											Pendaftaran gagal prefix '.$getPrefix.' untuk pendaftaran XL tidak valid</div>
											
									</div>
						');
						/* Catat Log */
						$aktivitas = "Pendaftaran Biller XL gagal, Nasabah dengan No. Rek ".$NO_REK_PENDEBETAN. " prefix ".$getPrefix." tidak valid"; 
						$status = "Pendaftaran Biller XL gagal"; 
						$this->mlog->msaveLog($aktivitas,$status);
						/* End Catat Log */
						redirect('billpayment');
						exit();
					}else if($digitAwal != 6){ // Jika awalan nomor telepon bukan 0 dan 6 alias diisi asal
						$this->session->set_flashdata('message', 
						'<div class="row-fluid">
										<div class="alert alert-error">
											<button type="button" class="close" data-dismiss="alert">&times;</button>
											<h4>Error</h4>
											Pendaftaran gagal prefix '.$getPrefix.' untuk pendaftaran XL tidak valid</div>
											
									</div>
						');
						/* Catat Log */
						$aktivitas = "Pendaftaran Biller XL gagal, Nasabah dengan No. Rek ".$NO_REK_PENDEBETAN. " prefix ".$getPrefix." tidak valid"; 
						$status = "Pendaftaran Biller XL gagal"; 
						$this->mlog->msaveLog($aktivitas,$status);
						/* End Catat Log */
						redirect('billpayment');
						exit();
					}else{
						$data['BILLER'] = $BILLER;
						$data['getMenu'] = $this->mmenu->mgetMenu();
						$data['getBiller'] = $this->mbillpayment->mGetBiller();
						$data['getDataNasabah'] = $this->mbillpayment->mproses_hapus_billpayment();
						$data['count'] = $data['getDataNasabah'];
						if(!$data['count']){
							/* Catat Log */
							$aktivitas = "Pencarian TELKOM  Id Pelanggan No. ".$ID_PELANGGAN;
							$status = "Pencarian TELKOM  Gagal, Id pelanggan tidak ditemukan"; 
							$this->mlog->msaveLog($aktivitas,$status);
							/* End Catat Log */
								
							$this->session->set_flashdata('message', 
							'<div class="row-fluid">
											<div class="alert alert-error">
												<button type="button" class="close" data-dismiss="alert">&times;</button>
												<h4>Alert</h4>
												Pencarian TELKOM  Gagal, Id pelanggan tidak ditemukan</div>
												
										</div>
							');
							redirect('billpayment/hapus_billpayment');
						}else{
							//print_r($data['count']);die;
							/* Catat Log */
							$aktivitas = "Pencarian TELKOM Id Pelanggan No. ".$ID_PELANGGAN;
							$status = "Pencarian TELKOM  Berhasil, Id pelanggan ditemukan"; 
							$this->mlog->msaveLog($aktivitas,$status);
							/* End Catat Log */
							$this->template->load('template', 'proses_hapus_billpayment',$data);
						}
					}
					// END VALIDASI XL
			}else if($jnsBILLER == "T022"){ // Validasi Biller Internet Telkom / Indihome
				$countIndieHome = strlen($ID_PELANGGAN);
				
				$this->form_validation->set_rules('ID_PELANGGAN', 'ID_PELANGGAN', 'required');
				
				
				$Indie = substr($ID_PELANGGAN,0,1);
				//print_r($countIndieHome);die;
				if($countIndieHome != 12){
					$this->session->set_flashdata('message', 
					'<div class="row-fluid">
									<div class="alert alert-error">
										<button type="button" class="close" data-dismiss="alert">&times;</button>
										<h4>Error</h4>
										Pencarian Internet Telkom / Indihome gagal. Panjang Id Pelanggan harus 12 digit</div>
										
								</div>
					');
					/* Catat Log */
					$aktivitas = "Pencarian Id Pelanggan No. ".$ID_PELANGGAN;
					$status = "Pencarian Internet Telkom / Indihome gagal. Panjang Id Pelanggan harus 12 digit"; 
					$this->mlog->msaveLog($aktivitas,$status);
					/* End Catat Log */
					redirect('billpayment/hapus_billpayment');
					exit();
				}else if ($this->form_validation->run() == FALSE){
					$this->session->set_flashdata('message', 
					'<div class="row-fluid">
									<div class="alert alert-error">
										<button type="button" class="close" data-dismiss="alert">&times;</button>
										<h4>Error</h4>
										Silahkan Lengkapi semua data</div>
										
								</div>
					');
					/* Catat Log */
					$aktivitas = "Pencarian Internet Telkom / Indihome Id Pelanggan No. ".$ID_PELANGGAN;
					$status = "Form tidak diisi dengan lengkap"; 
					$this->mlog->msaveLog($aktivitas,$status);
					/* End Catat Log */
					redirect('billpayment/hapus_billpayment');
					exit();	
				}else if($Indie != 1){ //Jika Id Indihome tidak diawali angka 1
					//echo $Indie;
					//echo"Salah";
					$this->session->set_flashdata('message', 
					'<div class="row-fluid">
									<div class="alert alert-error">
										<button type="button" class="close" data-dismiss="error">&times;</button>
										<h4>Error (Silahkan ulangi lagi)</h4>
										Pencarian Internet Telkom / Indihome gagal. Id pelanggan Indiehome yang valid diawali dengan angka 1
										</div>
								</div>
					');
					/* Catat Log */
					$aktivitas = "Pencarian Internet Telkom / Indihome Id Pelanggan No. ".$ID_PELANGGAN;
					$status = "Pencarian Internet Telkom / Indihome gagal. Id pelanggan Indiehome yang valid diawali dengan angka 1"; 
					$this->mlog->msaveLog($aktivitas,$status);
					/* End Catat Log */
					redirect('billpayment/hapus_billpayment');
					exit;
				}else{
					$data['BILLER'] = $BILLER;
					$data['getMenu'] = $this->mmenu->mgetMenu();
					$data['getBiller'] = $this->mbillpayment->mGetBiller();
					$data['getDataNasabah'] = $this->mbillpayment->mproses_hapus_billpayment();
					$data['count'] = $data['getDataNasabah'];
					if(!$data['count']){
						/* Catat Log */
						$aktivitas = "Pencarian Id Pelanggan No. ".$ID_PELANGGAN;
						$status = "Pencarian Gagal, Id pelanggan tidak ditemukan"; 
						$this->mlog->msaveLog($aktivitas,$status);
						/* End Catat Log */
							
						$this->session->set_flashdata('message', 
						'<div class="row-fluid">
										<div class="alert alert-error">
											<button type="button" class="close" data-dismiss="alert">&times;</button>
											<h4>Alert</h4>
											Pencarian Internet Telkom / Indihome Gagal, Id pelanggan tidak ditemukan</div>
											
									</div>
						');
						redirect('billpayment/hapus_billpayment');
					}else{
						//print_r($data['count']);die;
						/* Catat Log */
						$aktivitas = "Pencarian  Internet Telkom / Indihome Id Pelanggan No. ".$ID_PELANGGAN;
						$status = "Pencarian Internet Telkom / Indihome Berhasil, Id pelanggan ditemukan"; 
						$this->mlog->msaveLog($aktivitas,$status);
						/* End Catat Log */
						$this->template->load('template', 'proses_hapus_billpayment',$data);
					}
				}
			}else if($jnsBILLER == "T023"){ // Transvision
					$countTransvision = strlen($ID_PELANGGAN);
					
					$this->form_validation->set_rules('ID_PELANGGAN', 'ID_PELANGGAN', 'required');
					
					$Trans = substr($ID_PELANGGAN,0,3);
					
					if($countTransvision != 12){
						$this->session->set_flashdata('message', 
						'<div class="row-fluid">
										<div class="alert alert-error">
											<button type="button" class="close" data-dismiss="alert">&times;</button>
											<h4>Error</h4>
											Pencarian Transvision Gagal. Panjang Id Pelanggan harus 12 digit</div>
											
									</div>
						');
						/* Catat Log */
						$aktivitas = "Pencarian Id Pelanggan No. ".$ID_PELANGGAN;
						$status = "Pencarian Gagal. Panjang Id Pelanggan harus 12 digit"; 
						$this->mlog->msaveLog($aktivitas,$status);
						/* End Catat Log */
						redirect('billpayment/hapus_billpayment');
						exit();
					}else if ($this->form_validation->run() == FALSE){
						$this->session->set_flashdata('message', 
						'<div class="row-fluid">
										<div class="alert alert-error">
											<button type="button" class="close" data-dismiss="alert">&times;</button>
											<h4>Error</h4>
											Silahkan Lengkapi semua data</div>
											
									</div>
						');
						/* Catat Log */
						$aktivitas = "Pencarian Id Pelanggan No. ".$ID_PELANGGAN;
						$status = "Form tidak diisi dengan lengkap"; 
						$this->mlog->msaveLog($aktivitas,$status);
						/* End Catat Log */
						redirect('billpayment/hapus_billpayment');
						exit();	
					}else if($Trans != 127){ // Id pelanggan harus di awali angka 127
					//}else{ // Id pelanggan harus di awali angka 127
						$this->session->set_flashdata('message', 
						'<div class="row-fluid">
										<div class="alert alert-error">
											<button type="button" class="close" data-dismiss="error">&times;</button>
											<h4>Error (Silahkan ulangi lagi)</h4>
											Pencarian Transvision gagal. Id pelanggan Transvision yang valid diawali dengan angka 127	
											</div>
									</div>
						');
						/* Catat Log */
						$aktivitas = "Pencarian Id Pelanggan No. ".$ID_PELANGGAN;
						$status = "Pencarian gagal. Id pelanggan Transvision yang valid diawali dengan angka 127	"; 
						$this->mlog->msaveLog($aktivitas,$status);
						/* End Catat Log */
						redirect('billpayment/hapus_billpayment');
						exit;
					}else{
						$data['BILLER'] = $BILLER;
						$data['getMenu'] = $this->mmenu->mgetMenu();
						$data['getBiller'] = $this->mbillpayment->mGetBiller();
						$data['getDataNasabah'] = $this->mbillpayment->mproses_hapus_billpayment();
						$data['count'] = $data['getDataNasabah'];
						if(!$data['count']){
							/* Catat Log */
							$aktivitas = "Pencarian Id Pelanggan No. ".$ID_PELANGGAN;
							$status = "Pencarian Transvision Gagal, Id pelanggan tidak ditemukan"; 
							$this->mlog->msaveLog($aktivitas,$status);
							/* End Catat Log */
								
							$this->session->set_flashdata('message', 
							'<div class="row-fluid">
											<div class="alert alert-error">
												<button type="button" class="close" data-dismiss="alert">&times;</button>
												<h4>Alert</h4>
												Pencarian Gagal, Id pelanggan tidak ditemukan</div>
												
										</div>
							');
							redirect('billpayment/hapus_billpayment');
						}else{
							//print_r($data['count']);die;
							/* Catat Log */
							$aktivitas = "Pencarian Id Pelanggan No. ".$ID_PELANGGAN;
							$status = "Pencarian Transvision Berhasil, Id pelanggan ditemukan"; 
							$this->mlog->msaveLog($aktivitas,$status);
							/* End Catat Log */
							$this->template->load('template', 'proses_hapus_billpayment',$data);
						}
					}
			}else if($data['getDataNasabah'] == NULL){
				//echo"";
				/* Catat Log */
				$aktivitas = "Hapus Billpayment dengan Id Pelanggan ".$S_IDPEL; 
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
				$data['BILLER'] = $BILLER;
				$data['getMenu'] = $this->mmenu->mgetMenu();
				$data['getBiller'] = $this->mbillpayment->mGetBiller();
				$data['getDataNasabah'] = $this->mbillpayment->mproses_hapus_billpayment();
				/* Catat Log */
				$aktivitas = "Edit Billpayment dengan Id Pelanggan ".$S_IDPEL; 
				$status = "Pencarian Berhasil, Id pelanggan ditemukan"; 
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
									Data tidak lengkap</div>
									
							</div>
				');
			redirect('billpayment/hapus_billpayment');
		}
	}
	
	public function proses_hapus_billpayment_20160216(){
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
			
			$this->form_validation->set_rules('NO_REK_PENDEBETAN', 'NO_REK_PENDEBETAN', 'required');
			$this->form_validation->set_rules('N_IDX_KODE_APP', 'N_IDX_KODE_APP', 'required');
			$this->form_validation->set_rules('NAMA_NASABAH', 'NAMA_NASABAH', 'required');
			$this->form_validation->set_rules('ID_PELANGGAN', 'ID_PELANGGAN', 'required');
			$this->form_validation->set_rules('ID_PELANGGAN_AWAL', 'ID_PELANGGAN_AWAL', 'required');
			$this->form_validation->set_rules('BILLER', 'BILLER', 'required');
			$this->form_validation->set_rules('TANGGAL_DEBET', 'TANGGAL_DEBET', 'required');
			$this->form_validation->set_rules('NO_HP_SMS_NOTIF', 'NO_HP_SMS_NOTIF', 'required');
			$this->form_validation->set_rules('S_KETERANGAN', 'S_KETERANGAN', 'required');
				
			if ($this->form_validation->run() == FALSE){
				/* Catat Log */
				$aktivitas = "Hapus Billpayment dengan N_IDX_KODE_APP ".$N_IDX_KODE_APP; 
				$status = "Hapus Billpayment Gagal, data tidak diisi denga lengkap"; 
				$this->mlog->msaveLog($aktivitas,$status);
				/* End Catat Log */

				$this->session->set_flashdata('message', 
					'<div class="row-fluid">
									<div class="alert alert-error">
										<button type="button" class="close" data-dismiss="alert">&times;</button>
										<h4>Alert</h4>
										Hapus data Gagal, isi data dengan lengkap</div>
										
								</div>
					');
				redirect('billpayment/hapus_billpayment');
			}else{
				$data['getMenu'] = $this->mmenu->mgetMenu();
				$delete = $this->mbillpayment->msimpan_hapus_billpayment();
				
				// Jika gagal
				if($delete){
					/* Catat Log */
					$aktivitas = "Hapus Billpayment dengan N_IDX_KODE_APP ".$N_IDX_KODE_APP; 
					$status = "Hapus Billpayment Gagal"; 
					$this->mlog->msaveLog($aktivitas,$status);
					/* End Catat Log */

					$this->session->set_flashdata('message', 
						'<div class="row-fluid">
										<div class="alert alert-error">
											<button type="button" class="close" data-dismiss="alert">&times;</button>
											<h4>Alert</h4>
											Hapus data Gagal, silahkan ulangi lagi</div>
											
									</div>
						');
					redirect('billpayment/hapus_billpayment');
				}else{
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
				}
			}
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

	
	public function cekIdPelanggan($BILLER,$ID_PELANGGAN){
		//$BILLER = $this->input->post('BILLER');
		//print_r($BILLER);
		//print_r($ID_PELANGGAN);die;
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
		}else if($BILLER =="T022"){
			$ID_PELANGGAN_INDIEHOME = preg_replace('/\s+/','',$this->input->post('ID_PELANGGAN'));
			$ID_PELANGGAN = "0".$ID_PELANGGAN_INDIEHOME;
		}else{
			$ID_PELANGGAN_TRANSVISION = preg_replace('/\s+/','',$this->input->post('ID_PELANGGAN'));
			$ID_PELANGGAN = "0".$ID_PELANGGAN_TRANSVISION;
		}
		
		return $ID_PELANGGAN;
	}
	
	
}

/* End of file Billpayment.php */
