@extends('layouts.dashboard')

@section('title', 'Generator QR Code')
@section('breadcrumb', 'Generator QR Code')

@section('content')
    <section data-qr-generator data-generate-url="{{ route('qr-code.generate') }}">
        <div class="mb-7">
            <p class="mb-2 text-sm font-semibold text-indigo-600">Tools</p>
            <h1 class="text-3xl font-bold tracking-tight text-slate-900">Generator QR Code</h1>
            <p class="mt-2 text-sm text-slate-500">Buat QR Code dari tulisan dan unduh sebagai gambar PNG.</p>
        </div>

        <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_minmax(320px,0.85fr)]">
            <form data-qr-form class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
                <label for="qr-text" class="text-sm font-semibold text-slate-800">Tulisan atau tautan</label>
                <p class="mt-1 text-xs leading-5 text-slate-500">Isi teks yang ingin disimpan di dalam QR Code. Maksimal 1.000 karakter.</p>
                <textarea id="qr-text" name="text" required maxlength="1000" rows="7" placeholder="Contoh: https://jakpro.co.id" data-qr-text class="mt-4 w-full resize-y rounded-xl border border-slate-200 px-4 py-3 text-sm leading-6 outline-none transition placeholder:text-slate-400 focus:border-indigo-400 focus:ring-4 focus:ring-indigo-100"></textarea>
                <div class="mt-2 flex items-start justify-between gap-3">
                    <p data-qr-error class="hidden text-sm text-rose-600" role="alert"></p>
                    <p class="ml-auto shrink-0 text-xs text-slate-400"><span data-qr-count>0</span>/1.000</p>
                </div>

                <div class="mt-5 flex flex-wrap items-center gap-3">
                    <button type="submit" data-qr-submit class="inline-flex min-h-11 items-center justify-center gap-2 rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-200 disabled:cursor-wait disabled:opacity-60">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><path d="M14 14h3v3h-3zM20 14v2M14 20h2M20 19v2"/></svg>
                        <span data-qr-submit-label>Generate QR Code</span>
                    </button>
                    <span class="text-xs text-slate-400">Error correction level H</span>
                </div>
            </form>

            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7" aria-labelledby="qr-preview-heading">
                <div class="text-center">
                    <h2 id="qr-preview-heading" class="text-base font-bold text-slate-900">Pratinjau QR Code</h2>
                    <p class="mt-1 text-xs text-slate-500">Logo resmi PT JAKPRO berada di tengah kode.</p>

                    <div data-qr-preview-container class="mx-auto mt-5 grid min-h-72 max-w-80 place-items-center rounded-2xl border border-dashed border-slate-200 bg-slate-50 p-5">
                        <div data-qr-empty class="max-w-52 text-center">
                            <span class="mx-auto grid size-14 place-items-center rounded-2xl bg-indigo-50 text-indigo-500">
                                <svg class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><path d="M14 14h3v3h-3zM20 14v2M14 20h2M20 19v2"/></svg>
                            </span>
                            <p class="mt-4 text-sm font-medium text-slate-600">QR Code akan tampil di sini</p>
                            <p class="mt-1 text-xs leading-5 text-slate-400">Masukkan tulisan, lalu pilih Generate QR Code.</p>
                        </div>
                        <img data-qr-image alt="QR Code berisi tulisan yang dimasukkan dengan logo PT JAKPRO" class="hidden h-auto w-full max-w-72 rounded-lg bg-white p-2">
                    </div>

                    <a data-qr-download href="#" download="jakpro-qr-code.png" class="mt-5 hidden min-h-10 items-center justify-center gap-2 rounded-lg border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 3v12m0 0 4-4m-4 4-4-4M4 17v3h16v-3"/></svg>
                        Unduh PNG
                    </a>
                    <p data-qr-success class="mt-3 hidden text-xs text-emerald-700" role="status" aria-live="polite"></p>
                </div>
            </section>
        </div>
    </section>
@endsection
