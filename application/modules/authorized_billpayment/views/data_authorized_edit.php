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
	<style type="text/css">
    #overFlow{
		width:99%;
		
		overflow:auto;
		
				padding:2px 2 2 2px;
		font-size:12px;
		margin:10px 0 0 0;
	}
    </style>
	<ul class="breadcrumb">
				<li>
					<i class="icon-home"></i>
					<a href="">Authorized</a> 
					<i class="icon-angle-right"></i>
				</li>
				<li><a href="#">Data Authorized</a></li>
	</ul>
	<?php echo $this->session->flashdata('message');?>		
		
			<div class="row-fluid">
				<div class="box span12">
					<div class="box-header" data-original-title>
						<h2><i class="halflings-icon user"></i><span class="break"></span>Daftar Authorize Edit Nasabahs.</h2>
						<div class="box-icon">					
						<!--
							<a href="#" class="btn-setting"><i class="halflings-icon wrench"></i></a>
							<a href="#" class="btn-minimize"><i class="halflings-icon chevron-up"></i></a>
							<a href="#" class="btn-close"><i class="halflings-icon remove"></i></a>
						-->
						</div>
					</div>
					<div id="overFlow">
					<div class="box-content">
						<form method="post" action="<?php echo site_url('authorized_billpayment/proses_authorized'); ?>" class="form-horizontal">
						<input type="hidden" name="STATUS_AUTHORIZE" value="3">
						  <fieldset>
							
							<table class="table table-striped table-bordered bootstrap-datatable datatable">
						  <thead>
							  <tr>
								  <th>No</th>
								  <th>No. Rekening</th>
								  <th>No. Rekening Update</th>
								  <th>Nama Nasabah</th>
								  <th>Biller</th>
								  <th>Biller Update</th>
								  <th>ID Pelanggan</th>
								  
								  <th>No. Hp</th>
								  <th>No. Hp Update</th>
								  <th>Tanggal Debet</th>
								  <th>Tanggal Debet Update</th>
								  <th>Status</th>
								  <th>Actions (Authorized)</th>
							  </tr>
						  </thead>   
						  <tbody>
						  <?php 
							$no = 1;
							$urutan = 1;
							foreach($data_authorized as $row): 
							$S_NOREK = $row->S_NOREK;
							//$S_NOREK_UPDATE = $row->S_NOREK_UPDATE;
							$S_NAMA = $row->S_NAMA;
							$S_KODE_APP = $row->S_KODE_APP;
							
							$S_IDPEL = $row->S_IDPEL;
							$S_NEXTPROCESSDATE = $row->S_NEXTPROCESSDATE;
							
							$S_KETERANGAN = $row->S_KETERANGAN;
							$S_ALIAS = $row->S_ALIAS;
							$N_STSRECORD = $row->N_STSRECORD;
							$NAMA_APP = $row->NAMA_APP;
							$N_IDX_KODE_APP = $row->N_IDX_KODE_APP;
							
							$S_HPNOTIF = $row->S_HPNOTIF;
							//$NAMA_APP2 = $row->NAMA_APP2;
							
							/*
							$tahun = substr($S_NEXTPROCESSDATE_UPDATE,0,4);
							$bulan = substr($S_NEXTPROCESSDATE_UPDATE,4,2);
							$tanggal = substr($S_NEXTPROCESSDATE_UPDATE,6,2);
							$newS_NEXTPROCESSDATE_UPDATE = $tanggal.'-'.$bulan.'-'.$tahun;
							*/
							$tahun_old = substr($S_NEXTPROCESSDATE,0,4);
							$bulan_old = substr($S_NEXTPROCESSDATE,4,2);
							$tanggal_old = substr($S_NEXTPROCESSDATE,6,2);
							$newS_NEXTPROCESSDATE = $tanggal_old.'-'.$bulan_old.'-'.$tahun_old;
							
							/*
							$tahun2 = substr($S_NEXTPROCESSDATE_UPDATE,0,4);
							$tanggal2 = substr($S_NEXTPROCESSDATE_UPDATE,4,2);
							$bulan2 = substr($S_NEXTPROCESSDATE_UPDATE,6,2);
							$tglDebetUpdate = $tanggal2.'-'.$bulan2.'-'.$tahun2;
							*/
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
							<tr>
								<td><?php echo $no++; ?></td>
								<td class="center">
									<?php echo $row->S_NOREK; ?>
									<input type="hidden" name="S_NOREK[]" value="<?php echo $S_NOREK; ?>">
									<input type="hidden" name="N_IDX_KODE_APP[]" value="<?php echo $N_IDX_KODE_APP; ?>">
								</td>
								<td class="center">
									<?php echo $S_NOREK_UPDATE; ?>
									<input type="hidden" name="S_NOREK_UPDATE[]" value="<?php echo $S_NOREK_UPDATE; ?>">
								</td>
								<td class="center"><?php echo $row->S_NAMA; ?></td>
								<td class="center">
									<?php echo $row->NAMA_APP; ?>
									<input type="hidden" name="S_KODE_APP_UPDATE[]" value="<?php echo $S_KODE_APP_UPDATE; ?>">
								</td>
								<td class="center">
									<?php echo $NAMA_APP2; ?>
									<input type="hidden" name="NAMA_APP2[]" value="<?php echo $S_KODE_APP_UPDATE; ?>">
								</td>
								<td class="center">
									<?php echo $row->S_IDPEL; ?>
									<input type="hidden" name="S_IDPEL[]" value="<?php echo $S_IDPEL; ?>">
								</td>
								
								<td class="center">
									<?php echo $S_HPNOTIF; ?>
									<input type="hidden" name="S_HPNOTIF[]" value="<?php echo $S_HPNOTIF; ?>">
								</td>
								
								<td class="center">
									<?php echo $S_HPNOTIF_UPDATE; ?>
									<input type="hidden" name="S_HPNOTIF_UPDATE[]" value="<?php echo $S_HPNOTIF_UPDATE; ?>">
								</td>
								
								<td class="center">
									<?php echo $newS_NEXTPROCESSDATE; ?>
									<input type="hidden" name="newS_NEXTPROCESSDATE[]" value="<?php echo $newS_NEXTPROCESSDATE; ?>">
								</td>
								
								<td class="center">
									<?php echo $tglDebetUpdate; ?>
									<input type="hidden" name="S_NEXTPROCESSDATE_UPDATE[]" value="<?php echo $tglDebetUpdate2; ?>">
								</td>
								
								<td class="center">
									<span class="label label-success"><?php echo $row->S_ALIAS; ?></span>
									
								</td>
								<td>
									<!--<center><input type="checkbox" name="hapus[]" value="<?php echo $S_KODE_APP.'-'.$S_IDPEL; ?>"></center>
									<center><input type="checkbox" name="hapus[]" value="<?php echo $N_IDX_KODE_APP; ?>"></center>-->
									<select name="hapus[]" class="span8">
										<option value="1">Ya</option>
										<option value="2">Tidak</option>
									</select>
								</td>
							</tr>
							<?php endforeach; ?>
						  </tbody>
					  </table>
						
							
							
						  </fieldset>
						

					</div>
					</div>
				</div><!--/span-->

			</div><!--/row-->
			<!--
			<div class="form-actions">
				<button type="submit" name="simpan" value="hapus" class="btn btn-primary">Approve</button>
					<a href="<?php echo site_url('authorized_billpayment'); ?>" class="btn btn-danger">Cancel</a>
			</div>
			-->
			<div class="form-actions">
							<?php 
							//print_r($count);
							if($count > 0){ ?>
							  <button type="submit" name="simpan" value="hapus" class="btn btn-primary">Approve</button>
							 <?php }else{ ?>
								<button type="submit" name="simpan" value="hapus" class="btn btn-primary" disabled>Approve</button>
							  <?php } ?>
							  <a href="<?php echo site_url('authorized_billpayment'); ?>" class="btn btn-danger">Cancel</a>
							 
							</div>
			</form>  
				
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
	