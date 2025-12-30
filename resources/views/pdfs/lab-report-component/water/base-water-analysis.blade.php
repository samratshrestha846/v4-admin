@php
    $includeKeys = [
        'ph_lab',
        'electrical_conductivity',
        'total_dissolved_solids',
        'salinity',
        'temperature',
        'total_hardness',
        'lsi',
    ];

    $data = [];

    foreach ($labReport->labSamples as $labSample) {
        if (isset($labSample->labTestResult)) {
            $sample = 'Sample ' . $labSample->sample_id;
            $paddockName = ucwords(strtolower($labSample->paddock));
            $sampleKind = $labSample->sample_kind;

            $combinedSamples = [];

            $resultsByKey = [];

            foreach ($labSample->labTestResult->results as $result) {
                // If the result is 'ph_probe', filter its sub_params
                if (isset($result['key'], $result['sub_params']) && $result['key'] === 'ph_probe') {
                    $filteredSubParams = array_filter($result['sub_params'], function ($subParam) use ($includeKeys) {
                        return in_array($subParam['key'], $includeKeys, true);
                    });

                    foreach ($filteredSubParams as $subParam) {
                        $resultsByKey[$subParam['key']] = $subParam;
                    }
                } elseif (in_array($result['key'], $includeKeys, true)) {
                    $resultsByKey[$result['key']] = $result;
                }
            }

            foreach ($includeKeys as $key) {
                if (isset($resultsByKey[$key])) {
                    $combinedSamples[] = $resultsByKey[$key];
                }
            }

            if (!empty($combinedSamples)) {
                $data[] = [
                    'name' => $sample,
                    'sampleKind' => $sampleKind,
                    'paddockName' => $paddockName,
                    'samples' => $combinedSamples,
                ];
            }
        }
    }

    $guidelines = [
        ['key' => 'ph_lab', 'guideline' => '6 - 9'],
        ['key' => 'electrical_conductivity', 'guideline' => '< 1,600 (recommended) | 0-6,300 (suitable)'],
        ['key' => 'total_dissolved_solids', 'guideline' => '< 4,000'],
        ['key' => 'salinity', 'guideline' => '< 10'],
        ['key' => 'temperature', 'guideline' => ''],
        ['key' => 'total_hardness', 'guideline' => ''],
        ['key' => 'lsi', 'guideline' => ''],
    ];

    $chunks = array_chunk($data, 15);
@endphp

<tr style="page-break-before: always">
    <td>
        <h3
            style="
            color: #056a8d;
            direction: ltr;
            font-family: Nunito, 'Helvetica Neue', Helvetica, sans-serif;
            font-size: 16px;
            font-weight: 700;
            letter-spacing: normal;
            line-height: 120%;
            text-align: left;
            margin: 10px 0;">
            Base Water Analysis
        </h3>
    </td>
</tr>

@foreach ($chunks as $chunk)
    <tr>
        <td>
            <table border="0" aria-hidden="true"
                style="
                margin-bottom: 30px;
                border-collapse: collapse;
                width: 100%;
                table-layout: fixed;
                background-color: transparent;
                font-weight: 400;
                color: #000000;
                text-align: left;
                font-family: Nunito, 'Helvetica Neue', Helvetica, sans-serif;">
                <tbody style="vertical-align: top;font-size: 12px;text-align: center;">
                    <tr>
                        <th scope="row" style="padding: 10px;text-align: center;border: 1px solid #dddddd;"
                            colspan="3">
                            Site / Paddock Name
                        </th>
                        @foreach ($chunk as $item)
                            <th scope="row" style="padding: 12px; border: 1px solid #dddddd; text-align: center;">
                                {{ $item['paddockName'] }}
                            </th>
                        @endforeach
                    </tr>
                    <tr>
                        <th scope="row" style="padding: 10px; text-align: center; border: 1px solid #dddddd;"
                            colspan="3">
                            Sample Kind
                        </th>
                        @foreach ($chunk as $item)
                            <td style="padding: 12px; border: 1px solid #dddddd; text-align: center;">
                                {{ $item['sampleKind'] }}
                            </td>
                        @endforeach
                    </tr>
                    <tr>
                        @foreach (['Test Description', 'Units', 'Water Quality Guideline for Cattle'] as $header)
                            <th scope="row" style=" padding: 10px; font-weight: 700; border: 1px solid #dddddd;">
                                {{ $header }}
                            </th>
                        @endforeach

                        @foreach ($chunk as $item)
                            <td style=" padding: 10px; font-style: italic; border: 1px solid #dddddd;">
                                {{ $item['name'] }}
                            </td>
                        @endforeach
                    </tr>
                    @foreach ($chunk[0]['samples'] as $index => $sample)
                        <tr>
                            <td style=" padding: 10px; border: 1px solid #dddddd; ">
                                {{ $sample['name'] }}
                            </td>
                            <td
                                style="font-family: 'DejaVu Sans', sans-serif; padding: 10px; border: 1px solid #dddddd;">
                                {{ $sample['unit'] }}
                            </td>

                            <td style="padding: 12px;border: 1px solid #dddddd;">
                                @foreach ($guidelines as $guideline)
                                    @if ($guideline['key'] === $sample['key'])
                                        {{ $guideline['guideline'] }}
                                    @endif
                                @endforeach
                            </td>

                            @foreach ($chunk as $item)
                                <td style="padding: 12px; border: 1px solid #dddddd; ">
                                    {{ $item['samples'][$index]['result'] ?? 'n/a' }}
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </td>
    </tr>
@endforeach
