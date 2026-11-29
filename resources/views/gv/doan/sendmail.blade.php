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
		$mail->From = $mail->Username;
		$mail->FromName = "Hệ thống quản lý đào tạo SICT";
		
		
		$temp = explode(", ", $email_tv);
		foreach ($temp as $to){
			if ($to != ""){
				$mail->AddAddress ( $to );
			}
		}
		
		$mail->WordWrap = 50;
		$mail->IsHTML ( true );
		
		
		
		$mail->Subject = "[SICT System] Thông báo của giảng viên cho lớp ".$lophp."";
		$mail->AddCC($email_gv);
		
		
		  
		$mail->Body = "$content_email";
		$mail->AltBody = "$content_email";
		
		//echo $content_email."<br/>";
		
		if (! $mail->Send ()) {
			 
		} else {
			 
		}
		
		echo<<<EOF
		<meta http-equiv="refresh" content="0; url=//daotao.vku.udn.vn/gv/danh-sach-do-an">
EOF;
		?>