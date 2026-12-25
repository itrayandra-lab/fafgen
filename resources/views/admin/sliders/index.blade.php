@extends('admin.layouts.app')
@section('title', 'Kelola Banner/Slider')
@section('content')
<div x-data="{
    showModal: false,
    editMode: false,
    editId: '',
    form: { label: '', subtitle: '', link: '', status: 'active', position: 0 },
    resetForm() { this.form = { label: '', subtitle: '', link: '', status: 'active', position: 0 }; this.editMode = false; this.editId = ''; },
    openCreate() { this.resetForm(); this.showModal = true; },
    openEdit(slider) {
        this.editMode = true;
        this.editId = slider.id;
        this.form = {
            label: slider.label,
            subtitle: slider.subtitle || '',
            link: slider.link || '',
            status: slider.status,
            position: slider.position
        };
        this.showModal = true;
    }
}">

    {{-- Flash Messages --}}
    @if(session('success'))
    <div class="flex items-center p-3.5 rounded text-success bg-success-light dark:bg-success-dark-light mb-4">
        <span class="ltr:pr-2 rtl:pl-2"><svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z" fill="currentColor"/></svg></span>
        <span><strong class="ltr:mr-1 rtl:ml-1">{{ __('messages.success') }}!</strong>{{ session('success') }}</span>
    </div>
    @endif

    @if($errors->any())
    <div class="flex items-center p-3.5 rounded text-danger bg-danger-light dark:bg-danger-dark-light mb-4">
        <span class="ltr:pr-2 rtl:pl-2"><svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z" fill="currentColor"/></svg></span>
        <span><strong class="ltr:mr-1 rtl:ml-1">{{ __('messages.error') }}!</strong>{{ $errors->first() }}</span>
    </div>
    @endif

    <div class="panel">
        <div class="flex items-center justify-between mb-5">
            <h5 class="font-semibold text-lg dark:text-white-light">Banner / Slider</h5>
            <button type="button" class="btn btn-primary" @click="openCreate()">
                <svg class="w-5 h-5 ltr:mr-2 rtl:ml-2" viewBox="0 0 24 24" fill="none"><path d="M12 5V19M5 12H19" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                Tambah Banner
            </button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse($sliders as $slider)
            <div class="border border-[#e0e6ed] dark:border-[#1b2e4b] rounded-md overflow-hidden">
                <img src="{{ $slider->image_url }}" alt="{{ $slider->label }}" class="w-full h-40 object-cover">
                <div class="p-4">
                    <h6 class="font-semibold text-base mb-1">{{ $slider->label }}</h6>
                    @if($slider->subtitle)<p class="text-xs text-gray-400 mb-1">{{ $slider->subtitle }}</p>@endif
                    @if($slider->link)<p class="text-xs text-primary truncate mb-1">{{ $slider->link }}</p>@endif
                    <div class="flex items-center justify-between mb-3">
                        <span class="badge {{ $slider->status === 'active' ? 'bg-success' : 'bg-danger' }}">
                            {{ $slider->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                        </span>
                        <span class="text-xs text-gray-500">Posisi: {{ $slider->position }}</span>
                    </div>
                    <div class="flex gap-2">
                        <button type="button" class="btn btn-sm btn-outline-primary flex-1" @click="openEdit({ id: {{ $slider->id }}, label: '{{ addslashes($slider->label) }}', status: '{{ $slider->status }}', position: {{ $slider->position }} })">
                            Edit
                        </button>
                        <form action="{{ route('admin.sliders.destroy', $slider) }}" method="POST" onsubmit="return confirm('Hapus banner ini?')" class="flex-1">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger w-full">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-8 text-gray-400">
                {{ __('messages.no_banners') }}
            </div>
            @endforelse
        </div>
    </div>

    {{-- Modal Create/Edit --}}
    <div class="fixed inset-0 bg-[black]/60 z-[999] overflow-y-auto" x-show="showModal" x-cloak x-transition>
        <div class="flex items-start justify-center min-h-screen px-4 py-8">
            <div class="panel border-0 p-0 rounded-lg overflow-hidden w-full max-w-lg" @click.outside="showModal = false">
                <div class="flex items-center justify-between bg-[#fbfbfb] dark:bg-[#121c2c] px-5 py-3">
                    <h5 class="font-bold text-lg" x-text="editMode ? 'Edit Banner' : 'Tambah Banner'"></h5>
                    <button type="button" class="text-white-dark hover:text-dark" @click="showModal = false">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                    </button>
                </div>
                <div class="p-5">
                    <form :action="editMode ? '{{ url('admin/sliders') }}/' + editId : '{{ route('admin.sliders.store') }}'" method="POST" enctype="multipart/form-data">
                        @csrf
                        <template x-if="editMode"><input type="hidden" name="_method" value="PUT"></template>

                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium mb-1">Label <span class="text-danger">*</span></label>
                                <input type="text" name="label" x-model="form.label" class="form-input" placeholder="Banner Promo" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Subtitle</label>
                                <input type="text" name="subtitle" x-model="form.subtitle" class="form-input" placeholder="Deskripsi singkat banner">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Link Tujuan</label>
                                <input type="url" name="link" x-model="form.link" class="form-input" placeholder="https://raylife.co.id/...">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Gambar <span class="text-danger" x-show="!editMode">*</span></label>
                                <input type="file" name="image" class="form-input file:py-2 file:px-4 file:border-0 file:font-semibold p-0 file:bg-primary/90 file:text-white file:hover:bg-primary file:cursor-pointer" accept="image/*" :required="!editMode">
                                <p class="text-xs text-gray-400 mt-1">Ukuran rekomendasi: <strong>1920 x 600px</strong>. Maks 4MB. Format: JPG, PNG, WEBP</p>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium mb-1">Status</label>
                                    <select name="status" x-model="form.status" class="form-select">
                                        <option value="active">Aktif</option>
                                        <option value="inactive">Nonaktif</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium mb-1">Posisi</label>
                                    <input type="number" name="position" x-model="form.position" class="form-input" min="0">
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-end items-center mt-6 gap-3">
                            <button type="button" class="btn btn-outline-danger" @click="showModal = false">{{ __('messages.cancel') }}</button>
                            <button type="submit" class="btn btn-primary" x-text="editMode ? {{ __('messages.save_changes') }} : {{ __('messages.admin_add') }} + ' Banner'"></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
