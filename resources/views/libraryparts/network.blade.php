@extends('layouts.app')

@section('title', 'Network & Connectivity | Technavi')
@section('wrapper-class', 'min-h-screen')
@section('main-class', 'relative')

@section('content')
<x-component-gallery
    :components="$components"
    title="Network & connectivity"
    subtitle="The wired and wireless equipment that moves data between your computer, local devices, and the wider internet."
    eyebrow="Data pathways / 04"
    category-label="Connectivity"
    icon="fa-network-wired"
/>
@endsection
