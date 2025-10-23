<?php
namespace frontend\modules\app;

use common\components\exception\UserException;
use yii\base\ErrorHandler;
//use yii\web\ErrorHandler;
use yii\helpers\ArrayHelper;
use yii\web\HttpException;
use yii\web\MethodNotAllowedHttpException;
use yii\web\Response;

class  ErrorHandlerApp extends ErrorHandler
{

    const successCode= 200;
    const successCodeStr = '';

    const generaleError = 450;
    const generaleErrorStr = 'generale Error';

    const validateError = 410;
    const validateErrorStr = 'Validate Date';

    const keysError = 420;
    const keysErrorStr = 'Keys Error';

    const NotAllowed = 405;
    const NotAllowedStr= 'Method Not Allowed';

    const notFindClient= 406;
    const notFindClientStr= 'Client not';

    const requestEmail= 407;
    const requestEmailStr= 'Email not';

    protected function renderException($exception)
    {
        if ($exception instanceof MethodNotAllowedHttpException){
            $this->asJson([
                'code' => ErrorHandlerApp::NotAllowed,
                'message' => ErrorHandlerApp::NotAllowedStr,
                'error' => []
            ]);

        }
        elseif ($exception instanceof UserException){
            $this->asJson([
                'code' => $exception->getCode(),
                'message' => $exception->getMessage(),
                'error' => []
            ]);

        }
        elseif ( $exception instanceof \Error){
            list($code, $message)  =  self::getMessageFromTraceError($exception->getTrace());
            $this->asJson([
                'code' => $code,
                'message' => $message,
                'error' => []
            ]);
        }
    }

    public static function getMessageFromTraceError($trace){
        $code = self::generaleError;
        $message = self::generaleErrorStr;

        if (is_array($trace) && (count($trace) > 0)){
            $error_= reset($trace);

            $args= ArrayHelper::getValue($error_, 'args', []);
            if (count($args) >= 2){
                $code = $args[0];
                $message = $args[1];
            }
        }
        return  [$code, $message];
    }



    /**
     * Logs the given exception.
     * @param \Exception $exception the exception to be logged
     * @since 2.0.3 this method is now public.
     */
    public function logException($exception)
    {
//        $category = get_class($exception);
//        if ($exception instanceof HttpException) {
//            $category = 'yii\\web\\HttpException:' . $exception->statusCode;
//        } elseif ($exception instanceof \ErrorException) {
//            $category .= ':' . $exception->getSeverity();
//        }
//        \Yii::error($exception, $category);
    }

    public function asJson($data)
    {
        $response = \Yii::$app->getResponse();
        $response->format = Response::FORMAT_JSON;
        $response->data = $data;
        $response->send();
    }

}