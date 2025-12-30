@extends('pdfs.lab-report-component.common.layout')

@section('title', 'Pasture Lab Report')

@section('content')

    <table aria-hidden="true" border="0" style="padding: 5px 10px; text-align: center; width: 100%">
        <tbody>
            <!-- Info -->
            @include('pdfs.lab-report-component.common.info')
            <!-- End Info -->

            <!-- Pasture Table -->
            @include('pdfs.lab-report-component.pasture.pasture-table')
            <!-- End Pasture Table -->

            <!-- Supplement Table -->
            @if (optional($labReport->settings)->show_supplement)
                @include('pdfs.lab-report-component.pasture.supplement-list')
            @endif
            <!-- End Supplement Table -->

            <!-- Animal and Grass Species Table -->
            @include('pdfs.lab-report-component.pasture.species')
            <!-- End Animal and Grass Species Table -->
            <!-- Comments -->
            @if ($labReport->summary && optional($labReport->settings)->show_summary)
                @include('pdfs.lab-report-component.common.summary', [
                    'title' => 'Comments',
                    'descriptions' => $labReport->summary,
                ])
            @endif
            <!-- End Comments -->

            <!-- Recommendations -->
            @if ($labReport->recommendation && optional($labReport->settings)->show_recommendation)
                @include('pdfs.lab-report-component.common.summary', [
                    'title' => 'Recommendations',
                    'descriptions' => $labReport->recommendation,
                ])
            @endif
            <!-- End Recommendations -->

            <!-- Terms and Definitions -->
            @include('pdfs.lab-report-component.pasture.terms-and-definitions')
            <!-- End Terms and Definitions -->
        </tbody>
    </table>

@endsection
