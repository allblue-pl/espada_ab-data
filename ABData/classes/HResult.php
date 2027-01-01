<?php namespace EC\ABData;
defined('_ESPADA') or die(NO_ACCESS);

use E, EC;
use E\Config;

class HResult {
    static public function Failure(array $data = []): array {
        $data['_type'] = 1;
        return self::ParseResult($data);
    }

    static public function Success(array $data = []): array {
        $data['_type'] = 0;
        return self::ParseResult($data);
    }


    static private function ParseResult(array $data): array {
        if (!array_key_exists('_message', $data))
            $data['_message'] = '';
        
        if (!EDEBUG || Config::IsType("dev")) {
            if (array_key_exists('_debug', $data))
                unset($data['_debug']);
        }

        return $data;
    }
}