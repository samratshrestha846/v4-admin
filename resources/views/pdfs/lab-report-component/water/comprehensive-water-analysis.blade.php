@php
    $ignoredKeys = [
        'nitrogen',
        'nitrogen_range',
        'nitrogen_dilution',
        'actual_nitrogen',
        'expected_nitrogen',
        'phosphorus',
        'phosphorus_range',
        'phosphorus_dilution',
        'actual_phosphorus',
        'expected_phosphorus',
        'total_hardness',
        'lsi',
    ];

    $data = [];

    foreach ($labReport->labSamples as $labSample) {
        if (isset($labSample->labTestResult)) {
            $key = 'Sample ' . $labSample->sample_id;
            $paddockName = ucwords(strtolower($labSample->paddock));
            $labResults = collect($labSample->labTestResult->results);
            $sampleKind = $labSample->sample_kind;

            $comprehensiveResults = $labResults->reject(function ($item) {
                return $item['key'] === 'ph_probe';
            });

            $flattenedCollection = $comprehensiveResults
                ->flatMap(function ($item) {
                    if (isset($item['sub_params'])) {
                        return collect($item['sub_params'])->all();
                    }
                    return [$item];
                })
                ->values();

            $flattenedCollection = $flattenedCollection->reject(function ($item) use ($ignoredKeys) {
                return in_array($item['key'], $ignoredKeys, true);
            });

            $data[$key] = [
                'name' => $key,
                'sampleKind' => $sampleKind,
                'paddockName' => $paddockName,
                'samples' => $flattenedCollection->toArray(),
            ];
        }
    }

    $guidelines = [
        ['key' => 'alkalinity', 'method' => 'Colorimetric Method', 'lor' => '1'],
        ['key' => 'ammonia', 'method' => 'Nessler Method', 'lor' => '1.5'],
        ['key' => 'calcium', 'method' => 'Oxalate Method', 'lor' => '1'],
        ['key' => 'calcium_hardness', 'method' => 'Calmagite Method', 'lor' => '0.01'],
        ['key' => 'chloride', 'method' => 'Mercury (II) Thiocyanate Method ', 'lor' => '1.5'],
        ['key' => 'chromium', 'method' => 'D1687 Diphenylcarbohydrazide Method', 'lor' => '1'],
        ['key' => 'copper', 'method' => 'EPA Method', 'lor' => '0.01'],
        ['key' => 'fluoride', 'method' => 'SPADNS Method', 'lor' => '0.1'],
        ['key' => 'iron', 'method' => 'Phenanthroline Method', 'lor' => '0.01'],
        ['key' => 'magnesium', 'method' => 'Calmagite Method ', 'lor' => '1'],
        ['key' => 'magnesium_hardness', 'method' => 'EDTA Colorimetric Method', 'lor' => '0.01'],
        ['key' => 'manganese', 'method' => 'Periodate Method', 'lor' => '0.1'],
        ['key' => 'nickel', 'method' => 'Photometric Method', 'lor' => '0.001'],
        ['key' => 'nitrate', 'method' => 'Cadmium Reduction Method', 'lor' => '0.1'],
        ['key' => 'sulphate', 'method' => 'Barium chloride crystals ', 'lor' => '1'],
        ['key' => 'nitrogen', 'method' => 'Chromotropic Acid Method ', 'lor' => '0.1'],
        ['key' => 'phosphorus', 'method' => 'Cadmium Reduction Method', 'lor' => '0.1'],
        //            ['key'=>'cobalt','method'=>'-','lor'=>'-'],
        //            ['key'=>'zinc','method'=>'-','lor'=>'-'],
        //            ['key'=>'selenium','method'=>'-','lor'=>'-'],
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
            Comprehensive Water Analysis
        </h3>
    </td>
</tr>

@foreach ($chunks as $chunk)
    <tr>
        <td>
            {{--            <div style="page-break-after: always;"> --}}
            <table aria-hidden="true" border="0"
                style=" margin-bottom: 15px;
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
                            colspan="4">Site / Paddock Name
                        </th>
                        @foreach ($chunk as $item)
                            <th scope="row" style="padding: 12px; border: 1px solid #dddddd; text-align: center;">
                                {{ $item['paddockName'] }}
                            </th>
                        @endforeach
                    </tr>
                    <tr>
                        <th scope="row"
                            style="
                        padding: 10px;
                        border: 1px solid #dddddd;"
                            colspan="4">
                            Sample Kind
                        </th>
                        @foreach ($chunk as $item)
                            <td style="padding: 12px; border: 1px solid #dddddd; text-align: center;">
                                {{ $item['sampleKind'] }}
                            </td>
                        @endforeach
                    </tr>

                    <tr>
                        @foreach (['Test Description', 'Method of Analysis', 'LOR', 'Units'] as $header)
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

                    @php
                        $allSamples = collect($chunk)
                            ->flatMap(function ($item) {
                                return $item['samples'];
                            })
                            ->groupBy('key')
                            ->values();
                    @endphp

                    @foreach ($allSamples as $groupedSamples)
                        <tr>
                            <td style="padding: 10px; border: 1px solid #dddddd;">
                                {{ $groupedSamples->first()['name'] }}
                            </td>
                            <td style="padding: 10px; border: 1px solid #dddddd;">
                                @foreach ($guidelines as $guideline)
                                    @if ($guideline['key'] === $groupedSamples->first()['key'])
                                        {{ $guideline['method'] }}
                                    @endif
                                @endforeach
                            </td>
                            <td style="padding: 10px; border: 1px solid #dddddd;">
                                @foreach ($guidelines as $guideline)
                                    @if ($guideline['key'] === $groupedSamples->first()['key'])
                                        {{ $guideline['lor'] }}
                                    @endif
                                @endforeach
                            </td>
                            <td style="padding: 10px; border: 1px solid #dddddd;">
                                {{ $groupedSamples->first()['unit'] }}
                            </td>
                            @foreach ($chunk as $item)
                                <td style="padding: 10px; border: 1px solid #dddddd; text-align: center;">
                                    @php
                                        $sampleResult = collect($item['samples'])->firstWhere(
                                            'key',
                                            $groupedSamples->first()['key'],
                                        );
                                    @endphp
                                    {{ $sampleResult['result'] ?? 'n/a' }}
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{--            </div> --}}
        </td>
    </tr>
@endforeach
