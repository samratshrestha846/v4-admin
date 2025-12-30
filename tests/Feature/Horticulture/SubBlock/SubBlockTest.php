<?php

namespace Tests\Feature\Horticulture\SubBlock;

use Database\Seeders\Seeders\RegionSeeder;
use Illuminate\Support\Facades\Artisan;
use Symfony\Component\HttpFoundation\Response;
use Tests\Feature\Horticulture\SubBlock\DataProvider\SubBlockTestDataProvider;
use Tests\TestCase;

class SubBlockTest extends TestCase
{
    use SubBlockTestDataProvider;

    public function initialize(): void
    {
        parent::initialize();
        Artisan::call('db:seed', ['--class' => RegionSeeder::class]);
    }

    /** @dataProvider getListPayloadStructure */
    public function test_can_confirm_payload_of_paddock_wise_block_list_api(array $payloadStructure): void
    {
        [$subBlockData, $blockId] = $this->insertSubBlockData();

        $response = $this->actingAs($this->user)->getJson('/api/blocks/'.$blockId.'/sub-blocks');

        $response->assertJsonStructure($payloadStructure);
        $response->assertStatus(Response::HTTP_OK);

        $responseContent = json_decode($response->getContent() ?: []);
        $this->assertSameSize($subBlockData, $responseContent->body);
    }

    /** @dataProvider getInvalidData */
    public function test_can_check_invalid_data($data, $columnName): void
    {
        $block = $this->getBlockData();

        $response = $this->actingAs($this->user)->postJson('/api/blocks/'.$block->id.'/sub-blocks', $data);
        $response->assertStatus(Response::HTTP_EXPECTATION_FAILED);
        $response->assertJsonStructure($this->getInvalidPayloadStructure([$columnName]));
    }

    /** @dataProvider getValidDataWithJsonStructure */
    public function test_can_create_sub_block_block_wise_api($data, $payloadStructure)
    {
        $block = $this->getBlockData();

        $response = $this->actingAs($this->user)->postJson('/api/blocks/'.$block->id.'/sub-blocks', $data);

        $response->assertStatus(Response::HTTP_CREATED);
        $response->assertJsonStructure($payloadStructure);

        $responseContent = json_decode($response->getContent());
        $data['id'] = $responseContent->body->id;
        $data['customer_property_id'] = $block->customer_property_id;
        $data['block_id'] = $block->id;

        $this->assertObjectNotHasAttribute('errors', $responseContent);
        $this->assertJsonStringEqualsJsonString(json_encode($data), json_encode($responseContent->data));
    }

    /** @dataProvider getValidDataWithJsonStructure */
    public function test_can_check_sub_block_detail_api($data, $payloadStructure)
    {
        $block = $this->getBlockData();

        $response = $this->actingAs($this->user)->postJson('/api/blocks/'.$block->id.'/sub-blocks', $data);
        $subBlock = json_decode($response->getContent())->body;
        $data['id'] = $subBlock->id;
        $data['block_id'] = $block->id;
        $data['customer_property_id'] = $block->customer_property_id;

        $response = $this->actingAs($this->user)->getJson('/api/sub-blocks/'.$subBlock?->id);

        $response->assertStatus(Response::HTTP_OK)
            ->assertJsonStructure($payloadStructure)
            ->assertJsonFragment($data);
        $responseContent = json_decode($response->getContent());
        $this->assertObjectNotHasAttribute('errors', $responseContent);
    }

    /** @dataProvider getValidDataWithJsonStructure */
    public function test_can_check_sub_block_update_api($data, $payloadStructure)
    {
        $block = $this->getBlockData();

        $response = $this->actingAs($this->user)->postJson('/api/blocks/'.$block->id.'/sub-blocks', $data);
        $subBlock = json_decode($response->getContent())->body;
        $data['id'] = $subBlock->id;
        $data['name'] = 'Block name - changed';
        $data['block_id'] = $block->id;
        $data['customer_property_id'] = $block->customer_property_id;

        $response = $this->actingAs($this->user)->putJson('/api/sub-blocks/'.$subBlock?->id, $data);

        $response->assertStatus(Response::HTTP_OK)
            ->assertJsonStructure($payloadStructure)
            ->assertJsonFragment($data);
        $responseContent = json_decode($response->getContent());
        $this->assertObjectNotHasAttribute('errors', $responseContent);
    }

    /** @dataProvider getValidData */
    public function test_can_check_sub_block_delete_api($data)
    {
        $block = $this->getBlockData();

        $response = $this->actingAs($this->user)->postJson('/api/blocks/'.$block->id.'/sub-blocks', $data);
        $subBlock = json_decode($response->getContent())->body;

        $response = $this->actingAs($this->user)->deleteJson('/api/sub-blocks/'.$subBlock?->id);
        $response->assertStatus(Response::HTTP_OK);

        $response = $this->actingAs($this->user)->getJson('/api/sub-blocks/'.$subBlock?->id);
        $response->assertStatus(Response::HTTP_NOT_FOUND);
    }
}
