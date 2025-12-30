<?php

namespace App\Models\Concerns\DefaultValue\MapLayer;

interface MapLayerSeedData
{
    public const LAYER_BORE = 'bore';

    public const LAYER_BOUNDARY = 'boundary';

    public const LAYER_FENCE_LINE = 'fence_line';

    public const LAYER_HIGHWAY = 'highway';

    public const LAYER_MINOR_ROAD_TRACK = 'minor_road_track';

    public const LAYER_HOMESTEAD = 'homestead';

    public const LAYER_POLY_PIPE = 'poly_pipe';

    public const LAYER_REPEATER = 'repeater';

    public const LAYER_RIVER_STREAMS = 'river_streams';

    public const LAYER_TURKEY_NEST = 'turkey_nest';

    public const LAYER_TURKEY_NEST_ABANDONED = 'turkey_nest_abandoned';

    public const LAYER_WATER_TANK = 'water_tank';

    public const LAYER_WETLAND = 'wetland';

    public const LAYER_YARDS = 'yards';

    public const LAYER_INVISIBLE_FENCE_LINE = 'invisible_fence_line';

    public const LAYER_CADASTRAL_BOUNDARY = 'cadastral_boundary';

    public const LAYER_GENERAL_BUILDING = 'general_building';

    public const LAYER_LAKE_LAGOON = 'lake_lagoon';

    public const LAYER_LANDING_GROUND = 'landing_ground';

    public const LAYER_PUMP_OUT_POINT = 'pump_out_point';

    public const LAYER_RELIEF_RIDGE = 'relief_ridge';

    public const LAYER_SPRING = 'spring';

    public const LAYER_STOCK_DRAFTING_POINT = 'stock_drafting_point';

    public const LAYER_LAKE_LINE = 'lake_line';

    public const LAYER_RIDGE = 'ridge';

    public const LAYER_DAM = 'dam';

    public const LAYER_WATER_HOLE = 'water_hole';

