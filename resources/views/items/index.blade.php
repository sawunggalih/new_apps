@extends('layouts.dashboard')

@section('title', 'Master Barang')
@section('breadcrumb', 'Master Barang')

@section('content')
    <section data-items-page
        data-data-url="{{ route('items.data') }}"
        data-store-url="{{ route('items.store') }}"
        data-update-template="{{ url('/items/__ITEM__') }}">
        <div class="mb-7 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="mb-2 text-sm font-semibold text-indigo-600">Data master</p>
                <h1 class="text-3xl font-bold tracking-tight text-slate-900">Master Barang</h1>
                <p class="mt-2 text-sm text-slate-500">Kelola katalog, harga, dan stok barang.</p>
            </div>
            <button type="button" data-item-create class="inline-flex min-h-11 items-center justify-center gap-2 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-200">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                Tambah Barang
            </button>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-col gap-4 border-b border-slate-100 p-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="font-semibold text-slate-900">Daftar Barang</h2>
                    <p class="mt-1 text-xs text-slate-500">Cari berdasarkan kode, nama, atau kategori.</p>
                </div>
                <label class="relative block w-full sm:w-80">
                    <span class="sr-only">Cari barang</span>
                    <svg class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 4.5 4.5"/></svg>
                    <input data-item-search type="search" placeholder="Cari barang..." class="h-10 w-full rounded-lg border border-slate-200 bg-white pl-9 pr-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-indigo-400 focus:ring-4 focus:ring-indigo-100">
                </label>
            </div>

            <div data-item-feedback class="hidden mx-5 mt-4 rounded-lg px-4 py-3 text-sm" role="status" aria-live="polite"></div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[940px] text-left text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th scope="col" class="px-5 py-3.5">Barang</th>
                            <th scope="col" class="px-4 py-3.5">Kategori</th>
                            <th scope="col" class="px-4 py-3.5 text-right">Harga Beli</th>
                            <th scope="col" class="px-4 py-3.5 text-right">Harga Jual</th>
                            <th scope="col" class="px-4 py-3.5 text-right">Stok</th>
                            <th scope="col" class="px-4 py-3.5">Status</th>
                            <th scope="col" class="px-5 py-3.5 text-right">Opsi</th>
                        </tr>
                    </thead>
                    <tbody data-item-rows class="divide-y divide-slate-100">
                        <tr><td colspan="7" class="px-5 py-14 text-center text-sm text-slate-500">Memuat data barang...</td></tr>
                    </tbody>
                </table>
            </div>

            <div class="flex flex-col gap-3 border-t border-slate-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                <p data-item-count class="text-xs text-slate-500" aria-live="polite"></p>
                <div class="flex items-center justify-end gap-2">
                    <button type="button" data-item-prev class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-40">Sebelumnya</button>
                    <span data-item-page-number class="min-w-14 text-center text-xs font-medium text-slate-500"></span>
                    <button type="button" data-item-next class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-40">Berikutnya</button>
                </div>
            </div>
        </div>
    </section>

    <dialog data-item-dialog class="m-auto w-[calc(100%-2rem)] max-w-2xl rounded-2xl border border-slate-200 bg-white p-0 text-slate-900 shadow-2xl backdrop:bg-slate-950/50">
        <form data-item-form>
            <div class="flex items-start justify-between border-b border-slate-100 px-6 py-5">
                <div>
                    <h2 data-item-dialog-title class="text-lg font-bold">Tambah Barang</h2>
                    <p class="mt-1 text-sm text-slate-500">Lengkapi informasi barang di bawah ini.</p>
                </div>
                <button type="button" data-item-close class="grid size-9 place-items-center rounded-lg text-slate-400 transition hover:bg-slate-100 hover:text-slate-700" aria-label="Tutup dialog">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg>
                </button>
            </div>

            <div class="max-h-[65vh] overflow-y-auto px-6 py-5">
                <div data-item-form-errors class="mb-4 hidden rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700" role="alert"></div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <label class="text-sm font-medium text-slate-700">Kode barang <span class="text-rose-500">*</span>
                        <input name="code" required maxlength="50" class="mt-1.5 h-10 w-full rounded-lg border border-slate-200 px-3 text-sm font-normal outline-none focus:border-indigo-400 focus:ring-4 focus:ring-indigo-100">
                    </label>
                    <label class="text-sm font-medium text-slate-700">Nama barang <span class="text-rose-500">*</span>
                        <input name="name" required maxlength="255" class="mt-1.5 h-10 w-full rounded-lg border border-slate-200 px-3 text-sm font-normal outline-none focus:border-indigo-400 focus:ring-4 focus:ring-indigo-100">
                    </label>
                    <label class="text-sm font-medium text-slate-700">Kategori
                        <input name="category" maxlength="255" class="mt-1.5 h-10 w-full rounded-lg border border-slate-200 px-3 text-sm font-normal outline-none focus:border-indigo-400 focus:ring-4 focus:ring-indigo-100">
                    </label>
                    <label class="text-sm font-medium text-slate-700">Satuan <span class="text-rose-500">*</span>
                        <input name="unit" required maxlength="30" placeholder="pcs, kg, box..." class="mt-1.5 h-10 w-full rounded-lg border border-slate-200 px-3 text-sm font-normal outline-none focus:border-indigo-400 focus:ring-4 focus:ring-indigo-100">
                    </label>
                    <label class="text-sm font-medium text-slate-700">Harga beli (Rp) <span class="text-rose-500">*</span>
                        <input name="purchase_price" type="number" min="0" step="0.01" value="0" required class="mt-1.5 h-10 w-full rounded-lg border border-slate-200 px-3 text-sm font-normal outline-none focus:border-indigo-400 focus:ring-4 focus:ring-indigo-100">
                    </label>
                    <label class="text-sm font-medium text-slate-700">Harga jual (Rp) <span class="text-rose-500">*</span>
                        <input name="selling_price" type="number" min="0" step="0.01" value="0" required class="mt-1.5 h-10 w-full rounded-lg border border-slate-200 px-3 text-sm font-normal outline-none focus:border-indigo-400 focus:ring-4 focus:ring-indigo-100">
                    </label>
                    <label class="text-sm font-medium text-slate-700">Stok <span class="text-rose-500">*</span>
                        <input name="stock" type="number" min="0" step="1" value="0" required class="mt-1.5 h-10 w-full rounded-lg border border-slate-200 px-3 text-sm font-normal outline-none focus:border-indigo-400 focus:ring-4 focus:ring-indigo-100">
                    </label>
                    <label class="text-sm font-medium text-slate-700">Stok minimum <span class="text-rose-500">*</span>
                        <input name="minimum_stock" type="number" min="0" step="1" value="0" required class="mt-1.5 h-10 w-full rounded-lg border border-slate-200 px-3 text-sm font-normal outline-none focus:border-indigo-400 focus:ring-4 focus:ring-indigo-100">
                    </label>
                    <label class="text-sm font-medium text-slate-700 sm:col-span-2">Deskripsi
                        <textarea name="description" rows="3" maxlength="5000" class="mt-1.5 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm font-normal outline-none focus:border-indigo-400 focus:ring-4 focus:ring-indigo-100"></textarea>
                    </label>
                    <label class="flex items-center gap-2 text-sm font-medium text-slate-700 sm:col-span-2">
                        <input name="is_active" type="checkbox" value="1" checked class="size-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                        Barang aktif
                    </label>
                </div>
            </div>

            <div class="flex justify-end gap-3 border-t border-slate-100 px-6 py-4">
                <button type="button" data-item-cancel class="rounded-lg border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">Batal</button>
                <button type="submit" data-item-submit class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700 disabled:cursor-wait disabled:opacity-60">Simpan Barang</button>
            </div>
        </form>
    </dialog>
@endsection
