@extends('layouts.app')

@section('title', 'Graphics & Performance | Technavi')
@section('wrapper-class', 'min-h-screen')
@section('main-class', 'relative')

@section('content')
<x-component-gallery
    :components="$components"
    title="Graphics & performance"
    subtitle="Cooling, airflow, thermal interfaces, and performance hardware engineered to keep demanding systems stable under load."
    eyebrow="Performance control / 03"
    category-label="Thermal & graphics"
    icon="fa-gauge-high"
/>
@endsection
