/**
 * Product page: clicking a thumbnail shows that photo in the large frame.
 * Without JavaScript the thumbnails are plain links to the full photos.
 */
export function initProductGallery() {
    document.querySelectorAll('[data-product-gallery]').forEach((gallery) => {
        const frame = gallery.querySelector('[data-gallery-frame]');
        const image = gallery.querySelector('[data-gallery-image]');
        const thumbs = gallery.querySelectorAll('[data-gallery-thumb]');

        if (!frame || !image) {
            return;
        }

        thumbs.forEach((thumb) => {
            thumb.addEventListener('click', (event) => {
                event.preventDefault();

                image.src = thumb.href;
                image.alt = thumb.dataset.alt ?? '';
                frame.classList.toggle('product-gallery__main--cutout', 'cutout' in thumb.dataset);

                thumbs.forEach((other) => {
                    const current = other === thumb;
                    other.classList.toggle('is-current', current);
                    if (current) {
                        other.setAttribute('aria-current', 'true');
                    } else {
                        other.removeAttribute('aria-current');
                    }
                });
            });
        });
    });
}
