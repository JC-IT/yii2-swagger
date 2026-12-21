<?php

declare(strict_types=1);

namespace WolfpackIT\swagger\actions;

use yii\helpers\Json;

class SwaggerApiAction extends \light\swagger\SwaggerApiAction
{
    /**
     * Key value replacements after converting to json.
     * Replacements will be done like: {key} => value
     */
    public array $replacements = [];

    public function run(): array
    {
        $result = json_encode(parent::run(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);

        foreach ($this->replacements as $search => $replace) {
            $result = str_replace("{{$search}}", $replace, $result);
        }

        return Json::decode($result);
    }
}
