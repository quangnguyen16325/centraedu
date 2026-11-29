function isValidEmail(emailAddress) {
	var pattern = new RegExp(/^(("[\w-\s]+")|([\w-]+(?:\.[\w-]+)*)|("[\w-\s]+")([\w-]+(?:\.[\w-]+)*))(@((?:[\w-]+\.)*\w[\w-]{0,66})\.([a-z]{2,6}(?:\.[a-z]{2})?)$)|(@\[?((25[0-5]\.|2[0-4][0-9]\.|1[0-9]{2}\.|[0-9]{1,2}\.))((25[0-5]|2[0-4][0-9]|1[0-9]{2}|[0-9]{1,2})\.){2}(25[0-5]|2[0-4][0-9]|1[0-9]{2}|[0-9]{1,2})\]?$)/i);
	return pattern.test(emailAddress);
}

function checkAlert(text, m, id)
{ 
	jAlert(text, m);
 	$("#"+id).focus();
 	return false;
}

function checkSuccess(text, m, id)
{ 		
	jSuccess(text, m);
 	$("#"+id).focus();
 	return false;
}

 
 $(document).ready(function() {
	 $('#dang-ky-form').submit(function() {
		
		 m = "Thông báo hệ thống";
		 username = $("#username").val();			 			 
		 email = $("#email").val();
		 password = $("#password").val();
		 confirmpassword = $("#confirmpassword").val();
		 fullname = $("#fullname").val();
		 captchar = $("#Code").val();
		
		 if (!username)
		 {
			return checkAlert('Bạn chưa nhập <b>username</b> của mình', m, 'username');				
		 }

		 if (!email)
		 {
			 return checkAlert('Bạn chưa nhập <b>Email</b> của mình', m, 'email');				 
		 }

		 if (!isValidEmail(email))
		 {
			 return checkAlert('<b>Email</b> của bạn không hợp lệ', m, 'email');				 
		 }

		 if (!password || !confirmpassword)
		 {
			 return checkAlert('Bạn chưa nhập <b>mật khẩu</b> truy xuất vào hệ thống', m, 'password');				
		 }
		 
		 if (password.length <5)
		 {
			 return checkAlert('Bạn chọn mật khẩu không an toàn. Vui lòng nhập lại mật khẩu khác', m, 'password');				
		 }
		 
		 if (password != confirmpassword)
		 {
			 return checkAlert('Mật khẩu của bạn nhập vào không chính xác. Vui lòng nhập lại', m, 'password');				
		 }

		 if (!fullname)
		 {
			 return checkAlert('Bạn chưa nhập <b>họ tên</b> của mình', m, 'fullname');				 
		 }

		 if (!captchar || captchar == 'Nhập mã')
		 {
			 return checkAlert('Bạn chưa nhập <b>mã bảo mật</b>', m, 'captchar');				
		 }
		 
		if  ($('#cbxAgree').attr('checked') == false)
		{
			return checkAlert('Bạn vui lòng đọc quy định sử dụng dịch vụ và chọn <b>Tôi đồng ý với các điều lệ trên</b>', m, 'cbxAgree');				
		}
		
		if (bIsReg == false)
		{
			return checkAlert('Vui lòng kiểm tra các thông tin đăng ký', m, 'cbxAgree');
		}
		 
	 });
	 
	 
	 //@ SHOW MAP
	 
	 $('#Address').blur(function() {
		show_img('Address', 'maps');
	 });
	 
	 
	 
 });	
 
 function show_img(address, id)
 {
	address = $("#"+address).val();
	
	showAddress(address, id, true);
 }
 
 
 var isLoginNameNeeded = true;
 var startsWithPat = /^[A-Za-z0-9]/;
 var endWithPat = /[A-Za-z0-9]$/;
 var contDots = /([._][._])+/;
 var validChars = /^[A-Za-z0-9_\.]+$/;
 var onlyNumbers = /^[0-9]+$/;
 
 var partner_domain = 'null';
 
	function validateUserName(lid) {
 	
     if(jQuery.trim(lid) == "") {
         return "Vui lòng nhập thông tin";
     }
     if(lid.length < 5) {
         return "Tên đăng nhập > 4 ký tự";
     }
     if(lid.length > 15) {
         return "Tên đăng nhập < 15 ký tự";
     }
     if(!startsWithPat.test(lid)) {
         return "Tên bắt đầu ký tự (a-z ,0-9)";
     }
     if(!validChars.test(lid)) {
         return "Chỉ cho phép ký tự (_), (.)";
     }
     
     if(!endWithPat.test(lid)) {
     	return "Tên kết thúc ký tự (a-z ,0-9)";
     }
     
     return 'true';
 }


	function validateEmail(lid) {
 	
     if(jQuery.trim(lid) == "") {
         return "Vui lòng nhập thông tin";
     }            
     
     if(!isValidEmail(lid)) {
     	return "Vui lòng nhập email hợp lệ";
     }
     
     return 'true';
	}

