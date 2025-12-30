<?php

namespace Tests\Feature\Horticulture\Block;

use Database\Seeders\Seeders\RegionSeeder;
use Illuminate\Support\Facades\Artisan;
use Symfony\Component\HttpFoundation\Response;
use Tests\Feature\Horticulture\Block\DataProvider\BlockTestDataProvider;
use Tests\TestCase;

class BlockTest extends TestCase
{
    use BlockTestDataProvider;

    public function initialize(): void
    {
        parent::initialize();
        Artisan::call('db:seed', ['--class' => RegionSeeder::class]);
    }

    /** @dataProvider getListPayloadStructure */
    public function test_can_confirm_payload_of_paddock_wise_block_list_api(array $payloadStructure): void
    {
        [$blockData, $paddockId] = $this->insertBlockData();

        $response = $this->actingAs($this->user)->getJson('/api/paddocks/'.$paddockId.'/blocks');

        $response->assertJsonStructure($payloadStructure);
        $response->assertStatus(Response::HTTP_OK);

        $responseContent = json_decode($response->getContent() ?: []);
        $this->assertSameSize($blockData, $responseContent->body);
    }

    /** @dataProvider getInvalidData */
    public function test_can_check_invalid_data($data, $columnName): void
    {
        $paddock = $this->getPaddockData();
        $response = $this->actingAs($this->user)->postJson('/api/paddocks/'.$paddock->id.'/blocks', $data);
        $response->assertStatus(Response::HTTP_EXPECTATION_FAILED);
        $response->assertJsonStructure($this->getInvalidPayloadStructure([$columnName]));
    }

    /** @dataProvider getValidDataWithJsonStructure */
    public function test_can_create_block_paddock_wise_api($data, $payloadStructure)
    {
        $paddock = $this->getPaddockData();
        $response = $this->actingAs($this->user)->postJson('/api/paddocks/'.$paddock->id.'/blocks', $data);

        $response->assertStatus(Response::HTTP_CREATED);
        $response->assertJsonStructure($payloadStructure);

        $responseContent = json_decode($response->getContent());
        $data['id'] = $responseContent->data->id;
        $data['customer_property_id'] = $paddock->customer_property_id;
        $data['paddock_id'] = $paddock->id;

        $this->assertObjectNotHasAttribute('errors', $responseContent);
        $this->assertJsonStringEqualsJsonString(json_encode($data), json_encode($responseContent->data));
    }

    /** @dataProvider getValidDataWithJsonStructure */
    public function test_can_check_block_detail_api($data, $payloadStructure)
    {
        $paddock = $this->getPaddockData();

        $response = $this->actingAs($this->user)->postJson('/api/paddocks/'.$paddock->id.'/blocks', $data);
        $block = json_decode($response->getContent())->data;
        $data['id'] = $block->id;
        $data['paddock_id'] = $paddock->id;
        $data['customer_property_id'] = $paddock->customer_property_id;

        $response = $this->actingAs($this->user)->getJson('/api/blocks/'.$block?->id);

        $response->assertStatus(Response::HTTP_OK);
        $response->assertJsonStructure($payloadStructure);
        $responseContent = json_decode($response->getContent());
        $this->assertObjectNotHasAttribute('errors', $responseContent);
        $this->assertJsonStringEqualsJsonString(json_encode($data), json_encode($responseContent->body));
    }

    /** @dataProvider getValidDataWithJsonStructure */
    public function test_can_check_block_update_api($data, $payloadStructure)
    {
        $paddock = $this->getPaddockData();

        $response = $this->actingAs($this->user)->postJson('/api/paddocks/'.$paddock->id.'/blocks', $data);
        $block = json_decode($response->getContent())->body;
        $data['id'] = $block->id;
        $data['name'] = 'Block name - changed';
        $data['paddock_id'] = $paddock->id;
        $data['customer_property_id'] = $paddock->customer_property_id;

        $response = $this->actingAs($this->user)->putJson('/api/blocks/'.$block?->id, $data);

        $response->assertStatus(Response::HTTP_OK);
        $response->assertJsonStructure($payloadStructure);
        $responseContent = json_decode($response->getContent());
        $this->assertObjectNotHasAttribute('errors', $responseContent);
        $this->assertJsonStringEqualsJsonString(json_encode($data), json_encode($responseContent->body));
    }

    /** @dataProvider getValidData */
    public function test_can_check_block_delete_api($data)
    {
        $paddock = $this->getPaddockData();

        $response = $this->actingAs($this->user)->postJson('/api/paddocks/'.$paddock->id.'/blocks', $data);
        $block = json_decode($response->getContent())->data;

        $response = $this->actingAs($this->user)->deleteJson('/api/blocks/'.$block?->id);
        $response->assertStatus(Response::HTTP_OK);

        $response = $this->actingAs($this->user)->getJson('/api/blocks/'.$block?->id);
        $response->assertStatus(Response::HTTP_NOT_FOUND);
    }
}
