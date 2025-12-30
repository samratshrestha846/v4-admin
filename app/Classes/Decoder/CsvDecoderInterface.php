<?php

namespace App\Classes\Decoder;

use Iterator;

interface CsvDecoderInterface
{
    public const DELIMITER_COMMA = ',';

    public const DELIMITER_VERTICAL = '|';

    public const DELIMITER_SEMICOLON = ';';

    public const DELIMITER_TAB = "\t";

    public const ALLOWED_DELIMITERS = [
        self::DELIMITER_COMMA,
        self::DELIMITER_SEMICOLON,
        self::DELIMITER_VERTICAL,
        self::DELIMITER_TAB,
    ];

    public function getDelimiter(): string;

    public function setDelimiter(string $delimiter): self;

    public function getCount(): int;

    public function getRecords(): Iterator;
}