var bIsReg = false;
var previousRes = '';

function showCheckAvailability() {
  var username = $('#username').val();
  var validate_user_res = validateUserName(username);
	
  if(validate_user_res != 'true') {
 	 $("#usernameHits").css("color", "red");        	 
      $("#usernameHits").html("<img src='images/btn_warning.png' /> "+validate_user_res);
      
              
      return false;
  }
  else {
      //@ KIEM TRA TRUNG TEN HAY CHUA

 	bIsValidUsername = checkUsername(username);
 	 
		     		 
		//bIsValidUsername = 'false';
      if(bIsValidUsername == 'true') {
     	 $("#usernameHits").css("color", "#008000");
     	 $("#usernameHits").html("<img src='images/btn_success.png' /> Username này có thể đăng ký");
     	bIsReg = true;   
        return true;
      }
      else if(bIsValidUsername == 'false') {
     	 $("#usernameHits").css("color", "red");
     	 $("#usernameHits").html("<img src='images/btn_warning.png' /> Username đã có người đăng ký");
     	 
     	   
          return false;
      }
      else if(bIsValidUsername == 'REMOTE_IP_LOCKED') {
     	 bIsReg = true;   
         return false;
      }
  }
  
}
function showCheckPassword() {
	
  var password = $('#password').val();
  
  if(jQuery.trim(password) == "") {

	  validate_email_res = "Vui lòng nhập thông tin";
      
      $("#passwordHits").css("color", "red");        	 
      $("#passwordHits").html("<img src='images/btn_warning.png' /> "+validate_email_res);
      return false;
  }
  
  if(password == '12345' || password == '123456' ) {
	  
	  validate_email_res = "Mật khẩu không an toàn.";
	     
 	  $("#passwordHits").css("color", "red");        	 
      $("#passwordHits").html("<img src='images/btn_warning.png' /> "+validate_email_res);
      return false;
  }
  else
  {
	  validate_email_res = "Mật khẩu an toàn";
	  $("#passwordHits").css("color", "#008000");        	 
	  $("#passwordHits").html("<img src='images/btn_success.png' /> "+validate_email_res);
  }
}



function showCheckConfirmPassword() {
	
  var password = $('#password').val();
  var confirmpassword = $('#confirmpassword').val();
    
  if(jQuery.trim(password) == "") {
      
	  validate_email_res = "Vui lòng nhập thông tin";
      
      $("#confirmpasswordHits").css("color", "red");        	 
      $("#confirmpasswordHits").html("<img src='images/btn_warning.png' /> "+validate_email_res);
       
      return false;
  }
  
  if(password != confirmpassword ) {
	  
	  validate_email_res = "Mật khẩu không khớp nhau";
	     
 	  $("#passwordHits").css("color", "red");        	 
      $("#passwordHits").html("<img src='images/btn_warning.png' /> "+validate_email_res);
      
            
      return false;
  }
  else
  {
	     	          	
      $("#passwordHits").html("");
  }
}

function showCheckEmail() {
  var email = $('#email').val();
  var validate_email_res = validateEmail(email);
	
  if(validate_email_res != 'true') {
 	 $("#emailHits").css("color", "red");        	 
      $("#emailHits").html("<img src='images/btn_warning.png' /> "+validate_email_res);
         
            
      return false;
  }
  else {
      //@ KIEM TRA TRUNG TEN HAY CHUA
 	bIsValidEmail = checkEmail(email);
 	 
		     		 
		//bIsValidEmail = 'false';
      if(bIsValidEmail == 'true') {
     	 $("#emailHits").css("color", "#008000");
     	 $("#emailHits").html("<img src='images/btn_success.png' /> Email này có thể đăng ký");
     	bIsReg = true;   
     	return true;
      }
      else if(bIsValidEmail == 'false') {
     	 $("#emailHits").css("color", "red");
     	 $("#emailHits").html("<img src='images/btn_warning.png' /> Email đã có người đăng ký");
     	   
     	 
          return false;
      }
      else if(bIsValidEmail == 'REMOTE_IP_LOCKED') {
     	 bIsReg = true;   
          return false;
      }
  }
  
}