<!-- Animal and Grass Species Table -->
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
                        Animal and Grass Species
                    </h3>
                </td>
            </tr>
            <tr>
                <td>
                    <table aria-hidden="true" border="0"
                        style="border-collapse: collapse;
                            width: 100%; table-layout: fixed;
                            background-color: transparent;
                            font-weight: 400;
                            color: #000000;
                            text-align: left;
                            font-family: Nunito, 'Helvetica Neue', Helvetica, sans-serif;">
                        <tbody style="vertical-align: top; font-size: 12px;">
                            <tr>
                                <th style="padding: 10px; word-break: break-word; border: 1px solid #dddddd;">Paddock
                                    Name
                                </th>
                                <th style="padding: 10px; word-break: break-word; border: 1px solid #dddddd;">Grass
                                    Species
                                </th>
                                <th style="padding: 10px; word-break: break-word; border: 1px solid #dddddd;">Animal
                                    Specs
                                </th>
                            </tr>
                            @foreach ($labReport->labSamples as $labSample)
                                <tr>
                                    <td
                                        style="text-align: center;
                                        padding: 10px;
                                        word-break: break-word;
                                        border: 1px solid #dddddd;">
                                        {{ $labSample->sample_id . ' - ' . ucfirst(strtolower($labSample->paddock)) }}
                                    </td>
                                    <td
                                        style="text-align: center;
                                        padding: 10px;
                                        word-break: break-word;
                                        border: 1px solid #dddddd;">
                                        {{ ucfirst(strtolower($labSample->grass_species)) }}
                                    </td>
                                    <td
                                        style="text-align: center;
                                        padding: 10px;
                                        word-break: break-word;
                                        border: 1px solid #dddddd;">
                                        {{ ucwords(strtolower($labSample->animal_specs)) }}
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
<!-- End Animal and Grass Species Table -->
