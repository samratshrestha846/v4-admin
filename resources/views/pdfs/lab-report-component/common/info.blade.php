@php use Carbon\Carbon; @endphp

    <!-- Report Title -->
<tr>
    <td>
        <table aria-hidden="true"
               border="0"
               style="border-radius: 0; color: #000000; width: 100%; margin: 20px auto 20px;">
            <tbody>
            <tr>
                <td>
                    <h3 style="margin: 0;
                                   color: #056a8d;
                                   font-family: Nunito, 'Helvetica Neue', Helvetica, sans-serif;
                                   font-size: 16px;
                                   font-weight: 700;
                                   text-align: center;">
                        Laboratory Report - {{ ucfirst($labSampleType) }} Analysis
                    </h3>
                </td>
            </tr>
            </tbody>
        </table>
    </td>
</tr>

<!-- Report Info -->
<tr>
    <td>
        <table aria-hidden="true"
               border="0"
               style="border-radius: 0; color: #000000; width: 100%;">
            <tbody>
            <tr>
                <td style="width: 50%;">
                    <table aria-hidden="true" border="0">
                        <tr>
                            <td>
                                <h5 style="margin: 0;
                                               color: #056a8d;
                                               font-family: Nunito, 'Helvetica Neue', Helvetica, sans-serif;
                                               font-size: 14px;
                                               font-weight: 700;">
                                    Customer Name:&nbsp;
                                    <span style="color: #000; font-weight: 400;">
                                            {{ $labReport->customer_snapshot?->customer }}
                                        </span>
                                </h5>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <h5 style="margin: 0;
                                               color: #056a8d;
                                               font-family: Nunito, 'Helvetica Neue', Helvetica, sans-serif;
                                               font-size: 14px;
                                               font-weight: 700;">
                                    Property Name:&nbsp;
                                    <span style="color: #000; font-weight: 400;">
                                            {{ $labReport->customer_snapshot?->name }}
                                        </span>
                                </h5>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <h5 style="margin: 0;
                                               color: #056a8d;
                                               font-family: Nunito, 'Helvetica Neue', Helvetica, sans-serif;
                                               font-size: 14px;
                                               font-weight: 700;">
                                    Contact Number:&nbsp;
                                    <span style="color: #000; font-weight: 400;">
                                            {{ $labReport->customer_snapshot?->phone }}
                                        </span>
                                </h5>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <h5 style="margin: 0;
                                               color: #056a8d;
                                               font-family: Nunito, 'Helvetica Neue', Helvetica, sans-serif;
                                               font-size: 14px;
                                               font-weight: 700;">
                                    Email Address:&nbsp;
                                    <span style="color: #000; font-weight: 400;">
                                            {{ $labReport->customer_snapshot?->email }}
                                        </span>
                                </h5>
                            </td>
                        </tr>
                    </table>

                    <table aria-hidden="true" border="0" style="margin: 20px 0 10px 0;">
                        <tr>
                            <td>
                                <h5 style="margin: 0;
                                               color: #056a8d;
                                               font-family: Nunito, 'Helvetica Neue', Helvetica, sans-serif;
                                               font-size: 14px;
                                               font-weight: 700;">
                                    Job Reference:&nbsp;
                                    <span style="color: #000; font-weight: 400;">
                                            {{ $labReport->job_reference }}
                                        </span>
                                </h5>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <h5 style="margin: 0;
                                               color: #056a8d;
                                               font-family: Nunito, 'Helvetica Neue', Helvetica, sans-serif;
                                               font-size: 14px;
                                               font-weight: 700;">
                                    Job Description:&nbsp;
                                    <span style="color: #000; font-weight: 400;">
                                            {{ $labReport->job_description }}
                                        </span>
                                </h5>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <h5 style="margin: 0;
                                               color: #056a8d;
                                               font-family: Nunito, 'Helvetica Neue', Helvetica, sans-serif;
                                               font-size: 14px;
                                               font-weight: 700;">
                                    Sample Condition:&nbsp;
                                    <span style="color: #000; font-weight: 400;">
                                            {{ $labReport->sample_condition }}
                                        </span>
                                </h5>
                            </td>
                        </tr>
                    </table>
                </td>

                <td style="width: 50%;">
                    <table aria-hidden="true" border="0">
                        <tr>
                            <td>
                                <h5 style="margin: 0;
                                               color: #056a8d;
                                               font-family: Nunito, 'Helvetica Neue', Helvetica, sans-serif;
                                               font-size: 14px;
                                               font-weight: 700;">
                                    Date and Time Sample/s Received:&nbsp;
                                    <span style="color: #000; font-weight: 400;">
                                            {{ Carbon::parse($labReport->labSamples->first()->received_datetime)
                                                     ->format('d/m/Y') }}
                                        </span>
                                </h5>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <h5 style="margin: 0;
                                               color: #056a8d;
                                               font-family: Nunito, 'Helvetica Neue', Helvetica, sans-serif;
                                               font-size: 14px;
                                               font-weight: 700;">
                                    No. of Samples Received:&nbsp;
                                    <span style="color: #000; font-weight: 400;">
                                            {{ $labReport->no_of_sample_received }}
                                        </span>
                                </h5>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <h5 style="margin: 0;
                                               color: #056a8d;
                                               font-family: Nunito, 'Helvetica Neue', Helvetica, sans-serif;
                                               font-size: 14px;
                                               font-weight: 700;">
                                    No of Samples Analysis:&nbsp;
                                    <span style="color: #000; font-weight: 400;">
                                            {{ $labReport->no_of_sample_analysed }}
                                        </span>
                                </h5>
                            </td>
                        </tr>
                    </table>

                    <table aria-hidden="true"
                           border="0"
                           style="margin: 20px 0 10px 0;">
                        <tr>
                            <td>
                                <h5 style="margin: 0;
                                               color: #056a8d;
                                               font-family: Nunito, 'Helvetica Neue', Helvetica, sans-serif;
                                               font-size: 14px;
                                               font-weight: 700;">
                                    Date Analysis Commenced:&nbsp;
                                    <span style="color: #000; font-weight: 400;">
                                            {{ Carbon::parse($labReport->labSamples->first()
                                                           ->labTestResult->analysed_date_time)
                                                     ->format('d/m/Y') }}
                                        </span>
                                </h5>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <h5 style="margin: 0;
                                               color: #056a8d;
                                               font-family: Nunito, 'Helvetica Neue', Helvetica, sans-serif;
                                               font-size: 14px;
                                               font-weight: 700;">
                                    Report Date:&nbsp;
                                    <span style="color: #000; font-weight: 400;">
                                            {{ Carbon::parse($labReport->report_date)->format('d/m/Y') }}
                                        </span>
                                </h5>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
            </tbody>
        </table>
    </td>
