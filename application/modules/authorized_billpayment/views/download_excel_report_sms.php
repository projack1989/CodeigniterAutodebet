<?php
header("<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Transitional//EN\" \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd\">");
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Report-Gagal-Debet".date('Y-m-d').".xls");
?>
<table class="table table-striped table-bordered bootstrap-datatable datatable">
  <thead>
	  <tr>
		  <th>No</th>
		  <th>No. Telp</th>
		  <th>Isi SMS</th>
		  <th>Tanggal</th>
		  
	  </tr>
  </thead>   
  <tbody>
  <?php 
	$no = 1;
	$urutan = 1;
	foreach($getData as $row): 
	$BIT7 = $row->BIT7;
	$substrS_TGLINPUTy = substr($BIT7,0,-4);
	$substrS_TGLINPUTm = substr($BIT7,4,2);
	$substrS_TGLINPUTd = substr($BIT7,6,2);
	$newDate = $substrS_TGLINPUTd.'-'.$substrS_TGLINPUTm.'-'.$substrS_TGLINPUTy;
	
	$S_NO_TELP = $row->S_NO_TELP;
	$S_MESSAGE = $row->S_MESSAGE;
	
  ?>
	<tr>
		<td><?php echo $no++; ?></td>
		<td class="center"><?php echo $S_NO_TELP; ?></td>
		<td class="center"><?php echo $S_MESSAGE; ?></td>
		<td class="center"><?php echo $newDate; ?></td>
		
	</tr>
	<?php endforeach; ?>
  </tbody>
</table>