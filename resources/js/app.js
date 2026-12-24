const sidebar = document.querySelector('[data-sidebar]');
const backdrop = document.querySelector('[data-sidebar-backdrop]');
const toggle = document.querySelector('[data-sidebar-toggle]');

function closeSidebar() {
    sidebar?.classList.add('-translate-x-full');
    backdrop?.classList.add('hidden');
}

toggle?.addEventListener('click', () => {
    sidebar?.classList.toggle('-translate-x-full');
    backdrop?.classList.toggle('hidden');
});

backdrop?.addEventListener('click', closeSidebar);
sidebar?.querySelectorAll('a').forEach((link) => link.addEventListener('click', closeSidebar));

const itemsPage = document.querySelector('[data-items-page]');

if (itemsPage) {
    const rows = itemsPage.querySelector('[data-item-rows]');
    const search = itemsPage.querySelector('[data-item-search]');
    const feedback = itemsPage.querySelector('[data-item-feedback]');
    const count = itemsPage.querySelector('[data-item-count]');
    const pageNumber = itemsPage.querySelector('[data-item-page-number]');
    const previous = itemsPage.querySelector('[data-item-prev]');
    const next = itemsPage.querySelector('[data-item-next]');
    const dialog = document.querySelector('[data-item-dialog]');
    const form = document.querySelector('[data-item-form]');
    const formErrors = document.querySelector('[data-item-form-errors]');
    const formSubmit = document.querySelector('[data-item-submit]');
    const dialogTitle = document.querySelector('[data-item-dialog-title]');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
    const itemsById = new Map();
    let currentPage = 1;
    let currentPageCount = 0;
    let searchTimeout;

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, (character) => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;',
        })[character]);
    }

    function showFeedback(message, success = false) {
        feedback.textContent = message;
        feedback.className = `mx-5 mt-4 rounded-lg px-4 py-3 text-sm ${success
            ? 'border border-emerald-200 bg-emerald-50 text-emerald-800'
            : 'border border-rose-200 bg-rose-50 text-rose-700'}`;
    }

    function formatPrice(value) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 2,
        }).format(Number(value));
    }

    function renderItems(items) {
        itemsById.clear();
        currentPageCount = items.length;

        if (items.length === 0) {
            rows.innerHTML = '<tr><td colspan="7" class="px-5 py-14 text-center text-sm text-slate-500">Belum ada barang yang cocok dengan pencarian.</td></tr>';

            return;
        }

        rows.innerHTML = items.map((item) => {
            itemsById.set(String(item.id), item);
            const lowStock = Number(item.stock) <= Number(item.minimum_stock);
            const statusClass = item.is_active
                ? 'bg-emerald-50 text-emerald-700'
                : 'bg-slate-100 text-slate-600';

            return `<tr class="transition hover:bg-slate-50/80">
                <td class="px-5 py-4">
                    <p class="font-semibold text-slate-800">${escapeHtml(item.name)}</p>
                    <p class="mt-1 text-xs text-slate-400">${escapeHtml(item.code)} · ${escapeHtml(item.unit)}</p>
                </td>
                <td class="px-4 py-4 text-slate-600">${escapeHtml(item.category || '—')}</td>
                <td class="px-4 py-4 text-right tabular-nums text-slate-600">${formatPrice(item.purchase_price)}</td>
                <td class="px-4 py-4 text-right tabular-nums font-medium text-slate-800">${formatPrice(item.selling_price)}</td>
                <td class="px-4 py-4 text-right tabular-nums ${lowStock ? 'font-semibold text-amber-700' : 'text-slate-600'}">${escapeHtml(item.stock)} <span class="text-xs font-normal text-slate-400">${lowStock ? `(min. ${escapeHtml(item.minimum_stock)})` : ''}</span></td>
                <td class="px-4 py-4"><span class="rounded-full px-2.5 py-1 text-xs font-semibold ${statusClass}">${item.is_active ? 'Aktif' : 'Nonaktif'}</span></td>
                <td class="px-5 py-4">
                    <div class="flex justify-end gap-2">
                        <button type="button" data-item-edit="${escapeHtml(item.id)}" class="rounded-md border border-slate-200 px-2.5 py-1.5 text-xs font-semibold text-slate-600 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700">Ubah</button>
                        <button type="button" data-item-delete="${escapeHtml(item.id)}" class="rounded-md border border-slate-200 px-2.5 py-1.5 text-xs font-semibold text-slate-600 transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-700">Hapus</button>
                    </div>
                </td>
            </tr>`;
        }).join('');
    }

    async function loadItems(page = currentPage) {
        currentPage = page;
        rows.setAttribute('aria-busy', 'true');

        try {
            const url = new URL(itemsPage.dataset.dataUrl, window.location.origin);
            url.searchParams.set('page', String(page));

            if (search.value.trim()) {
                url.searchParams.set('search', search.value.trim());
            }

            const response = await fetch(url, {
                headers: { Accept: 'application/json' },
            });

            if (!response.ok) {
                throw new Error(`Gagal memuat daftar barang (HTTP ${response.status}).`);
            }

            const result = await response.json();
            renderItems(result.data);
            count.textContent = result.total
                ? `Menampilkan ${result.from}–${result.to} dari ${result.total} barang`
                : 'Belum ada barang';
            pageNumber.textContent = `Halaman ${result.current_page} dari ${result.last_page}`;
            previous.disabled = result.current_page <= 1;
            next.disabled = result.current_page >= result.last_page;
            currentPage = result.current_page;
        } catch (error) {
            rows.innerHTML = '<tr><td colspan="7" class="px-5 py-14 text-center text-sm text-rose-600">Daftar barang gagal dimuat. Silakan coba lagi.</td></tr>';
            showFeedback(error.message || 'Terjadi kesalahan saat memuat barang.');
        } finally {
            rows.removeAttribute('aria-busy');
        }
    }

    function resetForm() {
        form.reset();
        form.elements.namedItem('purchase_price').value = '0';
        form.elements.namedItem('selling_price').value = '0';
        form.elements.namedItem('stock').value = '0';
        form.elements.namedItem('minimum_stock').value = '0';
        form.elements.namedItem('is_active').checked = true;
        formErrors.classList.add('hidden');
        formErrors.replaceChildren();
    }

    function openForm(item = null) {
        resetForm();
        form.dataset.itemId = item ? String(item.id) : '';
        dialogTitle.textContent = item ? 'Ubah Barang' : 'Tambah Barang';
        formSubmit.textContent = item ? 'Simpan Perubahan' : 'Simpan Barang';

        if (item) {
            for (const field of ['code', 'name', 'category', 'unit', 'purchase_price', 'selling_price', 'stock', 'minimum_stock', 'description']) {
                form.elements.namedItem(field).value = item[field] ?? '';
            }

            form.elements.namedItem('is_active').checked = Boolean(item.is_active);
        }

        dialog.showModal();
        form.elements.namedItem('code').focus();
    }

    document.querySelector('[data-item-create]').addEventListener('click', () => openForm());
    document.querySelectorAll('[data-item-close], [data-item-cancel]').forEach((button) => {
        button.addEventListener('click', () => dialog.close());
    });

    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) {
            dialog.close();
        }
    });

    search.addEventListener('input', () => {
        window.clearTimeout(searchTimeout);
        searchTimeout = window.setTimeout(() => loadItems(1), 250);
    });

    previous.addEventListener('click', () => {
        if (currentPage > 1) loadItems(currentPage - 1);
    });
    next.addEventListener('click', () => loadItems(currentPage + 1));

    rows.addEventListener('click', async (event) => {
        const editButton = event.target.closest('[data-item-edit]');
        if (editButton) {
            openForm(itemsById.get(editButton.dataset.itemEdit));

            return;
        }

        const deleteButton = event.target.closest('[data-item-delete]');
        if (!deleteButton) return;

        const item = itemsById.get(deleteButton.dataset.itemDelete);
        if (!window.confirm(`Hapus barang "${item.name}"? Tindakan ini tidak dapat dibatalkan.`)) return;

        try {
            const response = await fetch(`${itemsPage.dataset.updateTemplate.replace('/__ITEM__', `/${item.id}`)}`, {
                method: 'DELETE',
                headers: {
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
            });
            const result = await response.json();

            if (!response.ok) {
                throw new Error(result.message || 'Barang gagal dihapus.');
            }

            showFeedback(result.message, true);
            await loadItems(currentPageCount === 1 && currentPage > 1 ? currentPage - 1 : currentPage);
        } catch (error) {
            showFeedback(error.message || 'Terjadi kesalahan saat menghapus barang.');
        }
    });

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        formErrors.classList.add('hidden');
        formErrors.replaceChildren();
        formSubmit.disabled = true;

        const values = Object.fromEntries(new FormData(form).entries());
        values.is_active = form.elements.namedItem('is_active').checked ? '1' : '0';
        const itemId = form.dataset.itemId;
        const url = itemId
            ? itemsPage.dataset.updateTemplate.replace('/__ITEM__', `/${itemId}`)
            : itemsPage.dataset.storeUrl;

        try {
            const response = await fetch(url, {
                method: itemId ? 'PUT' : 'POST',
                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify(values),
            });
            const result = await response.json();

            if (response.status === 422) {
                const messages = Object.values(result.errors || {}).flat();
                formErrors.replaceChildren(...messages.map((message) => {
                    const paragraph = document.createElement('p');
                    paragraph.textContent = message;

                    return paragraph;
                }));
                formErrors.classList.remove('hidden');
                formErrors.focus();

                return;
            }

            if (!response.ok) {
                throw new Error(result.message || 'Barang gagal disimpan.');
            }

            dialog.close();
            showFeedback(result.message, true);
            await loadItems(1);
        } catch (error) {
            formErrors.textContent = error.message || 'Terjadi kesalahan saat menyimpan barang.';
            formErrors.classList.remove('hidden');
        } finally {
            formSubmit.disabled = false;
        }
    });

    loadItems(1);
}

