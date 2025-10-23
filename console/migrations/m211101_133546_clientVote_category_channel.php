<?php

use yii\db\Migration;

/**
 * Class m211101_133546_clientVote_category_channel
 */
class m211101_133546_clientVote_category_channel extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%client_vote_dispute}}', 'category_channel',
            $this->integer()->defaultValue(\backend\models\Chanel::CAT_DEFAULT)->after('category_id')
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m211101_133546_clientVote_category_channel cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m211101_133546_clientVote_category_channel cannot be reverted.\n";

        return false;
    }
    */
}
