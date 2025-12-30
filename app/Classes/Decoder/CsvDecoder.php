<?php

declare(strict_types=1);

namespace App\Classes\Decoder;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Iterator;
use League\Csv\Info;
use League\Csv\Reader;
use League\Csv\Statement;

final class CsvDecoder implements CsvDecoderInterface
{
    protected string $delimiter = self::DELIMITER_COMMA;

    protected array $header = [];

    protected bool $hasHeader;

    private Reader $reader;

    public function __construct(UploadedFile $file, bool $hasHeader = true)
    {
        $this->hasHeader = $hasHeader;
        $this->reader = Reader::createFromPath($file->path());
        $this->ensureReaderOptions();
    }

    public function getDelimiter(): string
    {
        return $this->reader->getDelimiter();
    }

    public function setDelimiter(string $delimiter): self
    {
        $this->delimiter = $delimiter;
        $this->ensureReaderOptions();

        return $this;
    }

    protected function getHeader(): array
    {
        $header = [];

        if ($this->hasHeader) {
            $this->reader->setHeaderOffset(0);

            foreach ($this->reader->getHeader() as $key => $column) {
                $header[$key] = Str::snake($column);
            }
        }

        return $header;
    }

    public function getCount(): int
    {
        return $this->reader->count();
    }

    public function getRecords(): Iterator
    {
        $records = Statement::create()
            ->process($this->reader, $this->getHeader());

        return $records->getRecords();
    }

    public function fetchOne(): array
    {
        return $this->reader->fetchOne();
    }

    protected function ensureReaderOptions(): void
    {
        $this->reader->setDelimiter($this->delimiter);
    }

    public function detectDelimiter(): bool
    {
        $stats = Info::getDelimiterStats($this->reader, self::ALLOWED_DELIMITERS);
        $stats = array_filter($stats);

        if (count($stats) === 0) {
            return false;
        }

        $this->setDelimiter(array_search(max($stats), $stats, true));

        return true;
    }

    public static function make(UploadedFile $file, bool $hasHeader = true): self
    {
        return new self($file, $hasHeader);
    }
}
