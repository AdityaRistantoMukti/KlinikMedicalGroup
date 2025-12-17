import './bootstrap';
import GLightbox from 'glightbox';
import 'glightbox/dist/css/glightbox.css';

// Initialize GLightbox
const lightbox = GLightbox({
    touchNavigation: false,
    loop: false,
    autoplayVideos: true,
    selector: '.glightbox',
    closeOnOutsideClick: true,
    keyboardNavigation: false,
    zoomable: true
});
