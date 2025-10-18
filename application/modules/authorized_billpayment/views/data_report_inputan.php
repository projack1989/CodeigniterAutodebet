<!-- start: Mobile Specific -->
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!-- end: Mobile Specific -->
	
	<!-- start: CSS -->
	<link id="bootstrap-style" href="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/css/bootstrap.min.css" rel="stylesheet">
	<link href="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/css/bootstrap-responsive.min.css" rel="stylesheet">
	<link id="base-style" href="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/css/style.css" rel="stylesheet">
	<link id="base-style-responsive" href="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/css/style-responsive.css" rel="stylesheet">
	<!-- <link href='http://fonts.googleapis.com/css?family=Open+Sans:300italic,400italic,600italic,700italic,800italic,400,300,600,700,800&subset=latin,cyrillic-ext,latin-ext' rel='stylesheet' type='text/css'>
	end: CSS -->
	

	<!-- The HTML5 shim, for IE6-8 support of HTML5 elements -->
	<!--[if lt IE 9]>
	  	<script src="http://html5shim.googlecode.com/svn/trunk/html5.js"></script>
		<link id="ie-style" href="css/ie.css" rel="stylesheet">
	<![endif]-->
	
	<!--[if IE 9]>
		<link id="ie9style" href="css/ie9.css" rel="stylesheet">
	<![endif]-->
		
	<!-- start: Favicon -->
	<link rel="shortcut icon" href="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/img/favicon.ico">
	<!-- end: Favicon -->
	<ul class="breadcrumb">
				<li>
					<i class="icon-home"></i>
					<a href="">Report Bill Payment</a> 
					<i class="icon-angle-right"></i>
				</li>
				<li><a href="#">Report Inputan Cabang</a></li>
	</ul>
	<?php echo $this->session->flashdata('message');?>		
			<div class="row-fluid">
				
				<div class="box span12">
					<div class="box-header">
						<h2><i class="halflings-icon th"></i><span class="break"></span>Report Inputan Cabang</h2>
					</div>
					<div class="box-content">
						<ul class="nav tab-menu nav-tabs" id="myTab">
							
							<li><a href="#existing">Existing</a></li>
							<li class="active"><a href="#deleted">Deleted</a></li>
							
						</ul>
						 
						<div id="myTabContent" class="tab-content">
							
							<div class="tab-pane" id="deleted">
								<!-- Start Tabel Deleted -->
								<div class="box-content">
									<table class="table table-striped table-bordered bootstrap-datatable datatable">
									  <thead>
										  <tr>
											  <th>No</th>
											  <th>No. Rekening</th>
											  <th>Tanggal Input</th>
											  <th>Tanggal Update</th>
											  <th>Nama Nasabah</th>
											  <th>Biller</th>
											  <th>ID Pelanggan</th>
											  
											  <th>Tanggal Debet</th>
											  <th>No HP SMS Notif</th>
											  <th>Status</th>
											  
										  </tr>
									  </thead>   
									  <tbody>
									  <?php 
										$no = 1;
										$urutan = 1;
										foreach($data_report_inputan_deleted as $row): 
										$S_NOREK = $row->S_NOREK;
										
										
										//$D_LASTUPDATE = $row->S_NAMA;
										$S_NAMA = $row->S_NAMA;
										$S_KODE_APP = $row->S_KODE_APP;
										$S_IDPEL = $row->S_IDPEL;
										$newS_IDPEL = explode('-',$S_IDPEL);
										//print_r($newS_IDPEL);die;
										
										$S_NEXTPROCESSDATE = $row->S_NEXTPROCESSDATE;
										$yearS_NEXTPROCESSDATE = substr($S_NEXTPROCESSDATE,0,4);
										$dayS_NEXTPROCESSDATE = substr($S_NEXTPROCESSDATE,6,2);
										$monthS_NEXTPROCESSDATE = substr($S_NEXTPROCESSDATE,4,2);
										$newS_NEXTPROCESSDATE = $dayS_NEXTPROCESSDATE.'-'.$monthS_NEXTPROCESSDATE.'-'.$yearS_NEXTPROCESSDATE;
										?>
										<?php $em = mgetUpdateDataAuthorized($S_IDPEL); ?>
										<?php foreach($em->result() as $list): ?>
										<?php 
											$S_NOREK_UPDATE = $list->S_NOREK_UPDATE;
											$S_KODE_APP_UPDATE = $list->S_KODE_APP_UPDATE;
											$NAMA_APP2 = $list->NAMA_APP2;
											$S_HPNOTIF_UPDATE = $list->S_HPNOTIF_UPDATE;
											$S_NEXTPROCESSDATE_UPDATE = $list->S_NEXTPROCESSDATE_UPDATE;

											$tahun = substr($S_NEXTPROCESSDATE_UPDATE,0,4);
											$bulan = substr($S_NEXTPROCESSDATE_UPDATE,4,2);
											$tanggal = substr($S_NEXTPROCESSDATE_UPDATE,6,2);
											$newS_NEXTPROCESSDATE_UPDATE = $tanggal.'-'.$bulan.'-'.$tahun;
											
											$tahun2 = substr($S_NEXTPROCESSDATE_UPDATE,0,4);
											$bulan2 = substr($S_NEXTPROCESSDATE_UPDATE,4,2);
											$tanggal2 = substr($S_NEXTPROCESSDATE_UPDATE,6,2);
											$tglDebetUpdate = $tanggal2.'-'.$bulan2.'-'.$tahun2;
											$tglDebetUpdate2 = $tahun2.$bulan2.$tanggal2;
											endforeach;
										?>
										
										<?php
										$S_KETERANGAN = $row->S_KETERANGAN;
										$N_STSRECORD = $row->N_STSRECORD;
										$NAMA_APP = $row->NAMA_APP;
										$N_IDX_KODE_APP = $row->N_IDX_KODE_APP;
										$S_HPNOTIF = $row->S_HPNOTIF;
										$S_CABANG = $row->S_CABANG;
										$D_LASTUPDATE = $row->D_LASTUPDATE;
										$N_KODE_STATUS = $row->N_KODE_STATUS;
										
										$S_TGLINPUT = $row->S_TGLINPUT;
										$yearInput = substr($S_TGLINPUT,0,4);
										$dayInput = substr($S_TGLINPUT,6,2);
										$monthInput = substr($S_TGLINPUT,4,2);
										$newDayInput = $dayInput.'-'.$monthInput.'-'.$yearInput;
										
										$D_LASTUPDATE = $row->D_LASTUPDATE;
										$yearUpdate = substr($D_LASTUPDATE,0,4);
										$monthUpdate = substr($D_LASTUPDATE,5,2);
										$dayUpdate = substr($D_LASTUPDATE,8,2);
										$newD_LASTUPDATE = $dayUpdate.'-'.$monthUpdate.'-'.$yearUpdate;
									  ?>
										<tr>
											<td><?php echo $no++; ?></td>
											<td class="center"><?php echo $S_NOREK; ?></td>
											<td class="center"><?php echo $newDayInput; ?></td>
											<td class="center">
											<?php 
												/*if(!empty($newS_NEXTPROCESSDATE_UPDATE)){
													echo $newS_NEXTPROCESSDATE_UPDATE; 
												}*/
												echo $newD_LASTUPDATE;
											?>
											</td>
											<td class="center"><?php echo $row->S_NAMA; ?></td>
											<td class="center"><?php echo $row->NAMA_APP; ?></td>
											<td class="center"><?php echo $newS_IDPEL[0]; ?></td>
											
											<td class="center"><?php echo $newS_NEXTPROCESSDATE; ?></td>
											<td class="center"><?php echo $row->S_HPNOTIF; ?></td>
											<td class="center">
												<?php if($N_KODE_STATUS == '2'){ ?>
												<span class="label label-success"><?php echo $row->S_ALIAS; ?></span>
												<?php } else if($N_KODE_STATUS == '5'){ ?>
												<span class="label label-important"><?php echo $row->S_ALIAS; ?></span>
												<?php } else if($N_KODE_STATUS == '7'){ ?>
												<span class="label label-info"><?php echo $row->S_ALIAS; ?></span>
												<?php } else if($N_KODE_STATUS == '6'){ ?>
												<span class="label label-important"><?php echo $row->S_ALIAS; ?></span>
												<?php } else{ ?>
												<span class="label label-important"><?php echo $row->S_ALIAS; ?></span>
												<?php } ?>
											</td>
											
										</tr>
										<?php endforeach; ?>
									  </tbody>
									</table>
									
									<div class="form-actions">							  
									  <div class="col-md-6"></div>
									  <div class="col-md-6">
									  <span class="pull-right">
										<a href="<?php echo site_url('authorized_billpayment/download_report_inputan_deleted/'.$BRANCHBSMI_IDX.'/'.$PERIODE_INPUTAN_AWAL.'/'.$PERIODE_INPUTAN_AKHIR); ?>" class="btn btn-primary">Download to Excel</a>
									  </span>
									  </div>
									</div>	
							
								</div>
								<!-- End Start Tabel Deleted -->
								
							</div>
							
							<div class="tab-pane active" id="existing">
								<div class="box-content">
									<table class="table table-striped table-bordered bootstrap-datatable datatable">
									  <thead>
										  <tr>
											  <th>No</th>
											  <th>No. Rekening</th>
											  <th>Tanggal Input</th>
											  <th>Tanggal Update</th>
											  <th>Nama Nasabah</th>
											  <th>Biller</th>
											  <th>ID Pelanggan</th>
											  
											  <th>Tanggal Debet</th>
											  <th>No HP SMS Notif</th>
											  <th>Status</th>
											  
										  </tr>
									  </thead>   
									  <tbody>
									  <?php 
										$no = 1;
										$urutan = 1;
										foreach($data_report_inputan as $row): 
										$S_NOREK = $row->S_NOREK;
										
										
										//$D_LASTUPDATE = $row->S_NAMA;
										$S_NAMA = $row->S_NAMA;
										$S_KODE_APP = $row->S_KODE_APP;
										$S_IDPEL = $row->S_IDPEL;
										$newS_IDPEL = explode('-',$S_IDPEL);
										//print_r($newS_IDPEL);die;
										
										$S_NEXTPROCESSDATE = $row->S_NEXTPROCESSDATE;
										$yearS_NEXTPROCESSDATE = substr($S_NEXTPROCESSDATE,0,4);
										$dayS_NEXTPROCESSDATE = substr($S_NEXTPROCESSDATE,6,2);
										$monthS_NEXTPROCESSDATE = substr($S_NEXTPROCESSDATE,4,2);
										$newS_NEXTPROCESSDATE = $dayS_NEXTPROCESSDATE.'-'.$monthS_NEXTPROCESSDATE.'-'.$yearS_NEXTPROCESSDATE;
										?>
										<?php $em = mgetUpdateDataAuthorized($S_IDPEL); ?>
										<?php foreach($em->result() as $list): ?>
										<?php 
											$S_NOREK_UPDATE = $list->S_NOREK_UPDATE;
											$S_KODE_APP_UPDATE = $list->S_KODE_APP_UPDATE;
											$NAMA_APP2 = $list->NAMA_APP2;
											$S_HPNOTIF_UPDATE = $list->S_HPNOTIF_UPDATE;
											$S_NEXTPROCESSDATE_UPDATE = $list->S_NEXTPROCESSDATE_UPDATE;

											$tahun = substr($S_NEXTPROCESSDATE_UPDATE,0,4);
											$bulan = substr($S_NEXTPROCESSDATE_UPDATE,4,2);
											$tanggal = substr($S_NEXTPROCESSDATE_UPDATE,6,2);
											$newS_NEXTPROCESSDATE_UPDATE = $tanggal.'-'.$bulan.'-'.$tahun;
											
											$tahun2 = substr($S_NEXTPROCESSDATE_UPDATE,0,4);
											$bulan2 = substr($S_NEXTPROCESSDATE_UPDATE,4,2);
											$tanggal2 = substr($S_NEXTPROCESSDATE_UPDATE,6,2);
											$tglDebetUpdate = $tanggal2.'-'.$bulan2.'-'.$tahun2;
											$tglDebetUpdate2 = $tahun2.$bulan2.$tanggal2;
											endforeach;
										?>
										
										<?php
										$S_KETERANGAN = $row->S_KETERANGAN;
										$N_STSRECORD = $row->N_STSRECORD;
										$NAMA_APP = $row->NAMA_APP;
										$N_IDX_KODE_APP = $row->N_IDX_KODE_APP;
										$S_HPNOTIF = $row->S_HPNOTIF;
										$S_CABANG = $row->S_CABANG;
										$D_LASTUPDATE = $row->D_LASTUPDATE;
										$N_KODE_STATUS = $row->N_KODE_STATUS;
										
										$S_TGLINPUT = $row->S_TGLINPUT;
										$yearInput = substr($S_TGLINPUT,0,4);
										$dayInput = substr($S_TGLINPUT,6,2);
										$monthInput = substr($S_TGLINPUT,4,2);
										$newDayInput = $dayInput.'-'.$monthInput.'-'.$yearInput;
										
										$D_LASTUPDATE = $row->D_LASTUPDATE;
										$yearUpdate = substr($D_LASTUPDATE,0,4);
										$monthUpdate = substr($D_LASTUPDATE,5,2);
										$dayUpdate = substr($D_LASTUPDATE,8,2);
										$newD_LASTUPDATE = $dayUpdate.'-'.$monthUpdate.'-'.$yearUpdate;
									  ?>
										<tr>
											<td><?php echo $no++; ?></td>
											<td class="center"><?php echo $S_NOREK; ?></td>
											<td class="center"><?php echo $newDayInput; ?></td>
											<td class="center">
											<?php 
												/*if(!empty($newS_NEXTPROCESSDATE_UPDATE)){
													echo $newS_NEXTPROCESSDATE_UPDATE; 
												}*/
												echo $newD_LASTUPDATE;
											?>
											</td>
											<td class="center"><?php echo $row->S_NAMA; ?></td>
											<td class="center"><?php echo $row->NAMA_APP; ?></td>
											<td class="center"><?php echo $newS_IDPEL[0]; ?></td>
											
											<td class="center"><?php echo $newS_NEXTPROCESSDATE; ?></td>
											<td class="center"><?php echo $row->S_HPNOTIF; ?></td>
											<td class="center">
												<?php if($N_KODE_STATUS == '2'){ ?>
												<span class="label label-success"><?php echo $row->S_ALIAS; ?></span>
												<?php } else if($N_KODE_STATUS == '5'){ ?>
												<span class="label label-important"><?php echo $row->S_ALIAS; ?></span>
												<?php } else if($N_KODE_STATUS == '7'){ ?>
												<span class="label label-info"><?php echo $row->S_ALIAS; ?></span>
												<?php } else if($N_KODE_STATUS == '6'){ ?>
												<span class="label label-important"><?php echo $row->S_ALIAS; ?></span>
												<?php } else{ ?>
												<span class="label label-important"><?php echo $row->S_ALIAS; ?></span>
												<?php } ?>
											</td>
											
										</tr>
										<?php endforeach; ?>
									  </tbody>
									</table>
									
									<div class="form-actions">							  
									  <div class="col-md-6"></div>
									  <div class="col-md-6">
									  <span class="pull-right">
										<a href="<?php echo site_url('authorized_billpayment/download_report_inputan/'.$BRANCHBSMI_IDX.'/'.$PERIODE_INPUTAN_AWAL.'/'.$PERIODE_INPUTAN_AKHIR); ?>" class="btn btn-primary">Download to Excel</a>
									  </span>
									  </div>
									</div>	
							
								</div>
							</div>
							
						</div>
					</div>
				</div><!--/span-->
			
			</div><!--/row-->	
			
