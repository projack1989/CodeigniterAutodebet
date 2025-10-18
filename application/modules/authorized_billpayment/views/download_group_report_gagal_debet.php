<?php
error_reporting(E_ALL);
$objPHPExcel = new PHPExcel();

$objPHPExcel->setActiveSheetIndex(0)
       ->setCellValue('A1', 'Tanggal Input')
       ->setCellValue('B1', 'No Rekening')
       ->setCellValue('C1', 'Nama Nasabah')
       ->setCellValue('D1', 'Biller')
       ->setCellValue('E1', 'Id Pelanggan');

$baris = 2;	   

foreach ($getData as $row):

$S_TGLINPUT = $row->S_TGLINPUT;
$substrS_TGLINPUTy = substr($S_TGLINPUT,0,-4);
$substrS_TGLINPUTm = substr($S_TGLINPUT,4,2);
$substrS_TGLINPUTd = substr($S_TGLINPUT,6,2);
$newDate = $substrS_TGLINPUTd.'-'.$substrS_TGLINPUTm.'-'.$substrS_TGLINPUTy;
$S_NOREK = $row->S_NOREK;
$S_NAMA = $row->S_NAMA;
$Nama_App = $row->Nama_App;
$S_IDPEL = $row->S_IDPEL;




//$S_RRN = $row->S_RRN;
//$STATUSNYA = $row->STATUSNYA;

$objPHPExcel->setActiveSheetIndex(0)
     ->setCellValue("A$baris", $newDate)
	 //$objPHPExcel->setActiveSheetIndex(0)->setCellValueExplicit("D$baris", $account,PHPExcel_Cell_DataType::TYPE_STRING);
     ->setCellValueExplicit("B$baris", $row->S_NOREK,PHPExcel_Cell_DataType::TYPE_STRING)
     ->setCellValue("C$baris", $row->S_NAMA)
     ->setCellValue("D$baris", $row->Nama_App)
     ->setCellValueExplicit("E$baris", $row->S_IDPEL,PHPExcel_Cell_DataType::TYPE_STRING);

	 $baris = $baris + 1;
endforeach;	   
	   
// Set active sheet index to the first sheet, so Excel opens this as the first sheet
$objPHPExcel->setActiveSheetIndex(0);
 
// Redirect output to a client’s web browser (Excel5)
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment;filename="Detail-Gagal-Debet"'.$BRANCHBSMI_IDX.'".xls"');
header('Cache-Control: max-age=0');
 
$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
$objWriter->save('php://output');
exit;
?>

