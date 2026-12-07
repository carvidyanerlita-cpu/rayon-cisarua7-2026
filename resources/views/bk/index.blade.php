@extends('layouts.app')

@section('title', 'Literasi & Infografis Parenting')

@section('content')
<div class="space-y-6" x-data="{ openUploadModal: false }">

    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl sm:text-2xl font-black rayon-text-main tracking-tight">
                Literasi &amp; Infografis Parenting
            </h2>
            <p class="text-xs rayon-text-muted max-w-2xl mt-1">
                Materi visual, panduan parenting, dan infografis pengembangan karakter siswa.
            </p>
        </div>

        @if($isAdmin)
            <button type="button"
                    @click="openUploadModal = true"
                    class="rayon-btn-yellow px-4 py-2.5 text-xs self-start md:self-auto shrink-0">
                <i class="fa-solid fa-cloud-arrow-up"></i>
                Upload Infografis Baru
            </button>
        @endif
    </div>

    <!-- Filter Kategori -->
    <div class="flex flex-wrap items-center gap-2 text-xs">
        <span class="rayon-text-accent font-semibold mr-1">Kategori:</span>
        <div class="rayon-filter-group">
            <a href="{{ route('bk.index') }}"
               class="rayon-filter-btn {{ empty($category) || $category === 'Semua' ? 'active' : '' }}">
                Semua Kategori
            </a>
            @foreach(['Parenting', 'Tips Belajar & Karakter', 'Kesehatan Mental', 'Persiapan PKL'] as $cat)
                <a href="{{ route('bk.index', ['category' => $cat]) }}"
                   class="rayon-filter-btn {{ $category === $cat ? 'active' : '' }}">
                    {{ $cat }}
                </a>
            @endforeach
        </div>
    </div>

    <!-- Grid Infografis -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($articles as $article)
            <div class="rayon-card rayon-card-interactive overflow-hidden flex flex-col justify-between group">
                <div>
                    <!-- Media / Infografis -->
                    <div class="relative overflow-hidden rayon-card-inner !rounded-none !border-0 !border-b aspect-video">
                        @if($article->image)
                            <img src="{{ asset('storage/' . $article->image) }}"
                                 alt="{{ $article->title }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        @else
                            <div class="w-full h-full flex items-center justify-center rayon-text-muted text-xs">
                                <i class="fa-regular fa-image text-2xl mr-2"></i>
                                <span>Tidak ada gambar</span>
                            </div>
                        @endif
                        <span class="rayon-badge rayon-badge-pill rayon-badge-yellow-soft absolute top-3 left-3">
                            {{ $article->category }}
                        </span>
                    </div>

                    <!-- Konten Teks -->
                    <div class="p-5 space-y-2">
                        <h3 class="text-sm font-bold rayon-text-main leading-snug">
                            {{ $article->title }}
                        </h3>
                        @if($article->content)
                            <p class="text-xs rayon-text-muted line-clamp-3 leading-relaxed">
                                {{ $article->content }}
                            </p>
                        @endif
                    </div>
                </div>

                <div class="px-5 py-3 flex items-center justify-between text-[10px] rayon-text-muted border-t rayon-divider">
                    <span>{{ $article->created_at->translatedFormat('d M Y') }}</span>
                    @if($isAdmin)
                        <form action="{{ route('bk.destroy', $article->id) }}" method="POST" onsubmit="return confirm('Hapus infografis ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rayon-text-danger font-bold hover:underline">
                                Hapus
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-full py-16 text-center rayon-text-muted text-xs rayon-card">
                <p>Belum ada materi infografis yang diunggah.</p>
            </div>
        @endforelse
    </div>

    <!-- Modal Upload Infografis (Admin) -->
    @if($isAdmin)
        <div x-show="openUploadModal" x-cloak class="rayon-modal-backdrop">
            <div @click.away="openUploadModal = false" class="rayon-modal max-w-lg space-y-4">
                <div class="flex items-center justify-between border-b rayon-divider pb-3">
                    <h3 class="text-sm font-bold rayon-text-main">
                        Upload Infografis / Gambar Parenting (Admin)
                    </h3>
                    <button type="button" @click="openUploadModal = false" class="rayon-text-muted hover:text-white text-xs font-bold">
                        Tutup
                    </button>
                </div>

                <form action="{{ route('bk.article.store') }}" method="POST" enctype="multipart/form-data" class="space-y-3.5">
                    @csrf

                    <div>
                        <label class="rayon-label">Gambar Infografis (JPG, PNG, WEBP max 3MB)</label>
                        <input type="file"
                               name="image"
                               accept="image/*"
                               required
                               class="rayon-file-input">
                    </div>

                    <div>
                        <label class="rayon-label">Judul Infografis</label>
                        <input type="text"
                               name="title"
                               required
                               placeholder="Misal: Panduan Mendampingi Anak Saat PKL"
                               class="rayon-input">
                    </div>

                    <div>
                        <label class="rayon-label">Kategori</label>
                        <select name="category" required class="rayon-select">
                            <option value="Parenting">Parenting</option>
                            <option value="Tips Belajar & Karakter">Tips Belajar &amp; Karakter</option>
                            <option value="Kesehatan Mental">Kesehatan Mental</option>
                            <option value="Persiapan PKL">Persiapan PKL</option>
                        </select>
                    </div>

                    <div>
                        <label class="rayon-label">Keterangan Singkat (Opsional)</label>
                        <textarea name="content"
                                  rows="3"
                                  placeholder="Tambahkan penjelasan singkat dari infografis ini..."
                                  class="rayon-textarea resize-none"></textarea>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="rayon-btn-yellow w-full py-2.5 text-xs">
                            Unggah Infografis
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

</div>
@endsection
