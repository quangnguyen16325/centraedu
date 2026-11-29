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

function gui_di()
{
	m = "Thông báo hệ thống";
	 name = $("#name").val();			 			 
	 email = $("#email").val();
	 title = $("#title").val();
	 content = $("#content").val();

	 captchar = $("#captchar").val();

	 if (!name || name == 'Họ và tên')
	 {
		return checkAlert('Bạn chưa nhập <b>họ và tên</b> của mình', m, 'name');				
	 }

	 if (!email || email == 'Email')
	 {
		 return checkAlert('Bạn chưa nhập <b>Email</b> của mình', m, 'email');				 
	 }

	 if (!isValidEmail(email))
	 {
		 return checkAlert('<b>Email</b> của bạn không hợp lệ', m, 'email');				 
	 }

	 if (!title || title == 'Tiêu đề')
	 {
		 return checkAlert('Bạn chưa nhập <b>tiêu đề</b> cần gửi', m, 'title');				
	 }

	 if (!content || content == 'Nội dung')
	 {
		 return checkAlert('Bạn chưa nhập <b>nội dung</b> gửi', m, 'content');				 
	 }

	 
	 $('#lien-he-form').submit();
	 
 }
 
 $(document).ready(function() {
	 
	 //$('#lien-he-form').submit(function() {
		 //gui_di();
	 //});
	 
	 
	 
	 
	 $('#dang-ky-form').submit(function() {
		 m = "Thông báo hệ thống";
		 name = $("#name").val();			 			 
		 email = $("#email").val();
		 
		 type01 = $(".r_on #type01").val();		 
		 type02 = $(".r_on #type02").val();
		 type03 = $(".r_on #type03").val();
		 type04 = $(".r_on #type04").val();
		 type05 = $(".r_on #type05").val();
		 
		 time01 = $(".r_on #time01").val();
		 time02 = $(".r_on #time02").val();
		 time03 = $(".r_on #time03").val();
		 time04 = $(".r_on #time04").val();
		 
		 
		 
		 same = $("#same").val();		 
		 requirement = $("#requirement").val();

		 captchar = $("#captchar").val();

		 if (!name || name == 'Họ và tên')
		 {
			return checkAlert('Bạn chưa nhập <b>họ và tên</b> của mình', m, 'name');				
		 }

		 if (!email || email == 'Email')
		 {
			 return checkAlert('Bạn chưa nhập <b>Email</b> của mình', m, 'email');				 
		 }

		 if (!isValidEmail(email))
		 {
			 return checkAlert('<b>Email</b> của bạn không hợp lệ', m, 'email');				 
		 }

		 if (!type01 && !type02 && !type03 && !type04 && !type05)
		 {			 
			 return checkAlert('Bạn chưa <b> chọn dịch vụ</b> với TheGioiTruyenThong.Vn', m, 'title');				
		 }
		 
		 if (!time01 && !time02 && !time03 && !time04)
		 {
			 return checkAlert('Bạn chưa chọn <b>thời gian triển khai</b> hoàn thành dự án này', m, 'title');				
		 }
		 
		 if (!captchar || captchar == 'Nhập mã')
		 {
			 return checkAlert('Bạn chưa nhập <b>mã bảo mật</b>', m, 'captchar');				
		 }
		 
	 });
 });	
 
 function clear_form_elements(ele) {

    $(ele).find(':input').each(function() {
        switch(this.type) {
            case 'password':
            case 'select-multiple':
            case 'select-one':
            case 'text':
            case 'textarea':
                $(this).val('');
                break;
            case 'checkbox':
            case 'radio':
                this.checked = false;
        }
    });

}