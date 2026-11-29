$(document).ready(function ()
{	
	$(".icon").click(function() {
		var icon = $(this),
				input = icon.parent().find("#search"),
				submit = icon.parent().find(".submit"),
				is_submit_clicked = false;
		
		// Animate the input field
		input.animate({
			"width": "165px",
			"padding": "10px",
			"opacity": 1
		}, 300, function() {
			input.focus();
		});
		
		submit.mousedown(function() {
			is_submit_clicked = true;
		});
		
		// Now, we need to hide the icon too
		icon.fadeOut(300);
		
		// Looks great, but what about hiding the input when it loses focus and doesnt contain any value? Lets do that too
		input.blur(function() {
			if(!input.val() && !is_submit_clicked) {
				input.animate({
					"width": "0",
					"padding": "0",
					"opacity": 0
				}, 200);
				
				// Get the icon back
				icon.fadeIn(200);
			};
		});
	});
});



var menu = $('#top-navigator');
$(window).scroll(function () {
	if ($(window).scrollTop() >= 200) {
		if (!menu.hasClass('navbar-fixed-top')) {
			menu.addClass('navbar-fixed-top', 1000, "easeOutBounce");
		}
	}
	else {
		if (menu.hasClass('navbar-fixed-top')) {
			menu.removeClass('navbar-fixed-top', 1000, "easeOutBounce");
		}
	}
});


/*
$(document).ready(function () {
	$("body").queryLoader2({
		barColor: "#fcf36a",
		backgroundColor: "#ffffff",
		percentage: true,
		barHeight: 1,
		completeAnimation: "grow",
		minimumTime: 100
	});
});
*/


jQuery().ready(function(){

				
	var size = 13;
	$(".controls .up").click(function(){
		size++;
		$(".content_text").animate({fontSize: size});
	});
	$(".controls .down").click(function(){
		size--;
		$(".content_text").animate({fontSize: size});
	});
	
	$(".controls .normal").click(function(){
		size=13;
		$(".content_text").animate({fontSize: size});
	});
	
	
	// second simple accordion with special markup
	
	
});


$(document).ready(function() {
    function doneResizing() {
        if(Modernizr.mq('screen and (min-width:1000px)')) {
            // action for screen widths including and above 768 pixels 
        }
        else if(Modernizr.mq('screen and (max-width:1000px)')) {
		
			if($('#css_mobile').length){
				
			}
			else{
			
				$(".div_hinh_anh .highslide-gallery").first().css("display", "none");
				$(".div_video .highslide-gallery").first().css("display", "none");
				
					$(".li_home").css("display", "none");
				    $(".department-list").css("display", "none");
					$("#ja-topsl").css("display", "none");
					$(".tin_ben_phai").css("display", "none");
					$(".tin_noi_bat").css("width", "100%");
					$(".footer").css("display", "none");
					$(".footer_link").css("display", "none");
					$(".footer_contact").css("width", "100%");
					$(".margin_video").css("margin", "0");
					
					
					if ($(".highslide-gallery").length > 0)
					{
						fullwidth = $("body").css("width");
						if(fullwidth.replace("px", "") < 360)
						{
							$(".highslide-gallery img").css("width", fullwidth);
							$(".highslide-gallery img").css("height", "200px");
							$(".highslide-gallery img").css("margin-bottom", "10px");
						}
					}
					
					if ($(".breadcrumb").length > 0)
					{
						//$(".breadcrumb ul li").css("display", "none");
					}
					
					
					if ($(".navi").length > 0)
					{
						$(".navi").css("display", "none");
					}
					
					
					if ($(".list1").length > 0)
					{
						$(".list1").css("width", "90%");
					}
					
					
					
					if ($(".ja-slidenews-item").length > 0)
					{
						$(".ja-slidenews-item img").css("width", "80%");
						$(".ja-slidenews-item img").css("height", "auto");
						
					}
					
					
					
					if ($(".nat").length > 0)
					{
						$(".nat").css("display", "none");
						
					}
					
					
					if ($("#main_content").length > 0)
					{
						$("#main_content").css("width", "100%");
						$("#main_content .avatar").css("width", "100%");
						
					}
			}
			
        }
    }

    var id;
    $(window).resize(function() {
        clearTimeout(id);
        id = setTimeout(doneResizing, 0);
    });
	
	 $(window).resize(function() {

        ellipses1 = $("#bc1 :nth-child(2)")
        if ($("#bc1 a:hidden").length >0) {ellipses1.show()} else {ellipses1.hide()}
        
        ellipses2 = $("#bc2 :nth-child(2)")
        if ($("#bc2 a:hidden").length >0) {ellipses2.show()} else {ellipses2.hide()}
        
    })

    doneResizing();
});