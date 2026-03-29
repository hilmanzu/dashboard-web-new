<?php

namespace Tests\Feature;

use App\Models\LNGNomination;
use App\Models\User;
use Tests\TestCase;

class LNGNominationTest extends TestCase
{
    /**
     * A basic feature test example.
     *
     * @return void
     */
    public function test_store_LNGNominationTest()
    {
        $user = User::find(2);
        $this->actingAs($user, 'web');

        $payload = [
            'nomination_date' => '2022-12-18',
            'conversion_unit' => 10,
            'confirmation_bbtud' => 11,
            'ghv' => 1000,
            'days' => [
                [
                    'id' => null,
                    'operation_day' => 1,
                    'details' => [
                        [
                            'id' => null,
                            'start_time' => '01:00',
                            'end_time' => '02:00',
                            'tua' => 1,
                            'pgn' => 1,
                            'total' => 2,
                            'pli_availability' => 1
                        ],
                        [
                            'id' => null,
                            'start_time' => '02:00',
                            'end_time' => '03:00',
                            'tua' => 2,
                            'pgn' => 2,
                            'total' => 4,
                            'is_revision' => true
                        ]
                    ]
                ],
                [
                    'id' => null,
                    'operation_day' => 2,
                    'details' => [
                        [
                            'id' => null,
                            'start_time' => '01:00',
                            'end_time' => '02:00',
                            'tua' => 1,
                            'pgn' => 1,
                            'total' => 2
                        ],
                        [
                            'id' => null,
                            'start_time' => '02:00',
                            'end_time' => '03:00',
                            'tua' => 2,
                            'pgn' => 2,
                            'total' => 4
                        ]
                    ]
                ],
                [
                    'id' => null,
                    'operation_day' => 3,
                    'details' => [
                        [
                            'id' => null,
                            'start_time' => '01:00',
                            'end_time' => '02:00',
                            'tua' => 1,
                            'pgn' => 1,
                            'total' => 2
                        ],
                        [
                            'id' => null,
                            'start_time' => '02:00',
                            'end_time' => '03:00',
                            'tua' => 2,
                            'pgn' => 2,
                            'total' => 4
                        ]
                    ]
                ],
                [
                    'id' => null,
                    'operation_day' => 4,
                    'details' => [
                        [
                            'id' => null,
                            'start_time' => '01:00',
                            'end_time' => '02:00',
                            'tua' => 1,
                            'pgn' => 1,
                            'total' => 2
                        ],
                        [
                            'id' => null,
                            'start_time' => '02:00',
                            'end_time' => '03:00',
                            'tua' => 2,
                            'pgn' => 2,
                            'total' => 4
                        ]
                    ]
                ],
                [
                    'id' => null,
                    'operation_day' => 5,
                    'details' => [
                        [
                            'id' => null,
                            'start_time' => '01:00',
                            'end_time' => '02:00',
                            'tua' => 1,
                            'pgn' => 1,
                            'total' => 2
                        ],
                        [
                            'id' => null,
                            'start_time' => '02:00',
                            'end_time' => '03:00',
                            'tua' => 2,
                            'pgn' => 2,
                            'total' => 4
                        ]
                    ]
                ],
                [
                    'id' => null,
                    'operation_day' => 6,
                    'details' => [
                        [
                            'id' => null,
                            'start_time' => '01:00',
                            'end_time' => '02:00',
                            'tua' => 1,
                            'pgn' => 1,
                            'total' => 2
                        ],
                        [
                            'id' => null,
                            'start_time' => '02:00',
                            'end_time' => '03:00',
                            'tua' => 2,
                            'pgn' => 2,
                            'total' => 4
                        ]
                    ]
                ],
                [
                    'id' => null,
                    'operation_day' => 7,
                    'details' => [
                        [
                            'id' => null,
                            'start_time' => '01:00',
                            'end_time' => '02:00',
                            'tua' => 1,
                            'pgn' => 1,
                            'total' => 2
                        ],
                        [
                            'id' => null,
                            'start_time' => '02:00',
                            'end_time' => '03:00',
                            'tua' => 2,
                            'pgn' => 2,
                            'total' => 4
                        ]
                    ]
                ]
            ]
        ];
        $this->post(route('lngNomination.store'), $payload)->assertStatus(204);
    }

