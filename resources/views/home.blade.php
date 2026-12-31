@extends('layouts.app')

@section('content')
    <main> @include('berita_index.slide')</main>
    <main> @include('berita_index.webinar')</main>
    <main> @include('berita_index.artikel')</main>
    <main> @include('berita_index.agenda')</main>
    <main> @include('berita_index.statistik')</main>
@endsection
