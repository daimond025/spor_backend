<?php

use yii\db\Migration;

/**
 * Class m210802_142157_chanel_status_update
 */
class m210802_142157_chanel_status_update extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%chanel}}', 'status_update',
            $this->integer()->defaultValue(0)->after('source')
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%chanel}}', 'status_update');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m210802_142157_chanel_status_update cannot be reverted.\n";

        return false;
    }
    */
}
