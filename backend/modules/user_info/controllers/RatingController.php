<?php
namespace backend\modules\user_info\controllers;


use backend\models\rating\RatingClientSearch;
use backend\modules\user_info\models\ClientSearch;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use Yii;

class RatingController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'index' => ['GET'],
                    'delete' => ['GET','POST'],
                ],
            ],
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }
    /**
     * Lists all Client
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new RatingClientSearch();

        $searchParams = ArrayHelper::merge(
            Yii::$app->request->queryParams,
            Yii::$app->request->bodyParams
        );
        $dataProvider = $searchModel->search($searchParams);

        $this->view->registerJs('$.pjax && !$.pjax.defaults && ($.pjax.defaults = {})');

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }
}