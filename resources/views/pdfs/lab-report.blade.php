@extends('pdfs.lab-report-component.common.layout')

@section('title', 'Water Lab Report')
@php
    $grassSpecs = [];
    $animalSpecs = [];
@endphp
@section('content')

    @include('pdfs.lab-report-component.common.info')

    @include('pdfs.lab-report-component.pasture.pasture-table')

    @include('pdfs.lab-report-component.pasture.supplement-list')

    @foreach ($labReport->labSamples as $labSample)
        @if ($labSample?->grass_species)
            @php
                $grassSpecs[] = $labSample->grass_species;
            @endphp
        @endif
    @endforeach

    @if (!empty($grassSpecs))
        @php
            $grassSpecsList = '<ul><li>' . implode('</li><li>', $grassSpecs) . '</li></ul>';
        @endphp

        @include('pdfs.lab-report-component.common.summary', [
            'title' => 'Grass Species',
            'descriptions' => $grassSpecsList,
        ])
    @endif

    @foreach ($labReport->labSamples as $labSample)
        @if ($labSample?->animal_specs)
            @php
                $animalSpecs[] = $labSample->animal_specs;
            @endphp
        @endif
    @endforeach

    @if (!empty($animalSpecs))
        @php
            $animalSpecsList = '<ul><li>' . implode('</li><li>', $animalSpecs) . '</li></ul>';
        @endphp

        @include('pdfs.lab-report-component.common.summary', [
            'title' => 'Animal Specs',
            'descriptions' => $animalSpecsList,
        ])
    @endif

    @if ($labReport->summary)
        @include('pdfs.lab-report-component.common.summary', [
            'title' => 'Comments',
            'descriptions' => $labReport->summary,
        ])
    @endif

    @if ($labReport->recommendation)
        @include('pdfs.lab-report-component.common.summary', [
            'title' => 'Recommendations',
            'descriptions' => $labReport->recommendation,
        ])
    @endif

    @include('pdfs.lab-report-component.common.summary', [
        'title' => 'DISCLAIMER',
        'descriptions' => "DIT AgTech aims to assist livestock producers in enhancing the performance and productivity
                of their animals. This report contains results derived from water sample testing conducted at the
                DIT AgTech laboratory. It serves as a reference and should not substitute for professional
                water analysis or expert advice.",
    ])

@endsection
