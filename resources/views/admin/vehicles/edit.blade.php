@extends('layouts.app')

@section('title', 'Chỉnh sửa xe & Hình ảnh: ' . $vehicle->name)

@section('content')
<div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 py-8">

    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center space-x-2">
                <span class="px-2.5 py-1 rounded-lg text-xs font-bold uppercase tracking-wider bg-blue-100 text-blue-800">
                    ID #{{ $vehicle->id }}
                </span>
                <span class="text-xs font-mono font-bold text-slate-500 bg-slate-100 px-2 py-0.5 rounded">
                    {{ $vehicle->license_plate }}
                </span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">
                Chỉnh sửa xe & Quản lý hình ảnh
            </h1>
            <p class="text-sm text-slate-500">Cập nhật thông tin chi tiết, thông số và album hình ảnh đa góc chụp cho xe</p>
        </div>
        <div class="flex items-center space-x-3">
            <a href="{{ route('admin.vehicles.show', $vehicle) }}" 
               class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition">
                Xem trang xe →
            </a>
            <a href="{{ route('admin.vehicles.index') }}" 
               class="px-4 py-2 rounded-xl border border-slate-300 text-slate-600 hover:text-slate-900 font-semibold text-xs transition">
                Quay lại danh sách
            </a>
        </div>
    </div>

    <form action="{{ route('admin.vehicles.update', $vehicle) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf
        @method('PUT')

        {{-- KHỐI 1: QUẢN LÝ HÌNH ẢNH XE (BỘ 4 ẢNH CHUẨN) --}}
        <div id="image-management" class="rounded-3xl bg-white p-6 sm:p-8 shadow-sm border border-slate-200/80">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-4 mb-6 border-b border-slate-100 gap-3">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-lg font-extrabold text-slate-900">Quản Lý & Chỉnh Sửa Hình Ảnh Cho Xe</h2>
                        <p class="text-xs text-slate-500">Gắn ảnh đại diện chính và 3 góc chụp thực tế (Xéo trước, Xéo sau, Đuôi xe / Nội thất)</p>
                    </div>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="text-xs text-blue-600 font-bold bg-blue-50 px-3 py-1 rounded-full border border-blue-200">
                        Hỗ trợ JPG, PNG, WEBP (Tối đa 5MB)
                    </span>
                </div>
            </div>

            {{-- 1.0: Bộ chọn nhanh ảnh mẫu có sẵn (Quick Presets) --}}
            <div class="mb-8 p-4 rounded-2xl bg-slate-50 border border-slate-200/80">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-3">
                    <span class="text-xs font-bold text-slate-800 uppercase tracking-wider flex items-center space-x-1.5">
                        <svg class="w-4 h-4 text-amber-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <span>Gán nhanh bộ 4 ảnh chuẩn sắc nét của hệ thống:</span>
                    </span>
                    <span class="text-[11px] text-slate-400">Bấm 1 chạm để tự động điền đủ cả 4 ảnh và xem trước</span>
                </div>
                <div class="flex flex-wrap gap-2">
                    <button type="button" onclick="applyPreset('vios')" 
                            class="px-3 py-1.5 rounded-xl bg-white hover:bg-blue-600 hover:text-white text-xs font-bold text-slate-700 border border-slate-200 transition shadow-2xs">
                        Toyota Vios (4 ảnh)
                    </button>
                    <button type="button" onclick="applyPreset('cx5')" 
                            class="px-3 py-1.5 rounded-xl bg-white hover:bg-blue-600 hover:text-white text-xs font-bold text-slate-700 border border-slate-200 transition shadow-2xs">
                        Mazda CX-5 (4 ảnh)
                    </button>
                    <button type="button" onclick="applyPreset('tucson')" 
                            class="px-3 py-1.5 rounded-xl bg-white hover:bg-blue-600 hover:text-white text-xs font-bold text-slate-700 border border-slate-200 transition shadow-2xs">
                        Hyundai Tucson (4 ảnh)
                    </button>
                    <button type="button" onclick="applyPreset('seltos')" 
                            class="px-3 py-1.5 rounded-xl bg-white hover:bg-blue-600 hover:text-white text-xs font-bold text-slate-700 border border-slate-200 transition shadow-2xs">
                        KIA Seltos (4 ảnh)
                    </button>
                    <button type="button" onclick="applyPreset('ranger')" 
                            class="px-3 py-1.5 rounded-xl bg-white hover:bg-blue-600 hover:text-white text-xs font-bold text-slate-700 border border-slate-200 transition shadow-2xs">
                        Ford Ranger (4 ảnh)
                    </button>
                    <button type="button" onclick="applyPreset('vf8')" 
                            class="px-3 py-1.5 rounded-xl bg-white hover:bg-blue-600 hover:text-white text-xs font-bold text-slate-700 border border-slate-200 transition shadow-2xs">
                        VinFast VF8 (4 ảnh)
                    </button>
                </div>
            </div>

            {{-- 1.1: Album ảnh đa góc chụp hiện tại (LƯỚI 4 THẺ ẢNH XE CHUẨN) --}}
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-extrabold text-slate-900 uppercase tracking-wider">
                    Album ảnh đa góc chụp hiện tại
                </h3>
                <span class="text-xs font-semibold text-slate-500">
                    {{ count($vehicle->gallery_images) }} góc chụp
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">

                {{-- SLOT 0: ẢNH ĐẠI DIỆN CHÍNH --}}
                <div class="p-5 rounded-2xl bg-slate-50/70 border-2 border-blue-200 space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <span class="w-6 h-6 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold text-xs shadow-sm">1</span>
                            <span class="text-sm font-extrabold text-blue-900">Ảnh Đại Diện Chính</span>
                        </div>
                        <span class="px-2 py-0.5 rounded-md text-[10px] font-extrabold uppercase bg-blue-100 text-blue-800">
                            Chính diện đầu xe
                        </span>
                    </div>

                    {{-- Preview Box --}}
                    <div class="relative rounded-xl overflow-hidden border border-slate-300 bg-white aspect-video shadow-xs group">
                        <img id="main-preview" 
                             src="{{ $vehicle->image_url }}" 
                             alt="{{ $vehicle->name }}" 
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        <span class="absolute top-2 left-2 px-2 py-0.5 rounded text-[10px] font-extrabold uppercase bg-slate-900/80 text-white backdrop-blur-xs">
                            Ảnh bìa chính
                        </span>
                    </div>

                    {{-- Controls --}}
                    <div class="space-y-2.5">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 uppercase mb-1">
                                Tải ảnh mới từ máy tính:
                            </label>
                            <input type="file" 
                                   name="primary_image" 
                                   id="primary_image_input" 
                                   accept="image/*"
                                   class="block w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-blue-600 file:text-white hover:file:bg-blue-700 file:cursor-pointer cursor-pointer border border-slate-300 rounded-xl bg-white">
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 uppercase mb-1">
                                Hoặc dán đường dẫn (URL):
                            </label>
                            <input type="text" 
                                   name="image_url" 
                                   id="image_url_input" 
                                   value="{{ old('image_url', $vehicle->getRawOriginal('image_url')) }}" 
                                   placeholder="https://... hoặc images/vehicles/vios/vios_1.jpg"
                                   class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs text-slate-900 font-mono focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition bg-white">
                        </div>

                        @if($vehicle->getRawOriginal('image_url'))
                            <label class="flex items-center space-x-2 text-xs text-rose-600 font-semibold cursor-pointer pt-1">
                                <input type="checkbox" name="clear_primary_image" id="clear_primary_image" value="1" class="rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                                <span>Xóa ảnh tùy chỉnh (trở về ảnh mặc định)</span>
                            </label>
                        @endif
                    </div>
                </div>

                {{-- SLOT 1: ẢNH GÓC PHỤ 1 --}}
                <div class="p-5 rounded-2xl bg-slate-50/70 border border-slate-200 space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <span class="w-6 h-6 rounded-full bg-slate-800 text-white flex items-center justify-center font-bold text-xs shadow-sm">2</span>
                            <span class="text-sm font-extrabold text-slate-900">Ảnh Góc Phụ 1</span>
                        </div>
                        <span class="px-2 py-0.5 rounded-md text-[10px] font-extrabold uppercase bg-indigo-100 text-indigo-800">
                            Ảnh 1
                        </span>
                    </div>

                    {{-- Preview Box --}}
                    <div class="relative rounded-xl overflow-hidden border border-slate-300 bg-white aspect-video shadow-xs group">
                        <img id="angle-preview-1" 
                             src="{{ $vehicle->getAngleImage(0) ?? asset('images/vehicles/vios/vios_2.jpg') }}" 
                             alt="Ảnh 1" 
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        <span class="absolute top-2 left-2 px-2 py-0.5 rounded text-[10px] font-extrabold uppercase bg-slate-900/80 text-white backdrop-blur-xs">
                            Góc phụ 1
                        </span>
                    </div>

                    {{-- Controls --}}
                    <div class="space-y-2.5">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 uppercase mb-1">
                                Tải file mới từ máy tính:
                            </label>
                            <input type="file" 
                                   name="angle_image_1" 
                                   id="angle_image_1_input" 
                                   accept="image/*"
                                   class="block w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-indigo-600 file:text-white hover:file:bg-indigo-700 file:cursor-pointer cursor-pointer border border-slate-300 rounded-xl bg-white">
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 uppercase mb-1">
                                Hoặc dán đường dẫn (URL):
                            </label>
                            <input type="text" 
                                   name="angle_url_1" 
                                   id="angle_url_1_input" 
                                   value="{{ old('angle_url_1', $vehicle->getRawAngleImage(0)) }}" 
                                   placeholder="https://... hoặc images/vehicles/vios/vios_2.jpg"
                                   class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs text-slate-900 font-mono focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition bg-white">
                        </div>

                        <div class="flex items-center justify-between pt-1 text-xs">
                            <button type="button" onclick="setAsPrimaryFromPreview('angle-preview-1', 'angle_url_1_input')" class="font-bold text-blue-600 hover:text-blue-800 transition">
                                Đặt làm ảnh chính ↑
                            </button>
                            @if($vehicle->getRawAngleImage(0))
                                <label class="flex items-center space-x-1.5 text-rose-600 font-semibold cursor-pointer">
                                    <input type="checkbox" name="clear_angle_1" id="clear_angle_1" value="1" class="rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                                    <span>Xóa góc này</span>
                                </label>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- SLOT 2: ẢNH GÓC PHỤ 2 --}}
                <div class="p-5 rounded-2xl bg-slate-50/70 border border-slate-200 space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <span class="w-6 h-6 rounded-full bg-slate-800 text-white flex items-center justify-center font-bold text-xs shadow-sm">3</span>
                            <span class="text-sm font-extrabold text-slate-900">Ảnh Góc Phụ 2</span>
                        </div>
                        <span class="px-2 py-0.5 rounded-md text-[10px] font-extrabold uppercase bg-indigo-100 text-indigo-800">
                            Ảnh 2
                        </span>
                    </div>

                    {{-- Preview Box --}}
                    <div class="relative rounded-xl overflow-hidden border border-slate-300 bg-white aspect-video shadow-xs group">
                        <img id="angle-preview-2" 
                             src="{{ $vehicle->getAngleImage(1) ?? asset('images/vehicles/vios/vios_3.jpg') }}" 
                             alt="Ảnh 2" 
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        <span class="absolute top-2 left-2 px-2 py-0.5 rounded text-[10px] font-extrabold uppercase bg-slate-900/80 text-white backdrop-blur-xs">
                            Góc phụ 2
                        </span>
                    </div>

                    {{-- Controls --}}
                    <div class="space-y-2.5">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 uppercase mb-1">
                                Tải file mới từ máy tính:
                            </label>
                            <input type="file" 
                                   name="angle_image_2" 
                                   id="angle_image_2_input" 
                                   accept="image/*"
                                   class="block w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-indigo-600 file:text-white hover:file:bg-indigo-700 file:cursor-pointer cursor-pointer border border-slate-300 rounded-xl bg-white">
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 uppercase mb-1">
                                Hoặc dán đường dẫn (URL):
                            </label>
                            <input type="text" 
                                   name="angle_url_2" 
                                   id="angle_url_2_input" 
                                   value="{{ old('angle_url_2', $vehicle->getRawAngleImage(1)) }}" 
                                   placeholder="https://... hoặc images/vehicles/vios/vios_3.jpg"
                                   class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs text-slate-900 font-mono focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition bg-white">
                        </div>

                        <div class="flex items-center justify-between pt-1 text-xs">
                            <button type="button" onclick="setAsPrimaryFromPreview('angle-preview-2', 'angle_url_2_input')" class="font-bold text-blue-600 hover:text-blue-800 transition">
                                Đặt làm ảnh chính ↑
                            </button>
                            @if($vehicle->getRawAngleImage(1))
                                <label class="flex items-center space-x-1.5 text-rose-600 font-semibold cursor-pointer">
                                    <input type="checkbox" name="clear_angle_2" id="clear_angle_2" value="1" class="rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                                    <span>Xóa góc này</span>
                                </label>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- SLOT 3: ẢNH GÓC PHỤ 3 --}}
                <div class="p-5 rounded-2xl bg-slate-50/70 border border-slate-200 space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <span class="w-6 h-6 rounded-full bg-slate-800 text-white flex items-center justify-center font-bold text-xs shadow-sm">4</span>
                            <span class="text-sm font-extrabold text-slate-900">Ảnh Góc Phụ 3</span>
                        </div>
                        <span class="px-2 py-0.5 rounded-md text-[10px] font-extrabold uppercase bg-indigo-100 text-indigo-800">
                            Ảnh 3
                        </span>
                    </div>

                    {{-- Preview Box --}}
                    <div class="relative rounded-xl overflow-hidden border border-slate-300 bg-white aspect-video shadow-xs group">
                        <img id="angle-preview-3" 
                             src="{{ $vehicle->getAngleImage(2) ?? asset('images/vehicles/vios/vios_4.jpg') }}" 
                             alt="Ảnh 3" 
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        <span class="absolute top-2 left-2 px-2 py-0.5 rounded text-[10px] font-extrabold uppercase bg-slate-900/80 text-white backdrop-blur-xs">
                            Góc phụ 3
                        </span>
                    </div>

                    {{-- Controls --}}
                    <div class="space-y-2.5">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 uppercase mb-1">
                                Tải file mới từ máy tính:
                            </label>
                            <input type="file" 
                                   name="angle_image_3" 
                                   id="angle_image_3_input" 
                                   accept="image/*"
                                   class="block w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-indigo-600 file:text-white hover:file:bg-indigo-700 file:cursor-pointer cursor-pointer border border-slate-300 rounded-xl bg-white">
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 uppercase mb-1">
                                Hoặc dán đường dẫn (URL):
                            </label>
                            <input type="text" 
                                   name="angle_url_3" 
                                   id="angle_url_3_input" 
                                   value="{{ old('angle_url_3', $vehicle->getRawAngleImage(2)) }}" 
                                   placeholder="https://... hoặc images/vehicles/vios/vios_4.jpg"
                                   class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs text-slate-900 font-mono focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition bg-white">
                        </div>

                        <div class="flex items-center justify-between pt-1 text-xs">
                            <button type="button" onclick="setAsPrimaryFromPreview('angle-preview-3', 'angle_url_3_input')" class="font-bold text-blue-600 hover:text-blue-800 transition">
                                Đặt làm ảnh chính ↑
                            </button>
                            @if($vehicle->getRawAngleImage(2))
                                <label class="flex items-center space-x-1.5 text-rose-600 font-semibold cursor-pointer">
                                    <input type="checkbox" name="clear_angle_3" id="clear_angle_3" value="1" class="rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                                    <span>Xóa góc này</span>
                                </label>
                            @endif
                        </div>
                    </div>
                </div>

            </div>

            {{-- 1.2: THƯ VIỆN BỔ SUNG & DANH SÁCH ẢNH KHÁC (TÙY CHỌN NẾU CÓ) --}}
            <details class="group rounded-2xl border border-slate-200 bg-slate-50/50 p-4 transition">
                <summary class="flex items-center justify-between font-bold text-xs text-slate-700 uppercase tracking-wider cursor-pointer list-none select-none">
                    <span class="flex items-center space-x-2">
                        <svg class="w-4 h-4 text-slate-500 group-open:rotate-90 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        <span>Tải thêm ảnh bổ sung khác (Tùy chọn tải thêm nhiều ảnh ngoài 4 ảnh chuẩn)</span>
                    </span>
                    <span class="text-[11px] text-blue-600 font-semibold">Mở rộng ↓</span>
                </summary>

                <div class="mt-4 pt-4 border-t border-slate-200 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        {{-- Upload nhiều file cùng lúc --}}
                        <div class="p-4 rounded-xl bg-white border border-slate-200">
                            <label class="block text-xs font-bold text-slate-800 uppercase mb-1">
                                Tải lên nhiều ảnh từ máy tính:
                            </label>
                            <input type="file" 
                                   name="gallery_images[]" 
                                   id="gallery_files_input" 
                                   multiple 
                                   accept="image/*"
                                   class="block w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-slate-800 file:text-white hover:file:bg-slate-900 file:cursor-pointer cursor-pointer border border-slate-300 rounded-xl bg-white">
                            <div id="gallery-preview-container" class="mt-2.5 flex flex-wrap gap-2"></div>
                        </div>

                        {{-- Thêm bằng danh sách URL --}}
                        <div class="p-4 rounded-xl bg-white border border-slate-200">
                            <label class="block text-xs font-bold text-slate-800 uppercase mb-1">
                                Hoặc dán danh sách URL ảnh (mỗi dòng 1 link):
                            </label>
                            <textarea name="gallery_urls" 
                                      id="gallery_urls_input" 
                                      rows="2" 
                                      placeholder="https://example.com/extra1.jpg&#10;https://example.com/extra2.jpg"
                                      class="w-full rounded-xl border border-slate-300 p-2 text-xs text-slate-900 font-mono focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition bg-white"></textarea>
                        </div>
                    </div>

                    {{-- Danh sách các ảnh đã lưu (ngoài 3 góc đầu) nếu có --}}
                    @if(is_array($vehicle->images) && count($vehicle->images) > 3)
                        <div class="pt-2">
                            <span class="text-xs font-bold text-slate-700 uppercase mb-2 block">Các ảnh bổ sung đã lưu (Tích ô để xóa):</span>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                @foreach(array_slice($vehicle->images, 3) as $extraIdx => $extraImg)
                                    @php
                                        $extraUrl = (str_starts_with($extraImg, 'http') || str_starts_with($extraImg, 'data:')) ? $extraImg : asset($extraImg);
                                    @endphp
                                    <div class="relative rounded-xl overflow-hidden border border-slate-200 bg-white p-1">
                                        <div class="aspect-video bg-slate-100 overflow-hidden rounded-lg">
                                            <img src="{{ $extraUrl }}" class="w-full h-full object-cover">
                                        </div>
                                        <div class="mt-1 flex items-center justify-between px-1">
                                            <span class="text-[10px] text-slate-500 truncate">Ảnh #{{ $extraIdx + 4 }}</span>
                                            <label class="flex items-center space-x-1 text-[10px] text-rose-600 font-semibold cursor-pointer">
                                                <input type="checkbox" name="remove_images[]" value="{{ $extraImg }}" class="rounded text-rose-600 focus:ring-rose-500">
                                                <span>Xóa</span>
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </details>
        </div>

        {{-- KHỐI 2: THÔNG TIN CƠ BẢN & THÔNG SỐ XE --}}
        <div class="rounded-3xl bg-white p-6 sm:p-8 shadow-sm border border-slate-200/80">
            <h2 class="text-lg font-extrabold text-slate-900 mb-6 pb-4 border-b border-slate-100">
                Thông Tin Cơ Bản & Thông Số Kỹ Thuật
            </h2>

            <div class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Tên xe --}}
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Tên xe <span class="text-rose-500">*</span></label>
                        <input type="text" name="name" value="{{ old('name', $vehicle->name) }}" required
                               class="w-full rounded-xl border border-slate-300 px-4 py-3 text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition">
                    </div>

                    {{-- Loại xe --}}
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Loại / Phân khúc xe <span class="text-rose-500">*</span></label>
                        <input type="text" name="type" value="{{ old('type', $vehicle->type) }}" required
                               placeholder="Sedan, SUV 7 chỗ, MPV, Xe điện..."
                               class="w-full rounded-xl border border-slate-300 px-4 py-3 text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Biển số --}}
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Biển số xe <span class="text-rose-500">*</span></label>
                        <input type="text" name="license_plate" value="{{ old('license_plate', $vehicle->license_plate) }}" required
                               class="w-full rounded-xl border border-slate-300 px-4 py-3 font-mono font-semibold uppercase text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition">
                    </div>

                    {{-- Giá thuê / ngày --}}
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Giá thuê / ngày (VNĐ) <span class="text-rose-500">*</span></label>
                        <input type="number" name="price_per_day" value="{{ old('price_per_day', (int)$vehicle->price_per_day) }}" min="0" step="10000" required
                               class="w-full rounded-xl border border-slate-300 px-4 py-3 font-bold text-blue-600 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    {{-- Số chỗ ngồi --}}
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Số chỗ ngồi</label>
                        <input type="number" name="seats" value="{{ old('seats', $vehicle->seats ?? 5) }}" min="2" max="50"
                               class="w-full rounded-xl border border-slate-300 px-4 py-3 text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition">
                    </div>

                    {{-- Hộp số --}}
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Hộp số</label>
                        <select name="transmission" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition">
                            <option value="Tự động" @selected(old('transmission', $vehicle->transmission) === 'Tự động')>Tự động (AT)</option>
                            <option value="Số sàn" @selected(old('transmission', $vehicle->transmission) === 'Số sàn')>Số sàn (MT)</option>
                            <option value="Vô cấp CVT" @selected(old('transmission', $vehicle->transmission) === 'Vô cấp CVT')>Vô cấp (CVT)</option>
                        </select>
                    </div>

                    {{-- Nhiên liệu --}}
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Nhiên liệu</label>
                        <select name="fuel" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition">
                            <option value="Xăng" @selected(old('fuel', $vehicle->fuel) === 'Xăng')>Xăng</option>
                            <option value="Dầu Diesel" @selected(old('fuel', $vehicle->fuel) === 'Dầu Diesel')>Dầu Diesel</option>
                            <option value="Điện" @selected(old('fuel', $vehicle->fuel) === 'Điện')>Điện (EV)</option>
                            <option value="Hybrid" @selected(old('fuel', $vehicle->fuel) === 'Hybrid')>Hybrid</option>
                        </select>
                    </div>
                </div>

                {{-- Tình trạng xe --}}
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Tình trạng xe <span class="text-rose-500">*</span></label>
                    <select name="status" required
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition">
                        <option value="available" @selected(old('status', $vehicle->status) === 'available')>Có sẵn (Sẵn sàng cho thuê)</option>
                        <option value="rented" @selected(old('status', $vehicle->status) === 'rented')>Đang cho thuê</option>
                        <option value="maintenance" @selected(old('status', $vehicle->status) === 'maintenance')>Đang bảo trì kỹ thuật</option>
                    </select>
                </div>

                {{-- Mô tả --}}
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Mô tả & Trang bị tiện nghi</label>
                    <textarea name="description" rows="3" 
                              class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition"
                              placeholder="Xe trang bị camera 360, cảm biến va chạm, màn hình Apple CarPlay, cửa sổ trời...">{{ old('description', $vehicle->description) }}</textarea>
                </div>
            </div>

            <div class="mt-8 flex items-center justify-end space-x-3 pt-6 border-t border-slate-100">
                <a href="{{ route('admin.vehicles.index') }}"
                   class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-700 font-semibold text-sm hover:bg-slate-50 transition">
                    Hủy bỏ
                </a>
                <button type="submit"
                        class="px-7 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white font-extrabold text-sm shadow-md shadow-blue-500/25 transition transform hover:scale-[1.02]">
                    Lưu toàn bộ thay đổi & Cập nhật ảnh
                </button>
            </div>
        </div>
    </form>

