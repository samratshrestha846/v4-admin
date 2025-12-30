<!-- Pasture Table -->

@php
    // param key to display in table
    $parameter = ['dry_matter', 'protein', 'ash', 'ndf', 'adf', 'fiber', 'energy', 'calcium', 'phosphorus'];

    $data = [];

    foreach ($labReport->labSamples as $labSample) {
        if (isset($labSample->labTestResult)) {
            $sampleId = $labSample->sample_id;
            $paddockName = ucfirst(strtolower($labSample->paddock));
            $labResults = collect($labSample->labTestResult->results)->sort();

            $results = $labResults->filter(function ($item) use ($parameter) {
                return in_array($item['key'], $parameter);
            });

            $data[$sampleId] = [
                'name' => 'Sample ' . $sampleId,
                'paddockName' => $paddockName,
                'results' => $results->toArray(),
            ];
        }
    }

    $chunks = array_chunk($data, 15);

@endphp
<tr style="page-break-before: always">
    <td>
        <h3
            style=" color: #056a8d;
        direction: ltr;
        font-family: Nunito, 'Helvetica Neue', Helvetica, sans-serif;
        font-size: 16px; font-weight: 700; letter-spacing: normal;
        text-align: left;
        margin: 10px 0; ">
            Pasture Analysis – Results
        </h3>
    </td>
</tr>

@foreach ($chunks as $chunk)
    <tr>
        <td>
            <div style="page-break-after: always;">
                <table border="0" aria-hidden="true"
                    style="
                margin: 5px 0;
                border-collapse: collapse;
                width: 100%;
                table-layout: fixed;
                background-color: transparent;
                font-weight: 400;
                color: #000000;
                text-align: left;
                font-family: Nunito, 'Helvetica Neue', Helvetica, sans-serif;">
                    <tbody
                        style="
                    text-align: center;
                    vertical-align: top;
                    font-size: 12px;">
                        <tr>
                            <th scope="row"
                                style="
                            padding: 10px;
                            border: 1px solid #dddddd;"
                                colspan="2">Site / Paddock Name
                            </th>
                            @foreach ($chunk as $item)
                                <th scope="row"
                                    style="padding: 12px; border: 1px solid #dddddd; text-align: center;">
                                    {{ $item['paddockName'] }}
                                </th>
                            @endforeach
                        </tr>
                        <tr>
                            @foreach (['Test Description', 'Units'] as $header)
                                <th scope="row"
                                    style="
                            padding: 10px;
                            border: 1px solid #dddddd;">
                                    {{ $header }}
                                </th>
                            @endforeach

                            @foreach ($chunk as $item)
                                <td
                                    style="
                            padding: 10px;
                            background-color: #ffffff;
                            font-style: italic;
                            border: 1px solid #dddddd;">
                                    {{ $item['name'] }}
                                </td>
                            @endforeach
                        </tr>
                        @foreach ($chunk[0]['results'] as $index => $sample)
                            <tr>
                                <th scope="row"
                                    style="
                            padding: 10px;
                            border: 1px solid #dddddd;">
                                    {{ $sample['name'] }}
                                </th>
                                <th scope="row"
                                    style="
                            padding: 10px;
                            border: 1px solid #dddddd;">
                                    {{ $sample['unit'] }}
                                </th>
                                @foreach ($chunk as $item)
                                    <td style="padding: 10px; border: 1px solid #dddddd; text-align: center;">
                                        {{ $item['results'][$index]['result'] ?? 'n/a' }}
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </td>
    </tr>
@endforeach