    public const LAYERS = [
        [
            'name' => self::LAYER_BORE,
            'style' => [
                'style' => [
                    'html' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="15" height="15" fill="#25580A">
                                      <circle cx="12" cy="12" r="9" />
                                    </svg>',
                    'className' => '',
                    'iconSize' => [18, 40],
                    'iconA nchor' => [12, 40],
                ],
                'font' => [
                    'labelFontFamily' => 'Nunito, sans-serif',
                    'labelFontSize' => '14px',
                    'labelFontColor' => '#25580A',
                    'labelFontweight' => 600,
                ],
            ],
            'feature_type' => 'Point',
            'visible_zoom_level' => 12,
            'label_visible_zoom_level' => 12,
        ],
        [
            'name' => self::LAYER_BOUNDARY,
            'style' => [
                'style' => [
                    'color' => '#EC9A1D',
                    'weight' => 2,
                    'fillColor' => '#ffffff',
                    'fillOpacity' => 0.3,
                    'lineCap' => 'round',
                    'lineJoin' => 'round',
                ],
                'font' => [
                    'labelFontFamily' => 'Nunito, sans-serif',
                    'labelFontSize' => '14px',
                    'labelFontColor' => '#EC9A1D',
                ],
            ],
            'feature_type' => 'Polygon',
            'visible_zoom_level' => 1,
            'label_visible_zoom_level' => 11,
        ],
        [
            'name' => self::LAYER_FENCE_LINE,
            'style' => [
                'style' => [
                    'color' => '#000000',
                    'weight' => 1,

                ],
                'font' => [
                    'labelFontFamily' => 'Nunito, sans-serif',
                    'labelFontSize' => '12px',
                    'labelFontColor' => '#000000',
                    'labelFontweight' => 600,
                ],
            ],
            'feature_type' => 'line',
            'visible_zoom_level' => 1,
            'label_visible_zoom_level' => 11,
        ],
        [
            'name' => self::LAYER_INVISIBLE_FENCE_LINE,
            'style' => [
                'style' => [
                    'fillOpacity' => 0,
                    'opacity' => 0,
                ],
                'font' => [
                    'labelFontFamily' => 'Nunito, sans-serif',
                    'labelFontSize' => '12px',
                    'labelFontColor' => '#151414',
                    'labelFontweight' => 600,
                ],
            ],
            'feature_type' => 'polygon',
            'visible_zoom_level' => 1,
            'label_visible_zoom_level' => 11,
        ],
        [
            'name' => self::LAYER_HIGHWAY,
            'style' => [
                'style' => [
                    'color' => '#F1884D',
                    'weight' => 2,
                ],
                'font' => [
                    'labelFontFamily' => 'Nunito, sans-serif',
                    'labelFontSize' => '12px',
                    'labelFontColor' => '#F1884D',
                ],
            ],
            'feature_type' => 'Line',
            'visible_zoom_level' => 11,
            'label_visible_zoom_level' => 12,
        ],
        [
            'name' => self::LAYER_MINOR_ROAD_TRACK,
            'style' => [
                'style' => [
                    'color' => '#ff0000',
                    'weight' => 1,
                    'dashArray' => '10,15',
                ],
                'font' => [
                    'labelFontFamily' => 'Nunito, sans-serif',
                    'labelFontSize' => '12px',
                    'labelFontColor' => '#F1884D',
                ],
            ],
            'feature_type' => 'Line',
            'visible_zoom_level' => 11,
            'label_visible_zoom_level' => 12,
        ],
        [
            'name' => self::LAYER_HOMESTEAD,
            'style' => [
                'style' => [
                    'html' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="15" height="15" fill="#EFD919" stroke="#FB4E4E" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                              <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                            </svg>',
                    'className' => '',
                    'iconSize' => [18, 40],
                    'iconAnchor' => [12, 40],

                ],
                'font' => [
                    'labelFontFamily' => 'Nunito, sans-serif',
                    'labelFontSize' => '12px',
                    'labelFontColor' => '#EFD919',
                ],
            ],
            'feature_type' => 'Point',
            'visible_zoom_level' => 10,
            'label_visible_zoom_level' => 12,
        ],
        [
            'name' => self::LAYER_POLY_PIPE,
            'style' => [
                'style' => [
                    'color' => '#1EF133',
                    'weight' => 1,

                ],
                'font' => [
                    'labelFontFamily' => 'Nunito, sans-serif',
                    'labelFontSize' => '12px',
                    'labelFontColor' => 'blue',
                ],
            ],
            'feature_type' => 'Line',
            'visible_zoom_level' => 12,
            'label_visible_zoom_level' => 12,
        ],
        [
            'name' => self::LAYER_REPEATER,
            'style' => [
                'style' => [
                    'html' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="15" height="15" fill="#D4A427">
                              <circle cx="12" cy="12" r="9" />
                            </svg>',
                    'className' => '',
                    'iconSize' => [24, 40],
                    'iconAnchor' => [12, 40],

                ],
                'font' => [
                    'labelFontFamily' => 'Nunito, sans-serif',
                    'labelFontSize' => '12px',
                    'labelFontColor' => '#D4A427',
                ],
            ],
            'feature_type' => 'Point',
            'visible_zoom_level' => 12,
            'label_visible_zoom_level' => 12,
        ],
        [
            'name' => self::LAYER_RIVER_STREAMS,
            'style' => [
                'style' => [
                    'color' => '#4DA8BC',
                    'weight' => 2,
                ],
                'font' => [
                    'labelFontFamily' => 'Nunito, sans-serif',
                    'labelFontSize' => '12px',
                    'labelFontColor' => 'blue',
                ],
            ],
            'feature_type' => 'Line',
            'visible_zoom_level' => 11,
            'label_visible_zoom_level' => 12,
        ],
        [
            'name' => self::LAYER_TURKEY_NEST,
            'style' => [
                'style' => [
                    'html' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="15" height="15" fill="#D8F621">
                                  <polygon points="12 2 22 21 2 21"/>
                                </svg>',
                    'className' => '',
                    'iconSize' => [24, 40],
                    'iconAnchor' => [12, 40],

                ],
                'font' => [
                    'labelFontFamily' => 'Nunito, sans-serif',
                    'labelFontSize' => '10px',
                    'labelFontColor' => '#D8F621',
                ],
            ],
            'feature_type' => 'Point',
            'visible_zoom_level' => 12,
            'label_visible_zoom_level' => 12,
        ],
        [
            'name' => self::LAYER_TURKEY_NEST_ABANDONED,
            'style' => [
                'style' => [
                    'html' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="15" height="15" fill="#FDC832">
                                  <polygon points="12 2 22 21 2 21"/>
                                </svg>',
                    'className' => '',
                    'iconSize' => [24, 24],
                    'iconAnchor' => [12, 18],

                ],
                'font' => [
                    'labelFontFamily' => 'Nunito, sans-serif',
                    'labelFontSize' => '12px',
                    'labelFontColor' => 'blue',
                ],
            ],
            'feature_type' => 'Point',
            'visible_zoom_level' => 12,
            'label_visible_zoom_level' => 12,
        ],
        [
            'name' => self::LAYER_WATER_TANK,
            'style' => [
                'style' => [
                    'html' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="15" height="15" fill="#64DAFF">
                                  <rect width="18" height="18" x="3" y="3" rx="0" ry="0"/>
                                </svg>',
                    'className' => '',
                    'iconSize' => [24, 40],
                    'iconAnchor' => [12, 40],
                ],
                'font' => [
                    'labelFontFamily' => 'Nunito, sans-serif',
                    'labelFontSize' => '14px',
                    'labelFontColor' => '#64DAFF',
                ],
            ],
            'feature_type' => 'Point',
            'visible_zoom_level' => 12,
            'label_visible_zoom_level' => 12,
        ],
        [
            'name' => self::LAYER_WETLAND,
            'style' => [
                'style' => [
                    'color' => '#A0FACF',
                    'weight' => 1,
                    'fillColor' => '#A0FACF',
                    'fillOpacity' => 0.6,
                ],
                'font' => [
                    'labelFontFamily' => 'Nunito, sans-serif',
                    'labelFontSize' => '12px',
                    'labelFontColor' => 'blue',
                ],
            ],
            'feature_type' => 'Polygon',
            'visible_zoom_level' => 10,
            'label_visible_zoom_level' => 12,
        ],
        [
            'name' => self::LAYER_YARDS,
            'style' => [
                'style' => [
                    'html' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="15" height="15" fill="#FB4E4E">
                                  <polygon points="12 2 22 21 2 21"/>
                                </svg>',
                    'className' => '',
                    'iconSize' => [24, 40],
                    'iconAnchor' => [12, 40],

                ],
                'font' => [
                    'labelFontFamily' => 'Nunito, sans-serif',
                    'labelFontSize' => '10px',
                    'labelFontColor' => '#FB4E4E',
                ],
            ],
            'feature_type' => 'Point',
            'visible_zoom_level' => 12,
            'label_visible_zoom_level' => 12,
        ],
        [
            'name' => self::LAYER_CADASTRAL_BOUNDARY,
            'style' => [
                'style' => [
                    'color' => '#09db3d',
                    'weight' => 2,
                    'fillColor' => '#ffffff',
                    'fillOpacity' => 0,
                    'lineCap' => 'round',
                    'lineJoin' => 'round',

                ],
                'font' => [
                    'labelFontFamily' => 'Nunito, sans-serif',
                    'labelFontSize' => '12px',
                    'labelFontColor' => '#EC9A1D ',
                ],
            ],
            'feature_type' => 'Point',
            'visible_zoom_level' => 10,
            'label_visible_zoom_level' => 12,
        ],
        [
            'name' => self::LAYER_GENERAL_BUILDING,
            'style' => [
                'style' => [
                    'html' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="15" height="15">
                                <rect x="3" y="3" width="18" height="18" fill="black"/>
                              </svg>',
                    'className' => '',
                    'iconSize' => [24, 40],
                    'iconAnchor' => [12, 40],

                ],
                'font' => [
                    'labelFontFamily' => 'Nunito, sans-serif',
                    'labelFontSize' => '12px',
                    'labelFontcolor' => 'black',
                ],
            ],
            'feature_type' => 'Point',
            'visible_zoom_level' => 12,
            'label_visible_zoom_level' => 12,
        ],
        [
            'name' => self::LAYER_LAKE_LAGOON,
            'style' => [
                'style' => [
                    'color' => '#0000FF',
                    'weight' => 1,
                ],
                'font' => [
                    'labelFontFamily' => 'Nunito, sans-serif',
                    'labelFontSize' => '12px',
                    'labelFontcolor' => '#0000FF',
                ],
            ],
            'feature_type' => 'Polygon',
            'visible_zoom_level' => 11,
            'label_visible_zoom_level' => 12,
        ],
        [
            'name' => self::LAYER_LANDING_GROUND,
            'style' => [
                'style' => [
                    'html' => '<svg xmlns="http://www.w3.org/2000/svg" height="15" width="15" viewBox="0 0 24 24">
                                  <circle cx="12" cy="12" r="10" fill="transparent" stroke="red" stroke-width="2" />
                                  <line x1="4" y1="12" x2="20" y2="12" stroke="red" stroke-width="2" />
                                </svg>',
                    'className' => '',
                    'iconSize' => [24, 40],
                    'iconAnchor' => [12, 40],
                ],
                'font' => [
                    'labelFontFamily' => 'Nunito, sans-serif',
                    'labelFontSize' => '12px',
                    'labelFontcolor' => 'red',
                ],
            ],
            'feature_type' => 'Point',
            'visible_zoom_level' => 12,
            'label_visible_zoom_level' => 12,
        ],
        [
            'name' => self::LAYER_PUMP_OUT_POINT,
            'style' => [
                'style' => [
                    'html' => '<svg xmlns="
                                http://www.w3.org/2000/svg"
                                height="15" width="15" viewBox="0 0 24 24" fill="purple"><polygon points="12 2 22 22 2 22" /><text x="50%" y="60%" dominant-baseline="middle" text-anchor="middle" font-size="8" fill="#ffffff">P</text></svg>',
                    'className' => '',
                    'iconSize' => [24, 40],
                    'iconAnchor' => [12, 40],
                ],
                'font' => [
                    'labelFontFamily' => 'Nunito, sans-serif',
                    'labelFontSize' => '12px',
                    'labelFontColor' => 'purple',
                    'labelFontweight' => 600,
                ],
            ],
            'feature_type' => 'Point',
            'visible_zoom_level' => 12,
            'label_visible_zoom_level' => 12,
        ],
        [
            'name' => self::LAYER_RELIEF_RIDGE,
            'style' => [
                'style' => [
                    'color' => '#9C7314',
                    'weight' => 3,
                    'lineJoin' => 'round',

                ],
                'font' => [
                    'labelFontFamily' => 'Nunito, sans-serif',
                    'labelFontSize' => '12px',
                    'labelFontcolor' => '#9C7314',
                ],
            ],
            'feature_type' => 'Line',
            'visible_zoom_level' => 12,
            'label_visible_zoom_level' => 12,
        ],
        [
            'name' => self::LAYER_SPRING,
            'style' => [
                'style' => [
                    'html' => '<svg xmlns="http://www.w3.org/2000/svg" height="15" width="15" viewBox="0 0 24 24">
                                  <circle cx="12" cy="12" r="10" fill="rgba(191, 192, 193, 0.3)" stroke="purple" stroke-width="2" />
                                  <text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle" font-size="12" fill="purple">S</text>
                                </svg>',
                    'className' => '',
                    'iconSize' => [24, 40],
                    'iconAnchor' => [12, 40],

                ],
                'font' => [
                    'labelFontFamily' => 'Nunito, sans-serif',
                    'labelFontSize' => '12px',
                    'labelFontcolor' => 'blue',
                ],
            ],
            'feature_type' => 'Point',
            'visible_zoom_level' => 12,
            'label_visible_zoom_level' => 12,
        ],
        [
            'name' => self::LAYER_STOCK_DRAFTING_POINT,
            'style' => [
                'style' => [

                    'html' => '<svg xmlns="http://www.w3.org/2000/svg" height="15" width="15" viewBox="0 0 24 24">
                                  <rect x="3" y="3" width="18" height="18" fill="rgba(191, 192, 193, 0.3)" stroke="black" stroke-width="1" />
                                </svg>',
                    'className' => '',
                    'iconSize' => [24, 40],
                    'iconAnchor' => [12, 40],
                ],
                'font' => [
                    'labelFontFamily' => 'Nunito, sans-serif',
                    'labelFontSize' => '12px',
                    'labelFontcolor' => 'black',
                ],
            ],
            'feature_type' => 'Point',
            'visible_zoom_level' => 12,
            'label_visible_zoom_level' => 12,
        ],
        [
            'name' => self::LAYER_LAKE_LINE,
            'style' => [
                'style' => [
                    'color' => '#032cfc',
                    'weight' => 1,
                ],
                'font' => [],
            ],
            'feature_type' => 'Line',
            'visible_zoom_level' => 11,
            'label_visible_zoom_level' => 15,
        ],
        [
            'name' => self::LAYER_RIDGE,
            'style' => [
                'style' => [
                    'color' => '#032cfc',
                    'weight' => 1,
                ],
                'font' => [],
            ],
            'feature_type' => 'Line',
            'visible_zoom_level' => 11,
            'label_visible_zoom_level' => 15,
        ],
        [
            'name' => self::LAYER_DAM,
            'style' => [
                'style' => [
                    'html' => "<svg xmlns=\"http:\/\/
                                    www.w3.org\/2000\/svg\"
                                    viewBox=\"0 0 15 15\" width=\"15\" height=\"15\"><circle cx=\"7.5\" cy=\"7.5\" r=\"6.75\" fill=\"none\" stroke=\"#2ECC71\" stroke-width=\"1.5\"\/><text x=\"50%\" y=\"50%\" text-anchor=\"middle\" dy=\".3em\" font-size=\"6.67\" fill=\"#2ECC71\">D<\/text><\/svg>",
                    'className' => '',
                    'iconSize' => [18, 40],
                    'iconAnchor' => [12, 40],

                ],
                'font' => [
                    'labelFontFamily' => 'Nunito, sans-serif',
                    'labelFontSize' => '14px',
                    'labelFontcolor' => '#2ECC71',
                    'labelFontWeight' => 600,
                ],
            ],
            'feature_type' => 'Point',
            'visible_zoom_level' => 12,
            'label_visible_zoom_level' => 12,
        ],
        [
            'name' => self::LAYER_WATER_HOLE,
            'style' => [
                'style' => [
                    'html' => "<svg width=\"20\" height=\"20\" xmlns=\"http:\/\/www.w3.org\/2000\/svg\">
                                    <circle cx=\"10\" cy=\"10\" r=\"8\" stroke=\"lightblue\" stroke-width=\"1\" fill=\"transparent\" \/>
                                    <text x=\"50%\" y=\"50%\" dominant-baseline=\"middle\" text-anchor=\"middle\" font-family=\"Arial\" font-size=\"8\" stroke=\"lightblue\" stroke-width=\"0.5\" fill=\"lightblue\">WH<\/text>
                                    <\/svg>",
                    'className' => '',
                    'iconSize' => [18, 40],
                    'iconAnchor' => [12, 40],
                ],
                'font' => [
                    'labelFontFamily' => 'Nunito, sans-serif',
                    'labelFontSize' => '14px',
                    'labelFontcolor' => '#32a5e3',
                    'labelFontWeight' => 600,
                ],
            ],
            'feature_type' => 'Point',
            'visible_zoom_level' => 12,
            'label_visible_zoom_level' => 12,
        ],
    ];
}
