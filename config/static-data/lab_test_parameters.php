<?php

return [
    'Pasture' => [
        [
            'test_type' => 'fresh_test',
            'params' => [
                [
                    'key' => 'dry_matter',
                    'unit' => '%',
                    'name' => 'Dry Matter',
                    'is_default' => true,
                ],
                [
                    'key' => 'protein_dry_basis',
                    'unit' => '%',
                    'name' => 'Protein Dry Basis',
                    'is_default' => true,
                ],
                [
                    'key' => 'protein_as_is',
                    'unit' => '%',
                    'name' => 'Protein As Is',
                    'is_default' => true,
                ],
                [
                    'key' => 'ash',
                    'unit' => '%',
                    'name' => 'Ash',
                    'is_default' => true,
                ],
                [
                    'key' => 'ndf',
                    'unit' => '%',
                    'name' => 'NDF',
                    'is_default' => true,
                ],
                [
                    'key' => 'adf',
                    'unit' => '%',
                    'name' => 'ADF',
                    'is_default' => true,
                ],
                [
                    'key' => 'fibre',
                    'unit' => '%',
                    'name' => 'Fibre',
                    'is_default' => true,
                ],
                [
                    'key' => 'energy',
                    'unit' => 'MJ/Kg',
                    'name' => 'Energy',
                    'is_default' => true,
                ],
            ],
        ],
        [
            'test_type' => 'dry_test',
            'params' => [
                [
                    'key' => 'dry_matter',
                    'unit' => '%',
                    'name' => 'Dry Matter',
                    'is_default' => true,
                ],
                [
                    'key' => 'protein',
                    'unit' => '%',
                    'name' => 'Protein',
                    'is_default' => true,
                ],
                [
                    'key' => 'fat',
                    'unit' => '%',
                    'name' => 'Fat',
                    'is_default' => true,
                ],
                [
                    'key' => 'ash',
                    'unit' => '%',
                    'name' => 'Ash',
                    'is_default' => true,
                ],
                [
                    'key' => 'ndf',
                    'unit' => '%',
                    'name' => 'NDF',
                    'is_default' => true,
                ],
                [
                    'key' => 'adf',
                    'unit' => '%',
                    'name' => 'ADF',
                    'is_default' => true,
                ],
                [
                    'key' => 'fiber',
                    'unit' => '%',
                    'name' => 'Fiber',
                    'is_default' => true,
                ],
                [
                    'key' => 'energy',
                    'unit' => 'MJ/Kg',
                    'name' => 'Energy',
                    'is_default' => true,
                ],
                [
                    'key' => 'calcium',
                    'unit' => '%',
                    'name' => 'Calcium',
                    'is_default' => false,
                ],
                [
                    'key' => 'phosphorus',
                    'unit' => '%',
                    'name' => 'Phosphorus',
                    'is_default' => false,
                ],
            ],
        ],
    ],

    'Dung' => [
        [
            'test_type' => null,
            'params' => [
                [
                    'key' => 'freshness_score',
                    'unit' => '-',
                    'name' => 'Freshness Score',
                    'is_default' => false,
                ],
                [
                    'key' => 'faecal_score',
                    'unit' => '-',
                    'name' => 'Faecal Score',
                    'is_default' => false,
                ],
                [
                    'key' => 'weight_before_oven',
                    'unit' => 'g',
                    'name' => 'Weight (Before Oven)',
                    'is_default' => false,
                ],
                [
                    'key' => 'tray_weight',
                    'unit' => 'g',
                    'name' => 'Tray Weight',
                    'is_default' => false,
                ],
                [
                    'key' => 'dry_matter',
                    'unit' => '%',
                    'name' => 'Dry matter',
                    'is_default' => false,
                ],
                [
                    'key' => 'dry_matter_moisture',
                    'unit' => '%',
                    'name' => 'Dry matter (Moisture)',
                    'is_default' => false,
                ],
                [
                    'key' => 'fdm',
                    'unit' => '%',
                    'name' => 'FDM',
                    'is_default' => false,
                ],
                [
                    'key' => 'om',
                    'unit' => '%',
                    'name' => 'OM',
                    'is_default' => false,
                ],
                [
                    'key' => 'ammonia',
                    'unit' => '%',
                    'name' => 'Ammonia',
                    'is_default' => false,
                ],
                [
                    'key' => 'nitrogen',
                    'unit' => '%',
                    'name' => 'Nitrogen',
                    'is_default' => false,
                ],
                [
                    'key' => 'phosphorus',
                    'unit' => '%',
                    'name' => 'Phosphorus',
                    'is_default' => false,
                ],
                [
                    'key' => 'potassium',
                    'unit' => '%',
                    'name' => 'Potassium',
                    'is_default' => false,
                ],
            ],
        ],
    ],

    'Water' => [
        [
            'test_type' => null,
            'params' => [
                [
                    'key' => 'ph_probe',
                    'unit' => null,
                    'name' => 'pH Probe',
                    'sub_params' => [
                        ['key' => 'ph_lab', 'unit' => null, 'name' => 'pH Lab', 'is_default' => true],
                        ['key' => 'ph_field', 'unit' => null, 'name' => 'pH Field', 'is_default' => true],
                        [
                            'key' => 'electrical_conductivity',
                            'unit' => 'μS/cm',
                            'name' => 'Electrical Conductivity (EC)', 'is_default' => true,
                        ],
                        ['key' => 'total_dissolved_solids', 'unit' => 'mg/L', 'name' => 'Total Dissolved Solids (TDS)', 'is_default' => true],
                        ['key' => 'salinity', 'unit' => 'ppt', 'name' => 'Salinity', 'is_default' => true],
                        ['key' => 'temperature', 'unit' => '°C', 'name' => 'Temperature', 'is_default' => true],
                    ],
                ],
                [
                    'key' => 'alkalinity',
                    'unit' => 'mg/L',
                    'name' => 'Alkalinity',
                    'is_default' => false,
                ],
                [
                    'key' => 'ammonia',
                    'unit' => 'mg/L',
                    'name' => 'Ammonia',
                    'is_default' => false,
                ],
                [
                    'key' => 'calcium',
                    'unit' => 'mg/L',
                    'name' => 'Calcium',
                    'is_default' => false,
                ],
                [
                    'key' => 'chloride',
                    'unit' => 'mg/L',
                    'name' => 'Chloride',
                    'is_default' => false,
                ],
                [
                    'key' => 'cobalt',
                    'unit' => 'mg/L',
                    'name' => 'Cobalt',
                    'is_default' => false,
                ],
                [
                    'key' => 'copper',
                    'unit' => 'mg/L',
                    'name' => 'Copper',
                    'is_default' => false,
                ],
                [
                    'key' => 'chromium',
                    'unit' => 'ug/L',
                    'name' => 'Chromium',
                    'is_default' => false,
                ],
                [
                    'key' => 'fluoride',
                    'unit' => 'mg/L',
                    'name' => 'Fluoride',
                    'is_default' => false,
                ],
                [
                    'key' => 'iron',
                    'unit' => 'mg/L',
                    'name' => 'Iron',
                    'is_default' => false,
                ],
                [
                    'key' => 'magnesium',
                    'unit' => 'mg/L',
                    'name' => 'Magnesium',
                    'is_default' => false,
                ],
                [
                    'key' => 'manganese',
                    'unit' => 'mg/L',
                    'name' => 'Manganese',
                    'is_default' => false,
                ],
                [
                    'key' => 'nitrate',
                    'unit' => 'mg/L',
                    'name' => 'Nitrate',
                    'is_default' => false,
                ],
                [
                    'key' => 'nickel',
                    'unit' => 'mg/L',
                    'name' => 'Nickel',
                    'is_default' => false,
                ],
                [
                    'key' => 'zinc',
                    'unit' => 'mg/L',
                    'name' => 'Zinc',
                    'is_default' => false,
                ],
                [
                    'key' => 'selenium',
                    'unit' => 'mg/L',
                    'name' => 'Selenium',
                    'is_default' => false,
                ],
                [
                    'key' => 'total_nitrogen',
                    'unit' => 'mg/L',
                    'name' => 'Total Nitrogen',
                    'sub_params' => [
                        ['key' => 'nitrogen_range', 'unit' => null, 'name' => 'Nitrogen Range', 'is_default' => false],
                        ['key' => 'nitrogen_dilution', 'unit' => null, 'name' => 'Nitrogen Dilution', 'is_default' => false],
                        ['key' => 'nitrogen', 'unit' => 'mg/L', 'name' => 'Nitrogen (N)', 'is_default' => false],
                        ['key' => 'actual_nitrogen', 'unit' => 'mg/L', 'name' => 'Actual Nitrogen (N)', 'is_default' => false],
                        ['key' => 'expected_nitrogen', 'unit' => 'mg/L', 'name' => 'Expected Nitrogen (N)', 'is_default' => false],
                        ['key' => 'percent_of_expected_nitrogen', 'unit' => '%', 'name' => '% of Expected Nitrogen', 'is_default' => false],
                    ],
                ],
                [
                    'key' => 'total_phosphorus',
                    'unit' => 'mg/L',
                    'name' => 'Total Phosphorus',
                    'sub_params' => [
                        ['key' => 'phosphorus_range', 'unit' => null, 'name' => 'Phosphorus Range', 'is_default' => false],
                        ['key' => 'phosphorus_dilution', 'unit' => null, 'name' => 'Phosphorus Dilution', 'is_default' => false],
                        ['key' => 'phosphorus', 'unit' => 'mg/L', 'name' => 'Phosphorus (P)', 'is_default' => false],
                        ['key' => 'actual_phosphorus', 'unit' => 'mg/L', 'name' => 'Actual Phosphorus (P)', 'is_default' => false],
                        ['key' => 'expected_phosphorus', 'unit' => 'mg/L', 'name' => 'Expected Phosphorus (P)', 'is_default' => false],
                        [
                            'key' => 'percent_of_expected_phosphorus',
                            'unit' => '%',
                            'name' => '% of Expected Phosphorus',
                            'is_default' => false,
                        ],
                    ],
                ],
                ['key' => 'calcium_hardness', 'unit' => 'mg/L', 'name' => 'Calcium Hardness', 'is_default' => false],
                ['key' => 'magnesium_hardness', 'unit' => 'mg/L', 'name' => 'Magnesium Hardness', 'is_default' => false],
                ['key' => 'total_hardness', 'unit' => 'mg/L', 'name' => 'Total Hardness', 'is_default' => false],
                ['key' => 'lsi', 'unit' => '', 'name' => 'Langelier Saturation Index (LSI)', 'is_default' => false],
            ],
        ],
    ],
];
