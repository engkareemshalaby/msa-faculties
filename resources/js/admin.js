import * as bootstrap from 'bootstrap';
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

// Custom Sidebar Rail Collapse (Desktop) & Drawer (Mobile)
function initAppShell() {
    const body = document.body;
    if (localStorage.getItem('msa_rail_collapsed') === '1' && window.innerWidth >= 992) {
        body.classList.add('msa-rail-collapsed');
    }

    document.querySelectorAll('[data-msa-rail-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (window.innerWidth < 992) {
                body.classList.toggle('msa-drawer-open');
            } else {
                const collapsed = body.classList.toggle('msa-rail-collapsed');
                localStorage.setItem('msa_rail_collapsed', collapsed ? '1' : '0');
            }
        });
    });

    document.querySelectorAll('[data-msa-drawer-close]').forEach((el) => {
        el.addEventListener('click', () => body.classList.remove('msa-drawer-open'));
    });

    // Keyboard shortcut "/" focuses topbar global search
    document.addEventListener('keydown', (e) => {
        if (e.key === '/' && !['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement?.tagName || '')) {
            const search = document.getElementById('msaGlobalSearchInput');
            if (search) {
                e.preventDefault();
                search.focus();
            }
        }
    });
}

// Light / Dark Theme Persistence
function initThemeToggle() {
    const html = document.documentElement;
    const saved = localStorage.getItem('msa_cms_theme');
    if (saved === 'dark' || saved === 'light') {
        html.setAttribute('data-bs-theme', saved);
    }

    const syncIcons = (theme) => {
        document.querySelectorAll('[data-msa-theme-sun]').forEach((el) => el.classList.toggle('d-none', theme !== 'dark'));
        document.querySelectorAll('[data-msa-theme-moon]').forEach((el) => el.classList.toggle('d-none', theme === 'dark'));
    };

    document.querySelectorAll('[data-msa-theme-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const next = html.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
            html.setAttribute('data-bs-theme', next);
            localStorage.setItem('msa_cms_theme', next);
            syncIcons(next);
            window.dispatchEvent(new CustomEvent('msa:theme-changed', { detail: { theme: next } }));
        });
    });

    syncIcons(html.getAttribute('data-bs-theme') || 'light');
}

// Restrained KPI Counter Animation
function initCounters() {
    document.querySelectorAll('[data-msa-counter]').forEach((el) => {
        const target = Number(el.getAttribute('data-msa-counter')) || 0;
        if (prefersReducedMotion() || target <= 0) {
            el.textContent = target.toLocaleString();
            return;
        }
        const duration = 500;
        const start = performance.now();
        const step = (now) => {
            const p = Math.min((now - start) / duration, 1);
            const eased = 1 - Math.pow(1 - p, 3);
            el.textContent = Math.round(target * eased).toLocaleString();
            if (p < 1) requestAnimationFrame(step);
        };
        requestAnimationFrame(step);
    });
}

// Bilingual Language Tabs Controller (EN / AR / Both)
function initBilingualTabs() {
    document.querySelectorAll('[data-msa-lang-tabs]').forEach((group) => {
        const scope = group.getAttribute('data-msa-lang-tabs');
        const buttons = group.querySelectorAll('[data-lang-target]');
        const panes = document.querySelectorAll(`[data-lang-pane="${scope}"]`);

        buttons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const target = btn.getAttribute('data-lang-target');
                buttons.forEach((b) => b.classList.toggle('active', b === btn));
                panes.forEach((pane) => {
                    const lang = pane.getAttribute('data-lang');
                    pane.classList.toggle('d-none', target !== 'both' && lang !== target);
                });
            });
        });
    });
}

// Live Permission Matrix Search + Module Select All
function initPermissionMatrix() {
    const search = document.getElementById('msaPermSearch');
    if (search) {
        search.addEventListener('input', () => {
            const q = search.value.trim().toLowerCase();
            document.querySelectorAll('[data-perm-module-card]').forEach((card) => {
                const moduleName = (card.getAttribute('data-perm-module-card') || '').toLowerCase();
                let visible = 0;
                card.querySelectorAll('[data-perm-item]').forEach((item) => {
                    const text = (item.getAttribute('data-perm-item') || '').toLowerCase();
                    const match = q === '' || moduleName.includes(q) || text.includes(q);
                    item.classList.toggle('d-none', !match);
                    if (match) visible++;
                });
                card.classList.toggle('d-none', visible === 0);
            });
        });
    }

    document.querySelectorAll('[data-perm-module-toggle]').forEach((toggle) => {
        toggle.addEventListener('change', () => {
            const mod = toggle.getAttribute('data-perm-module-toggle');
            document.querySelectorAll(`[data-perm-checkbox="${mod}"]:not(:disabled)`).forEach((cb) => {
                cb.checked = toggle.checked;
            });
        });
    });
}

