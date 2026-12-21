import * as bootstrap from 'bootstrap';
import 'admin-lte/dist/js/adminlte.esm.js';
import Chart from 'chart.js/auto';
import Sortable from 'sortablejs';

// Local TinyMCE 6 (MIT) bundle — zero external CDN calls
import tinymce from 'tinymce/tinymce';
import 'tinymce/icons/default';
import 'tinymce/themes/silver';
import 'tinymce/models/dom';
import 'tinymce/plugins/advlist';
import 'tinymce/plugins/autolink';
import 'tinymce/plugins/code';
import 'tinymce/plugins/directionality';
import 'tinymce/plugins/image';
import 'tinymce/plugins/link';
import 'tinymce/plugins/lists';
import 'tinymce/plugins/media';
import 'tinymce/plugins/table';
import 'tinymce/plugins/wordcount';
import 'tinymce/skins/ui/oxide/skin.min.css';
import 'tinymce/skins/ui/oxide-dark/skin.min.css';
import contentUiCss from 'tinymce/skins/ui/oxide/content.min.css?inline';
import contentCss from 'tinymce/skins/content/default/content.min.css?inline';

window.bootstrap = bootstrap;
window.Chart = Chart;
window.Sortable = Sortable;
window.tinymce = tinymce;

const prefersReducedMotion = () =>
    window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

// Light / Dark Theme Persistence
function initThemeToggle() {
    const html = document.documentElement;
    const saved = localStorage.getItem('msa_cms_theme');
    if (saved === 'dark' || saved === 'light') {
        html.setAttribute('data-bs-theme', saved);
    }

    document.querySelectorAll('[data-msa-theme-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const next = html.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
            html.setAttribute('data-bs-theme', next);
            localStorage.setItem('msa_cms_theme', next);
            updateThemeIcons(next);
            window.dispatchEvent(new CustomEvent('msa:theme-changed', { detail: { theme: next } }));
        });
    });

    updateThemeIcons(html.getAttribute('data-bs-theme') || 'light');
}

function updateThemeIcons(theme) {
    document.querySelectorAll('[data-msa-theme-icon]').forEach((icon) => {
        icon.className = theme === 'dark' ? 'fa-solid fa-sun' : 'fa-solid fa-moon';
    });
}

