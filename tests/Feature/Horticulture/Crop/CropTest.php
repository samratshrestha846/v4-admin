<?php

namespace Tests\Feature\Horticulture\Crop;

use CropColumnConstant;
use Symfony\Component\HttpFoundation\Response;
use Tests\Feature\Horticulture\Crop\DataProvider\CropTestDataProvider;
use Tests\TestCase;

class CropTest extends TestCase
{
    use CropTestDataProvider;

    /**
     * @dataProvider getPaginatedPayloadStructure
     */
    public function test_can_list_crops(array $payloadStructure): void
    {
        $this->insertCropData();
        $response = $this->actingAs($this->user)->getJson('/api/crops');
        $response->assertJsonStructure($payloadStructure);
        $response->assertStatus(Response::HTTP_OK);

        $responseContent = json_decode($response->getContent() ?: []);

        $this->assertCount(10, $responseContent->data);
    }

    /** @dataProvider getValidDataWithJsonStructure */
    public function test_can_show_crops($data, $payloadStructure)
    {
        $response = $this->actingAs($this->user)->postJson('/api/crops', $data);
        $response->assertStatus(Response::HTTP_CREATED);

        $crops = json_decode($response->getContent())->body;

        $response = $this->actingAs($this->user)->getJson('/api/crops/'.$crops->id);

        $response->assertStatus(Response::HTTP_OK)
            ->assertJsonStructure($payloadStructure)
            ->assertJsonFragment($data);
        $responseContent = json_decode($response->getContent());
        $this->assertObjectNotHasAttribute('errors', $responseContent);
    }

    /** @dataProvider getInvalidData */
    public function test_can_check_invalid_data($data, $columnName): void
    {
        $response = $this->actingAs($this->user)->postJson('/api/crops', $data);
        $response->assertStatus(Response::HTTP_EXPECTATION_FAILED);
        $response->assertJsonStructure($this->getInvalidPayloadStructure([$columnName]));
    }

    /** @dataProvider getValidDataWithJsonStructure */
    public function test_can_create_crops(array $data, array $payloadStructure): void
    {
        $response = $this->actingAs($this->user)->postJson('/api/crops', $data);
        $response->assertStatus(Response::HTTP_CREATED);
        $response->assertJsonStructure($payloadStructure);

        $responseContent = json_decode($response->getContent());

        $data['id'] = $responseContent->body->id;
        $this->assertObjectNotHasAttribute('errors', $responseContent);
        $this->assertJsonStringEqualsJsonString(json_encode($data), json_encode($responseContent->data));
    }

    /** @dataProvider getValidDataWithJsonStructure */
    public function test_can_update_crops($data, $payloadStructure): void
    {
        $response = $this->actingAs($this->user)->postJson('/api/crops', $data);
        $response->assertStatus(Response::HTTP_CREATED);

        $crop = json_decode($response->getContent())->body;

        $data['id'] = $crop->id;
        $data[CropColumnConstant::NAME] = 'Crop Name - Changed';
        $data[CropColumnConstant::LIFE_SPAN_IN_DAYS] = $crop->life_span_in_days;

        $response = $this->actingAs($this->user)->putJson('/api/crops/'.$crop?->id, $data);

        $response->assertStatus(Response::HTTP_OK)
            ->assertJsonStructure($payloadStructure)
            ->assertJsonFragment($data);
        $responseContent = json_decode($response->getContent());
        $this->assertObjectNotHasAttribute('errors', $responseContent);
    }
}
