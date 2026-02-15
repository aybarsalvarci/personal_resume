@extends('admin.layouts.master')

@section('title', 'Proje Kategorileri')

@push('css')
@endpush

@section('breadcrumb-title', 'Kategoriler')
@section('breadcrumb-links')
    <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Dashboard</a></li>
    <li class="breadcrumb-item active">Kategoriler</li>
@endsection

@section('content')

    <div class="row">
        <div class="col-12">
            <div class="card shadow-lg"
                 style="background-color: #1a1e2b; border: 1px solid #2d3244; border-radius: 12px; overflow: hidden;">
                <div class="card-header border-0" style="background-color: rgba(255,255,255,0.03); padding: 1.25rem;">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="card-title text-white font-weight-bold mb-0" style="font-size: 1.1rem;">
                            <i class="fas fa-tags mr-2 text-primary"></i> Kategori Listesi
                        </h3>

                        <div class="card-tools d-flex">
                            <form action="{{ route('admin.project-categories.index') }}" method="GET" class="mr-3">
                                <div class="input-group input-group-sm" style="width: 250px;">
                                    <input type="text" name="search" class="form-control border-secondary text-white"
                                           placeholder="Kategori adı veya slug ara..."
                                           value="{{ request('search') }}"
                                           style="background-color: #2d3244; border-radius: 20px 0 0 20px; padding-left: 15px;">
                                    <div class="input-group-append">
                                        <button type="submit" class="btn btn-secondary border-secondary"
                                                style="background-color: #3f475e; border-radius: 0 20px 20px 0;">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>

                            <a href="{{ route('admin.project-categories.create') }}"
                               class="btn btn-primary btn-sm rounded-pill px-3 shadow-sm d-flex align-items-center">
                                <i class="fas fa-plus-circle mr-1"></i> Yeni Kategori Ekle
                            </a>
                        </div>
                    </div>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0" style="color: #cbd5e0;">
                            <thead style="background-color: rgba(0,0,0,0.2); text-transform: uppercase; font-size: 0.75rem; letter-spacing: 1px;">
                            <tr>
                                <th class="border-0 px-4" style="width: 80px;">Sıra</th>
                                <th class="border-0">Kategori Bilgileri</th>
                                <th class="border-0">Slug</th>
                                <th class="border-0 text-center">İkon</th>
                                <th class="border-0">Oluşturulma</th>
                                <th class="border-0 text-right px-4">İşlemler</th>
                            </tr>
                            </thead>
                            <tbody style="background-color: #1a1e2b;">
                            @foreach($categories as $category)
                                <tr style="border-bottom: 1px solid #2d3244;">
                                    <td class="align-middle px-4">
                                        <span class="badge badge-pill badge-secondary shadow-sm"
                                              style="background-color: #3f475e; width: 30px;">
                                            {{ $category->order }}
                                        </span>
                                    </td>
                                    <td class="align-middle">
                                        <div class="d-flex align-items-center">
                                            <div class="rounded-lg d-flex align-items-center justify-content-center shadow-sm mr-3"
                                                 style="width: 40px; height: 40px; background-color: #2d3244; border: 1px solid #3f475e; flex-shrink: 0;">
                                                <i class="{{ $category->icon }} text-primary"></i>
                                            </div>
                                            <div>
                                                <span class="text-white font-weight-bold mb-0">
                                                    {{ $category->name }}
                                                </span>
                                                <div class="text-muted" style="font-size: 0.7rem;">
                                                    ID: #{{ $category->id }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="align-middle">
                                        <code class="text-info" style="background: rgba(0,0,0,0.2); padding: 2px 6px; border-radius: 4px;">
                                            {{ $category->slug }}
                                        </code>
                                    </td>
                                    <td class="align-middle text-center">
                                        <span class="text-muted small">{{ $category->icon }}</span>
                                    </td>
                                    <td class="align-middle">
                                        <div class="small text-white-50">
                                            <i class="far fa-calendar-alt mr-1"></i>
                                            {{ \Carbon\Carbon::parse($category->created_at)->translatedFormat('d M Y') }}
                                        </div>
                                    </td>
                                    <td class="align-middle text-right px-4">
                                        <div class="btn-group shadow-sm" style="border-radius: 8px; overflow: hidden;">
                                            <a href="{{route('admin.project-categories.edit', $category->id)}}"
                                               class="btn btn-sm btn-dark border-secondary px-3"
                                               style="background-color: #2d3244;" title="Düzenle">
                                                <i class="fas fa-edit text-warning"></i>
                                            </a>
                                            <button type="button"
                                                    class="btn btn-sm btn-dark border-secondary px-3 delete-btn"
                                                    style="background-color: #2d3244;" title="Sil"
                                                    data-id="{{$category->id}}">
                                                <i class="fas fa-trash text-danger"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card-footer border-0"
                     style="background-color: #161a25; border-top: 1px solid #2d3244 !important;">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted small">
                            Toplam <span class="text-white font-weight-bold">{{ $categories->count() }}</span> kategori listeleniyor.
                        </span>
                        <div>
                            {{$categories->links()}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <form action="" method="POST" class="d-none delete-form">
        @method("DELETE")
        @csrf
    </form>
@endsection

@push('js')
    <script>
        $(document).ready(function () {
            $('.delete-btn').click(function () {
                Swal.fire({
                    title: 'Emin misiniz?',
                    text: "Kategoriyi silmek istediğinize emin misiniz? Bu kategoriye ait projeler etkilenebilir.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Evet, sil',
                    cancelButtonText: 'Vazgeç'
                }).then((result) => {
                    if (result.isConfirmed) {
                        let id = $(this).data('id');
                        let url = "{{route('admin.project-categories.destroy', 'id')}}".replace('id', id);

                        let form = $(".delete-form");
                        form.attr('action', url);
                        form.submit();
                    }
                });
            })
        });
    </script>
@endpush
