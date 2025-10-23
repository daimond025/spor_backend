<?php

use yii\db\Migration;

/**
 * Class m211029_100150_Channel__category_top__Type_status
 */
class m211029_100150_Channel__category_top__Type_status extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {

        // К канадам добавляются топ/нетоп  + категории каналов
//        \backend\models\Chanel::
        $this->addColumn('{{%chanel}}', 'top',
            $this->integer()->defaultValue(0)->after('status_update')
        );
        $this->addColumn('{{%chanel}}', 'category_custom',
            $this->integer()->defaultValue(0)->after('top')
        );

        $this->createIndex(
            'chanel-top',
            '{{%chanel}}',
            'top'
        );
        $this->createIndex(
            'chanel-category_custom',
            '{{%chanel}}',
            'category_custom'
        );

        $this->addColumn('{{%type_dispute}}', 'status',
            $this->integer()->defaultValue(0)->after('text')
        );


    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m211029_100150_Channel__category_top__Type_status cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m211029_100150_Channel__category_top__Type_status cannot be reverted.\n";

        return false;
    }
    */
}