</div>

<script>
    // Thiết lập Live Preview cho 1 cặp (file input, url input, preview image)
    function setupImageLivePreview(fileInputId, urlInputId, previewImgId) {
        const fileInput = document.getElementById(fileInputId);
        const urlInput = document.getElementById(urlInputId);
        const previewImg = document.getElementById(previewImgId);

        if (fileInput && previewImg) {
            fileInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(event) {
                        previewImg.src = event.target.result;
                    }
                    reader.readAsDataURL(file);
                }
            });
        }

        if (urlInput && previewImg) {
            urlInput.addEventListener('input', function(e) {
                const val = e.target.value.trim();
                if (val) {
                    previewImg.src = (val.startsWith('http') || val.startsWith('data:')) ? val : ('/' + val.replace(/^\//, ''));
                }
            });
        }
    }

    // Đăng ký Live Preview cho 4 ô ảnh
    setupImageLivePreview('primary_image_input', 'image_url_input', 'main-preview');
    setupImageLivePreview('angle_image_1_input', 'angle_url_1_input', 'angle-preview-1');
    setupImageLivePreview('angle_image_2_input', 'angle_url_2_input', 'angle-preview-2');
    setupImageLivePreview('angle_image_3_input', 'angle_url_3_input', 'angle-preview-3');

    // Chuyển nhanh 1 ảnh góc lên làm ảnh chính
    function setAsPrimaryFromPreview(previewId, inputId) {
        const sourcePreview = document.getElementById(previewId);
        const sourceInput = document.getElementById(inputId);
        const mainInput = document.getElementById('image_url_input');
        const mainPreview = document.getElementById('main-preview');

        if (sourcePreview && mainPreview) {
            mainPreview.src = sourcePreview.src;
        }
        if (sourceInput && sourceInput.value.trim() && mainInput) {
            mainInput.value = sourceInput.value.trim();
        }
        document.getElementById('image-management').scrollIntoView({ behavior: 'smooth' });
    }

    // Xem trước danh sách ảnh phụ bổ sung khi chọn nhiều file
    const galleryFilesInput = document.getElementById('gallery_files_input');
    const galleryPreviewContainer = document.getElementById('gallery-preview-container');

    if (galleryFilesInput && galleryPreviewContainer) {
        galleryFilesInput.addEventListener('change', function(e) {
            galleryPreviewContainer.innerHTML = '';
            Array.from(e.target.files).forEach((file) => {
                const reader = new FileReader();
                reader.onload = function(event) {
                    const imgDiv = document.createElement('div');
                    imgDiv.className = 'w-16 h-12 rounded-lg overflow-hidden border border-slate-300 relative bg-slate-100 shadow-2xs';
                    imgDiv.innerHTML = `<img src="${event.target.result}" class="w-full h-full object-cover">`;
                    galleryPreviewContainer.appendChild(imgDiv);
                }
                reader.readAsDataURL(file);
            });
        });
    }

    // Preset bộ 4 ảnh mẫu theo dòng xe
    const presets = {
        'vios': {
            main: 'images/vehicles/vios/vios_1.jpg',
            angle1: 'images/vehicles/vios/vios_2.jpg',
            angle2: 'images/vehicles/vios/vios_3.jpg',
            angle3: 'images/vehicles/vios/vios_4.jpg'
        },
        'cx5': {
            main: 'images/vehicles/cx5/cx5_1.jpg',
            angle1: 'images/vehicles/cx5/cx5_2.jpg',
            angle2: 'images/vehicles/cx5/cx5_3.jpg',
            angle3: 'images/vehicles/cx5/cx5_4.jpg'
        },
        'tucson': {
            main: 'images/vehicles/tucson/tucson_1.jpg',
            angle1: 'images/vehicles/tucson/tucson_2.jpg',
            angle2: 'images/vehicles/tucson/tucson_3.jpg',
            angle3: 'images/vehicles/tucson/tucson_4.jpg'
        },
        'seltos': {
            main: 'images/vehicles/seltos/seltos_1.jpg',
            angle1: 'images/vehicles/seltos/seltos_2.jpg',
            angle2: 'images/vehicles/seltos/seltos_3.jpg',
            angle3: 'images/vehicles/seltos/seltos_4.jpg'
        },
        'ranger': {
            main: 'images/vehicles/ranger/ranger_1.jpg',
            angle1: 'images/vehicles/ranger/ranger_2.jpg',
            angle2: 'images/vehicles/ranger/ranger_3.jpg',
            angle3: 'images/vehicles/ranger/ranger_4.jpg'
        },
        'vf8': {
            main: 'images/vehicles/vf8/vf8_1.jpg',
            angle1: 'images/vehicles/vf8/vf8_2.jpg',
            angle2: 'images/vehicles/vf8/vf8_3.jpg',
            angle3: 'images/vehicles/vf8/vf8_4.jpg'
        }
    };

    function applyPreset(modelKey) {
        if (!presets[modelKey]) return;
        const p = presets[modelKey];

        // Ảnh chính
        const urlInput = document.getElementById('image_url_input');
        const mainPreview = document.getElementById('main-preview');
        if (urlInput) urlInput.value = p.main;
        if (mainPreview) mainPreview.src = '/' + p.main;

        // Góc 1
        const a1Input = document.getElementById('angle_url_1_input');
        const a1Preview = document.getElementById('angle-preview-1');
        if (a1Input) a1Input.value = p.angle1;
        if (a1Preview) a1Preview.src = '/' + p.angle1;

        // Góc 2
        const a2Input = document.getElementById('angle_url_2_input');
        const a2Preview = document.getElementById('angle-preview-2');
        if (a2Input) a2Input.value = p.angle2;
        if (a2Preview) a2Preview.src = '/' + p.angle2;

        // Góc 3
        const a3Input = document.getElementById('angle_url_3_input');
        const a3Preview = document.getElementById('angle-preview-3');
        if (a3Input) a3Input.value = p.angle3;
        if (a3Preview) a3Preview.src = '/' + p.angle3;

        // Bỏ tích các ô xóa ảnh nếu có
        ['clear_primary_image', 'clear_angle_1', 'clear_angle_2', 'clear_angle_3'].forEach(id => {
            const el = document.getElementById(id);
            if (el) el.checked = false;
        });
    }
</script>
@endsection