@extends('admincp.ad_master')
@section('content')
<!-- page content -->
  <!-- top tiles -->
<?php

	// ________MAIL________
	
	define ( "SMTP_HOST", "smtp.gmail.com" );
	define ( "SMTP_PORT", 465 );
	define ( "SMTP_SECURE", "ssl" );
	define ( "SMTP_USERNAME", "no-reply@sict.udn.vn" );
	define ( "SMTP_PASSWORD", "sictudn1234");


	require_once (app_path()."/Email/class.phpmailer.php");
	require_once (app_path()."/Email/class.smtp.php");
	// $objMember = new Member ();
	$mail = new PHPMailer ();
	$mail->IsSMTP ();

	$mail->Host = SMTP_HOST;
	$mail->Port = SMTP_PORT;
	$mail->SMTPAuth = true;
	$mail->SMTPSecure = SMTP_SECURE;
	$mail->Username = SMTP_USERNAME;
	$mail->Password = SMTP_PASSWORD;
	
	// TO EMAIL (DEFAULT)
	
	
	$from = SMTP_USERNAME;
	
	
	
		$dssang = array();
		foreach ($dsLophp as $a){
			if ($a->tiet == "6->7" || $a->tiet == "6->8" || $a->tiet == "6->9" || $a->tiet == "7->8" || $a->tiet == "7->9" || $a->tiet == "8->9"){
				continue;
			}
			if ($a->email == "vtha@sict.udn.vn" || $a->email == "nttuyet@cit.udn.vn") continue;
			if (strpos($a->email, "cit.udn.vn") !== false){
			}else if (strpos($a->email, "sict.udn.vn") !== false){
			}else{
				continue;
			}
			$dssang[] = $a;
		}
		$dschieu = array();
		foreach ($dsLophp as $a){
			if ($a->tiet == "1->2" || $a->tiet == "1->3" || $a->tiet == "1->4" || $a->tiet == "2->3" || $a->tiet == "2->4" || $a->tiet == "3->4"){
				continue;
			}
			if ($a->email == "vtha@sict.udn.vn" || $a->email == "nttuyet@cit.udn.vn") continue;
			if (strpos($a->email, "cit.udn.vn") !== false){
			}else if (strpos($a->email, "sict.udn.vn") !== false){
			}else{
				continue;
			}
			$dschieu[] = $a;
		}
		
		
          $stt=1; $temp=0; ?>
            @foreach($dssang as $item)
                  @foreach($isdiemdanh as $item_DD)
                      @if($item_DD->id==$item->id)
                        <?php $temp=1; ?>
                      @endif
                  @endforeach

				  @foreach($isdaydu as $item_DD)
                      @if($item_DD->id==$item->id)
                        <?php $temp=1; ?>
                      @endif
                  @endforeach

				  
                  @if($temp==1)
                      
                      <?php $temp=0; ?>
                  @else
                      <?php
				  
						$to = $item->email;
						$mail->From = $mail->Username;
						$mail->FromName = "SICT System";
						$mail->AddAddress ( $to );
						$mail->WordWrap = 50;
						$mail->IsHTML ( true );
						
						
						
						$mail->Subject = "[Hệ thống quản lý đào tạo] Điểm danh";
						//$mail->AddCC('hcphap@sict.udn.vn');
						//$mail->AddCC('daotao@sict.udn.vn');
						
						$tenthayco = $item->chucdanh.".".$item->hodem." ".$item->ten;
						$lophocphan = $item->tenlop;
						$cuthe = "Phòng ".$item->phong."Tiết ".$item->tiet." Thứ ".$item->thu." ".date("d/m/Y");
						$content_email = include (app_path() . "/Email/chuadiemdanh.tpl");
						  
						$mail->Body = "$content_email";
						$mail->AltBody = "$content_email";
						
						echo $content_email."<br/>";
						
						/*
						if (! $mail->Send ()) {
							 echo "3";
						} else {
							 
						}
						*/
						?>
                  @endif
            @endforeach
			
			@foreach($dschieu as $item)
                  @foreach($isdiemdanh as $item_DD)
                      @if($item_DD->id==$item->id)
                        <?php $temp=1; ?>
                      @endif
                  @endforeach

				  @foreach($isdaydu as $item_DD)
                      @if($item_DD->id==$item->id)
                        <?php $temp=1; ?>
                      @endif
                  @endforeach

				  
                  @if($temp==1)
                      
                      <?php $temp=0; ?>
                  @else
                      <?php
				  
						$to = $item->email;
						$mail->From = $mail->Username;
						$mail->FromName = "SICT System";
						$mail->ClearAllRecipients();
						$mail->AddAddress ( $to );
						$mail->WordWrap = 50;
						$mail->IsHTML ( true );
						
						
						$mail->Subject = "[Hệ thống quản lý đào tạo] Điểm danh";
						$mail->AddCC('hcphap@sict.udn.vn');
						$mail->AddCC('daotao@sict.udn.vn');
						
						$tenthayco = $item->chucdanh.".".$item->hodem." ".$item->ten;
						$lophocphan = $item->tenlop;
						$cuthe = "Phòng ".$item->phong." Tiết ".$item->tiet." Thứ ".$item->thu." ".date("d/m/Y");
						$content_email = include (app_path() . "/Email/chuadiemdanh.tpl");
						  
						$mail->Body = "$content_email";
						$mail->AltBody = "$content_email";
						
						echo $content_email."<br/>";
						
						/*
						if (! $mail->Send ()) {
							 echo "3";
						} else {
							 
						}
						*/
						?>
                  @endif
            @endforeach
         
@stop