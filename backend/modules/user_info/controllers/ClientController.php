<?php
namespace backend\modules\user_info\controllers;

use backend\modules\user_info\models\ClientInstanseVote;
use backend\modules\user_info\models\ClientSearch;
use backend\modules\user_info\models\ClientVoteHideSearch;
use backend\modules\user_info\models\ClientVoteSearch;
use backend\modules\user_info\models\HideChannelSearch;
use backend\modules\user_info\models\VoteChannelSearch;
use frontend\modules\app\models\ClientDisputes;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use Yii;
use yii\web\NotFoundHttpException;

class ClientController extends Controller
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
     * Deletes an existing user-google model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $client =  $this->findModel($id);
        if ($client->status == ClientDisputes::STATUS_ACTIVE){
            $client->status = ClientDisputes::STATUS_DISABLE;
        }elseif ($client->status == ClientDisputes::STATUS_DISABLE){
            $client->status = ClientDisputes::STATUS_ACTIVE;
        }
        $client->save();

        return $this->redirect(['index']);
    }


    /**
     * Lists all Client
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new ClientSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Lists all Update.
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->save()) {

            var_dump(Yii::$app->request->post());
            return $this->redirect(['view', 'id' => $model->id]);
        }
        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Displays a single ClientDispute
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }


    /**
     * Lists all HIDE disputes
     * @return mixed
     */
    public function actionClientHide()
    {
        $searchModel = new ClientVoteHideSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('hide', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Lists all HIDE channel fo clients
     * @return mixed
     */
    public function actionHideChannel()
    {
        $searchModel = new HideChannelSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('hide_channel', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Lists all VOTE channel for clients
     * @return mixed
     */
    public function actionVoteChannel()
    {
        $searchModel = new VoteChannelSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('vote_channel', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }


    /**
     * Lists all HIDE disputes
     * @return mixed
     */
    public function actionClientVote()
    {
        $searchModel = new ClientVoteSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('vote', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }


    /**
     * Lists all instance disputes
     * @return mixed
     */
    public function actionClientInstanse(){
        $searchModel = new ClientInstanseVote();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);


        return $this->render('voteVideo', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }
    /**
     * Finds the user-google model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return ClientDisputes the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = ClientDisputes::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }

}
