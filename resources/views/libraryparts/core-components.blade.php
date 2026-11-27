@extends('layouts.app')

@section('title', 'Core Components | Technavi')
@section('wrapper-class', 'min-h-screen')
@section('main-class', 'relative')

@section('content')
<x-component-gallery
    :components="$components"
    title="Core components"
    subtitle="The essential hardware that computes, stores, connects, and powers every operation inside a modern computer."
    eyebrow="System architecture / 01"
    category-label="Core systems"
    icon="fa-microchip"
/>
@endsection
