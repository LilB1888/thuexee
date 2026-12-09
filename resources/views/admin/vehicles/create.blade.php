@extends('layouts.app')

@section('title', 'Thêm xe mới & Tải ảnh')

@section('content')
<div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 py-8">

    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Thêm xe mới vào hệ thống</h1>
            <p class="text-sm text-slate-500">Nhập thông tin chi tiết xe, thiết lập thông số kỹ thuật và tải lên bộ ảnh xe</p>
        </div>
        <a href="{{ route('admin.vehicles.index') }}" class="px-4 py-2 rounded-xl border border-slate-300 text-slate-600 hover:text-slate-900 font-semibold text-xs transition">
            ← Quay lại danh sách
        </a>
    </div>

    {{-- Chuyển đổi phương thức thêm xe: Nhập form thủ công hoặc Nhập từ file JSON --}}
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4 p-2 bg-slate-100/90 rounded-2xl border border-slate-200">
        <div class="inline-flex rounded-xl bg-white p-1 shadow-2xs border border-slate-200">
            <button type="button" id="tab-btn-manual" onclick="switchCreateMode('manual')" 
                    class="px-4 py-2 rounded-lg text-xs font-bold transition flex items-center space-x-2 bg-blue-600 text-white shadow-xs">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                <span>Nhập form thủ công</span>
            </button>
            <button type="button" id="tab-btn-json" onclick="switchCreateMode('json')" 
                    class="px-4 py-2 rounded-lg text-xs font-bold transition flex items-center space-x-2 text-slate-600 hover:text-slate-900">
                <svg class="w-4 h-4 text-amber-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                <span>Thêm bằng file JSON</span>
                <span class="px-1.5 py-0.5 rounded text-[10px] font-black uppercase tracking-wider bg-amber-100 text-amber-800">Mới</span>
            </button>
        </div>

        <div class="flex items-center space-x-2">
            <a href="{{ route('admin.vehicles.sample-json') }}" 
               class="inline-flex items-center space-x-1.5 px-3.5 py-2 rounded-xl bg-white hover:bg-slate-50 text-slate-700 hover:text-blue-600 border border-slate-200 text-xs font-semibold shadow-2xs transition"
               title="Tải tệp JSON mẫu có sẵn cấu trúc dữ liệu">
                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                <span>Tải file JSON mẫu</span>
            </a>
        </div>
    </div>

    {{-- KHỐI NHẬP BẰNG FILE JSON --}}
    <div id="container-json" class="hidden space-y-8">
        <div class="rounded-3xl bg-white p-6 sm:p-8 shadow-sm border border-slate-200/80">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-4 mb-6 border-b border-slate-100 gap-3">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-lg font-extrabold text-slate-900">Thêm Phương Tiện Bằng Tệp JSON</h2>
                        <p class="text-xs text-slate-500">Tải lên file JSON hoặc dán nội dung để thêm một hoặc hàng loạt xe cùng lúc</p>
                    </div>
                </div>
                <div class="flex items-center space-x-2">
                    <button type="button" onclick="pasteSampleJson()" 
                            class="px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                        Dán dữ liệu mẫu
                    </button>
                    <a href="{{ route('admin.vehicles.sample-json') }}" 
                       class="px-3 py-1.5 rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-bold border border-blue-200 transition">
                        Tải file mẫu (.json)
                    </a>
                </div>
            </div>

            @if($errors->has('json_file'))
                <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs flex items-center space-x-3">
                    <svg class="w-5 h-5 text-rose-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ $errors->first('json_file') }}</span>
                </div>
            @endif

            <form action="{{ route('admin.vehicles.import-json') }}" method="POST" enctype="multipart/form-data" id="json-import-form" class="space-y-6">
                @csrf

                {{-- Khu vực Drag & Drop Upload File --}}
                <div class="border-2 border-dashed border-slate-300 hover:border-blue-500 bg-slate-50/60 rounded-2xl p-6 text-center transition cursor-pointer relative" id="drop-zone">
                    <input type="file" name="json_file" id="json_file_input" accept=".json,application/json,text/plain"
                           class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                    <div class="flex flex-col items-center justify-center space-y-2 pointer-events-none">
                        <div class="w-12 h-12 rounded-2xl bg-white shadow-sm border border-slate-200 flex items-center justify-center text-blue-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/>
                            </svg>
                        </div>
                        <div class="text-sm font-bold text-slate-800" id="file-chosen-label">
                            Kéo thả file <span class="text-blue-600 font-extrabold">.json</span> vào đây, hoặc <span class="text-blue-600 underline font-extrabold">bấm để chọn file</span>
                        </div>
                        <p class="text-xs text-slate-400">Hỗ trợ tệp JSON chứa mảng nhiều xe hoặc 1 xe đơn lẻ (Tối đa 10MB)</p>
                    </div>
                </div>

                {{-- Hoặc dán trực tiếp JSON vào textarea --}}
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label for="json_content_textarea" class="text-xs font-bold text-slate-700 uppercase tracking-wider flex items-center space-x-1.5">
                            <span>Hoặc dán trực tiếp nội dung JSON:</span>
                        </label>
                        <button type="button" onclick="formatJsonTextarea()" class="text-xs text-blue-600 hover:text-blue-700 font-semibold">
                            Tự động định dạng (Format JSON)
                        </button>
                    </div>
                    <textarea name="json_content" id="json_content_textarea" rows="7" 
                              placeholder='[
  {
    "name": "Mercedes C300 AMG 2024",
    "type": "Sedan 5 chỗ",
    "license_plate": "51K-988.66",
    "price_per_day": 1500000,
    "seats": 5,
    "transmission": "Tự động",
    "fuel": "Xăng",
    "description": "Bản thể thao AMG...",
    "image_url": "https://..."
  }
]'
                              class="w-full rounded-2xl border border-slate-300 p-4 font-mono text-xs text-slate-800 bg-slate-50 focus:bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition"></textarea>
                </div>

                {{-- Tùy chọn trùng lặp biển số --}}
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80">
                    <span class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">
                        Xử lý khi phát hiện biển số xe đã tồn tại trong hệ thống:
                    </span>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                        <label class="flex items-center space-x-2.5 p-3 rounded-xl bg-white border border-slate-200 cursor-pointer hover:border-blue-400 transition">
                            <input type="radio" name="on_duplicate" value="skip" checked class="text-blue-600 focus:ring-blue-500">
                            <div>
                                <span class="font-bold text-slate-800 block">Bỏ qua (Khuyên dùng)</span>
                                <span class="text-slate-500 text-[11px] block">Giữ nguyên xe cũ, chỉ thêm những xe mới chưa có trong hệ thống</span>
                            </div>
                        </label>
                        <label class="flex items-center space-x-2.5 p-3 rounded-xl bg-white border border-slate-200 cursor-pointer hover:border-blue-400 transition">
                            <input type="radio" name="on_duplicate" value="update" class="text-blue-600 focus:ring-blue-500">
                            <div>
                                <span class="font-bold text-slate-800 block">Cập nhật / Ghi đè</span>
                                <span class="text-slate-500 text-[11px] block">Cập nhật thông tin giá, loại xe, mô tả... theo dữ liệu mới trong file JSON</span>
                            </div>
                        </label>
                    </div>
                </div>

                {{-- Khu vực Xem trước kết quả (Live Preview) khi parse được JSON --}}
                <div id="json-preview-box" class="hidden rounded-2xl border border-blue-200 bg-blue-50/40 p-5 space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-extrabold text-blue-900 flex items-center space-x-1.5">
                            <svg class="w-4 h-4 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            <span id="json-preview-count">Đã phát hiện 0 xe hợp lệ trong tệp:</span>
                        </span>
                        <button type="button" id="btn-fill-first-to-form" onclick="fillFirstJsonToManualForm()" 
                                class="hidden text-xs font-bold text-blue-600 hover:text-blue-700 bg-white px-3 py-1.5 rounded-lg border border-blue-200 shadow-2xs">
                            👉 Tự điền xe này vào Form thủ công
                        </button>
                    </div>
                    <div class="overflow-x-auto max-h-60 rounded-xl bg-white border border-slate-200 shadow-2xs">
                        <table class="w-full text-left text-xs text-slate-600" id="json-preview-table">
                            <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200 sticky top-0">
                                <tr>
                                    <th class="p-2.5">STT</th>
                                    <th class="p-2.5">Tên xe</th>
                                    <th class="p-2.5">Biển số</th>
                                    <th class="p-2.5">Phân khúc</th>
                                    <th class="p-2.5">Giá / ngày</th>
                                    <th class="p-2.5">Chỗ / Hộp số</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100" id="json-preview-tbody">
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Nút hành động --}}
                <div class="flex items-center justify-end space-x-3 pt-4 border-t border-slate-100">
                    <button type="button" onclick="switchCreateMode('manual')"
                            class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-700 font-semibold text-xs hover:bg-slate-50 transition">
                        Quay lại form thủ công
                    </button>
                    <button type="submit" id="btn-submit-json-import"
                            class="px-7 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white font-extrabold text-sm shadow-md shadow-blue-500/25 transition transform hover:scale-[1.02] flex items-center space-x-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                        <span>Nhập xe vào hệ thống</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- KHỐI NHẬP FORM THỦ CÔNG --}}
    <div id="container-manual">
        <form action="{{ route('admin.vehicles.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf

            {{-- KHỐI 1: TẢI HÌNH ẢNH XE (BỘ 4 ẢNH CHUẨN) --}}
            <div class="rounded-3xl bg-white p-6 sm:p-8 shadow-sm border border-slate-200/80">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-4 mb-6 border-b border-slate-100 gap-3">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-lg font-extrabold text-slate-900">Hình Ảnh Xe & Album Đa Góc Chụp (1 Ảnh Chính + 3 Ảnh Phụ)</h2>
                            <p class="text-xs text-slate-500">Tải ảnh đại diện chính và 3 góc chụp thực tế (Xéo trước, Xéo sau, Đuôi xe / Nội thất)</p>
                        </div>
                    </div>
                    <span class="text-xs text-blue-600 font-bold bg-blue-50 px-3 py-1 rounded-full border border-blue-200">
                        Hỗ trợ JPG, PNG, WEBP (Tối đa 5MB)
                    </span>
                </div>

                {{-- 1.0: Bộ chọn nhanh ảnh mẫu có sẵn (Quick Presets) --}}
                <div class="mb-8 p-4 rounded-2xl bg-slate-50 border border-slate-200/80">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-3">
                        <span class="text-xs font-bold text-slate-800 uppercase tracking-wider flex items-center space-x-1.5">
                            <svg class="w-4 h-4 text-amber-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            <span>Hoặc chọn nhanh bộ 4 ảnh mẫu theo dòng xe:</span>
                        </span>
                        <div class="flex items-center space-x-2">
                            <button type="button" onclick="triggerJsonAutoFill()" 
                                    class="px-2.5 py-1 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 text-xs font-bold transition flex items-center space-x-1 shadow-2xs">
                                <svg class="w-3.5 h-3.5 text-amber-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                                <span>Tự điền từ file JSON</span>
                            </button>
                        </div>
                    </div>
                    <span class="text-[11px] text-slate-400">Tự động điền tên, phân khúc và đủ 4 ảnh góc chuẩn</span>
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

            {{-- 1.1: LƯỚI 4 THẺ ẢNH XE CHUẨN --}}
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
                             src="https://images.unsplash.com/photo-1552519507-da3b142c6e3d?auto=format&fit=crop&w=800&q=80" 
                             alt="Ảnh đại diện chính" 
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        <span class="absolute top-2 left-2 px-2 py-0.5 rounded text-[10px] font-extrabold uppercase bg-slate-900/80 text-white backdrop-blur-xs">
                            Ảnh bìa chính
                        </span>
                    </div>

                    {{-- Controls --}}
                    <div class="space-y-2.5">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 uppercase mb-1">
                                Tải file từ máy tính:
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
                                   value="{{ old('image_url') }}" 
                                   placeholder="https://... hoặc images/vehicles/vios/vios_1.jpg"
                                   class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs text-slate-900 font-mono focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition bg-white">
                        </div>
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
                             src="https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=800&q=80" 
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
                                Tải file từ máy tính:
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
                                   value="{{ old('angle_url_1') }}" 
                                   placeholder="https://... hoặc images/vehicles/vios/vios_2.jpg"
                                   class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs text-slate-900 font-mono focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition bg-white">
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
                             src="https://images.unsplash.com/photo-1542282088-72c9c27ed0cd?auto=format&fit=crop&w=800&q=80" 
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
                                Tải file từ máy tính:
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
                                   value="{{ old('angle_url_2') }}" 
                                   placeholder="https://... hoặc images/vehicles/vios/vios_3.jpg"
                                   class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs text-slate-900 font-mono focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition bg-white">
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
                             src="https://images.unsplash.com/photo-1549399542-7e3f8b79c341?auto=format&fit=crop&w=800&q=80" 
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
                                Tải file từ máy tính:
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
                                   value="{{ old('angle_url_3') }}" 
                                   placeholder="https://... hoặc images/vehicles/vios/vios_4.jpg"
                                   class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs text-slate-900 font-mono focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition bg-white">
                        </div>
                    </div>
                </div>

            </div>

            {{-- 1.2: THƯ VIỆN BỔ SUNG (TÙY CHỌN NẾU MUỐN NHIỀU HƠN 4 ẢNH) --}}
            <details class="group rounded-2xl border border-slate-200 bg-slate-50/50 p-4 transition">
                <summary class="flex items-center justify-between font-bold text-xs text-slate-700 uppercase tracking-wider cursor-pointer list-none select-none">
                    <span class="flex items-center space-x-2">
                        <svg class="w-4 h-4 text-slate-500 group-open:rotate-90 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        <span>Tải thêm ảnh bổ sung khác (Tùy chọn tải thêm nhiều ảnh ngoài 4 ảnh chuẩn)</span>
                    </span>
                    <span class="text-[11px] text-blue-600 font-semibold">Mở rộng ↓</span>
                </summary>

                <div class="mt-4 pt-4 border-t border-slate-200">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <input type="file" 
                                   name="gallery_images[]" 
                                   id="gallery_files_input" 
                                   multiple 
                                   accept="image/*"
                                   class="block w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-slate-800 file:text-white hover:file:bg-slate-900 file:cursor-pointer cursor-pointer border border-slate-300 rounded-xl bg-white">
                            <div id="gallery-preview-container" class="mt-2.5 flex flex-wrap gap-2"></div>
                        </div>
                        <div>
                            <textarea name="gallery_urls" 
                                      id="gallery_urls_input" 
                                      rows="2" 
                                      placeholder="Hoặc dán URL các ảnh phụ bổ sung (mỗi link 1 dòng)"
                                      class="w-full rounded-xl border border-slate-300 p-2 text-xs text-slate-900 font-mono focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition bg-white"></textarea>
                        </div>
                    </div>
                </div>
            </details>
        </div>

        {{-- KHỐI 2: THÔNG TIN CHI TIẾT & THÔNG SỐ XE --}}
        <div class="rounded-3xl bg-white p-6 sm:p-8 shadow-sm border border-slate-200/80">
            <h2 class="text-lg font-extrabold text-slate-900 mb-6 pb-4 border-b border-slate-100">
                Thông Tin Xe & Thông Số Kỹ Thuật
            </h2>

            <div class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Tên xe --}}
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Tên xe <span class="text-rose-500">*</span></label>
                        <input type="text" name="name" id="name_input" value="{{ old('name') }}" required
                               class="w-full rounded-xl border border-slate-300 px-4 py-3 text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition"
                               placeholder="Ví dụ: Toyota Vios 1.5G 2024">
                    </div>

                    {{-- Loại xe --}}
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Loại / Phân khúc xe <span class="text-rose-500">*</span></label>
                        <input type="text" name="type" id="type_input" value="{{ old('type') }}" required
                               placeholder="Ví dụ: Sedan 4 chỗ, SUV 7 chỗ, Xe điện..."
                               class="w-full rounded-xl border border-slate-300 px-4 py-3 text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Biển số --}}
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Biển số xe <span class="text-rose-500">*</span></label>
                        <input type="text" name="license_plate" value="{{ old('license_plate') }}" required
                               class="w-full rounded-xl border border-slate-300 px-4 py-3 font-mono font-semibold uppercase text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition"
                               placeholder="51H-988.66">
                    </div>

                    {{-- Giá thuê / ngày --}}
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Giá thuê / ngày (VNĐ) <span class="text-rose-500">*</span></label>
                        <input type="number" name="price_per_day" value="{{ old('price_per_day', 600000) }}" min="0" step="10000" required
                               class="w-full rounded-xl border border-slate-300 px-4 py-3 font-bold text-blue-600 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition"
                               placeholder="600000">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    {{-- Số chỗ ngồi --}}
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Số chỗ ngồi</label>
                        <input type="number" name="seats" value="{{ old('seats', 5) }}" min="2" max="50"
                               class="w-full rounded-xl border border-slate-300 px-4 py-3 text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition">
                    </div>

                    {{-- Hộp số --}}
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Hộp số</label>
                        <select name="transmission" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition">
                            <option value="Tự động" @selected(old('transmission') === 'Tự động')>Tự động (AT)</option>
                            <option value="Số sàn" @selected(old('transmission') === 'Số sàn')>Số sàn (MT)</option>
                            <option value="Vô cấp CVT" @selected(old('transmission') === 'Vô cấp CVT')>Vô cấp (CVT)</option>
                        </select>
                    </div>

                    {{-- Nhiên liệu --}}
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Nhiên liệu</label>
                        <select name="fuel" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition">
                            <option value="Xăng" @selected(old('fuel') === 'Xăng')>Xăng</option>
                            <option value="Dầu Diesel" @selected(old('fuel') === 'Dầu Diesel')>Dầu Diesel</option>
                            <option value="Điện" @selected(old('fuel') === 'Điện')>Điện (EV)</option>
                            <option value="Hybrid" @selected(old('fuel') === 'Hybrid')>Hybrid</option>
                        </select>
                    </div>
                </div>

                {{-- Tình trạng ban đầu --}}
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Tình trạng xe <span class="text-rose-500">*</span></label>
                    <select name="status" required
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition">
                        <option value="available" @selected(old('status') === 'available')>Có sẵn (Sẵn sàng cho thuê)</option>
                        <option value="rented" @selected(old('status') === 'rented')>Đang cho thuê</option>
                        <option value="maintenance" @selected(old('status') === 'maintenance')>Đang bảo trì kỹ thuật</option>
                    </select>
                </div>

                {{-- Mô tả --}}
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Mô tả & Trang bị tiện nghi</label>
                    <textarea name="description" rows="3" 
                              class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition"
                              placeholder="Xe trang bị camera 360, cảm biến va chạm, màn hình Apple CarPlay, cửa sổ trời...">{{ old('description') }}</textarea>
                </div>
            </div>

            <div class="mt-8 flex items-center justify-end space-x-3 pt-6 border-t border-slate-100">
                <a href="{{ route('admin.vehicles.index') }}"
                   class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-700 font-semibold text-sm hover:bg-slate-50 transition">
                    Hủy bỏ
                </a>
                <button type="submit"
                        class="px-7 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white font-extrabold text-sm shadow-md shadow-blue-500/25 transition transform hover:scale-[1.02]">
                    Lưu thông tin xe & Hoàn tất
                </button>
            </div>
        </div>
    </form>
    </div>

