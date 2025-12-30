<?php

namespace Tests\Feature\Horticulture\CropLifeCycle;

use CropLifeCycleColumnConstant;
use Symfony\Component\HttpFoundation\Response;
use Tests\Feature\Horticulture\CropLifeCycle\DataProvider\CropLifeCycleTestDataProvider;
use Tests\TestCase;

class CropLifeCycleTest extends TestCase
{
    use CropLifeCycleTestDataProvider;

    /**
     * @dataProvider getInvalidData
     */
    public function test_can_check_invalid_data($data, $columnName): void
    {
        $response = $this->actingAs($this->user)->postJson('/api/crop-life-cycles', $data);
        $response->assertStatus(Response::HTTP_EXPECTATION_FAILED);
        $response->assertJsonStructure($this->getInvalidPayloadStructure([$columnName]));
    }

    /** @dataProvider getListPayloadStructure */
    public function test_can_confirm_payload_of_crop_life_cycle_list_api(array $payloadStructure): void
    {
        $response = $this->actingAs($this->user)->getJson('/api/crop-life-cycles');
        $response->assertJsonStructure($payloadStructure);
        $response->assertStatus(Response::HTTP_OK);
    }

    /** @dataProvider getValidDataWithJsonStructure */
    public function test_can_create_crop_life_cycle_api($data, $payloadStructure)
    {
        $response = $this->actingAs($this->user)->postJson('/api/crop-life-cycles', $data);
        $response->assertStatus(Response::HTTP_CREATED);
        $response->assertJsonStructure($payloadStructure);

        $responseContent = json_decode($response->getContent());

        $data['id'] = $responseContent->body->id;
        $this->assertObjectNotHasAttribute('errors', $responseContent);
        $this->assertJsonStringEqualsJsonString(json_encode($data), json_encode($responseContent->data));
    }

    /** @dataProvider getValidDataWithJsonStructure */
    public function test_can_check_crop_life_cycle_update_api($data, $payloadStructure)
    {
        $response = $this->actingAs($this->user)->postJson('/api/crop-life-cycles', $data);
        $response->assertStatus(Response::HTTP_CREATED);

        $cropLifeCycleData = json_decode($response->getContent())->body;

        $data['id'] = $cropLifeCycleData->id;
        $data[CropLifeCycleColumnConstant::CROP_STAGE_NAME] = 'Updated Crop Stage Name';
        $data[CropLifeCycleColumnConstant::STARTED_IN_DAYS] = 91;
        $data[CropLifeCycleColumnConstant::ENDED_IN_DAYS] = 91;

        $response = $this->actingAs($this->user)->putJson('/api/crop-life-cycles/'.$cropLifeCycleData?->id, $data);

        $response->assertStatus(Response::HTTP_OK)
            ->assertJsonStructure($payloadStructure)
            ->assertJsonFragment($data);
        $responseContent = json_decode($response->getContent());
        $this->assertObjectNotHasAttribute('errors', $responseContent);
    }

    /** @dataProvider getValidData */
    public function test_can_check_crop_life_cycle_delete_api($data): void
    {
        $response = $this->actingAs($this->user)->postJson('/api/crop-life-cycles', $data);
        $response->assertStatus(Response::HTTP_CREATED);

        $cropLifeCycleData = json_decode($response->getContent())->body;
        $response = $this->actingAs($this->user)->deleteJson('/api/crop-life-cycles/'.$cropLifeCycleData->id);
        $response->assertStatus(Response::HTTP_ACCEPTED);

        $response = $this->actingAs($this->user)->getJson('/api/crop-life-cycles/'.$cropLifeCycleData->id);
        $response->assertStatus(Response::HTTP_NOT_FOUND);
    }

    /** @dataProvider getValidDataWithJsonStructure */
    public function test_can_check_crop_life_cycle_detail_api($data, $payloadStructure)
    {
        $response = $this->actingAs($this->user)->postJson('/api/crop-life-cycles', $data);
        $response->assertStatus(Response::HTTP_CREATED);

        $cropLifeCycleData = json_decode($response->getContent())->body;

        $response = $this->actingAs($this->user)->getJson('/api/crop-life-cycles/'.$cropLifeCycleData->id);

        $response->assertStatus(Response::HTTP_OK)
            ->assertJsonStructure($payloadStructure)
            ->assertJsonFragment($data);
        $responseContent = json_decode($response->getContent());
        $this->assertObjectNotHasAttribute('errors', $responseContent);
    }
}
