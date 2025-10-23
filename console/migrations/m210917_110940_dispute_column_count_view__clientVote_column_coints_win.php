<?php

use yii\db\Migration;

/**
 * Class m210917_110940_dispute_column_count_view__clientVote_column_coints_win
 */
class m210917_110940_dispute_column_count_view__clientVote_column_coints_win extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%dispute}}', 'views',
            $this->integer()->defaultValue(0)->after('video'));

        $this->addColumn('{{%client_vote_dispute}}', 'coins_win',
            $this->integer()->defaultValue(0)->after('coins'));

        $this->addColumn('{{%user_google}}', 'email_confirm',
            $this->string()->after('password'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m210917_110940_dispute_column_count_view__clientVote_column_coints_win cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m210917_110940_dispute_column_count_view__clientVote_column_coints_win cannot be reverted.\n";

        return false;
    }
    */
}