</div>

<script>
    // Sample JSON data for direct pasting or testing
    const sampleVehiclesJson = [
        {
            "name": "Mercedes-Benz C300 AMG 2024",
            "type": "Sedan 5 chỗ",
            "license_plate": "51K-988.66",
            "price_per_day": 1500000,
            "seats": 5,
            "transmission": "Tự động",
            "fuel": "Xăng",
            "status": "available",
            "description": "Xe cao cấp bản AMG thể thao, nội thất da Nappa, dàn loa Burmester, cửa sổ trời panorama, gói an toàn Driving Assistance.",
            "image_url": "https://images.unsplash.com/photo-1617788138017-80ad40651399?auto=format&fit=crop&w=800&q=80",
            "images": [
                "https://images.unsplash.com/photo-1552519507-da3b142c6e3d?auto=format&fit=crop&w=800&q=80",
                "https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=800&q=80",
                "https://images.unsplash.com/photo-1542282088-72c9c27ed0cd?auto=format&fit=crop&w=800&q=80"
            ]
        },
        {
            "name": "VinFast VF8 Plus 2024",
            "type": "SUV 5 chỗ",
            "license_plate": "51K-678.90",
            "price_per_day": 1200000,
            "seats": 5,
            "transmission": "Tự động",
            "fuel": "Điện",
            "status": "available",
            "description": "SUV điện thông minh 402 mã lực, phạm vi 471 km/lần sạc, trợ lý ảo ViVi, hệ thống an toàn nâng cao ADAS cấp độ 2.",
            "image_url": "https://images.unsplash.com/photo-1549399542-7e3f8b79c341?auto=format&fit=crop&w=800&q=80",
            "images": [
                "https://images.unsplash.com/photo-1552519507-da3b142c6e3d?auto=format&fit=crop&w=800&q=80",
                "https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=800&q=80"
            ]
        }
    ];

    window.parsedJsonVehicles = [];

    // Switch between manual form & JSON file import
    function switchCreateMode(mode) {
        const manualContainer = document.getElementById('container-manual');
        const jsonContainer = document.getElementById('container-json');
        const btnManual = document.getElementById('tab-btn-manual');
        const btnJson = document.getElementById('tab-btn-json');

        if (mode === 'json') {
            manualContainer.classList.add('hidden');
            jsonContainer.classList.remove('hidden');

            btnManual.className = "px-4 py-2 rounded-lg text-xs font-bold transition flex items-center space-x-2 text-slate-600 hover:text-slate-900";
            btnJson.className = "px-4 py-2 rounded-lg text-xs font-bold transition flex items-center space-x-2 bg-blue-600 text-white shadow-xs";

            const url = new URL(window.location);
            url.searchParams.set('mode', 'json');
            window.history.replaceState({}, '', url);
        } else {
            manualContainer.classList.remove('hidden');
            jsonContainer.classList.add('hidden');

            btnManual.className = "px-4 py-2 rounded-lg text-xs font-bold transition flex items-center space-x-2 bg-blue-600 text-white shadow-xs";
            btnJson.className = "px-4 py-2 rounded-lg text-xs font-bold transition flex items-center space-x-2 text-slate-600 hover:text-slate-900";

            const url = new URL(window.location);
            url.searchParams.delete('mode');
            window.history.replaceState({}, '', url);
        }
    }

    // Trigger JSON auto-fill from manual mode
    function triggerJsonAutoFill() {
        switchCreateMode('json');
        const dropZone = document.getElementById('drop-zone');
        if (dropZone) {
            dropZone.scrollIntoView({ behavior: 'smooth', block: 'center' });
            dropZone.classList.add('ring-4', 'ring-blue-300');
            setTimeout(() => dropZone.classList.remove('ring-4', 'ring-blue-300'), 1500);
        }
    }

    // Paste sample JSON into textarea
    function pasteSampleJson() {
        const textarea = document.getElementById('json_content_textarea');
        if (textarea) {
            textarea.value = JSON.stringify(sampleVehiclesJson, null, 2);
            parseAndRenderJsonPreview(textarea.value);
        }
    }

    // Format JSON in textarea
    function formatJsonTextarea() {
        const textarea = document.getElementById('json_content_textarea');
        if (textarea && textarea.value.trim()) {
            try {
                const parsed = JSON.parse(textarea.value);
                textarea.value = JSON.stringify(parsed, null, 2);
                parseAndRenderJsonPreview(textarea.value);
            } catch (e) {
                alert('Nội dung trong ô không phải là JSON hợp lệ: ' + e.message);
            }
        }
    }

    // Parse raw JSON and render preview
    function parseAndRenderJsonPreview(rawStr) {
        const previewBox = document.getElementById('json-preview-box');
        const countSpan = document.getElementById('json-preview-count');
        const tbody = document.getElementById('json-preview-tbody');
        const fillBtn = document.getElementById('btn-fill-first-to-form');

        if (!rawStr || !rawStr.trim()) {
            if (previewBox) previewBox.classList.add('hidden');
            window.parsedJsonVehicles = [];
            return;
        }

        try {
            let data = JSON.parse(rawStr);
            if (data.vehicles && Array.isArray(data.vehicles)) {
                data = data.vehicles;
            } else if (data.data && Array.isArray(data.data)) {
                data = data.data;
            } else if (!Array.isArray(data) && typeof data === 'object') {
                data = [data];
            }

            if (!Array.isArray(data) || data.length === 0) {
                if (previewBox) previewBox.classList.add('hidden');
                return;
            }

            window.parsedJsonVehicles = data;

            if (previewBox && countSpan && tbody) {
                previewBox.classList.remove('hidden');
                countSpan.textContent = `✓ Đã phát hiện ${data.length} xe trong tệp JSON:`;
                tbody.innerHTML = '';

                data.forEach((car, idx) => {
                    const tr = document.createElement('tr');
                    tr.className = "hover:bg-slate-50 transition";
                    const priceFormatted = car.price_per_day ? Number(car.price_per_day).toLocaleString('vi-VN') + ' đ' : 'Chưa đặt';
                    tr.innerHTML = `
                        <td class="p-2.5 font-bold text-slate-400">${idx + 1}</td>
                        <td class="p-2.5 font-bold text-slate-900">${car.name || '<span class="text-rose-500">Chưa có tên</span>'}</td>
                        <td class="p-2.5 font-mono font-semibold text-blue-600">${car.license_plate || '<span class="text-rose-500">Thiếu biển số</span>'}</td>
                        <td class="p-2.5 text-slate-700">${car.type || 'Sedan'}</td>
                        <td class="p-2.5 font-bold text-emerald-600">${priceFormatted}</td>
                        <td class="p-2.5 text-slate-500">${car.seats || 5} chỗ • ${car.transmission || 'Tự động'}</td>
                    `;
                    tbody.appendChild(tr);
                });

                if (fillBtn) {
                    fillBtn.classList.remove('hidden');
                }
            }
        } catch (err) {
            // Invalid JSON during typing - keep preview hidden
            if (previewBox) previewBox.classList.add('hidden');
        }
    }

    // Auto fill first vehicle from JSON into manual form
    function fillFirstJsonToManualForm() {
        if (!window.parsedJsonVehicles || window.parsedJsonVehicles.length === 0) {
            alert('Chưa có dữ liệu xe để điền!');
            return;
        }

        const car = window.parsedJsonVehicles[0];

        // Fill fields
        if (car.name) {
            const el = document.getElementById('name_input');
            if (el) el.value = car.name;
        }
        if (car.type) {
            const el = document.getElementById('type_input');
            if (el) el.value = car.type;
        }
        if (car.license_plate) {
            const el = document.querySelector('input[name="license_plate"]');
            if (el) el.value = car.license_plate;
        }
        if (car.price_per_day) {
            const el = document.querySelector('input[name="price_per_day"]');
            if (el) el.value = car.price_per_day;
        }
        if (car.seats) {
            const el = document.querySelector('input[name="seats"]');
            if (el) el.value = car.seats;
        }
        if (car.transmission) {
            const el = document.querySelector('select[name="transmission"]');
            if (el) el.value = car.transmission;
        }
        if (car.fuel) {
            const el = document.querySelector('select[name="fuel"]');
            if (el) el.value = car.fuel;
        }
        if (car.status) {
            const el = document.querySelector('select[name="status"]');
            if (el) el.value = car.status;
        }
        if (car.description) {
            const el = document.querySelector('textarea[name="description"]');
            if (el) el.value = car.description;
        }

        // Fill images
        if (car.image_url) {
            const urlInput = document.getElementById('image_url_input');
            const preview = document.getElementById('main-preview');
            if (urlInput) urlInput.value = car.image_url;
            if (preview) preview.src = (car.image_url.startsWith('http') || car.image_url.startsWith('data:')) ? car.image_url : ('/' + car.image_url.replace(/^\//, ''));
        }

        const angles = [
            car.angle_url_1 || (car.images && car.images[0]),
            car.angle_url_2 || (car.images && car.images[1]),
            car.angle_url_3 || (car.images && car.images[2])
        ];

        angles.forEach((url, i) => {
            const slotNum = i + 1;
            if (url) {
                const urlInput = document.getElementById('angle_url_' + slotNum + '_input');
                const preview = document.getElementById('angle-preview-' + slotNum);
                if (urlInput) urlInput.value = url;
                if (preview) preview.src = (url.startsWith('http') || url.startsWith('data:')) ? url : ('/' + url.replace(/^\//, ''));
            }
        });

        // Switch back to manual form
        switchCreateMode('manual');

        // Notification alert
        alert(`Đã tự động điền thông tin xe "${car.name}" vào form chi tiết! Bạn có thể xem lại hoặc tùy chỉnh trước khi lưu.`);
    }

    // Attach listeners for JSON file input & dropzone
    const jsonFileInput = document.getElementById('json_file_input');
    const fileLabel = document.getElementById('file-chosen-label');
    const jsonTextarea = document.getElementById('json_content_textarea');

    if (jsonFileInput) {
        jsonFileInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                if (fileLabel) {
                    fileLabel.innerHTML = `Đã chọn: <span class="text-blue-600 font-bold">${file.name}</span> (${(file.size / 1024).toFixed(1)} KB)`;
                }
                const reader = new FileReader();
                reader.onload = function(evt) {
                    const content = evt.target.result;
                    if (jsonTextarea) {
                        jsonTextarea.value = content;
                    }
                    parseAndRenderJsonPreview(content);
                };
                reader.readAsText(file);
            }
        });
    }

    if (jsonTextarea) {
        let debounceTimer;
        jsonTextarea.addEventListener('input', function() {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(() => {
                parseAndRenderJsonPreview(jsonTextarea.value);
            }, 300);
        });
    }

    // Auto activate JSON mode if URL parameter has ?mode=json or validation errors on json_file
    document.addEventListener('DOMContentLoaded', function() {
        const urlParams = new URLSearchParams(window.location.search);
        const hasJsonError = {{ $errors->has('json_file') ? 'true' : 'false' }};
        if (urlParams.get('mode') === 'json' || hasJsonError) {
            switchCreateMode('json');
        }
    });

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
            name: 'Toyota Vios 1.5G 2024',
            type: 'Sedan 4-5 chỗ',
            main: 'images/vehicles/vios/vios_1.jpg',
            angle1: 'images/vehicles/vios/vios_2.jpg',
            angle2: 'images/vehicles/vios/vios_3.jpg',
            angle3: 'images/vehicles/vios/vios_4.jpg'
        },
        'cx5': {
            name: 'Mazda CX-5 2.0 Premium 2024',
            type: 'SUV Gầm cao 5 chỗ',
            main: 'images/vehicles/cx5/cx5_1.jpg',
            angle1: 'images/vehicles/cx5/cx5_2.jpg',
            angle2: 'images/vehicles/cx5/cx5_3.jpg',
            angle3: 'images/vehicles/cx5/cx5_4.jpg'
        },
        'tucson': {
            name: 'Hyundai Tucson 2.0 Đặc Biệt 2024',
            type: 'SUV Crossover 5 chỗ',
            main: 'images/vehicles/tucson/tucson_1.jpg',
            angle1: 'images/vehicles/tucson/tucson_2.jpg',
            angle2: 'images/vehicles/tucson/tucson_3.jpg',
            angle3: 'images/vehicles/tucson/tucson_4.jpg'
        },
        'seltos': {
            name: 'KIA Seltos 1.4 Turbo Premium 2024',
            type: 'SUV Đô thị 5 chỗ',
            main: 'images/vehicles/seltos/seltos_1.jpg',
            angle1: 'images/vehicles/seltos/seltos_2.jpg',
            angle2: 'images/vehicles/seltos/seltos_3.jpg',
            angle3: 'images/vehicles/seltos/seltos_4.jpg'
        },
        'ranger': {
            name: 'Ford Ranger Wildtrak 2.0 Bi-Turbo 2024',
            type: 'Bán tải Pick-up 5 chỗ',
            main: 'images/vehicles/ranger/ranger_1.jpg',
            angle1: 'images/vehicles/ranger/ranger_2.jpg',
            angle2: 'images/vehicles/ranger/ranger_3.jpg',
            angle3: 'images/vehicles/ranger/ranger_4.jpg'
        },
        'vf8': {
            name: 'VinFast VF8 Plus 2024',
            type: 'Xe điện thông minh D-SUV',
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

        // Tự động điền tên xe và loại xe nếu đang trống
        const nameInput = document.getElementById('name_input');
        if (nameInput && !nameInput.value) {
            nameInput.value = p.name;
        }
        const typeInput = document.getElementById('type_input');
        if (typeInput && !typeInput.value) {
            typeInput.value = p.type;
        }
    }
</script>
@endsection