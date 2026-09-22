import Cropper from 'cropperjs';
import 'cropperjs/dist/cropper.min.css';

let cropper = null;
let pendingFiles = [];
let currentIndex = 0;

export function initImageCropper(options = {}) {
    const {
        aspectRatio = 1,
        inputSelector = 'input[type="file"][name="images[]"]',
        modalSelector = '#crop-modal',
        canvasSelector = '#crop-canvas',
        confirmSelector = '#crop-confirm',
        cancelSelector = '#crop-cancel',
        previewSelector = '#image-previews',
        maxFiles = 10,
        onCropped = null,
    } = options;

    const input = document.querySelector(inputSelector);
    const modal = document.querySelector(modalSelector);
    const canvas = document.querySelector(canvasSelector);
    const confirmBtn = document.querySelector(confirmSelector);
    const cancelBtn = document.querySelector(cancelSelector);
    const previewContainer = document.querySelector(previewSelector);

    if (!input || !modal || !canvas) return;

    const croppedBlobs = [];

    input.addEventListener('change', function () {
        pendingFiles = Array.from(this.files).filter(f => f.type.startsWith('image/'));
        croppedBlobs.length = 0;
        currentIndex = 0;
        if (pendingFiles.length === 0) return;

        openCropper();
    });

    function openCropper() {
        if (currentIndex >= pendingFiles.length) {
            finishAll();
            return;
        }

        const file = pendingFiles[currentIndex];
        const reader = new FileReader();

        reader.onload = function (e) {
            modal.classList.add('active');
            canvas.src = e.target.result;

            if (cropper) cropper.destroy();
            cropper = new Cropper(canvas, {
                aspectRatio: aspectRatio,
                viewMode: 1,
                autoCropArea: 0.8,
                responsive: true,
            });
        };

        reader.readAsDataURL(file);
    }

    function finishAll() {
        modal.classList.remove('active');
        if (cropper) { cropper.destroy(); cropper = null; }

        // Replace input files with cropped blobs
        const dt = new DataTransfer();
        croppedBlobs.forEach(b => dt.items.add(b));
        input.files = dt.files;

        if (previewContainer) renderPreviews(dt.files);
        if (onCropped) onCropped(dt.files);
    }

    if (confirmBtn) {
        confirmBtn.addEventListener('click', function () {
            if (!cropper) return;
            cropper.getCroppedCanvas({ width: 1200, height: 1200 }).toBlob(function (blob) {
                const file = pendingFiles[currentIndex];
                const cropped = new File([blob], file.name, { type: 'image/jpeg' });
                croppedBlobs.push(cropped);
                currentIndex++;
                openCropper();
            }, 'image/jpeg', 0.9);
        });
    }

    if (cancelBtn) {
        cancelBtn.addEventListener('click', function () {
            pendingFiles = [];
            croppedBlobs.length = 0;
            currentIndex = 0;
            modal.classList.remove('active');
            if (cropper) { cropper.destroy(); cropper = null; }
            input.value = '';
            const previews = document.getElementById('image-previews');
            if (previews) previews.innerHTML = '';
        });
    }

    function renderPreviews(files) {
        if (!previewContainer) return;
        previewContainer.innerHTML = '';
        Array.from(files).forEach(file => {
            const reader = new FileReader();
            reader.onload = function (e) {
                const div = document.createElement('div');
                div.className = 'image-preview-item';
                const img = document.createElement('img');
                img.src = e.target.result;
                const span = document.createElement('span');
                span.className = 'image-preview-name';
                span.textContent = file.name;
                div.appendChild(img);
                div.appendChild(span);
                previewContainer.appendChild(div);
            };
            reader.readAsDataURL(file);
        });
    }
}

function autoInit() {
    if (document.getElementById('crop-modal')) {
        initImageCropper({ aspectRatio: 1 });
    }
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', autoInit);
} else {
    autoInit();
}
