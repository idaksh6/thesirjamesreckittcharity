// This is all you.
import 'jquery';
import 'foundation-sites/dist/js/foundation';
import 'slick-carousel';
import '@fancyapps/fancybox';
import AOS from 'aos';
import 'lightcase';
import readmore from "readmore-js";
window.readmore = readmore;

window.$ = window.jQuery;

$(document).ready((event) => {
    $(document).foundation();
    $('a[data-rel^=lightcase]').lightcase();
    AOS.init();
    $('.read-more').readmore({
        speed: 200,
        moreLink: '<a href="#" class="read-more-link">Read more ...</a>',
        lessLink: '<a href="#" class="read-more-link">Read less ...</a>',
        startOpen: false
    });
});
