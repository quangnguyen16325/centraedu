function GetEmail()
{
	url = window.location.href;
	
	if (url != "")
	{
		url2 =  url.split('#');
		
		count = url2.length;
		
		
		bIsReturn = "";
		if (count > 1)
		{		
			bIsReturn = url2[count-1];
		}
		
		return bIsReturn;
	}
}

$(function () {

	Email = GetEmail();
	
	
	if (Email != "")
	{
		Email2 =  Email.split('|');
		count = Email2.length;
	
		if (count > 1)
		{
			
			$("#parent_name").val(Email2[0]);
			$("#orecip").val(Email2[0]);
			
			if (Email2[1] == "1")
			{
				
				if (LANGUAGE == 'vietnamese')
				{
					title = "Hỏi giá sản phẩm ID="+Email2[2];
					
					content = "Xin chào,<br/><br/>"+title+"<br/><br/>Xin vui lòng phản hồi sớm cho chúng tôi.<br/>Cảm ơn!";
				}
				else
				{
					title = "Ask to price for ID:"+Email2[2];
					content = "Hi,<br/><br/>"+title+"<br/><br/>Please reply me soon.<br/>Thank you!";
				}
			}
			
			if (Email2[1] == "2")
			{
				if (LANGUAGE == 'vietnamese')
				{
					title = "Chào mua sản phẩm ID="+Email2[2];
					
					content = "Xin chào,<br/><br/>"+title+"<br/><br/>Xin vui lòng phản hồi sớm cho chúng tôi.<br/>Cảm ơn!";
					
				}
				else
				{
					title = "I want to buying need for ID:"+Email2[2];
					
					content = "Hi,<br/><br/>"+title+"<br/><br/>Please reply me soon.<br/>Thank you!";
				}
			}
			
			
			$("#title").val(title);
			
			$("#message").val(content);
			
		}
		else
		{
			$("#parent_name").val(Email);
		}
		
		
	}
});

function scroll_reply()
{
	obj = $("#div_reply").offset();
	
	$('html, body').animate({scrollTop: obj.top+'px'}, 900);
	tinyMCE.get('message').focus();
	

}

