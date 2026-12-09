/**
 * Product image zoom: a lens with a magnified side panel on mouse devices,
 * tap to magnify and drag to pan on touch screens.
 */
(function () {
    const frame = document.getElementById('pd-zoom-frame');
    const image = document.getElementById('pd-main-image');
    const lens = document.getElementById('pd-zoom-lens');
    const result = document.getElementById('pd-zoom-result');

    if (!frame || !image || !lens || !result) {
        return;
    }

    const ZOOM = 2.5;
    const sidePanel = window.matchMedia('(hover: hover) and (min-width: 1024px)');
    const clamp = (value, min, max) => Math.min(Math.max(value, min), max);
    const isImageShown = () => !image.classList.contains('hidden') && image.naturalWidth > 0;

    function reset() {
        frame.classList.remove('is-zooming', 'is-tapped');
        result.classList.remove('is-visible');
        image.style.transform = '';
        image.style.transformOrigin = '';
    }

    function pointIn(event) {
        const box = frame.getBoundingClientRect();

        return {
            box,
            x: clamp(event.clientX - box.left, 0, box.width),
            y: clamp(event.clientY - box.top, 0, box.height),
        };
    }

    function showSidePanel(event) {
        const { box, x, y } = pointIn(event);

        result.classList.add('is-visible');
        frame.classList.add('is-zooming');

        const lensWidth = result.clientWidth / ZOOM;
        const lensHeight = result.clientHeight / ZOOM;
        const left = clamp(x - lensWidth / 2, 0, box.width - lensWidth);
        const top = clamp(y - lensHeight / 2, 0, box.height - lensHeight);

        lens.style.width = lensWidth + 'px';
        lens.style.height = lensHeight + 'px';
        lens.style.transform = `translate(${left}px, ${top}px)`;

        // The image uses object-fit: cover (top aligned), so mirror that crop.
        const scale = Math.max(box.width / image.naturalWidth, box.height / image.naturalHeight);
        const width = image.naturalWidth * scale;
        const height = image.naturalHeight * scale;
        const cropX = (width - box.width) / 2;

        result.style.backgroundImage = `url("${image.currentSrc || image.src}")`;
        result.style.backgroundSize = `${width * ZOOM}px ${height * ZOOM}px`;
        result.style.backgroundPosition = `${-(cropX + left) * ZOOM}px ${-top * ZOOM}px`;
    }

    function panInPlace(event) {
        const { box, x, y } = pointIn(event);

        image.style.transformOrigin = `${(x / box.width) * 100}% ${(y / box.height) * 100}%`;
        image.style.transform = `scale(${ZOOM})`;
    }

    frame.addEventListener('pointermove', (event) => {
        if (!isImageShown()) {
            return;
        }

        if (sidePanel.matches && event.pointerType === 'mouse') {
            showSidePanel(event);
        } else if (event.pointerType === 'mouse' || frame.classList.contains('is-tapped')) {
            panInPlace(event);
        }
    });

    frame.addEventListener('pointerleave', (event) => {
        if (event.pointerType === 'mouse') {
            reset();
        }
    });

    frame.addEventListener('click', (event) => {
        if (sidePanel.matches || !isImageShown()) {
            return;
        }

        if (frame.classList.contains('is-tapped')) {
            reset();
        } else {
            frame.classList.add('is-tapped');
            panInPlace(event);
        }
    });

    document.addEventListener('click', (event) => {
        if (event.target.closest('[data-gallery-thumb], [data-gallery-video]')) {
            reset();
        }
    });
})();