// Bulk Selection Checkboxes
function initBulkCheckboxes() {
    const updateBar = (group) => {
        const bar = document.querySelector(`[data-msa-bulk-bar="${group}"]`);
        if (!bar) return;
        const count = document.querySelectorAll(`[data-msa-select-item="${group}"]:checked`).length;
        bar.classList.toggle('d-none', count === 0);
        const counter = bar.querySelector('[data-msa-bulk-count]');
        if (counter) counter.textContent = String(count);
    };

    document.querySelectorAll('[data-msa-select-all]').forEach((master) => {
        master.addEventListener('change', () => {
            const group = master.getAttribute('data-msa-select-all');
            document.querySelectorAll(`[data-msa-select-item="${group}"]`).forEach((cb) => {
                cb.checked = master.checked;
            });
            updateBar(group);
        });
    });

    document.querySelectorAll('[data-msa-select-item]').forEach((cb) => {
        cb.addEventListener('change', () => updateBar(cb.getAttribute('data-msa-select-item')));
    });
}

// Media Picker Modal
let mediaPickerCallback = null;

window.MsaMediaPicker = {
    open(callback, typeFilter = '') {
        mediaPickerCallback = callback;
        const modalEl = document.getElementById('msaMediaPickerModal');
        if (!modalEl) return;
        bootstrap.Modal.getOrCreateInstance(modalEl).show();
        this.load(typeFilter, '');
    },
    async load(type = '', search = '') {
        const grid = document.getElementById('msaMediaPickerGrid');
        const endpoint = grid?.getAttribute('data-endpoint');
        if (!grid || !endpoint) return;

        grid.innerHTML = `<div class="col-12 py-4"><div class="msa-skeleton mb-2" style="height:18px;width:35%"></div><div class="msa-skeleton" style="height:120px"></div></div>`;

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
                grid.innerHTML = `<div class="col-12 msa-empty py-5"><p class="mb-0">${grid.getAttribute('data-empty') || 'No media found.'}</p></div>`;
                return;
            }

            grid.innerHTML = items
                .map(
                    (item) => `
                <div class="col-6 col-md-4 col-lg-3">
                    <button type="button" class="btn p-0 w-100 text-start msa-media-tile" data-pick-media='${JSON.stringify(item).replace(/'/g, '&#39;')}'>
                        <div class="msa-media-preview" style="height:112px">
                            ${item.is_image ? `<img src="${item.thumb_url || item.url}" alt="${item.alt || item.name}" loading="lazy">` : `<span class="badge text-bg-light border text-uppercase">${item.file_type}</span>`}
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
                    if (typeof mediaPickerCallback === 'function') mediaPickerCallback(picked);
                    bootstrap.Modal.getInstance(document.getElementById('msaMediaPickerModal'))?.hide();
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
                            ? `<img src="${item.thumb_url || item.url}" class="rounded border w-100" style="max-height:140px;object-fit:cover;">`
                            : `<span class="msa-faculty-chip">${item.name}</span>`;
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
            timer = setTimeout(() => window.MsaMediaPicker.load(typeSelect?.value || '', searchInput.value), 250);
        });
    }
    if (typeSelect) {
        typeSelect.addEventListener('change', () => window.MsaMediaPicker.load(typeSelect.value, searchInput?.value || ''));
    }
}

// Local TinyMCE 6 Rich Text Editors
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
            content_style: `${contentUiCss}\n${contentCss}\nbody { font-family: ${dir === 'rtl' ? "'Alexandria', sans-serif" : "'Inter', sans-serif"}; font-size: 14px; line-height: 1.7; padding: 12px; ${isDark ? 'background:#111A2B;color:#F1F5F9;' : 'color:#172033;'} }`,
            directionality: dir,
            height: Number(textarea.getAttribute('data-height')) || 360,
            menubar: false,
            branding: false,
            promotion: false,
            plugins: 'advlist autolink lists link image table media code directionality wordcount',
            toolbar:
                'undo redo | blocks | bold italic underline | alignleft aligncenter alignright | bullist numlist | link msamedia table | ltr rtl | removeformat code',
            setup(editor) {
                editor.ui.registry.addButton('msamedia', {
                    icon: 'gallery',
                    tooltip: 'Insert from Media Library',
                    onAction() {
                        window.MsaMediaPicker.open((item) => {
                            if (item.is_image) {
                                editor.insertContent(`<figure><img src="${item.url}" alt="${item.alt || item.name}" style="max-width:100%;height:auto;" /></figure>`);
                            } else {
                                editor.insertContent(`<a href="${item.url}" target="_blank" rel="noopener noreferrer">${item.title || item.name}</a>`);
                            }
                        });
                    },
                });
            },
        });
    });
}

// Media Library Dropzone & Details Inspector Panel
function initMediaLibrary() {
    const zone = document.getElementById('msaDropzone');
    const input = document.getElementById('msaMediaFilesInput');
    const list = document.getElementById('msaSelectedFilesList');
    if (zone && input) {
        const renderList = (files) => {
            if (!list) return;
            list.innerHTML = Array.from(files)
                .map((f) => `<span class="msa-faculty-chip me-1 mb-1">${f.name} (${(f.size / 1024).toFixed(1)} KB)</span>`)
                .join('');
        };
        zone.addEventListener('click', () => input.click());
        input.addEventListener('change', () => renderList(input.files));
        ['dragenter', 'dragover'].forEach((e) => zone.addEventListener(e, (ev) => { ev.preventDefault(); zone.classList.add('is-dragover'); }));
        ['dragleave', 'drop'].forEach((e) => zone.addEventListener(e, (ev) => { ev.preventDefault(); zone.classList.remove('is-dragover'); }));
        zone.addEventListener('drop', (e) => {
            if (e.dataTransfer?.files?.length) {
                input.files = e.dataTransfer.files;
                renderList(input.files);
            }
        });
    }

    // Inspector selection
    const inspector = document.getElementById('msaMediaInspector');
    if (inspector) {
        document.querySelectorAll('[data-media-inspect]').forEach((el) => {
            el.addEventListener('click', (e) => {
                if (e.target.closest('input[type="checkbox"]') || e.target.closest('button') || e.target.closest('a')) return;
                document.querySelectorAll('[data-media-inspect]').forEach((n) => n.classList.remove('is-selected'));
                el.classList.add('is-selected');
                const data = JSON.parse(el.getAttribute('data-media-inspect'));
                inspector.querySelector('[data-insp-empty]')?.classList.add('d-none');
                inspector.querySelector('[data-insp-body]')?.classList.remove('d-none');

                const preview = inspector.querySelector('[data-insp-preview]');
                if (preview) {
                    preview.innerHTML = data.is_image
                        ? `<img src="${data.thumb_url || data.url}" alt="${data.alt_en || ''}" class="w-100 rounded border" style="max-height:180px;object-fit:cover;">`
                        : `<div class="p-4 text-center rounded border bg-body-tertiary fw-semibold text-uppercase">${data.extension}</div>`;
                }
                const setVal = (sel, val) => {
                    const node = inspector.querySelector(sel);
                    if (node) node.value = val ?? '';
                };
                const setText = (sel, val) => {
                    const node = inspector.querySelector(sel);
                    if (node) node.textContent = val ?? '';
                };

                setText('[data-insp-filename]', data.original_name);
                setText('[data-insp-meta]', `${data.size_human} • ${data.mime_type}${data.dimensions ? ' • ' + data.dimensions : ''}`);
                setText('[data-insp-refs]', String(data.references ?? 0));
                setVal('[data-insp-url]', data.url);
                setVal('[name="title_en"]', data.title_en);
                setVal('[name="title_ar"]', data.title_ar);
                setVal('[name="alt_en"]', data.alt_en);
                setVal('[name="alt_ar"]', data.alt_ar);
                setVal('[name="caption_en"]', data.caption_en);
                setVal('[name="caption_ar"]', data.caption_ar);
                setVal('[name="tags"]', (data.tags || []).join(', '));

                const editForm = inspector.querySelector('[data-insp-form]');
                if (editForm) editForm.action = data.update_url;
                const deleteForm = inspector.querySelector('[data-insp-delete-form]');
                if (deleteForm) deleteForm.action = data.delete_url;
            });
        });
    }
}

// Sortable Trees & Lists (Page Builder & Visual Navigation Builder)
function initSortables() {
    document.querySelectorAll('[data-msa-sortable]').forEach((container) => {
        const endpoint = container.getAttribute('data-reorder-url');
        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        new Sortable(container, {
            handle: '.msa-drag-handle',
            animation: prefersReducedMotion() ? 0 : 150,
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
                    const indicator = document.getElementById('msaOrderSavedToast');
                    if (indicator) {
                        indicator.classList.remove('d-none');
                        setTimeout(() => indicator.classList.add('d-none'), 2200);
                    }
                } catch (err) {
                    console.error('Reorder failed', err);
                }
            },
        });
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initAppShell();
    initThemeToggle();
    initCounters();
    initBilingualTabs();
    initPermissionMatrix();
    initBulkCheckboxes();
    initMediaPickerTriggers();
    initRichEditors();
    initMediaLibrary();
    initSortables();
});
