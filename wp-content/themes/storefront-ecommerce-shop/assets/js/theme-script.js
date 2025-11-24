

function modern_ecommerce_gb_Menu_open() {
	jQuery(".side_gb_nav").addClass('show');
}
function modern_ecommerce_gb_Menu_close() {
	jQuery(".side_gb_nav").removeClass('show');
}

jQuery(function($){
	$('.gb_toggle').click(function () {
        modern_ecommerce_Keyboard_loop($('.side_gb_nav'));
    });

    jQuery("h2.slider-title").each(function() {
		var t = jQuery(this).text();
		var splitT = t.split(" ");
		var halfIndex = Math.round(splitT.length / 2);
		var newText = "";
		for(var i = 0; i < splitT.length; i++) {
		if(i == halfIndex) {
			newText += "<span style='color:var(--theme-primary-color)'>";
		}
			newText += splitT[i] + " ";
		}
		newText += "</span>";
		jQuery(this).html(newText);
	});
});

jQuery(window).scroll(function(){
	if (jQuery(this).scrollTop() > 100) {
		jQuery('.scrollup').addClass('is-active');
	} else {
  		jQuery('.scrollup').removeClass('is-active');
	}
});

// sticky header
jQuery(window).scroll(function(){
    if (jQuery(this).scrollTop() > 120) {
        jQuery('.fixed_header').addClass('fixed');
    } else {
            jQuery('.fixed_header').removeClass('fixed');
    }
});

jQuery( document ).ready(function() {
	jQuery('#modern-ecommerce-scroll-to-top').click(function (argument) {
		jQuery("html, body").animate({
		       scrollTop: 0
		   }, 600);
	})
})

/* Custom Cursor
 **-----------------------------------------------------*/
// Add this in custom-cursor.js
jQuery(document).ready(function($) {
  var cursor = $(".custom-cursor");
  var follower = $(".custom-cursor-follower");
  var offsetX = 15; // Set your desired horizontal offset
  var offsetY = 15; // Set your desired vertical offset

  $(document).mousemove(function(e) {
    cursor.css({
      top: e.clientY - offsetY + "px",
      left: e.clientX - offsetX + "px"
    });
    follower.css({
      top: e.clientY + "px",
      left: e.clientX + "px"
    });
  });

  $("a, button").hover(
    function() {
      cursor.addClass("active");
      follower.addClass("active");
    },
    function() {
      cursor.removeClass("active");
      follower.removeClass("active");
    }
  );
});

/*preloader*/
jQuery(document).ready(function($) {

  // Function to hide preloader
  function hidePreloader() {
    $("#preloader ").delay(2000).fadeOut("slow");
  }

  // Check if all resources have been loaded
  if (document.readyState === "complete") {
    hidePreloader();
  } else {
    window.onload = hidePreloader;
  }
});


jQuery('document').ready(function() {
    // Target the button and the dropdown menu
    var catButton = jQuery('.cat-dropdown-toggle');
    var catDropdown = jQuery('.cat-dropdown-menu');

    // Toggle the dropdown menu on button click
    catButton.on('click', function(e) {
      e.preventDefault();
      catDropdown.toggleClass('show');
    });

    // Close the dropdown menu when clicking outside of it
    jQuery('document').on('click', function(e) {
      if (!catButton.is(e.target) && catButton.has(e.target).length === 0 &&
          !catDropdown.is(e.target) && catDropdown.has(e.target).length === 0) {
        catDropdown.removeClass('show');
      }
    });
  });