<?php
namespace common\components\exception;

class UserException extends \LogicException
{
    const EMPTY_MESSAGE = 'Empty pass to function';
    const EMPTY_IN_DB = 'No video in BD';
    const EMPTY_VIDIEO_PARAMS= 'Empty value video params';
    const EMPTY_VALID_KEYS= 'Empty valid keys';
    public $message;

}