jQuery(document).ready(function () {
    "use strict";


    /*========sticker end========*/
    $.scrollUp({
        animation: 'slide', // Fade, slide, none
    });
    /*======scroll up======*/
    

    // dropdown
        function myFunction() {
      document.getElementById("myDropdown").classList.toggle("show");
    }

     $(document).ready(function(){
        // Add minus icon for collapse element which is open by default
        $(".collapse.show").each(function(){
            $(this).prev(".card-header").find(".fa").addClass("fa-angle-down").removeClass("fa-angle-up");
        });
        
        // Toggle plus minus icon on show hide of collapse element
        $(".collapse").on('show.bs.collapse', function(){
            $(this).prev(".card-header").find(".fa").removeClass("fa-angle-up").addClass("fa-angle-down");
        }).on('hide.bs.collapse', function(){
            $(this).prev(".card-header").find(".fa").removeClass("fa-angle-down").addClass("fa-angle-up");
        });
    });

     // slide top
   

  // When the user scrolls the page, execute myFunction
window.onscroll = function() {myFunction()};

// Get the header
var mainNav = document.getElementById("mainNav");
var headerTop = document.getElementById("headerTop");

// Get the offset position of the navbar
var sticky = mainNav.offsetTop;

// Add the sticky class to the mainNav when you reach its scroll position. Remove "sticky" when you leave the scroll position
function myFunction() {
  if (window.pageYOffset > sticky) {
    mainNav.classList.add("sticky");
    headerTop.classList.add("sticky");
  } else {
    mainNav.classList.remove("sticky");
    headerTop.classList.remove("sticky");
  }
}


// mobile menu
    var menu = new MmenuLight(
        document.querySelector( '#menu' ),
        'all'
      );
      var navigator = menu.navigation({
        // selectedClass: 'Selected',
        // slidingSubmenus: true,
        // theme: 'dark',
        title: 'Rangpur Shop'
      });
      var drawer = menu.offcanvas({
        // position: 'left'
      });
      //  Open the menu.
      document.querySelector( 'a[href="#menu"]' )
        .addEventListener( 'click', evnt => {
          evnt.preventDefault();
          drawer.open();
      });
      // mobile menu end
  
      
});

    $('.open-login').click(function(event) {
      $('.filtersidebar').addClass('active');
      $('.overlay').addClass('active');
    });

    $('.remove_filter').click(function(event) {
      $('.filtersidebar').removeClass('active');
      $('.overlay').removeClass('active');
    });

// cart sidenav toggle
var toggleCart = document.getElementById("toggleCart");
var cartBox = document.getElementById("cartBox");
var cartOut = document.getElementById("cartOut");
var checkoutBox = document.getElementById("checkoutBox");
var cartClose = document.getElementById("cartClose");

toggleCart.onclick = () => {
    cartBox.classList.add("show");
};

cartOut.onclick = () => {
    cartBox.classList.remove("show");
};
cartClose.onclick = () => {
    cartBox.classList.remove("show");
};

$('.select2').select2()
