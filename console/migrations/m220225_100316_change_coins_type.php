<?php

use yii\db\Migration;

/**
 * Class m220225_100316_change_coins_type
 */
class m220225_100316_change_coins_type extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('{{%client_disputes}}', 'coins', $this->bigInteger());

        $this->alterColumn('{{%client_vote_dispute}}', 'coins', $this->bigInteger());
        $this->alterColumn('{{%client_vote_dispute}}', 'coins_win', $this->bigInteger());

        $this->alterColumn('{{%client_vote_video}}', 'coins', $this->bigInteger());
        $this->alterColumn('{{%client_vote_video}}', 'coins_win', $this->bigInteger());

        $this->alterColumn('{{%client_competitions}}', 'coins', $this->bigInteger());


    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m220225_100316_change_coins_type cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220225_100316_change_coins_type cannot be reverted.\n";

        return false;
    }
    */
}
