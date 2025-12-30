@extends('pdfs.lab-report-component.common.layout')

@section('title', 'Water Lab Report')

@section('content')

    <table border="0" aria-hidden="true" style="padding: 5px 10px; text-align: center; width: 100%">
        <tbody>
            <!-- Info -->
            @include('pdfs.lab-report-component.common.info')
            <!-- End Info -->

            <!--  Table -->
            @include('pdfs.lab-report-component.water.base-water-analysis')
            @if (optional($labReport->settings)->show_comprehensive_report)
                @include('pdfs.lab-report-component.water.comprehensive-water-analysis')
            @endif
            <!-- End Table -->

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

            @include('pdfs.lab-report-component.water.appendix')
            @if (optional($labReport->settings)->show_about_dit_agtech)
                @include('pdfs.lab-report-component.common.about-dit-agtech')
            @endif
        </tbody>
    </table>

@endsection
