<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Authorized_billpayment extends MX_Controller {
	
	function __construct(){
		parent::__construct();
		$this->load->model('mmenu');
		$this->load->model('mauthorized_billpayment');
		$this->load->library('form_validation');;
		$this->load->library('template');
		$this->load->helper('dinamis_menu_helper');
		$this->load->library('enc');
		$this->load->library("Pdf");
		$this->load->library('PHPExcel');
		//if (!$this->input->is_cli_request()) show_error('Direct access is not allowed');
		$this->load->model('mlog');
		// proteksi untuk cek session
		if(! $this->session->userdata('validated')){
            redirect('login');
        }
	}
	
	public function index(){
		$data['getMenu'] = $this->mmenu->mgetMenu();
		$data['getStatusNasabah'] = $this->mauthorized_billpayment->mgetStatusNasabah();
		$this->template->load('template', 'pencarian_data_authorized',$data);
	}
	
	public function data_authorized(){
		$cari = $this->input->post('cari');
		$STATUS = $this->input->post('STATUS');
		
		if($cari == "cari"){
			
			if($STATUS =="1"){
				$data['getMenu'] = $this->mmenu->mgetMenu();
				$data['data_authorized'] = $this->mauthorized_billpayment->mdata_authorized_input();
				$data['count'] = count($data['data_authorized']);
				
				if($data['count'] > 0){
					/* Catat Log */
					$aktivitas = "Pencarian data authorized input ditemukan ".$data['count']." record"; 
					$status = "Sukses"; 
					$this->mlog->msaveLog($aktivitas,$status);
					/* End Catat Log */
				}else{
					/* Catat Log */
					$aktivitas = "Pencarian data authorized input tidak ditemukan"; 
					$status = "Sukses"; 
					$this->mlog->msaveLog($aktivitas,$status);
					/* End Catat Log */
				}
				
				$this->template->load('template', 'data_authorized_input',$data);
			// jika edit
			}else if($STATUS =="3"){
				$data['getMenu'] = $this->mmenu->mgetMenu();
				$data['data_authorized'] = $this->mauthorized_billpayment->mdata_authorized_edit();
				$data['count'] = count($data['data_authorized']);
				
				if($data['count'] > 0){
					/* Catat Log */
					$aktivitas = "Pencarian data authorized edit ditemukan ".$data['count']." record"; 
					$status = "Sukses"; 
					$this->mlog->msaveLog($aktivitas,$status);
					/* End Catat Log */
				}else{
					/* Catat Log */
					$aktivitas = "Pencarian data authorized edit tidak ditemukan"; 
					$status = "Sukses"; 
					$this->mlog->msaveLog($aktivitas,$status);
					/* End Catat Log */
				}
				
				$this->template->load('template', 'data_authorized_edit',$data);
			// jika 5 atau cari data Hapus
			}else{
				$data['getMenu'] = $this->mmenu->mgetMenu();
				$data['data_authorized'] = $this->mauthorized_billpayment->mdata_authorized();
				$data['count'] = count($data['data_authorized']);
				
				if($data['count'] > 0){
					/* Catat Log */
					$aktivitas = "Pencarian data authorized hapus ditemukan ".$data['count']." record"; 
					$status = "Sukses"; 
					$this->mlog->msaveLog($aktivitas,$status);
					/* End Catat Log */
				}else{
					/* Catat Log */
					$aktivitas = "Pencarian data authorized hapus tidak ditemukan"; 
					$status = "Sukses"; 
					$this->mlog->msaveLog($aktivitas,$status);
					/* End Catat Log */
				}
				
				$this->template->load('template', 'data_authorized_hapus',$data);
			}
		}else{
			/* Catat Log */
			$aktivitas = "Auto Post data_authorized"; 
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
			redirect('authorized_billpayment/authorized_billpayment');
		}
	}
	
	public function proses_authorized(){
		$simpan = $this->input->post('simpan');
		$STATUS_AUTHORIZE = $this->input->post('STATUS_AUTHORIZE');
		
		//print_r($STATUS_AUTHORIZE);die;
		if($simpan == "hapus"){
			$data['getMenu'] = $this->mmenu->mgetMenu();
			if($STATUS_AUTHORIZE == 3){
				$data['data_authorized'] = $this->mauthorized_billpayment->mproses_authorized_edit();
				
				/* Catat Log */
				$aktivitas = "Authorized Edit"; 
				$status = "Sukses"; 
				$this->mlog->msaveLog($aktivitas,$status);
				/* End Catat Log */
				
			}else if($STATUS_AUTHORIZE == 2){
				$data['data_authorized'] = $this->mauthorized_billpayment->mproses_authorized_input();
				
				/* Catat Log */
				$aktivitas = "Authorized Input"; 
				$status = "Sukses"; 
				$this->mlog->msaveLog($aktivitas,$status);
				/* End Catat Log */
				
			}else{
				$data['data_authorized'] = $this->mauthorized_billpayment->mproses_authorized_hapus();
				
				/* Catat Log */
				$aktivitas = "Authorized Hapus"; 
				$status = "Sukses"; 
				$this->mlog->msaveLog($aktivitas,$status);
				/* End Catat Log */
			}
			$this->session->set_flashdata('message', 
				'<div class="row-fluid">
								<div class="alert alert-success">
									<button type="button" class="close" data-dismiss="alert">&times;</button>
									<h4>Succes</h4>
									Authorized Berhasil</div>
									
							</div>
				');
			redirect('authorized_billpayment');
		}else{
			
			/* Catat Log */
			$aktivitas = "Auto Post proses_authorized"; 
			$status = "Fraud"; 
			$this->mlog->msaveLog($aktivitas,$status);
			/* End Catat Log */
			
			$this->session->set_flashdata('message', 
				'<div class="row-fluid">
								<div class="alert alert-error">
									<button type="button" class="close" data-dismiss="alert">&times;</button>
									<h4>Error</h4>
									Silahkan isi data baru Authorized</div>
									
							</div>
				');
			redirect('authorized_billpayment');
		}
	}	
	
		
	public function report_inputan(){
		$data['getMenu'] = $this->mmenu->mgetMenu();
		$data['getCabang'] = $this->mauthorized_billpayment->mgetCabang();
		$this->template->load('template', 'report_inputan',$data);
	}
	
	public function load_cabang(){
		$BRANCHBSMI_IDX = $this->input->post('BRANCHBSMI_IDX');
        echo json_encode($this->mauthorized_billpayment->mload_cabang($BRANCHBSMI_IDX));
	}
	
	public function data_report_inputan(){
		$cari = $this->input->post('cari');
		
		$BRANCHBSMI_IDX = $this->input->post('BRANCHBSMI_IDX');
		$PERIODE_INPUTAN_AWAL = $this->input->post('PERIODE_INPUTAN_AWAL');
		$PERIODE_INPUTAN_AKHIR = $this->input->post('PERIODE_INPUTAN_AKHIR');
		
		if($cari == "cari"){
			$data['getMenu'] = $this->mmenu->mgetMenu();
			$data['BRANCHBSMI_IDX'] = $BRANCHBSMI_IDX;
			$data['PERIODE_INPUTAN_AWAL'] = $PERIODE_INPUTAN_AWAL;
			$data['PERIODE_INPUTAN_AKHIR'] = $PERIODE_INPUTAN_AKHIR;
			$data['data_report_inputan'] = $this->mauthorized_billpayment->mdata_report_inputan();
			$data['data_report_inputan_deleted'] = $this->mauthorized_billpayment->mdata_report_inputan_deleted();
	
			$this->template->load('template', 'data_report_inputan',$data);
		}else{
			$this->session->set_flashdata('message', 
				'<div class="row-fluid">
								<div class="alert alert-error">
									<button type="button" class="close" data-dismiss="alert">&times;</button>
									<h4>Error</h4>
									Silahkan isi data baru cari</div>
									
							</div>
				');
			redirect('authorized_billpayment/report_inputan');
		}
	}
	
	public function download_report_inputan($BRANCHBSMI_IDX,$PERIODE_INPUTAN_AWAL,$PERIODE_INPUTAN_AKHIR){
		$data['getReportInputan'] = $this->mauthorized_billpayment->mdownload_report_inputan($BRANCHBSMI_IDX,$PERIODE_INPUTAN_AWAL,$PERIODE_INPUTAN_AKHIR);
		$this->load->view('download_excel_report_inputan',$data);
	}
	
	public function download_report_inputan_deleted($BRANCHBSMI_IDX,$PERIODE_INPUTAN_AWAL,$PERIODE_INPUTAN_AKHIR){
		$data['getReportInputan'] = $this->mauthorized_billpayment->mdownload_report_inputan_deleted($BRANCHBSMI_IDX,$PERIODE_INPUTAN_AWAL,$PERIODE_INPUTAN_AKHIR);
		$this->load->view('download_excel_report_inputan_deleted',$data);
	}
	
	public function report_cabang(){
		$data['getMenu'] = $this->mmenu->mgetMenu();
		$data['getCabang'] = $this->mauthorized_billpayment->mgetCabang();
		$this->template->load('template', 'report_cabang',$data);
	}
	
	public function load_cabang2(){
		$BRANCHBSMI_IDX = $this->input->post('BRANCHBSMI_IDX');
        echo json_encode($this->mauthorized_billpayment->mload_cabang2($BRANCHBSMI_IDX));
	}
	
	public function data_report_cabang(){
		$cari = $this->input->post('cari');
		
		$BRANCHBSMI_IDX = $this->input->post('BRANCHBSMI_IDX');
		$PERIODE_INPUTAN_AWAL = $this->input->post('PERIODE_INPUTAN_AWAL');
		$PERIODE_INPUTAN_AKHIR = $this->input->post('PERIODE_INPUTAN_AKHIR');
		
		if($cari == "cari"){
			$data['getMenu'] = $this->mmenu->mgetMenu();
			$data['BRANCHBSMI_IDX'] = $BRANCHBSMI_IDX;
			$data['PERIODE_INPUTAN_AWAL'] = $PERIODE_INPUTAN_AWAL;
			$data['PERIODE_INPUTAN_AKHIR'] = $PERIODE_INPUTAN_AKHIR;
			$data['data_report_cabang'] = $this->mauthorized_billpayment->mdata_report_cabang();
	
			$this->template->load('template', 'data_report_cabang',$data);
		}else{
			$this->session->set_flashdata('message', 
				'<div class="row-fluid">
								<div class="alert alert-error">
									<button type="button" class="close" data-dismiss="alert">&times;</button>
									<h4>Error</h4>
									Silahkan isi data baru cari</div>
									
							</div>
				');
			redirect('authorized_billpayment/report_cabang');
		}
	}
	
	public function download_report_cabang($BRANCHBSMI_IDX,$PERIODE_INPUTAN_AWAL,$PERIODE_INPUTAN_AKHIR){
		$data['getReportCabang'] = $this->mauthorized_billpayment->mdownload_report_cabang($BRANCHBSMI_IDX,$PERIODE_INPUTAN_AWAL,$PERIODE_INPUTAN_AKHIR);
		$this->load->view('download_excel_report_cabang',$data);
	}
	
	public function report_nasabah(){
		$data['getMenu'] = $this->mmenu->mgetMenu();
		$data['getCabang'] = $this->mauthorized_billpayment->mgetCabang();
		$this->template->load('template', 'report_nasabah',$data);
	}
	
	public function data_report_nasabah(){
		$cari = $this->input->post('cari');
		
		$ID_PELANGGAN = $this->input->post('ID_PELANGGAN');
		$PERIODE_INPUTAN_AWAL = $this->input->post('PERIODE_INPUTAN_AWAL');
		$PERIODE_INPUTAN_AKHIR = $this->input->post('PERIODE_INPUTAN_AKHIR');
		
		if($cari == "cari"){
			$data['getMenu'] = $this->mmenu->mgetMenu();
			$data['ID_PELANGGAN'] = $ID_PELANGGAN;
			$data['PERIODE_INPUTAN_AWAL'] = $PERIODE_INPUTAN_AWAL;
			$data['PERIODE_INPUTAN_AKHIR'] = $PERIODE_INPUTAN_AKHIR;
			$data['data_report_nasabah'] = $this->mauthorized_billpayment->mdata_report_nasabah();
			
			if($data['data_report_nasabah'] == NULL){
				//echo"";
				$this->session->set_flashdata('message', 
				'<div class="row-fluid">
								<div class="alert alert-error">
									<button type="button" class="close" data-dismiss="alert">&times;</button>
									<h4>Alert</h4>
									Data Tidak Ditemukan</div>
									
							</div>
				');
				redirect('authorized_billpayment/report_nasabah');
			}else{
				$this->template->load('template', 'data_report_nasabah',$data);
			}
		}else{
			$this->session->set_flashdata('message', 
				'<div class="row-fluid">
								<div class="alert alert-error">
									<button type="button" class="close" data-dismiss="alert">&times;</button>
									<h4>Error</h4>
									Silahkan isi data baru cari</div>
									
							</div>
				');
			redirect('authorized_billpayment/report_nasabah');
		}
	}
	
	public function test_tcpdf(){
		$data['coba'] = "Nota Konfirmasi Autodebet";
		$this->load->view('test_tcpdf',$data);
	}
	
	public function test_tcpdf2(){
		$data['coba'] = "Nota Konfirmasi Autodebet";
		$this->load->view('test_tcpdf2',$data);
		//$this->template->load('template', 'test_tcpdf2',$data);
	}
	
	public function pdf_report_nasabah($N_IDX_KODE_APP,$S_RESPONSECODE){
		$data['data_report_nasabah'] = $this->mauthorized_billpayment->mpdf_report_nasabah($N_IDX_KODE_APP,$S_RESPONSECODE);
		$this->load->view('pdf_report_nasabah',$data);
	}
	
	public function report_gagal_debet(){
		$data['getMenu'] = $this->mmenu->mgetMenu();
		$data['getCabang'] = $this->mauthorized_billpayment->mgetCabang();
		
		
		$data['BRANCHBSMI_IDX']= $this->input->post('BRANCHBSMI_IDX');
		$data['GAGAL_DEBET']= $this->input->post('GAGAL_DEBET');
		$data['PERIODE_INPUTAN_AWAL']= $this->input->post('PERIODE_INPUTAN_AWAL');
		
		
		$this->template->load('template', 'report_gagal_debet',$data);
	}
	
	public function data_gagal_debet(){
		$cari = $this->input->post('cari');
		
		$BRANCHBSMI_IDX = $this->input->post('BRANCHBSMI_IDX');
		$GAGAL_DEBET = $this->input->post('GAGAL_DEBET');
		$PERIODE_INPUTAN_AWAL = $this->input->post('PERIODE_INPUTAN_AWAL');
		//print_r($GAGAL_DEBET);die;
		if($cari == "cari"){
			$data['getMenu'] = $this->mmenu->mgetMenu();
			$data['PERIODE_INPUTAN_AWAL'] = $PERIODE_INPUTAN_AWAL;
			$data['BRANCHBSMI_IDX'] = $BRANCHBSMI_IDX;
			$data['GAGAL_DEBET'] = $GAGAL_DEBET;
			$data['data_gagal_debet'] = $this->mauthorized_billpayment->mdata_gagal_debet();
			$data['count'] = count($data['data_gagal_debet']);
			$this->template->load('template', 'data_gagal_debet',$data);
			/*
			if($GAGAL_DEBET =='1'){
				$data['data_gagal_debet'] = $this->mauthorized_billpayment->mdata_gagal_debet();
				$this->template->load('template', 'data_gagal_debet',$data);
			}else{
				$this->session->set_flashdata('message', 
				'<div class="row-fluid">
								<div class="alert alert-error">
									<button type="button" class="close" data-dismiss="alert">&times;</button>
									<h4>Error</h4>
									Report masih dalam tahap development</div>
									
							</div>
				');
				redirect('authorized_billpayment/report_gagal_debet');
			}
			*/
		}else{
			$this->session->set_flashdata('message', 
				'<div class="row-fluid">
								<div class="alert alert-error">
									<button type="button" class="close" data-dismiss="alert">&times;</button>
									<h4>Error</h4>
									Silahkan isi data baru cari</div>
									
							</div>
				');
			redirect('authorized_billpayment/report_gagal_debet');
		}
	}
	
	public function download_report_gagal_debet($BRANCHBSMI_IDX){
		$data['getReportGagalDebet'] = $this->mauthorized_billpayment->mdownload_report_gagal_debet($BRANCHBSMI_IDX);
		$this->load->view('download_report_gagal_debet',$data);
	}
	
/************************************************** Daniel 20151118 ***************************************************************************/
	public function detail_gagal_debet($encodeS_IDPEL,$S_CABANG,$S_PERIODE,$encGAGAL_DEBET){
		$decodeS_IDPEL = $this->enc->defog($encodeS_IDPEL);
		$decodeS_CABANG = $this->enc->defog($S_CABANG);
		$decodeS_PERIODE = $this->enc->defog($S_PERIODE);
		$decodeGAGAL_DEBET = $this->enc->defog($encGAGAL_DEBET);
		$data['getMenu'] = $this->mmenu->mgetMenu();
		//$data['S_IDPEL'] = $decodeS_IDPEL;
		$data['S_CABANG'] = $decodeS_CABANG;
		$data['S_PERIODE'] = $decodeS_PERIODE;
		$data['decodeGAGAL_DEBET'] = $decodeGAGAL_DEBET;
		$data['detail_gagal_debet'] = $this->mauthorized_billpayment->mdetail_gagal_debet($decodeS_IDPEL,$decodeS_CABANG,$decodeS_PERIODE,$decodeGAGAL_DEBET);
		$this->template->load('template', 'detail_gagal_debet',$data);
	}
	
	public function download_detail_report_gagal_debet($S_IDPEL,$S_CABANG,$S_PERIODE,$decodeGAGAL_DEBET){
		$data['getData'] = $this->mauthorized_billpayment->mdownload_detail_report_gagal_debet($S_IDPEL,$S_CABANG,$S_PERIODE,$decodeGAGAL_DEBET);
		$this->load->view('excel_download_detail_report_gagal_debet',$data);
	}
	
/************************************************** End Daniel 20151118 ***************************************************************************/
	public function download_group_report_gagal_debet($BRANCHBSMI_IDX,$S_RESPONSECODE,$S_PERIODE,$GAGAL_DEBET){
		$data['getData'] = $this->mauthorized_billpayment->mdownload_group_report_gagal_debet($BRANCHBSMI_IDX,$S_RESPONSECODE,$S_PERIODE,$GAGAL_DEBET);
		$data['GAGAL_DEBET'] = $GAGAL_DEBET;
		$data['BRANCHBSMI_IDX'] = $BRANCHBSMI_IDX;
		$data['S_PERIODE'] = $S_PERIODE;
		$this->load->view('download_group_report_gagal_debet',$data);
	}
	
/*************************** Tambahan berdasarkan email dengan subject Re: Penambahan Switching Autodebet Billpayment pada Ip 10.20.81.131  ************************/
	public function report_sms(){
		$data['getMenu'] = $this->mmenu->mgetMenu();
		$data['getCabang'] = $this->mauthorized_billpayment->mgetCabang();
		$this->template->load('template', 'report_sms',$data);
	}
	
	public function show_report_sms(){
		$PERIODE_INPUTAN_AWAL = $this->input->post('PERIODE_INPUTAN_AWAL');
		$PERIODE_INPUTAN_AKHIR = $this->input->post('PERIODE_INPUTAN_AKHIR');
		$STATUS_SMS = $this->input->post('STATUS_SMS');
		$data = array(
			'PERIODE_INPUTAN_AWAL'=>$PERIODE_INPUTAN_AWAL,
			'PERIODE_INPUTAN_AKHIR'=>$PERIODE_INPUTAN_AKHIR,
			'STATUS_SMS'=>$STATUS_SMS
		);
		
		$data['getMenu'] = $this->mmenu->mgetMenu();
		$data['getData'] = $this->mauthorized_billpayment->mshow_report_sms();
		$data['count'] = count($data['getData']);
		$this->template->load('template', 'show_report_sms',$data);
	}
	
	public function excel_report_sms($PERIODE_INPUTAN_AWAL,$PERIODE_INPUTAN_AKHIR,$STATUS_SMS){
		//echo"die";die;
		/*
		$PERIODE_INPUTAN_AWAL = $this->uri->segment(3);
		$PERIODE_INPUTAN_AKHIR = $this->uri->segment(4);
		$STATUS_SMS = $this->uri->segment(5);
		$data = array(
			'PERIODE_INPUTAN_AWAL'=>$PERIODE_INPUTAN_AWAL,
			'PERIODE_INPUTAN_AKHIR'=>$PERIODE_INPUTAN_AKHIR,
			'STATUS_SMS'=>$STATUS_SMS
		);
		*/
		//print_r($PERIODE_INPUTAN_AWAL);die;
		//if(empty($PERIODE_INPUTAN_AWAL) && empty($PERIODE_INPUTAN_AWAL) && empty($PERIODE_INPUTAN_AWAL)){
		if (empty($PERIODE_INPUTAN_AWAL)) {
			$this->session->set_flashdata('message', 
				'<div class="row-fluid">
								<div class="alert alert-error">
									<button type="button" class="close" data-dismiss="alert">&times;</button>
									<h4>Error</h4>
									Gagal download excel report SMS</div>
									
							</div>
				');
			redirect('authorized_billpayment/report_sms');
		}else if (empty($PERIODE_INPUTAN_AKHIR)) {
			$this->session->set_flashdata('message', 
				'<div class="row-fluid">
								<div class="alert alert-error">
									<button type="button" class="close" data-dismiss="alert">&times;</button>
									<h4>Error</h4>
									Gagal download excel report SMS</div>
									
							</div>
				');
			redirect('authorized_billpayment/report_sms');
		}else if (empty($STATUS_SMS)) {
			$this->session->set_flashdata('message', 
				'<div class="row-fluid">
								<div class="alert alert-error">
									<button type="button" class="close" data-dismiss="alert">&times;</button>
									<h4>Error</h4>
									Gagal download excel report SMS</div>
									
							</div>
				');
			redirect('authorized_billpayment/report_sms');
		}else{
			$data['getData'] = $this->mauthorized_billpayment->mexcel_report_sms($PERIODE_INPUTAN_AWAL,$PERIODE_INPUTAN_AKHIR,$STATUS_SMS);
			$this->load->view('download_excel_report_sms',$data);
		}
	}
	
/*************************** End Tambahan berdasarkan email dengan subject Re: Penambahan Switching Autodebet Billpayment pada Ip 10.20.81.131  ************************/

}

/* End of file Billpayment.php */
