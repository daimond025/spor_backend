<?php

use yii\db\Migration;

/**
 * Class m211006_093005_count_hide_dispute
 */
class m211006_093005_count_hide_dispute extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        // колонки для подсчета количества голосов
        $this->addColumn('{{%client_hide_dispute}}', 'count',
            $this->integer()->defaultValue(0)->after('category_id')
        );

        $this->addColumn('{{%client_hide_channel}}', 'count',
            $this->integer()->defaultValue(0)->after('category_id')
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m211006_093005_count_hide_dispute cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m211006_093005_count_hide_dispute cannot be reverted.\n";

        return false;
    }
    */
}