// Animated KPI Counters
function initCounters() {
    document.querySelectorAll('[data-msa-counter]').forEach((el) => {
        const target = Number(el.getAttribute('data-msa-counter')) || 0;
        if (prefersReducedMotion() || target <= 0) {
            el.textContent = target.toLocaleString();
            return;
        }
        const duration = 650;
        const start = performance.now();
        const step = (now) => {
            const progress = Math.min((now - start) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            el.textContent = Math.round(target * eased).toLocaleString();
            if (progress < 1) {
                requestAnimationFrame(step);
            }
        };
        requestAnimationFrame(step);
    });
}

// Auto-dismiss alerts & select-all bulk checkboxes
function initBulkCheckboxes() {
    document.querySelectorAll('[data-msa-select-all]').forEach((master) => {
        master.addEventListener('change', () => {
            const group = master.getAttribute('data-msa-select-all');
            document.querySelectorAll(`[data-msa-select-item="${group}"]`).forEach((cb) => {
                cb.checked = master.checked;
            });
            updateBulkBar(group);
        });
    });

    document.querySelectorAll('[data-msa-select-item]').forEach((cb) => {
        cb.addEventListener('change', () => {
            updateBulkBar(cb.getAttribute('data-msa-select-item'));
        });
    });
}

function updateBulkBar(group) {
    const bar = document.querySelector(`[data-msa-bulk-bar="${group}"]`);
    if (!bar) return;
    const count = document.querySelectorAll(`[data-msa-select-item="${group}"]:checked`).length;
    bar.classList.toggle('d-none', count === 0);
    const counter = bar.querySelector('[data-msa-bulk-count]');
    if (counter) counter.textContent = String(count);
}

// Media Picker Modal Helper (shared by TinyMCE and single-field media inputs)
let mediaPickerCallback = null;

window.MsaMediaPicker = {
    open(callback, typeFilter = '') {
        mediaPickerCallback = callback;
        const modalEl = document.getElementById('msaMediaPickerModal');
        if (!modalEl) return;
        const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
        modal.show();
        this.load(typeFilter, '');
    },
    async load(type = '', search = '') {
        const grid = document.getElementById('msaMediaPickerGrid');
        const endpoint = grid?.getAttribute('data-endpoint');
        if (!grid || !endpoint) return;

        grid.innerHTML = `<div class="col-12 py-4"><div class="msa-skeleton mb-2" style="height:22px;width:40%"></div><div class="msa-skeleton" style="height:120px"></div></div>`;

        const params = new URLSearchParams();
        if (type) params.set('type', type);
        if (search) params.set('search', search);

        try {
            const res = await fetch(`${endpoint}?${params.toString()}`, {
                headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            });
            const payload = await res.json();
            const items = payload.data || [];

            if (!items.length) {
                grid.innerHTML = `<div class="col-12 text-center text-muted py-5"><i class="fa-regular fa-images fa-2x mb-2"></i><p class="mb-0">${grid.getAttribute('data-empty') || 'No media found.'}</p></div>`;
                return;
            }

            grid.innerHTML = items
                .map(
                    (item) => `
                <div class="col-6 col-md-4 col-lg-3">
                    <button type="button" class="btn p-0 w-100 text-start msa-media-card" data-pick-media='${JSON.stringify(item).replace(/'/g, '&#39;')}'>
                        <div class="msa-media-thumb" style="height:110px">
                            ${
                                item.is_image
                                    ? `<img src="${item.thumb_url || item.url}" alt="${item.alt || item.name}" loading="lazy">`
                                    : `<i class="fa-solid fa-file-lines fa-2x text-secondary"></i>`
                            }
                        </div>
                        <div class="p-2">
                            <div class="small fw-semibold text-truncate">${item.title || item.name}</div>
                            <div class="text-muted" style="font-size:0.72rem">${item.size_human}</div>
                        </div>
                    </button>
                </div>`
                )
                .join('');

            grid.querySelectorAll('[data-pick-media]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const picked = JSON.parse(btn.getAttribute('data-pick-media'));
                    if (typeof mediaPickerCallback === 'function') {
                        mediaPickerCallback(picked);
                    }
                    const modalEl = document.getElementById('msaMediaPickerModal');
                    bootstrap.Modal.getInstance(modalEl)?.hide();
                });
            });
        } catch {
            grid.innerHTML = `<div class="col-12 text-center text-danger py-4">Failed to load media library.</div>`;
        }
    },
};

function initMediaPickerTriggers() {
    document.querySelectorAll('[data-msa-media-target]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-msa-media-target');
            const previewId = btn.getAttribute('data-msa-media-preview');
            const type = btn.getAttribute('data-msa-media-type') || 'image';

            window.MsaMediaPicker.open((item) => {
                const input = document.getElementById(targetId);
                if (input) input.value = item.id;
                if (previewId) {
                    const preview = document.getElementById(previewId);
                    if (preview) {
                        preview.innerHTML = item.is_image
                            ? `<img src="${item.thumb_url || item.url}" class="img-thumbnail" style="max-height:90px">`
                            : `<span class="badge bg-secondary">${item.name}</span>`;
                    }
                }
            }, type);
        });
    });

    const searchInput = document.getElementById('msaMediaPickerSearch');
    const typeSelect = document.getElementById('msaMediaPickerType');
    if (searchInput) {
        let timer;
        searchInput.addEventListener('input', () => {
            clearTimeout(timer);
            timer = setTimeout(() => {
                window.MsaMediaPicker.load(typeSelect?.value || '', searchInput.value);
            }, 250);
        });
    }
    if (typeSelect) {
        typeSelect.addEventListener('change', () => {
            window.MsaMediaPicker.load(typeSelect.value, searchInput?.value || '');
        });
    }
}

