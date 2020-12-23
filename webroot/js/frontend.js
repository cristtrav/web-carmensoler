const anchors = $("div.decade-anchor");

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
	$("section.portada.slide div.slider").slick({
		fade : true,
		autoplay : true,
		autoplaySpeed : 3000,
		dots : false,
		arrows : false,
	});
	$("section.quienfue div.slick").slick({
		fade : true,
		autoplay : true,
		autoplaySpeed : 3000,
		dots : false,
		arrows : false,
	});
	$("section.previews div.slider").slick({
		// fade : true,
		// autoplay : true,
		// autoplaySpeed : 3000,
		infinite : false,
		dots : false,
		arrows : false,
	});

	$("div#slider-controls button").click(function(event) {
		event.preventDefault();
		const action = $(this).attr('id');
		if(action == "prev") $("section.previews div.slider").slick("slickPrev");
		if(action == "next") $("section.previews div.slider").slick("slickNext");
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

	// try {
	// 	document.getElementById("banner").play();
	// } catch(e) {
	// 	console.log(e);
	// }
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
		let width = $(this)[0].offsetWidth;
		let pos = ($(this)[0].offsetLeft);
		followDot.css({
			"width"	: width,
			"left"	: pos
		});
		
		if($(this).hasClass('active')) return;

		decades.removeClass('active');
		$(this).addClass('active');

		let target = $(this).attr("href");
		const anchor = $(target);
		let offset = anchor.offset().top - 90;
		console.log(target,anchor,offset,window.scrollY);
		$("html,body").animate({
			"scrollTop" : offset
		});
	});

	if(followDot.length && decades.length){
		$(document).scroll(function(e){
			e.preventDefault();
			const breaker = $("div#timeline-break");
			const nav = $("section.timeline-menu");
			const offs = breaker.offset();
			let top = window.scrollY + (window.innerHeight - nav[0].offsetHeight);
			let bottom = $("footer").offset().top - (window.innerHeight + 140);
			// console.log(window.scrollY,bottom);
			if(window.scrollY >= bottom){
				if(nav.hasClass('stick')) nav.removeClass('stick');			
			}else if(top >= offs.top){
				if(!nav.hasClass('stick')) nav.addClass('stick');
			}else{
				if(nav.hasClass('stick')) nav.removeClass('stick');			
			}
		});

		$('body').scrollspy({
			target: '#decanavbar',
			offset: 100
		});

		$(document).scroll();

		$(window).on('activate.bs.scrollspy', function (e,obj) {
		  $("nav#decades ul li a.decade.active").click();
		});

	    $("nav#decades ul li a.decade.active").click();
	}

});