<!-- start: JavaScript-->

		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/jquery-1.9.1.min.js"></script>
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/jquery-migrate-1.0.0.min.js"></script>
	
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/jquery-ui-1.10.0.custom.min.js"></script>
	
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/jquery.ui.touch-punch.js"></script>
	
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/modernizr.js"></script>
	
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/bootstrap.min.js"></script>
	
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/jquery.cookie.js"></script>
	
		<script src='<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/fullcalendar.min.js'></script>
	
		<script src='<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/jquery.dataTables.min.js'></script>

		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/excanvas.js"></script>
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/jquery.flot.js"></script>
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/jquery.flot.pie.js"></script>
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/jquery.flot.stack.js"></script>
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/jquery.flot.resize.min.js"></script>
	
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/jquery.chosen.min.js"></script>
	
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/jquery.uniform.min.js"></script>
		
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/jquery.cleditor.min.js"></script>
	
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/jquery.noty.js"></script>
	
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/jquery.elfinder.min.js"></script>
	
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/jquery.raty.min.js"></script>
	
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/jquery.iphone.toggle.js"></script>
	
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/jquery.uploadify-3.1.min.js"></script>
	
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/jquery.gritter.min.js"></script>
	
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/jquery.imagesloaded.js"></script>
	
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/jquery.masonry.min.js"></script>
	
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/jquery.knob.modified.js"></script>
	
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/jquery.sparkline.min.js"></script>
	
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/counter.js"></script>
	
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/retina.js"></script>

		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/custom.js"></script>
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/jquery.number.min.js"></script>
		
		<script>	
		$('.price').number( true, 2 );
		</script>	
		
		
	<!-- end: JavaScript-->
	