</tr>

<tr>
    <td style="font-size: 1px;
               line-height: 1px;
               border-top: 3px solid #04713a;">
        <span> </span>
    </td>
</tr>

<!-- Disclaimer -->
<tr>
    <td>
        <table border="0"
               aria-hidden="true"
               style="margin: 10px 0 0;">
            <tr>
                <td>
                    <h3 style="margin: 0;
                               color: #056a8d;
                               font-family: Nunito, 'Helvetica Neue', Helvetica, sans-serif;
                               font-size: 14px;
                               text-align: left;
                               font-style: italic;">
                        Disclaimer
                    </h3>
                </td>
            </tr>
            <tr>
                <td style="font-family: Nunito, 'Helvetica Neue', Helvetica, sans-serif;
                           font-size: 12px;
                           text-align: justify;
                           color: #444a5b;">
                    <p style="margin: 0;">
                        @if ($labSampleType === 'pasture')
                            DIT AgTech is currently commissioning a laboratory for the analysis of pasture
                            samples using an NIR instrument model Perkin Elmer – DA 7250. A calibration of
                            this NIR is currently in progress to analyse pastures more adequately within the
                            different Australia grazing bioregion. Results indicated in this report are on
                            an under calibrated basis and should therefore be only used as a guide and users
                            should seek further advice before making any adjustments to their production system.
                        @endif

                        @if ($labSampleType === 'water')
                            DIT AgTech aims to assist livestock producers in enhancing the performance and
                            productivity of their animals. This report contains results derived from water
                            sample testing conducted at the DIT AgTech laboratory. It serves as a reference
                            and should not substitute for professional water analysis or expert advice.
                        @endif
                    </p>
                    <p>
                        This report is based on the information provided to us regarding the sample. Please
                        note that if DIT AgTech did not perform the sampling, the accuracy and
                        representativeness of the samples received are the responsibility of the party that
                        collected them. DIT AgTech assumes no liability for any errors or discrepancies in
                        the sampling process.
                    </p>
                </td>
            </tr>
        </table>
    </td>
