<?php

use yii\db\Migration;

/**
 * Class m220211_095438_price_type_ompetitions
 */
class m220211_095438_price_type_ompetitions extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%client_competitions}}', 'price_type',
            $this->integer()->defaultValue(0)->after('type')
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m220211_095438_price_type_ompetitions cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220211_095438_price_type_ompetitions cannot be reverted.\n";

        return false;
    }
    */
}
