<?php

namespace app\controllers;

use app\models\DataForm;
use app\models\DataFormSearch;
use app\models\Registrasi;
use Mpdf\Mpdf;
use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * DataFormController implements the CRUD actions for DataForm model.
 */
class DataFormController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        );
    }

    /**
     * Lists all DataForm models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new DataFormSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single DataForm model.
     * @param int $id_form_data Id Form Data
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id_form_data)
    {
        return $this->render('view', [
            'model' => $this->findModel($id_form_data),
        ]);
    }

    /**
     * Creates a new DataForm model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new DataForm();
        $id_registrasi = $this->request->get("id_registrasi");
        $registrasi = Registrasi::find()->where("id_registrasi = '{$id_registrasi}'")->one();
        if (empty($registrasi)) {
            Yii::$app->session->setFlash('error', 'Registrasi tidak ditemukan!');
            return $this->redirect(['registrasi/index']);
        }
        if ($this->request->isPost) {
            $model->data = json_encode($this->request->post('data'));
            $model->create_time_at = date('Y-m-d H:i:s');
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'id_form_data' => $model->id_form_data]);
            }
        } else {
            $model->loadDefaultValues();
        }
        return $this->render('create', [
            'model' => $model,
            'registrasi' => $registrasi
        ]);
    }

    /**
     * Updates an existing DataForm model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id_form_data Id Form Data
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id_form_data)
    {
        if (empty($id_form_data)) {
            Yii::$app->session->setFlash('error', 'Data form tidak ditemukan!');
            return $this->redirect(['registrasi/index']);
        }
        $model = DataForm::findOne(['id_form_data' => $id_form_data, 'is_delete' => false]);

        if (empty($model)) {
            Yii::$app->session->setFlash('error', 'Data form tidak ditemukan!');
            return $this->redirect(['registrasi/index']);
        }
        if ($this->request->isPost) {
            $model->data = json_encode($this->request->post('data'));
            $model->update_time_at = date('Y-m-d H:i:s');
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'id_form_data' => $model->id_form_data]);
            }
        }
        $registrasi = Registrasi::find()->where("id_registrasi = '{$model->id_registrasi}'")->one();
        return $this->render('update', [
            'model' => $model,
            'registrasi' => $registrasi
        ]);
    }

    /**
     * Deletes an existing DataForm model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id_form_data Id Form Data
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id_form_data)
    {
        if (empty($id_form_data)) {
            Yii::$app->session->setFlash('error', 'Data form tidak ditemukan!');
            return $this->redirect(['registrasi/index']);
        }
        $model = DataForm::findOne(['id_form_data' => $id_form_data]);
        if (empty($model)) {
            Yii::$app->session->setFlash('error', 'Data form tidak ditemukan!');
            return $this->redirect(['registrasi/index']);
        }
        $model->is_delete = '1';
        $model->save();

        Yii::$app->session->setFlash('success', 'Data berhasil dihapus!');
        return $this->redirect(['registrasi/index']);
    }

    public function actionPrint($id_form_data)
    {
        if (empty($id_form_data)) {
            Yii::$app->session->setFlash('error', 'Data form tidak ditemukan!');
            return $this->redirect(['registrasi/index']);
        }
        $model = DataForm::findOne(['id_form_data' => $id_form_data, 'is_delete' => false]);
        if (empty($model)) {
            Yii::$app->session->setFlash('error', 'Data form tidak ditemukan!');
            return $this->redirect(['registrasi/index']);
        }

        $data_form = DataForm::find(['id_form_data' => $id_form_data])->joinWith('registrasi')->one();
        $no_rekam_medis = $data_form->registrasi->no_rekam_medis;
        $content = $this->renderPartial('_pdf', [
            'data_form' => $data_form,
            'data' => json_decode($data_form->data, true)
        ]);

        $mpdf = new Mpdf(['margin_top' => 0]);
        $mpdf->WriteHTML($content);
        $mpdf->Output("registrasi-$no_rekam_medis.pdf", "I"); // I = inline (langsung tampil di browser)
    }

    /**
     * Finds the DataForm model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id_form_data Id Form Data
     * @return DataForm the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id_form_data)
    {
        if (($model = DataForm::findOne(['id_form_data' => $id_form_data])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