</tr>

<!-- Confidentiality -->
<tr>
    <td>
        <table aria-hidden="true"
               border="0"
               style="margin: 10px 0 0;">
            <tr>
                <td>
                    <h3 style="margin: 0;
                               color: #056a8d;
                               font-family: Nunito, 'Helvetica Neue', Helvetica, sans-serif;
                               font-size: 14px;
                               text-align: left;
                               font-style: italic;">
                        Notice of Confidentiality:
                    </h3>
                </td>
            </tr>
            <tr>
                <td style="font-family: Nunito, 'Helvetica Neue', Helvetica, sans-serif;
                           font-size: 12px;
                           text-align: justify;
                           color: #444a5b;">
                    <p style="margin: 0;">
                        This report contains confidential information intended only for the named
                        recipient(s). If you are not the intended recipient, please notify the sender
                        immediately and delete this report. Any Unauthorised use, disclosure, or
                        reproduction of its contents is prohibited.
                    </p>
                </td>
            </tr>
        </table>
    </td>
</tr>

<!-- Terms and Definitions -->
@if ($labSampleType === 'pasture')
    <tr>
        <td>
            <table aria-hidden="true" border="0" style="margin: 10px 0 0;">
                <tr>
                    <td>
                        <h3 style="margin: 0;
                                   color: #056a8d;
                                   font-family: Nunito, 'Helvetica Neue', Helvetica, sans-serif;
                                   font-size: 14px;
                                   text-align: left;
                                   font-style: italic;">
                            Terms and Definitions:
                        </h3>
                    </td>
                </tr>
                <tr>
                    <td style="font-family: Nunito, 'Helvetica Neue', Helvetica, sans-serif;
                               font-size: 12px;
                               text-align: justify;
                               color: #444a5b;">
                        <p style="margin: 0;">
                            For comprehensive explanation of specific terms used throughout this report,
                            please refer to the Terms and Definitions section at the end of the document.
                            Information on the range (minimum and maximum) and resolution of Near-Infrared
                            (NIR) measurements is available upon request.
                        </p>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
@endif

<!-- Methods of Analysis -->
@if ($labSampleType === 'pasture')
    <tr>
        <td>
            <table border="0"
                   aria-hidden="true"
                   style="margin: 10px 0 0;">
                <tr>
                    <td>
                        <h3 style="margin: 0;
                                   color: #056a8d;
                                   font-family: Nunito, 'Helvetica Neue', Helvetica, sans-serif;
                                   font-size: 14px;
                                   text-align: left;
                                   font-style: italic;">
                            Method of Analysis:
                        </h3>
                    </td>
                </tr>
                <tr>
                    <td style="font-family: Nunito, 'Helvetica Neue', Helvetica, sans-serif;
                               font-size: 12px;
                               text-align: justify;
                               color: #444a5b;">
                        <p style="margin: 0;">
                            Pasture results listed in this report have been determined by analysis using
                            Near-Infrared Spectroscopy.
                        </p>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
@endif

<!-- Note -->
@if ($labSampleType === 'water')
    <tr>
        <td>
            <table border="0"
                   aria-hidden="true"
                   style="margin: 10px 0 0;">
                <tr>
                    <td>
                        <h3 style="margin: 0;
                                   color: #056a8d;
                                   font-family: Nunito, 'Helvetica Neue', Helvetica, sans-serif;
                                   font-size: 14px;
                                   text-align: left;
                                   font-style: italic;">
                            Note:
                        </h3>
                    </td>
                </tr>
                <tr>
                    <td style="font-family: Nunito, 'Helvetica Neue', Helvetica, sans-serif;
                               font-size: 12px;
                               text-align: justify;
                               color: #444a5b;">
                        <p style="margin: 0;">
                            LOR-&nbsp;Limit Of Reporting
                        </p>
                        <p style="margin: 0;">
                            RPD-&nbsp;Relative Percentage Difference
                        </p>
                        <p style="margin: 0;">
                            Information on uncertainty of measurement is available on request.
                        </p>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
@endif
