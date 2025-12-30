@php use Carbon\Carbon; @endphp
<!-- Supplement Table -->
<tr>
    <td>
        <table aria-hidden="true" border="0" style="margin-bottom: 30px;">
            <tr>
                <td
                    style="color: #444a5b;
                    direction: ltr;
                    font-family: Nunito, 'Helvetica Neue', Helvetica, sans-serif;
                    font-size: 12px;
                    text-align: left;">
                    <h3
                        style="color: #056a8d;
                        direction: ltr;
                        font-family: Nunito, 'Helvetica Neue', Helvetica, sans-serif;
                        font-size: 16px;
                        font-weight: 700;
                        letter-spacing: normal;
                        line-height: 120%;
                        text-align: left;
                        margin: 10px 0;">
                        DIT Supplements in use at the time of sampling
                        on {{ Carbon::parse($labReport->labSamples->first()->received_datetime)->format('jS M Y') }}
                    </h3>
                </td>
            </tr>
            <tr>
                <td>
                    <table aria-hidden="true" border="0"
                        style="border-collapse: collapse;
                        width: 100%;
                        table-layout: fixed;
                        background-color: transparent;
                        font-weight: 400;
                        color: #000000;
                        text-align: left;
                        font-family: Nunito, 'Helvetica Neue', Helvetica, sans-serif;">
                        <tbody style="vertical-align: top; font-size: 12px;">
                            <tr>
                                <th style="padding: 10px; word-break: break-word; border: 1px solid #dddddd;">
                                    Paddock Name
                                </th>
                                <th style="padding: 10px; word-break: break-word; border: 1px solid #dddddd;">
                                    Product
                                </th>
                                <th style="padding: 10px; word-break: break-word; border: 1px solid #dddddd;">
                                    Dose / Trigger
                                </th>
                            </tr>
                            @foreach ($labReport->labSamples as $labSample)
                                <tr>
                                    <td
                                        style="text-align: center;
                                     padding: 10px;
                                      word-break: break-word;
                                       border: 1px solid #dddddd;">
                                        {{ ucfirst(strtolower($labSample->paddock)) }}
                                    </td>
                                    <td
                                        style="text-align: center;
                                     padding: 10px;
                                      word-break: break-word;
                                       border: 1px solid #dddddd;">
                                        {{ $labSample->udoseSetting->supplement->name ?? '' }}
                                    </td>
                                    <td
                                        style="text-align: center;
                                     padding: 10px;
                                      word-break: break-word;
                                       border: 1px solid #dddddd;">
                                        {{ $labSample->udoseSetting
                                            ? $labSample->udoseSetting->target_dose . ' mL / ' . $labSample->udoseSetting->trigger_point . ' L'
                                            : '' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </td>
            </tr>
        </table>
    </td>
</tr>
<!-- End Supplement Table -->
