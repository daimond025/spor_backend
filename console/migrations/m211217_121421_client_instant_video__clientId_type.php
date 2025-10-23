<?php

use yii\db\Migration;

/**
 * Class m211217_121421_client_instant_video__clientId_type
 */
class m211217_121421_client_instant_video__clientId_type extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('{{%client_instant_video}}', 'client_id', $this->integer());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m211217_121421_client_instant_video__clientId_type cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m211217_121421_client_instant_video__clientId_type cannot be reverted.\n";

        return false;
    }
    */
}
