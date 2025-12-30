<?php

namespace Tests\Feature\Horticulture\Paddock;

use Database\Seeders\Seeders\RegionSeeder;
use Illuminate\Support\Facades\Artisan;
use Modules\Horticulture\Models\Concerns\ColumnConstants\PaddockColumnConstant;
use Symfony\Component\HttpFoundation\Response;
use Tests\Feature\Horticulture\Paddock\DataProvider\PaddockTestDataProvider;
use Tests\TestCase;

class PaddockTest extends TestCase
{
    use PaddockTestDataProvider;

    public function initialize(): void
    {
        parent::initialize();
        Artisan::call('db:seed', ['--class' => RegionSeeder::class]);
    }

    /** @dataProvider getPaginatedPayloadStructure */
    public function test_can_confirm_payload_of_paddock_list_api(array $payloadStructure): void
    {
        $response = $this->actingAs($this->user)->getJson('/api/paddocks');
        $response->assertJsonStructure($payloadStructure);
        $response->assertStatus(Response::HTTP_OK);
    }

    /** @dataProvider  getInvalidData */
    public function test_can_validate_invalid_data_provided_to_paddock_create_api(
        $data,
        $errorNodes,
        $numberOfErrorExpected
    ): void {
        $response = $this->actingAs($this->user)->postJson('api/paddocks', $data);

        $responseContent = json_decode($response->getContent(), true);

        $response->assertStatus(Response::HTTP_EXPECTATION_FAILED);

        foreach ($errorNodes as $errorNode) {
            $this->assertArrayHasKey($errorNode, $responseContent['errors']);
        }

        $this->assertEquals(count($responseContent['errors']), $numberOfErrorExpected);
    }

    /**
     * @dataProvider getValidData
     */
    public function test_can_check_delete_paddock_delete_api(array $validData): void
    {
        $customerProperty = $this->getCustomerPropertyData();
        $validData[PaddockColumnConstant::CUSTOMER_PROPERTY_ID] = $customerProperty->id;

        $response = $this->actingAs($this->user)->postJson('api/paddocks', $validData);

        $paddock = json_decode($response->getContent())->data;

        $response = $this->actingAs($this->user)->deleteJson('/api/paddocks/'.$paddock->id);

        $response->assertStatus(Response::HTTP_ACCEPTED);
        $this->assertObjectNotHasProperty('errors', $paddock);

        $response = $this->actingAs($this->user)->getJson('api/paddocks/'.$paddock->id);

        $response->assertStatus(Response::HTTP_NOT_FOUND);
    }

    /** @dataProvider getValidDataWithJsonStructure */
    public function test_can_check_paddock_create_api($data, $payloadStructure)
    {
        $customerProperty = $this->getCustomerPropertyData();

        $data[PaddockColumnConstant::CUSTOMER_PROPERTY_ID] = $customerProperty->id;
        $response = $this->actingAs($this->user)->postJson('api/paddocks', $data);

        $response->assertStatus(Response::HTTP_CREATED);
        $response->assertJsonStructure($payloadStructure);

        $responseContent = json_decode($response->getContent());
        $data['id'] = $responseContent->data->id;
        $data[PaddockColumnConstant::NAME] = $responseContent->data->name;
        $data[PaddockColumnConstant::CUSTOMER_PROPERTY_ID] = $customerProperty->id;
        $data[PaddockColumnConstant::CUSTOMER_ID] = $responseContent->data->customer_id;

        $this->assertObjectNotHasProperty('errors', $responseContent);
        //        $this->assertJsonStringEqualsJsonString(json_encode($data), json_encode($responseContent->data));
    }

    /** @dataProvider getValidDataWithJsonStructure */
    public function test_can_check_paddock_update_api($data, $payloadStructure)
    {
        $customerProperty = $this->getCustomerPropertyData();

        $data[PaddockColumnConstant::CUSTOMER_PROPERTY_ID] = $customerProperty->id;
        $response = $this->actingAs($this->user)->postJson('api/paddocks', $data);
        $paddock = json_decode($response->getContent())->data;

        $data['id'] = $paddock->id;
        $data[PaddockColumnConstant::NAME] = 'Paddock name - changed';
        $data[PaddockColumnConstant::CUSTOMER_PROPERTY_ID] = $customerProperty->id;
        $data[PaddockColumnConstant::CUSTOMER_ID] = $paddock->customer_id;

        $response = $this->actingAs($this->user)->putJson('/api/paddocks/'.$paddock->id, $data);

        $response->assertStatus(Response::HTTP_OK);
        $response->assertJsonStructure($payloadStructure);
        $responseContent = json_decode($response->getContent());
        $this->assertObjectNotHasProperty('errors', $responseContent);
        //        $this->assertJsonStringEqualsJsonString(json_encode($data), json_encode($responseContent->data));
    }
}
