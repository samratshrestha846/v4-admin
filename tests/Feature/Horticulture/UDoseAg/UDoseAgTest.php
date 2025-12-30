<?php

namespace Tests\Feature\Horticulture\UDoseAg;

use Database\Seeders\Fakers\DeviceFaker;
use Database\Seeders\Seeders\DeviceConfigurationSeeder;
use Database\Seeders\Seeders\StockTypeSeeder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Artisan;
use Modules\Device\Constants\StockTypes;
use Modules\Device\Models\Device;
use Modules\Device\Models\StockType;
use Modules\Horticulture\Models\Concerns\ColumnConstants\UDoseAgColumnConstant;
use Symfony\Component\HttpFoundation\Response;
use Tests\Feature\Horticulture\UDoseAg\DataProvider\UDoseAgTestDataProvider;
use Tests\TestCase;

class UDoseAgTest extends TestCase
{
    use UDoseAgTestDataProvider;

    private ?Device $device;

    private ?Collection $stockTypes;

    public function initialize(): void
    {
        parent::initialize();
        Artisan::call('db:seed', ['--class' => StockTypeSeeder::class]);
        Artisan::call('db:seed', ['--class' => DeviceConfigurationSeeder::class]);
        Artisan::call('db:seed', ['--class' => DeviceFaker::class]);
        $this->stockTypes = StockType::all();
        $this->device = Device::first();
    }

    /** @dataProvider  getInvalidData */
    public function test_can_validate_invalid_data_provided_to_udose_ag_create_api(
        $data,
        $errorNodes,
        $numberOfErrorExpected
    ): void {
        $response = $this->actingAs($this->user)->postJson('api/udose-ags', $data);

        $responseContent = json_decode($response->getContent(), true);

        $response->assertStatus(Response::HTTP_EXPECTATION_FAILED);
        foreach ($errorNodes as $errorNode) {
            $this->assertArrayHasKey($errorNode, $responseContent['errors']);
        }
        $this->assertEquals(count($responseContent['errors']), $numberOfErrorExpected);
    }

    /**
     * @dataProvider getValidDataWithJsonStructure
     */
    public function test_can_create_on_valid_data_provided_to_udose_ag_create_api(
        array $validData,
        array $responseStructure
    ): void {
        $device = Device::first();
        $device->setAttribute('stock_type_id', $this->stockTypes->where('name', StockTypes::READY)->first()?->id);

        $device->saveQuietly();

        $validData[UDoseAgColumnConstant::DEVICE_ID] = $device->id;
        $validData[UDoseAgColumnConstant::CUSTOMER_ID] = $this->user->customer_id;

        $response = $this->actingAs($this->user)->postJson('api/udose-ags', $validData);
        $response->assertJsonStructure($responseStructure);

        $responseContent = json_decode($response->getContent());
        $validData['id'] = $responseContent->body->id;

        $response->assertStatus(Response::HTTP_CREATED);
        $this->assertObjectNotHasAttribute('errors', $responseContent);
        //        $this->assertJsonStringEqualsJsonString(json_encode($validData), json_encode($responseContent->body));
    }

    /** @dataProvider getPaginatedPayloadStructure */
    public function test_can_confirm_payload_of_udose_ag_list_api(array $payloadStructure): void
    {
        $response = $this->actingAs($this->user)->getJson('/api/udose-ags');
        $response->assertJsonStructure($payloadStructure);
        $response->assertStatus(Response::HTTP_OK);
    }

    /**
     * @dataProvider getValidDataWithJsonStructure
     */
    public function test_can_confirm_payload_of_udose_ag_detail_api(array $validData, array $payloadStructure): void
    {
        $device = Device::first();
        $device->setAttribute('stock_type_id', $this->stockTypes->where('name', StockTypes::READY)->first()?->id);

        $device->saveQuietly();

        $validData[UDoseAgColumnConstant::DEVICE_ID] = $device->id;
        $validData[UDoseAgColumnConstant::CUSTOMER_ID] = $this->user->customer_id;

        $response = $this->actingAs($this->user)->postJson('api/udose-ags', $validData);

        $responseContent = json_decode($response->getContent());
        $validData['id'] = $responseContent->body->id;

        $response = $this->actingAs($this->user)->getJson('api/udose-ags/'.$responseContent->body->id);

        $response->assertJsonStructure($payloadStructure);
        $response->assertStatus(Response::HTTP_OK);
        $this->assertObjectNotHasAttribute('errors', $responseContent);
        //        $this->assertJsonStringEqualsJsonString(json_encode($validData), json_encode($responseContent->body));
    }

    /**
     * @dataProvider getValidDataWithJsonStructure
     */
    public function test_can_update_with_valid_data_udose_ag_update_api(array $validData, array $payloadStructure): void
    {
        $device = Device::first();
        $device->setAttribute('stock_type_id', $this->stockTypes->where('name', StockTypes::READY)->first()?->id);

        $device->saveQuietly();

        $validData[UDoseAgColumnConstant::DEVICE_ID] = $device->id;
        $validData[UDoseAgColumnConstant::CUSTOMER_ID] = $this->user->customer_id;

        $response = $this->actingAs($this->user)->postJson('api/udose-ags', $validData);

        $responseContent = json_decode($response->getContent());
        $validData['id'] = $responseContent->body->id;
        /**
         *  Modification to existing data has been changed
         */
        $validData['name'] = 'UDose Ag Name -changed';

        $response = $this->actingAs($this->user)->putJson('api/udose-ags/'.$responseContent->body->id, $validData);
        $responseContent = json_decode($response->getContent());

        $response->assertStatus(Response::HTTP_OK);
        $response->assertJsonStructure($payloadStructure);
        $this->assertObjectNotHasAttribute('errors', $responseContent);
        //        $this->assertJsonStringEqualsJsonString(json_encode($validData), json_encode($responseContent->body));
    }

    /**
     * @dataProvider getValidData
     */
    public function test_can_check_delete_udose_ag_delete_api(array $validData): void
    {
        $device = Device::first();
        $device->setAttribute('stock_type_id', $this->stockTypes->where('name', StockTypes::READY)->first()?->id);

        $device->saveQuietly();

        $validData[UDoseAgColumnConstant::DEVICE_ID] = $device->id;
        $validData[UDoseAgColumnConstant::CUSTOMER_ID] = $this->user->customer_id;

        $response = $this->actingAs($this->user)->postJson('api/udose-ags', $validData);

        $responseContent = json_decode($response->getContent());

        $response = $this->actingAs($this->user)->deleteJson('api/udose-ags/'.$responseContent->body->id);

        $response->assertStatus(Response::HTTP_ACCEPTED);
        $this->assertObjectNotHasAttribute('errors', $responseContent);

        $response = $this->actingAs($this->user)->getJson('api/udose-ags/'.$responseContent->body->id);
        $response->assertStatus(Response::HTTP_NOT_FOUND);
    }
}
