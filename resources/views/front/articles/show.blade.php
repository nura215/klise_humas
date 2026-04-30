@extends('layouts.public')

@section('title', $report->display_title.' - KLISE')
@section('body_class', 'article-detail-page')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/front/articles.css') }}?v={{ filemtime(public_path('css/front/articles.css')) }}">
@endpush

@section('content')
    @include('front.partials.article-detail-content')
@endsection
