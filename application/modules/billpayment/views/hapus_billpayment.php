<!-- start: Mobile Specific -->
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!-- end: Mobile Specific -->
	
	<!-- start: CSS -->
	<link id="bootstrap-style" href="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/css/bootstrap.min.css" rel="stylesheet">
	<link href="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/css/bootstrap-responsive.min.css" rel="stylesheet">
	<link id="base-style" href="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/css/style.css" rel="stylesheet">
	<link id="base-style-responsive" href="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/css/style-responsive.css" rel="stylesheet">
	<!--<link href='http://fonts.googleapis.com/css?family=Open+Sans:300italic,400italic,600italic,700italic,800italic,400,300,600,700,800&subset=latin,cyrillic-ext,latin-ext' rel='stylesheet' type='text/css'>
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
					<a>Bill Payment</a> 
					<i class="icon-angle-right"></i>
				</li>
				<li><a>Hapus Bill Payment</a></li>
	</ul>
	<?php echo $this->session->flashdata('message');?>
		<div class="row-fluid sortable">
				<div class="box span12">
					<div class="box-header" data-original-title>
						<h2><i class="halflings-icon edit"></i><span class="break"></span>Isikan Form Dibawah Ini</h2>
						<!--
						<div class="box-icon">
							<a href="#" class="btn-setting"><i class="halflings-icon wrench"></i></a>
							<a href="#" class="btn-minimize"><i class="halflings-icon chevron-up"></i></a>
							<a href="#" class="btn-close"><i class="halflings-icon remove"></i></a>
						</div>
						-->
					</div>
					<div class="box-content">
					
						<form method="post" action="<?php echo site_url('billpayment/proses_hapus_billpayment'); ?>" class="form-horizontal" id="form_edit_billpayment">
						  <fieldset>
							
							<div class="control-group">
							  <label class="control-label" for="typeahead">Jenis Biller</label>
							  <div class="controls">
								<select id="BILLER" name="BILLER">
									<option value="">Pilih Jenis Biller</option>
								   <?php foreach($getBiller as $row): ?>
									<option value="<?php echo $row->S_KODE_APP; ?>" /><?php echo $row->Nama_App; ?></option>
								   <?php endforeach; ?>
								 </select>
							  </div>
							</div>
							
							<div class="control-group">
							  <label class="control-label" for="typeahead">ID Pelanggan</label>
								  <div class="controls" id="idTelkomsel">
									<input type="text" class="span3" name="idTelkomsel" id="idTelkomsel" placeholder="Isikan nomor Telkomsel di sini"/> <font color="red"/>* (Wajib diisi)</font>
									<br> - <a href="<?php echo site_url('billpayment/input_role'); ?>"  onclick="window.open('<?php echo site_url('billpayment/input_role'); ?>', 'newwindow', 'width=500, height=500'); return false;"> Klik di sini untuk informasi pengisian Id pelanggan</a>
								  </div>
								  <div class="controls" id="idXl">
									<input type="text" class="span3" name="idXl" id="idXl" placeholder="Isikan nomor XL di sini"/> <font color="red"/>* (Wajib diisi)</font>
									<br> - <a href="<?php echo site_url('billpayment/input_role'); ?>"  onclick="window.open('<?php echo site_url('billpayment/input_role'); ?>', 'newwindow', 'width=500, height=500'); return false;"> Klik di sini untuk informasi pengisian Id pelanggan</a>
								  </div>
								  
								  <div class="controls" id="txtDumy">
										<input type="text" class="span3" name="ID_DUMY" id="ID_DUMY" disabled/> 
								  </div>
								  <div class="controls" id="txtTelkom">
										<!--
										<select id="KODE_AREA" name="KODE_AREA" data-rel="chosen">
											
										   <?php foreach($getArea as $listArea): ?>
											<option value="<?php echo $listArea->S_KODE_AREA; ?>" /><?php echo $listArea->S_KODE_AREA; ?></option>
										   <?php endforeach; ?>
										 </select>		
										-->
										
										<input type="text" class="span2" name="KODE_AREA" id="KODE_AREA" value="<?php echo set_value('KODE_AREA'); ?>" placeholder="Kode Area Ex 021"/> -
										<input type="text" class="span5" name="NMR_TELEPON" id="NMR_TELEPON" value="<?php echo set_value('NMR_TELEPON'); ?>" placeholder="Nomor telepon Ex 298XXX" /> 
										<br> - <a href="<?php echo site_url('billpayment/input_role'); ?>"  onclick="window.open('<?php echo site_url('billpayment/input_role'); ?>', 'newwindow', 'width=500, height=500'); return false;"> Klik di sini untuk informasi pengisian Id pelanggan</a>
								  </div>
								  <div class="controls" id="txtNonTelkom">
										<input type="text" class="span3" name="ID_PELANGGAN" id="ID_PELANGGAN" value="<?php echo set_value('ID_PELANGGAN'); ?>"/> 
										<br> - <a href="<?php echo site_url('billpayment/input_role'); ?>"  onclick="window.open('<?php echo site_url('billpayment/input_role'); ?>', 'newwindow', 'width=500, height=500'); return false;"> Klik di sini untuk informasi pengisian Id pelanggan</a>
								  </div>
							</div>
							
							<div class="control-group">
							  <label class="control-label" for="typeahead"></label>
							  <div class="controls">
								<input type="submit" name="cari" class="btn btn-primary" value="cari" id="cari">
							  </div>
							</div>
							
						  </fieldset>
						</form>   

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
		
		<script type="text/javascript" src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/jquery-validation/dist/jquery.validate.min.js"></script>
		<script src="<?php echo base_url('asset/Bootstrap_Metro_Dashboard-master'); ?>/js/form-validation.js"></script>
		
	<!-- end: JavaScript-->
	
	<script type="text/javascript">		
		$(document).ready(function() {
			// Validasi ini untuk biller selain Telkom
			function validasi_biller2(){
				$('#form_edit_billpayment').validate({
						rules: {
			
							ID_PELANGGAN: {           
								required: true
							}
						},
						messages: {   
							
							ID_PELANGGAN: {
								  required:"<font color=red>Tidak Boleh Kosong</font>"             
							}
						}
					});
			}
			// Validasi ini untuk biller khusus Telkom
			function validasi_biller_telkom(){
				$('#form_edit_billpayment').validate({
						rules: {
							
							KODE_AREA: {           
								required: true,
								minlength : 3,
								maxlength : 4
							},
							NMR_TELEPON: {           
								required: true,
								minlength : 6,
								maxlength : 9
							}
						},
						messages: {   
							
							KODE_AREA: {
								  required:"<font color=red>Tidak Boleh Kosong</font>",
								  minlength : "<font color=red>Nomor telepon minimal 3 angka</font>",
								  maxlength : "<font color=red>Nomor telepon maximal 4 angka</font>"
							},
							NMR_TELEPON: {
								  required:"<font color=red>Tidak Boleh Kosong</font>",
								  minlength : "<font color=red>Nomor telepon minimal 6 angka</font>",
								  maxlength : "<font color=red>Nomor telepon maximal 9 angka</font>"
							},
						}
					});
			}
			
			selected_biller();
			$("#txtDumy").show();	
			$("#txtTelkom").hide();	
			$("#txtNonTelkom").hide();	
			$("#idTelkomsel").hide();	
			$("#idXl").hide();	
			
			function selected_biller(){
				//$('#N_CHILD_PARAMETER').prop("disabled",true);
				$('#BILLER').change(function(){
					var getValue = this.value;
					//alert(getValue);die;
						// // Jika yang dicari adalah Pengiriman SMS
						if(getValue == "T002"){
							// Panggil function validasi_form1
							//validasi_biller();	
							$("#txtNonTelkom").show();
							$("#txtTelkom").hide();	
							$("#txtDumy").hide();	
							$("#idXl").hide();
							$("#idTelkomsel").hide();
						// Jika yang dicari adalah Data Nasabah
						}else if(getValue == "T005"){
							// Panggil function validasi_form2
							//validasi_biller_telkom();	
							$("#txtNonTelkom").hide();
							$("#txtTelkom").show();	
							$("#txtDumy").hide();	
							$("#idXl").hide();
							$("#idTelkomsel").hide();
						}else if(getValue == "T020"){
							// Panggil function validasi_form2
							//validasi_telkomsel();	
							$("#idTelkomsel").show();
							$("#idXl").hide();
							$("#txtNonTelkom").hide();
							$("#txtTelkom").hide();	
							$("#txtDumy").hide();	
						}else if(getValue == "T021"){
							// Panggil function validasi_form2
							//validasi_xl();	
							$("#idXl").show();
							$("#idTelkomsel").hide();
							$("#txtNonTelkom").hide();
							$("#txtTelkom").hide();	
							$("#txtDumy").hide();
						}else if(getValue == "T022"){
							// Panggil function validasi_form2
							//validasi_biller();	
							$("#txtNonTelkom").show();
							$("#txtTelkom").hide();	
							$("#txtDumy").hide();	
							$("#idXl").hide();
							$("#idTelkomsel").hide();
						}else if(getValue == "T023"){
							// Panggil function validasi_form1
							//validasi_biller();	
							$("#txtNonTelkom").show();
							$("#txtTelkom").hide();	
							$("#txtDumy").hide();	
							$("#idXl").hide();
							$("#idTelkomsel").hide();
						}else{
							$("#txtDumy").show();	
							$("#txtNonTelkom").hide();
							$("#txtTelkom").hide();	
							$("#idXl").hide();
							$("#idTelkomsel").hide();
						}
					});
				}
			
			
		});
		
		$("#TANGGAL_DEBET").datepicker({
			changeMonth:true,
			changeYear:true,
			dateFormat:'dd-mm-yy'
		});
		
	</script>