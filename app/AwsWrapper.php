<?php

namespace App;

use Aws\Sqs\SqsClient;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class AwsWrapper
{
    protected array $config;

    protected string $sqsPrefix;

    public function __construct()
    {
        $this->setConfig();
        $this->setSqsPrefix();
    }

    public function setConfig()
    {
        $this->config = [
            'credentials' => config('aws.credentials'),
            'region' => config('aws.region'),
            'version' => config('aws.version'),
        ];
    }

    public function push(string $type, array $data, int $delaySeconds = 0)
    {
        $payload = [
            'QueueUrl' => $this->getSqsPrefix(),
            'MessageBody' => json_encode([
                'type' => $type,
                'data' => $data,
            ]),
        ];
        if (app()->environment('local')) {
            return [];
        }

        if ($delaySeconds) {
            $payload['DelaySeconds'] = $delaySeconds;
        }

        return $this->sqsClient()->sendMessage($payload)->get('MessageId');
    }

    public function getSqsPrefix(): string
    {
        return $this->sqsPrefix;
    }

    public function setSqsPrefix(): void
    {
        $this->sqsPrefix = config('aws.sqs_prefix');
    }

    protected function sqsClient(): SqsClient
    {
        return new SqsClient($this->getDefaultConfiguration());
    }

    protected function getDefaultConfiguration(): array
    {
        return array_merge([
            'version' => 'latest',
            'http' => [
                'timeout' => 60,
                'connect_timeout' => 60,
            ],
        ], $this->config);
    }

    public function getFileUrl($location): ?string
    {
        if (empty($location)) {
            Log::warning('S3 temporaryUrl called with empty location');

            return null;
        }

        return Storage::disk('s3')->temporaryUrl($location, now()->addMinutes(60));
    }
}
