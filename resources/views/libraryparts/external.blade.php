@extends('layouts.app')

@section('title', 'External Devices | Technavi')
@section('wrapper-class', 'min-h-screen')
@section('main-class', 'relative')

@section('content')
<x-component-gallery
    :components="$components"
    title="External devices"
    subtitle="Storage, imaging, printing, and presentation hardware that expands what your computer can capture, carry, and create."
    eyebrow="System expansion / 05"
    category-label="External hardware"
    icon="fa-hard-drive"
/>
@endsection
