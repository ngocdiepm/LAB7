@extends('layouts.app')
@section('title','Tạo bài viết')
@section('content')
@include('partials.breadcrumb')
<h2>Tạo bài viết</h2>
<x-alert type="warning" title="Lưu ý">Dữ liệu hiện chỉ mô phỏng (chưa lưu
    DB).</x-alert>
<form action="{{ route('articles.store') }}" method="post">
    @csrf
    <x-input name="title" label="Tiêu đề" />
    <label style="display:block;margin:8px 0 4px">Nội dung</label>
    <textarea name="body" rows="6" style="width:100%;padding:8px;border:1px
solid #e5e7eb;border-radius:6px">{{ old('body') }}</textarea>
    @error('body')
    <div style="color:#991B1B;margin-top:4px">{{ $message }}</div>
    @enderror
    <x-button variant="primary" style="margin-top:10px">Lưu</x-button>
</form>
@push('styles')
<style>
    .btn-primary {
        background: #2563eb;
        color: #fff;
        border: none;
        border-radius: 6px;
        padding: 8px 18px;
        font-weight: 500;
        cursor: pointer;
    }
    .btn-primary:hover {
        background: #1d4ed8;
    }
</style>
@endpush
@endsection