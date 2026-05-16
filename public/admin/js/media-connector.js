/**
 * Media Connector for CI4 Admin
 * Handles binding buttons to the Media Selector
 */

function initMediaSelector(btnId, inputId, previewId, options = {}) {
    const btn = document.getElementById(btnId);
    const input = document.getElementById(inputId);
    const preview = document.getElementById(previewId);

    if (!btn) {
        console.warn(`MediaSelector: Button #${btnId} not found.`);
        return;
    }

    btn.addEventListener('click', () => {
        console.log(`MediaSelector: Opening selector for #${inputId}`);
        if (typeof openMediaSelector !== 'function') {
            console.error('MediaSelector: openMediaSelector function is not defined. Is selector.php included?');
            alert('Media Library is still loading. Please wait a moment or refresh.');
            return;
        }

        openMediaSelector({
            multiple: options.multiple || false,
            onSelect: (selected) => {
                if (options.multiple) {
                    // Handle Multiple: selected is an array
                    if (input) {
                        const fileNames = selected.map(item => item.name || item.url.split('/').pop());
                        input.value = JSON.stringify(fileNames);
                    }
                    
                    if (preview) {
                        preview.innerHTML = selected.map(item => `
                            <div class="position-relative border rounded overflow-hidden" style="width: 80px; height: 80px;">
                                <img src="${item.url}" class="w-100 h-100 object-fit-cover">
                            </div>
                        `).join('');
                    }
                } else {
                    // Handle Single: selected is an object
                    const fileName = selected.name || selected.url.split('/').pop();
                    if (input) {
                        input.value = fileName;
                    }
                    
                    if (preview) {
                        const isPdf = fileName.toLowerCase().endsWith('.pdf');
                        if (isPdf) {
                            preview.innerHTML = `
                                <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center bg-light rounded border">
                                    <i data-lucide="file-text" class="text-danger" style="width: 24px; height: 24px;"></i>
                                    <span class="x-small fw-bold text-truncate px-1 w-100 text-center">${fileName}</span>
                                </div>`;
                            if (window.lucide) window.lucide.createIcons();
                        } else {
                            preview.innerHTML = `<img src="${selected.url}" class="w-100 h-100 object-fit-cover shadow-sm rounded">`;
                        }
                    }
                }

                if (options.callback) options.callback(selected);
            }
        });
    });
}