    public function test_update_LNGNomination()
    {
        $user = User::find(1);
        $this->actingAs($user, 'web');
        $payload = [
            'id' => 1,
            'status' => LNGNomination::LNG_NOMINATION_STATUS_ON_PROGRESS,
            'nomination_date' => '2022-12-18',
            'days' => [
                [
                    'id' => 1,
                    'lng_nomination_id' => 3,
                    'operation_day' => 1,
                    'details' => [
                        [
                            'id' => 1,
                            'start_time' => '01:00',
                            'end_time' => '02:00',
                            'tua' => 2,
                            'pgn' => 2,
                            'total' => 4
                        ],
                        [
                            'id' => null,
                            'start_time' => '04:00',
                            'end_time' => '05:00',
                            'tua' => 2,
                            'pgn' => 2,
                            'total' => 4
                        ]
                    ]
                ],
                [
                    'id' => 2,
                    'lng_nomination_id' => 3,
                    'operation_day' => 2,
                    'details' => [
                        [
                            'id' => 3,
                            'start_time' => '01:00',
                            'end_time' => '02:00',
                            'tua' => 1,
                            'pgn' => 1,
                            'total' => 2
                        ],
                        [
                            'id' => 4,
                            'start_time' => '03:00',
                            'end_time' => '04:00',
                            'tua' => 2,
                            'pgn' => 2,
                            'total' => 4
                        ]
                    ]
                ],
                [
                    'id' => 3,
                    'lng_nomination_id' => 3,
                    'operation_day' => 3,
                    'details' => [
                        [
                            'id' => 5,
                            'start_time' => '01:00',
                            'end_time' => '02:00',
                            'tua' => 1,
                            'pgn' => 1,
                            'total' => 2
                        ],
                        [
                            'id' => 6,
                            'start_time' => '02:00',
                            'end_time' => '03:00',
                            'tua' => 2,
                            'pgn' => 2,
                            'total' => 4
                        ]
                    ]
                ],
                [
                    'id' => 4,
                    'lng_nomination_id' => 3,
                    'operation_day' => 4,
                    'details' => [
                        [
                            'id' => 7,
                            'start_time' => '01:00',
                            'end_time' => '02:00',
                            'tua' => 1,
                            'pgn' => 1,
                            'total' => 2
                        ],
                        [
                            'id' => 8,
                            'start_time' => '02:00',
                            'end_time' => '03:00',
                            'tua' => 2,
                            'pgn' => 2,
                            'total' => 4
                        ]
                    ]
                ],
                [
                    'id' => 5,
                    'lng_nomination_id' => 3,
                    'operation_day' => 5,
                    'details' => [
                        [
                            'id' => 9,
                            'start_time' => '01:00',
                            'end_time' => '02:00',
                            'tua' => 1,
                            'pgn' => 1,
                            'total' => 2
                        ],
                        [
                            'id' => 10,
                            'start_time' => '02:00',
                            'end_time' => '03:00',
                            'tua' => 2,
                            'pgn' => 2,
                            'total' => 4
                        ]
                    ]
                ],
                [
                    'id' => 6,
                    'lng_nomination_id' => 3,
                    'operation_day' => 6,
                    'details' => [
                        [
                            'id' => 11,
                            'start_time' => '01:00',
                            'end_time' => '02:00',
                            'tua' => 1,
                            'pgn' => 1,
                            'total' => 2
                        ],
                        [
                            'id' => 12,
                            'start_time' => '02:00',
                            'end_time' => '03:00',
                            'tua' => 2,
                            'pgn' => 2,
                            'total' => 4
                        ]
                    ]
                ],
                [
                    'id' => 7,
                    'lng_nomination_id' => 3,
                    'operation_day' => 7,
                    'details' => [
                        [
                            'id' => null,
                            'start_time' => '01:00',
                            'end_time' => '02:00',
                            'tua' => 1,
                            'pgn' => 1,
                            'total' => 2
                        ],
                        [
                            'id' => null,
                            'start_time' => '02:00',
                            'end_time' => '03:00',
                            'tua' => 2,
                            'pgn' => 2,
                            'total' => 4
                        ]
                    ]
                ]
            ]
        ];
        $this->putJson(route('lngNomination.update', 1), $payload)->assertStatus(204);

    }

    public function test_delete_LNGNomination()
    {
        $this->deleteJson(route('lngNomination.destroy', 1))->assertStatus(204);
    }

    public function test_show_LNGNomination()
    {
        $response = $this->getJson(route('lngNomination.show', '1'))->assertStatus(200);
        $response->assertStatus(200);
    }

    public function test_export()
    {
        $response = $this->get(route('lngNomination.export'))->assertStatus(200);
    }

    public function test_download()
    {
        $user = User::find(1);
        $this->actingAs($user, 'web');
        $lngNomination = LNGNomination::find(1);
        $nomination_date = date_format(date_create($lngNomination->nomination_date), 'Y-m-d');
        $response = $this->get(route('lngNomination.download', $lngNomination->id))->assertStatus(200);
        $response->assertDownload("LNG_NOMINATION_{$nomination_date}.xlsx");
    }


}
