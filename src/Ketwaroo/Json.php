<?php

namespace Ketwaroo;

class Json {

    public static function loadJsonFile(string $filename, bool $asArray = true) {
        return is_file($filename) ? static::decode(FileSystem::readFileExclusive($filename), $asArray) : [];

    }

    public static function writeJsonFile(string $filename, array $data = []) {
        return FileSystem::writeFileExclusive($filename, static::encode($data));

    }

    public static function encode(mixed $data, int $flags = JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES): string {
        return json_encode($data, $flags);

    }
    
    public static function decode(string $jsonString, bool $asArray = true): mixed {
        if (json_validate($jsonString)) {
            return json_decode($jsonString, $asArray);
        }
        return null;

    }
}
