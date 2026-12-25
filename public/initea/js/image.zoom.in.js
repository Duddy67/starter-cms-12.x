document.addEventListener('DOMContentLoaded', () => {
    // Make sure there are images to zoom in.
    if (document.querySelectorAll('div.image-zoom-in').length) {
        // Search for images contained in the div.
        document.querySelectorAll('div.image-zoom-in').forEach(function(div) { 
            const images = div.getElementsByTagName('IMG');
            // Loop through images. 
            for (let i = 0; i < images.length; i++) {
                // Create a div and insert the image tag in it. 
                let zoomIn = document.createElement('div');
                zoomIn.setAttribute('class', 'zoom-in');
                div.insertBefore(zoomIn, images[i]);
                zoomIn.appendChild(images[i])
                // Create a caption div to inform users.
                let caption = document.createElement('div');
                caption.setAttribute('class', 'zoom-in-caption');
                caption.innerHTML += "Survolez l'image pour agrandir";
                // Insert the caption just below the image.
                zoomIn.insertAdjacentElement('afterend', caption);
            }
        });
    }
});