const qrGenerator = document.querySelector('[data-qr-generator]');

if (qrGenerator) {
    const form = qrGenerator.querySelector('[data-qr-form]');
    const textInput = qrGenerator.querySelector('[data-qr-text]');
    const textCount = qrGenerator.querySelector('[data-qr-count]');
    const error = qrGenerator.querySelector('[data-qr-error]');
    const submit = qrGenerator.querySelector('[data-qr-submit]');
    const submitLabel = qrGenerator.querySelector('[data-qr-submit-label]');
    const emptyState = qrGenerator.querySelector('[data-qr-empty]');
    const image = qrGenerator.querySelector('[data-qr-image]');
    const download = qrGenerator.querySelector('[data-qr-download]');
    const success = qrGenerator.querySelector('[data-qr-success]');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

    textInput.addEventListener('input', () => {
        textCount.textContent = String(Array.from(textInput.value).length);
    });

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        error.classList.add('hidden');
        error.textContent = '';
        success.classList.add('hidden');
        submit.disabled = true;
        submitLabel.textContent = 'Membuat QR Code...';

        try {
            const response = await fetch(qrGenerator.dataset.generateUrl, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({ text: textInput.value }),
            });
            const result = await response.json();

            if (response.status === 422) {
                error.textContent = Object.values(result.errors || {}).flat().join(' ');
                error.classList.remove('hidden');

                return;
            }

            if (!response.ok) {
                throw new Error(result.message || 'QR Code gagal dibuat.');
            }

            image.src = result.image;
            image.classList.remove('hidden');
            emptyState.classList.add('hidden');
            download.href = result.image;
            download.download = result.filename;
            download.classList.remove('hidden');
            download.classList.add('inline-flex');
            success.textContent = `QR Code berhasil dibuat · Error correction level ${result.error_correction_level}.`;
            success.classList.remove('hidden');
        } catch (requestError) {
            error.textContent = requestError.message || 'Terjadi kesalahan saat membuat QR Code.';
            error.classList.remove('hidden');
        } finally {
            submit.disabled = false;
            submitLabel.textContent = 'Generate QR Code';
        }
    });
}
