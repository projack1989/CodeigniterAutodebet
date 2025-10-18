<?php
header("<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Transitional//EN\" \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd\">");
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Report-Inputan-Deleted_".date('Y-m-d').".xls");
?>
<table class="table table-striped table-bordered bootstrap-datatable datatable">
  <thead>
	  <tr>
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
	foreach($getReportInputan as $row): 
	$S_NOREK = $row->S_NOREK;
	$S_NAMA = $row->S_NAMA;
	$S_KODE_APP = $row->S_KODE_APP;
	$S_IDPEL = $row->S_IDPEL;
	
	$S_NEXTPROCESSDATE = $row->S_NEXTPROCESSDATE;
	$yearS_NEXTPROCESSDATE = substr($S_NEXTPROCESSDATE,0,4);
	$dayS_NEXTPROCESSDATE = substr($S_NEXTPROCESSDATE,6,2);
	$monthS_NEXTPROCESSDATE = substr($S_NEXTPROCESSDATE,4,2);
	$newS_NEXTPROCESSDATE = $dayS_NEXTPROCESSDATE.'-'.$monthS_NEXTPROCESSDATE.'-'.$yearS_NEXTPROCESSDATE;
	
	$S_ALIAS = $row->S_ALIAS;
	$N_STSRECORD = $row->N_STSRECORD;
	$NAMA_APP = $row->NAMA_APP;
	$N_IDX_KODE_APP = $row->N_IDX_KODE_APP;
	//$S_TGLINPUT = $row->S_TGLINPUT;
	$S_HPNOTIF = $row->S_HPNOTIF;
	$S_CABANG = $row->S_CABANG;
	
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
		<td class="center"><?php echo $row->S_NOREK; ?></td>
		<td class="center"><?php echo $newDayInput; ?></td>
		<td class="center"><?php echo $newD_LASTUPDATE; ?></td>
		<td class="center"><?php echo $row->S_NAMA; ?></td>
		<td class="center"><?php echo $row->NAMA_APP; ?></td>
		<td class="center"><?php echo $row->S_IDPEL; ?></td>
		
		<td class="center"><?php echo $newS_NEXTPROCESSDATE; ?></td>
		<td class="center"><?php echo $row->S_HPNOTIF; ?></td>
		<td class="center"><?php echo $row->S_ALIAS; ?></td>
		
	</tr>
	<?php endforeach; ?>
  </tbody>
</table>