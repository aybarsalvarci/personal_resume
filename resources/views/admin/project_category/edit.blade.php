@extends('admin.layouts.master')

@section('title', 'Kategoriyi Düzenle: ' . $category->name)

@push('css')
    <style>
        .input-group-text { min-width: 45px; justify-content: center; }
        .form-control:focus { background-color: #32374a; color: #fff; border-color: #3498db; box-shadow: none; }
        .invalid-feedback-custom { color: #e74c3c; font-size: 0.85rem; margin-top: 5px; display: block; }
    </style>
@endpush

@section('breadcrumb-title', 'Kategoriyi Düzenle')
@section('breadcrumb-links')
    <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{route('admin.project-categories.index')}}">Kategoriler</a></li>
    <li class="breadcrumb-item active">Düzenle</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <form action="{{ route('admin.project-categories.update', $category->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="card shadow-lg" style="background-color: #1a1e2b; border: 1px solid #2d3244; border-radius: 12px;">
                    <div class="card-header border-0" style="background-color: rgba(255,255,255,0.03); padding: 1.5rem;">
                        <h3 class="card-title text-white font-weight-bold">
                            <i class="fas fa-edit mr-2 text-warning"></i> Kategori Düzenle: {{ $category->name }}
                        </h3>
                    </div>

                    <div class="card-body p-4">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-4">
                                    <label class="text-white-50 small text-uppercase mb-2" style="letter-spacing: 1px;">Kategori Adı</label>
                                    <input type="text" name="name" id="name"
                                           class="form-control border-secondary text-white @error('name') is-invalid @enderror"
                                           style="background-color: #2d3244; border-radius: 8px; padding: 12px;"
                                           required value="{{ old('name', $category->name) }}">
                                    @error('name') <div class="invalid-feedback-custom"><span>{{ $message }}</span></div> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-4">
                                    <label class="text-white-50 small text-uppercase mb-2" style="letter-spacing: 1px;">Slug (URL)</label>
                                    <input type="text" name="slug" id="slug"
                                           class="form-control border-secondary text-white @error('slug') is-invalid @enderror"
                                           style="background-color: #2d3244; border-radius: 8px; padding: 12px;"
                                           value="{{ old('slug', $category->slug) }}">
                                    @error('slug') <div class="invalid-feedback-custom"><span>{{ $message }}</span></div> @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-4">
                                    <label class="text-white-50 small text-uppercase mb-2" style="letter-spacing: 1px;">İkon (FontAwesome)</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text border-secondary text-primary" style="background-color: #3f475e;">
                                                <i id="icon-preview" class="{{ $category->icon ?? 'fas fa-tag' }}"></i>
                                            </span>
                                        </div>
                                        <input type="text" name="icon" id="icon-input"
                                               class="form-control border-secondary text-white @error('icon') is-invalid @enderror"
                                               style="background-color: #2d3244;" value="{{ old('icon', $category->icon) }}">
                                    </div>
                                    <small class="text-muted">Örn: <code>fas fa-laptop-code</code></small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-4">
                                    <label class="text-white-50 small text-uppercase mb-2" style="letter-spacing: 1px;">Görüntüleme Sırası</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text border-secondary text-white-50" style="background-color: #3f475e;"><i class="fas fa-sort-numeric-down"></i></span>
                                        </div>
                                        <input type="number" name="order"
                                               class="form-control border-secondary text-white @error('order') is-invalid @enderror"
                                               style="background-color: #2d3244;" value="{{ old('order', $category->order) }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer border-0 p-4" style="background-color: #161a25; border-top: 1px solid #2d3244 !important;">
                        <div class="d-flex justify-content-end align-items-center">
                            <a href="{{ route('admin.project-categories.index') }}" class="btn btn-link text-muted mr-3">Vazgeç</a>
                            <button type="submit" class="btn btn-warning px-5 shadow-lg rounded-pill font-weight-bold text-dark">
                                <i class="fas fa-sync-alt mr-2"></i> Değişiklikleri Kaydet
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('js')
    <script>
        $(document).ready(function () {
            // Slug Oluşturucu (Eğer kullanıcı manuel değiştirmek istemezse diye bırakıldı)
            function convertToSlug(text) {
                const trMap = {'ç':'c','Ç':'C','ğ':'g','Ğ':'G','ş':'s','Ş':'S','ü':'u','Ü':'U','ı':'i','İ':'I','ö':'o','Ö':'O'};
                for (let key in trMap) { text = text.replace(new RegExp(key, 'g'), trMap[key]); }
                return text.toLowerCase().replace(/[^-a-zA-Z0-9\s]+/g, '').replace(/\s+/g, '-').replace(/-+/g, '-').trim();
            }

            // İsim değişince slug da değişsin (Opsiyonel: Eğer slug sabit kalsın isterseniz bu kısmı silebilirsiniz)
            $('#name').on('keyup', function() {
                if($('#slug').val() === convertToSlug("{{ $category->name }}") || $('#slug').val() === "") {
                    $('#slug').val(convertToSlug($(this).val()));
                }
            });

            // İkon Önizleme
            function updateIconPreview() {
                const iconInput = $('#icon-input').val().trim();
                $('#icon-preview').attr('class', iconInput || 'fas fa-tag');
            }
            $('#icon-input').on('keyup input', updateIconPreview);
        });
    </script>
@endpush
