@extends('layouts.admin')

@section('title', 'Kelola Landing Page')
@section('page-title', 'Kelola Landing Page')
@section('page-subtitle', 'Atur konten dan pengaturan untuk setiap section landing page')

@section('content')
    <div class="bg-white rounded-2xl shadow-xl p-8">
        @livewire('manage-landing-page')
    </div>
@endsection