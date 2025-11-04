$(document).ready(function () {
    $('#nav li').hover(
        function () {
            //show its submenu
            $('ul', this).stop().slideDown(400);
        },
        function () {
            //hide its submenu
            $('ul', this).stop().slideUp(400);         
				$('ul', this).stop(true, true);        }
    );
});