// Local TinyMCE Rich Text Editor Initialization
function initRichEditors() {
    const editors = document.querySelectorAll('textarea[data-msa-editor]');
    if (!editors.length) return;

    const isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';

    editors.forEach((textarea) => {
        const dir = textarea.getAttribute('dir') || document.documentElement.getAttribute('dir') || 'ltr';
        tinymce.init({
            target: textarea,
            license_key: 'gpl',
            skin: false,
            content_css: false,
            content_style: `${contentUiCss}\n${contentCss}\nbody { font-family: ${dir === 'rtl' ? "'Alexandria', sans-serif" : "'Inter', sans-serif"}; font-size: 14px; padding: 8px; ${isDark ? 'background:#111C2F;color:#F1F5F9;' : ''} }`,
            directionality: dir,
            height: Number(textarea.getAttribute('data-height')) || 340,
            menubar: false,
            branding: false,
            promotion: false,
            plugins: 'advlist autolink lists link image table media code directionality wordcount',
            toolbar:
                'undo redo | blocks | bold italic underline strikethrough | alignleft aligncenter alignright | bullist numlist | link msamedia table | ltr rtl | removeformat code',
            setup(editor) {
                editor.ui.registry.addButton('msamedia', {
                    icon: 'gallery',
                    tooltip: 'Insert from Media Library',
                    onAction() {
                        window.MsaMediaPicker.open((item) => {
                            if (item.is_image) {
                                editor.insertContent(
                                    `<figure><img src="${item.url}" alt="${item.alt || item.name}" style="max-width:100%;height:auto;" /></figure>`
                                );
                            } else {
                                editor.insertContent(
                                    `<a href="${item.url}" target="_blank" rel="noopener noreferrer">${item.title || item.name}</a>`
                                );
                            }
                        });
                    },
                });
            },
        });
    });
}

// Drag-and-drop Media Upload Zone
function initMediaDropzone() {
    const zone = document.getElementById('msaDropzone');
    const input = document.getElementById('msaMediaFilesInput');
    const list = document.getElementById('msaSelectedFilesList');
    if (!zone || !input) return;

    const renderList = (files) => {
        if (!list) return;
        list.innerHTML = Array.from(files)
            .map((f) => `<span class="badge text-bg-light border me-1 mb-1">${f.name} (${(f.size / 1024).toFixed(1)} KB)</span>`)
            .join('');
    };

    zone.addEventListener('click', () => input.click());
    input.addEventListener('change', () => renderList(input.files));

    ['dragenter', 'dragover'].forEach((evt) => {
        zone.addEventListener(evt, (e) => {
            e.preventDefault();
            zone.classList.add('is-dragover');
        });
    });

    ['dragleave', 'drop'].forEach((evt) => {
        zone.addEventListener(evt, (e) => {
            e.preventDefault();
            zone.classList.remove('is-dragover');
        });
    });

    zone.addEventListener('drop', (e) => {
        if (e.dataTransfer?.files?.length) {
            input.files = e.dataTransfer.files;
            renderList(input.files);
        }
    });
}

// Sortable lists (Page Builder Sections & Navigation Menu Items)
function initSortables() {
    document.querySelectorAll('[data-msa-sortable]').forEach((container) => {
        const endpoint = container.getAttribute('data-reorder-url');
        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        new Sortable(container, {
            handle: '.msa-drag-handle',
            animation: prefersReducedMotion() ? 0 : 160,
            ghostClass: 'msa-sortable-ghost',
            group: container.getAttribute('data-sortable-group') || undefined,
            onEnd: async () => {
                if (!endpoint) return;
                const items = Array.from(container.children)
                    .filter((el) => el.hasAttribute('data-item-id'))
                    .map((el, index) => ({
                        id: Number(el.getAttribute('data-item-id')),
                        sort_order: index + 1,
                        parent_id: container.getAttribute('data-parent-id')
                            ? Number(container.getAttribute('data-parent-id'))
                            : null,
                    }));

                try {
                    await fetch(endpoint, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            Accept: 'application/json',
                            'X-CSRF-TOKEN': csrf || '',
                        },
                        body: JSON.stringify({ items }),
                    });
                } catch (err) {
                    console.error('Reorder failed', err);
                }
            },
        });
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initThemeToggle();
    initCounters();
    initBulkCheckboxes();
    initMediaPickerTriggers();
    initRichEditors();
    initMediaDropzone();
    initSortables();
});
