$(document).ready(function() {
	$("section.sitios div.slick").slick({
		autoplay : true,
		autoplaySpeed : 3000,
		dots : true,
		infinite : true,
		arrows : false,
		slidesToShow : 3,
		slidesToScroll : 1,
		responsive: [
			{
				breakpoint: 767,
				settings: {
					slidesToShow: 2,
					slidesToScroll: 2
				}
			},
			{
				breakpoint: 575,
				settings: {
					slidesToShow: 1,
					slidesToScroll: 1
				}
			}
	    ]
	});
	$("section.quienfue div.slick").slick({
		fade : true,
		autoplay : true,
		autoplaySpeed : 3000,
		dots : false,
		arrows : false,
	});
	$("section.team div.slick").slick({
		autoplay : true,
		autoplaySpeed : 2000,
		dots : true,
		arrows : false,
		slidesToShow : 3,
		slidesToScroll : 1,
		responsive: [
			{
				breakpoint: 767,
				settings: {
					slidesToShow: 2,
					slidesToScroll: 2
				}
			},
			{
				breakpoint: 575,
				settings: {
					slidesToShow: 1,
					slidesToScroll: 1
				}
			}
	    ]
	});
});
$("button#toggleMenu").click(function(event) {
	let icon = $(this).children('.fas');
	let menu = $("header")
	menu.toggleClass('active');
	if(menu.hasClass('active')){
		icon.removeClass('fa-bars').addClass('fa-times');
	}else{
		icon.removeClass('fa-times').addClass('fa-bars');
	}
});

$(document).ready(function($) {
	const followDot = $("nav#decades div.follow");
	const decades = $("nav#decades ul li a.decade");
	if(followDot.length < 1) return false;
	decades.click(function(event) {
		event.preventDefault();
		decades.removeClass('active');
		$(this).addClass('active');
		let width = $(this)[0].offsetWidth;
		let pos = ($(this)[0].offsetLeft);
		console.log($(this));
		console.log($(this).offset());
		followDot.css({
			"width"	: width,
			"left"	: pos
		});
	});
});