$(document).ready(function () {
    // Target the phone menu items with the class 'menu-item'
    $('.menu-item .onclick-menu').on('click', function (e) {
        e.preventDefault(); // Prevent default link behavior
        var submenu = $(this).next('.onclick-menu-content');
        
        // Toggle the submenu
        submenu.slideToggle(300);
        
        // Close other submenus if any are open
        $('.onclick-menu-content').not(submenu).slideUp(300);
    });

    // Homepage: load the next 5 articles above the button, remove it when all are shown
    $('#more-news').on('click', function () {
        var $btn = $(this), offset = $btn.data('offset') || 5;
        $.get('/news.php', { offset: offset }, function (html) {
            $btn.before(html).data('offset', offset + 5);
            if (offset + 5 >= $btn.data('total')) $btn.remove();
        });
    });

    // Homepage logo slider: moves every 4 s, by the arrows or by swiping. Logos leaving one side rejoin on the other.
    var $slider = $('.references-slider'), $logos = $slider.find('ul'), touch;
    var reducedMotion = matchMedia('(prefers-reduced-motion: reduce)').matches;

    function slide(dir) {
        if ($logos.children(':animated').length) return;
        var $old = $logos.scrollLeft(0).children()[dir > 0 ? 'first' : 'last'](), width = $old.outerWidth();
        var $copy = $old.clone(); // fills the gap while the original slides out
        if (dir > 0) $logos.append($copy);
        else $logos.prepend($copy.css('margin-left', -width));
        (dir > 0 ? $old : $copy).animate({ marginLeft: dir > 0 ? -width : 0 }, reducedMotion ? 0 : 600, function () {
            $old.remove();
            $copy.css('margin-left', '');
        });
    }

    $slider.on('click', 'button', function () { slide($(this).data('dir')); });
    $logos.on('touchstart', function (e) {
        touch = e.originalEvent.touches[0];
    }).on('touchend', function (e) {
        var end = e.originalEvent.changedTouches[0], x = touch.clientX - end.clientX, y = touch.clientY - end.clientY;
        if (Math.abs(x) > 40 && Math.abs(x) > Math.abs(y)) slide(x);
    });

    if ($slider.length && !reducedMotion) {
        setInterval(function () {
            if (!document.hidden && !$slider.is(':hover') && !$slider.find(':focus-visible').length) slide(1);
        }, 4000);
    }
});
