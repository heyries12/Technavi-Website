@extends('layouts.app')

@section('title', 'Peripheral Devices | Technavi')
@section('wrapper-class', 'min-h-screen')
@section('main-class', 'relative')

@section('content')
<x-component-gallery
    :components="$components"
    title="Peripheral devices"
    subtitle="The input, output, and portable devices that turn internal processing into an experience you can see, hear, and control."
    eyebrow="Human interface / 02"
    category-label="Input & output"
    icon="fa-keyboard"
/>
@endsection
