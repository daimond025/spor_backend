<?php

use yii\db\Migration;

/**
 * Class m220311_095724_android_push_device_android
 */
class m220311_095724_android_push_device_android extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%android_push}}', 'device',
            $this->string()->defaultValue('')->after('id')
        );

        $this->addColumn('{{%android_push}}', 'android',
            $this->string()->defaultValue('')->after('device')
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m220311_095724_android_push_device_android cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220311_095724_android_push_device_android cannot be reverted.\n";

        return false;
    }
    */
}
